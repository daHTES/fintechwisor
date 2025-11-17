<?php


// START Регистрация Cron-задачи раз в час

function register_technical_analysis_dow_jones_cron_job() {

    if (!wp_next_scheduled('update_technical_analysis_dow_jones_data_event')) {

        wp_schedule_event(time(), 'hourly', 'update_technical_analysis_dow_jones_data_event');

    }

}

add_action('wp', 'register_technical_analysis_dow_jones_cron_job');

// END Регистрация Cron-задачи раз в час

// START Добавление пользовательского интервала для Cron
add_filter('cron_schedules', function($schedulesDowJones) {
    $schedulesDowJones['hourly'] = [
        'interval' => 3600,
        'display'  => __('Каждый Час'),
    ];
    return $schedulesDowJones;
});
// END Добавление пользовательского интервала для Cron



// START Хук для выполнения функции обновления данных

add_action('update_technical_analysis_dow_jones_data_event', 'update_technical_analysis_dow_jones_data');

// END Хук для выполнения функции обновления данных



// START Основная функция для получения данных и расчета индикаторов

function update_technical_analysis_dow_jones_data() {



    $tickerDowJones = '^DJI';

    $url = "https://query1.finance.yahoo.com/v8/finance/chart/$tickerDowJones?interval=1d&range=100d";



    $response = wp_remote_get($url);



// Логируем ошибку запроса

    if (is_wp_error($response)) {

        error_log('Ошибка запроса к Yahoo Finance API: ' . $response->get_error_message());

        return;

    }



    $body = json_decode(wp_remote_retrieve_body($response), true);

    $prices = $body['chart']['result'][0]['indicators']['quote'][0]['close'] ?? [];

    $current_price = end($prices);



// Логируем, если данных нет

    if (empty($prices) || empty($current_price)) {

        error_log('Ошибка: Данные для тикера ' . $tickerDowJones . ' пусты.');

        return;

    }



    $data = [];



// Расчеты индикаторов

    $data['MA'] = calculate_ma_dow_jones_values($prices, $current_price);

    $data['EMA'] = calculate_ema_dow_jones_values($prices, $current_price);

    $data['RSI'] = calculate_rsi_dow_jones_values($prices);

    $data['Ichimoku'] = calculate_ichimoku_dow_jones_values($prices);

    $data['MACD'] = calculate_macd_dow_jones_values($prices);

    $data['ADX'] = calculate_adx_dow_jones_values($prices);

    $data['CCI'] = calculate_cci_dow_jones_values($prices);

    $data['ATR'] = calculate_atr_dow_jones_values($prices);

    $data['STOCH'] = calculate_stoch_dow_jones_values($prices);

    $data['Awesome'] = calculate_awesome_oscillator_dow_jones($prices);


// Проверка данных перед записью

    if (empty($data)) {

        error_log('Ошибка: Данные для записи в JSON-файл пусты.');

        return;

    }



// Сохраняем данные в файл JSON

    $file_path = __DIR__ . '/data/technical-analysis-dow-jones-data.json';

    file_put_contents($file_path, json_encode($data, JSON_PRETTY_PRINT));

}

// END Основная функция для получения данных и расчета индикаторов



// START Регистрация REST API маршрута

add_action('rest_api_init', function () {

    register_rest_route('technical-analysis/dow-jones/v1', '/data/', [

        'methods' => 'GET',

        'callback' => 'get_cached_technical_analysis_dow_jones_data',

    ]);

});

// END Регистрация REST API маршрута



// START Данные из файла

function get_cached_technical_analysis_dow_jones_data() {

    $file_path = __DIR__ . '/data/technical-analysis-dow-jones-data.json';



    if (!file_exists($file_path)) {

        return new WP_REST_Response(['message' => 'Файл с данными отсутствует.'], 404);

    }



    if (!is_readable($file_path)) {

        return new WP_REST_Response(['message' => 'Файл недоступен для чтения.'], 500);

    }



    $file_content = file_get_contents($file_path);

    if (empty($file_content)) {

        return new WP_REST_Response(['message' => 'Файл существует, но не содержит данных.'], 404);

    }



    $data = json_decode($file_content, true);

    if (json_last_error() !== JSON_ERROR_NONE) {

        return new WP_REST_Response(['message' => 'Ошибка декодирования JSON: ' . json_last_error_msg()], 500);

    }



    return new WP_REST_Response($data, 200);

}

// END Данные из файла


