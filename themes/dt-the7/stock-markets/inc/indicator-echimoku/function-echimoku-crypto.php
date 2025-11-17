<?php
// START Регистрация Cron-задачи раз в 45 минут
function register_indicator_echimoku_crypto_cron_job() {
    if (!wp_next_scheduled('update_indicator_echimoku_crypto_data_event')) {
        wp_schedule_event(time(), 'every_45_minutes', 'update_indicator_echimoku_crypto_data_event');
    }
}
add_action('wp', 'register_indicator_echimoku_crypto_cron_job');
// END Регистрация Cron-задачи раз в 45 минут

// START Хук для выполнения функции обновления данных
add_action('update_indicator_echimoku_crypto_data_event', 'update_indicator_echimoku_crypto_data');
// END Хук для выполнения функции обновления данных

// START Основная функция для получения данных и их кэширования
function update_indicator_echimoku_crypto_data() {
    
    $cryptoTickers = [
                'USDT-USD' =>'Tether', 
                'LTC-USD' => 'Litecoin', 
                'TRX-USD' => 'Tron', 
                'ETH-USD' => 'Ethereum',
                'SOL-USD' => 'Solana', 
    ];

    $datacrypto = [];
    

    foreach ($cryptoTickers as $ticker => $pairName) {
        $url = "https://query1.finance.yahoo.com/v8/finance/chart/$ticker?interval=1d&range=100d";
        $response = wp_remote_get($url);

        if (is_wp_error($response)) {
            continue;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        $prices = $body['chart']['result'][0]['indicators']['quote'][0] ?? null;
        if (!$prices || empty($prices['high']) || empty($prices['low']) || empty($prices['close']) || empty($prices['open'])) {
            continue;
        }

        $max = max($prices['high']);
        $min = min($prices['low']);
        $close = end($prices['close']);
        $open = reset($prices['open']);

        $datacrypto[$ticker] = [
            'tenkan_sen' => calculate_indicator_echimoku_tenkan_sen_crypto($max, $min),
            'kijun_sen'  => calculate_indicator_echimoku_kijun_sen_crypto($max, $min),
            'senkou_span_a' => calculate_indicator_echimoku_senkou_span_a_crypto($max, $min, $close),
            'senkou_span_b' => calculate_indicator_echimoku_senkou_span_b_crypto($max, $min, $close),
        ];
    }

    // Сохраняем данные в файл
    $file_path = __DIR__ . '/data/indicator-echimoku-crypto-data.json';
    file_put_contents($file_path, json_encode($datacrypto, JSON_PRETTY_PRINT));
}
// END Основная функция для получения данных и их кэширования

// START Функции расчёта уровней индикатора Ichimoku
function calculate_indicator_echimoku_tenkan_sen_crypto($max, $min) {
    return ($max + $min) / 2;
}

function calculate_indicator_echimoku_kijun_sen_crypto($max, $min) {
    return ($max + $min) / 2;
}

function calculate_indicator_echimoku_senkou_span_a_crypto($max, $min, $close) {
    return (($max + $min + $close) / 3) + (($max + $min) / 2);
}

function calculate_indicator_echimoku_senkou_span_b_crypto($max, $min, $close) {
    return (($max + $min + $close) / 3) - (($max + $min) / 2);
}
// END Функции расчёта уровней индикатора Ichimoku

// START Регистрация REST API маршрута
add_action('rest_api_init', function () {
    register_rest_route('indicator-echimoku/crypto/v1', '/data/', [
        'methods' => 'GET',
        'callback' => 'get_cached_indicator_echimoku_crypto_data',
    ]);

    // // Логирование успешной регистрации маршрута
    // if (defined('WP_DEBUG') && WP_DEBUG) {
    //     error_log('Маршрут indicator-echimoku/v1/data успешно зарегистрирован.');
    // }
});


// END Регистрация REST API маршрута

// START Данные из файла
function get_cached_indicator_echimoku_crypto_data() {
    $file_path = __DIR__ . '/data/indicator-echimoku-crypto-data.json';

    // Проверка существования файла
    if (!file_exists($file_path)) {
        return new WP_REST_Response(['message' => 'Файл с данными отсутствует.'], 404);
    }

    // Проверка, можно ли читать файл
    if (!is_readable($file_path)) {
        return new WP_REST_Response(['message' => 'Файл недоступен для чтения.'], 500);
    }

    // Чтение содержимого файла
    $file_content = file_get_contents($file_path);
    if (empty($file_content)) {
        return new WP_REST_Response(['message' => 'Файл существует, но не содержит данных.'], 404);
    }

    // Попытка декодировать JSON
    $data = json_decode($file_content, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return new WP_REST_Response([
            'message' => 'Ошибка декодирования JSON: ' . json_last_error_msg()
        ], 500);
    }

    // Проверка на наличие данных в массиве
    if (empty($data)) {
        return new WP_REST_Response(['message' => 'Данные в файле отсутствуют.'], 404);
    }

    // Возврат данных
    return new WP_REST_Response($data, 200);
}
// END Данные из файла

// START Добавление пользовательского интервала для Cron
add_filter('cron_schedules', function($schedules) {
    $schedules['every_45_minutes'] = [
        'interval' => 2700,
        'display'  => __('Каждые 45 минут'),
    ];
    return $schedules;
});
// END Добавление пользовательского интервала для Cron