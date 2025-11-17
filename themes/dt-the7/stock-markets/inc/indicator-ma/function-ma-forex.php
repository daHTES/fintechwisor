<?php
// START Регистрация Cron-задачи раз в час
function register_ma_forex_cron_job() {

    if (!wp_next_scheduled('update_ma_forex_data_event')) {

        wp_schedule_event(time(), 'hourly', 'update_ma_forex_data_event');

    }

}

add_action('wp', 'register_ma_forex_cron_job');
// END Регистрация Cron-задачи раз в час

// START Хук для выполнения функции обновления данных
add_action('update_ma_forex_data_event', 'update_ma_forex_data');
// END Хук для выполнения функции обновления данных

// START Основная функция для получения данных и их кэширования
function update_ma_forex_data() {

    $tickers = [

        'EURUSD=X', 
        'USDCAD=X', 
        'USDCHF=X', 
        'EURCHF=X', 
        'USDJPY=X', 
        'GBPUSD=X', 
        'AUDUSD=X',
        'EURPLN=X',

    ];

    $data = [];

    foreach ($tickers as $ticker) {

        $url = "https://query1.finance.yahoo.com/v8/finance/chart/$ticker?interval=1d&range=100d";

        $response = wp_remote_get($url);



        if (is_wp_error($response)) {

            continue;

        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        $prices = $body['chart']['result'][0]['indicators']['quote'][0]['close'] ?? [];

        $current_price = end($prices);

        if (!empty($prices) && !empty($current_price)) {

            $data[$ticker] = calculate_ma_values_with_signals_ma_forex($prices, $current_price);

        }

    }

    set_transient('ma_forex_data', $data, HOUR_IN_SECONDS);

}
// END Основная функция для получения данных и их кэширования

// START Функция расчета SMA и сигналов
function calculate_ma_values_with_signals_ma_forex($prices, $current_price) {

    $periods = [5, 10, 20, 50, 72, 100];

    $result = [];

    foreach ($periods as $period) {

        $sma = array_sum(array_slice($prices, -$period)) / $period;

        $signal = 'Удержаться';

        $deviation = $sma * 0.005;

        if ($current_price > $sma + $deviation) {

            $signal = 'Покупать';

        } elseif ($current_price < $sma - $deviation) {

            $signal = 'Продавать';

        }

        $result["MA$period"] = [

            'value' => round($sma, 5),

            'signal' => $signal

        ];

    }

    return $result;

}
// END Функция расчета SMA и сигналов

// START Регистрация REST API маршрута
add_action('rest_api_init', function () {

    register_rest_route('ma-forex/v1', '/data/', [

        'methods' => 'GET',

        'callback' => 'get_cached_ma_forex_data_ma_forex',

    ]);

});
// END Регистрация REST API маршрута



// START Данные из кеша
function get_cached_ma_forex_data_ma_forex() {
    $data = get_transient('ma_forex_data');

    if (!$data) {

        return new WP_REST_Response(['message' => 'Данные отсутствуют или устарели'], 404);

    }

    return new WP_REST_Response($data, 200);
}
// END Данные из кеша
?>