// START Функция расчета MA

function calculate_ma_dow_jones_values($prices, $current_price) {

    $periods = [5, 10, 20, 50, 72, 100];

    $result = [];



    foreach ($periods as $period) {

        $sma = array_sum(array_slice($prices, -$period)) / $period;

        $signal = 'Удержаться';

        $deviation = $sma * 0.005;



        if ($current_price > $sma + $deviation) $signal = 'Покупать';

        elseif ($current_price < $sma - $deviation) $signal = 'Продавать';



        $result["MA$period"] = [

            'value' => round($sma, 5),

            'signal' => $signal

        ];

    }



    return $result;

}

// END Функция расчета MA



// START Функция расчета ADX

function calculate_adx_dow_jones_values($prices) {

    $period = 14;

    $highs = $lows = $prices;

    $adx = [];



    $tr = []; // Истинный диапазон

    $plus_dm = []; // Положительное движение

    $minus_dm = []; // Отрицательное движение



    for ($i = 1; $i < count($prices); $i++) {

        $tr[] = max(

            $highs[$i] - $lows[$i],

            abs($highs[$i] - $prices[$i - 1]),

            abs($lows[$i] - $prices[$i - 1])

        );



        $plus_dm[] = ($highs[$i] - $highs[$i - 1] > $lows[$i - 1] - $lows[$i]) ? max($highs[$i] - $highs[$i - 1], 0) : 0;

        $minus_dm[] = ($lows[$i - 1] - $lows[$i] > $highs[$i] - $highs[$i - 1]) ? max($lows[$i - 1] - $lows[$i], 0) : 0;

    }



    $tr_sum = array_sum(array_slice($tr, -$period));

    $plus_dm_sum = array_sum(array_slice($plus_dm, -$period));

    $minus_dm_sum = array_sum(array_slice($minus_dm, -$period));



    $plus_di = 100 * ($plus_dm_sum / $tr_sum);

    $minus_di = 100 * ($minus_dm_sum / $tr_sum);



    $dx = (abs($plus_di - $minus_di) / ($plus_di + $minus_di)) * 100;

    $adx_value = array_sum(array_slice(array_fill(0, $period, $dx), -$period)) / $period;



    $signal = 'Удержаться';

    if ($adx_value > 25) $signal = 'Покупать';

    if ($adx_value < 20) $signal = 'Продавать';



    return [

        'ADX' => [

            'value' => round($adx_value, 2),

            'signal' => $signal

        ]

    ];

}

// END Функция расчета ADX



// START Функция расчета CCI

function calculate_cci_dow_jones_values($prices) {

    $period = 14;

    $typical_prices = array_map(function($price) {

        return $price;

    }, $prices);



    $sma = array_sum(array_slice($typical_prices, -$period)) / $period;

    $mean_deviation = array_sum(array_map(function($price) use ($sma) {

            return abs($price - $sma);

        }, array_slice($typical_prices, -$period))) / $period;



    $cci = ($typical_prices[count($typical_prices) - 1] - $sma) / (0.015 * $mean_deviation);



    $signal = 'Удержаться';

    if ($cci > 100) $signal = 'Покупать';

    if ($cci < -100) $signal = 'Продавать';



    return [

        'CCI' => [

            'value' => round($cci, 2),

            'signal' => $signal

        ]

    ];

}

// END Функция расчета CCI



// START Функция расчета ATR

function calculate_atr_dow_jones_values($prices) {

    $period = 14;

    $highs = $lows = $prices;



    $tr = [];

    for ($i = 1; $i < count($prices); $i++) {

        $tr[] = max(

            $highs[$i] - $lows[$i],

            abs($highs[$i] - $prices[$i - 1]),

            abs($lows[$i] - $prices[$i - 1])

        );

    }



    $atr = array_sum(array_slice($tr, -$period)) / $period;



    return [

        'ATR' => [

            'value' => round($atr, 5),

            'signal' => 'Удержаться'

        ]

    ];

}

// END Функция расчета ATR



// START Функция расчета STOCH

function calculate_stoch_dow_jones_values($prices) {

    $k_period = 9;

    $d_period = 6;
    $highs = $lows = $prices;


    $lowest_low = min(array_slice($lows, -$k_period));

    $highest_high = max(array_slice($highs, -$k_period));



    $k_value = 100 * (($prices[count($prices) - 1] - $lowest_low) / ($highest_high - $lowest_low));

    $d_value = array_sum(array_slice(array_fill(0, $d_period, $k_value), -$d_period)) / $d_period;



    $signal = 'Удержаться';

    if ($k_value > 80 && $d_value > 80) $signal = 'Продавать';

    if ($k_value < 20 && $d_value < 20) $signal = 'Покупать';



    return [

        'STOCH' => [

            'value' => round($k_value, 2),

            'signal' => $signal

        ]

    ];

}

// END Функция расчета STOCH



// START Функция расчета Awesome Oscillator

function calculate_awesome_oscillator_dow_jones($prices) {

    $sma5 = array_sum(array_slice($prices, -5)) / 5;

    $sma34 = array_sum(array_slice($prices, -34)) / 34;


    $ao_value = $sma5 - $sma34;



    $signal = 'Удержаться';

    if ($ao_value > 0) $signal = 'Покупать';

    if ($ao_value < 0) $signal = 'Продавать';



    return [
        'Awesome Oscillator' => [

            'value' => round($ao_value, 5),

            'signal' => $signal

        ]

    ];

}

// END Функция расчета Awesome Oscillator



// START Функция расчета RSI

function calculate_rsi_dow_jones_values($prices) {

    $periods = [2, 5, 7, 9, 14, 21, 50, 100];

    $result = [];



    foreach ($periods as $period) {

        $gains = $losses = 0;



        for ($i = count($prices) - $period; $i < count($prices); $i++) {

            $change = $prices[$i] - $prices[$i - 1];

            if ($change > 0) {

                $gains += $change;

            } else {

                $losses -= $change;

            }

        }



        if ($losses == 0) {

            $rsi = 100;

        } else {

            $rs = $gains / $losses;

            $rsi = 100 - (100 / (1 + $rs));

        }



        $signal = 'Удержаться';

        if ($rsi > 70) $signal = 'Продавать';

        if ($rsi < 30) $signal = 'Покупать';



        $result["RSI$period"] = [

            'value' => round($rsi, 2),

            'signal' => $signal

        ];

    }



    return $result;

}

// END Функция расчета RSI



// START Функция расчета Ишимоку

function calculate_ichimoku_dow_jones_values($prices) {

    $highs = $lows = $prices;

    $result = [];



    $tenkan_period = 9;

    $kijun_period = 26;

    $senkou_span_b_period = 52;



    $tenkan_sen = (max(array_slice($highs, -$tenkan_period)) + min(array_slice($lows, -$tenkan_period))) / 2;

    $kijun_sen = (max(array_slice($highs, -$kijun_period)) + min(array_slice($lows, -$kijun_period))) / 2;

    $senkou_span_a = ($tenkan_sen + $kijun_sen) / 2;

    $senkou_span_b = (max(array_slice($highs, -$senkou_span_b_period)) + min(array_slice($lows, -$senkou_span_b_period))) / 2;



    $result['Tenkan-sen'] = ['value' => round($tenkan_sen, 5), 'signal' => 'Удержаться'];

    $result['Kijun-sen'] = ['value' => round($kijun_sen, 5), 'signal' => 'Удержаться'];

    $result['Senkou Span A'] = ['value' => round($senkou_span_a, 5), 'signal' => 'Удержаться'];

    $result['Senkou Span B'] = ['value' => round($senkou_span_b, 5), 'signal' => 'Удержаться'];



    return $result;

}

// END Функция расчета Ишимоку



// START Функция расчета MACD

function calculate_macd_dow_jones_values($prices) {

    $ema12 = calculate_ema_dow_jones_values($prices, 12);
    $ema26 = calculate_ema_dow_jones_values($prices, 26);

    $macd = $ema12 - $ema26;

    $signal_line = calculate_ema_dow_jones_values(array_slice($prices, -9), 9);



    $signal = 'Удержаться';

    if ($macd > $signal_line) $signal = 'Покупать';

    if ($macd < $signal_line) $signal = 'Продавать';



    return [

        'MACD' => [

            'value' => round($macd, 5),

            'signal' => $signal

        ]

    ];

}
// END Функция расчета MACD

// START EMA
function calculate_ema_dow_jones_values($prices, $period) {

    $k = 2 / ($period + 1);
    $ema = $prices[count($prices) - $period];

    for ($i = count($prices) - $period + 1; $i < count($prices); $i++) {
        $ema = $prices[$i] * $k + $ema * (1 - $k);
    }

    return $ema;
}


// END EMA
?>