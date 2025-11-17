<?php

// START Регистрация Cron-задачи раз в час
function register_forex_pivot_points_cron_job() {
    if (!wp_next_scheduled('update_forex_pivot_point_data_event')) {
        wp_schedule_event(time(), 'every_45_minutes', 'update_forex_pivot_point_data_event');
    }
}
add_action('wp', 'register_forex_pivot_points_cron_job');
// END Регистрация Cron-задачи раз в час



// START Хук для выполнения функции обновления данных
add_action('update_forex_pivot_point_data_event', 'update_forex_pivot_point_data');
// END Хук для выполнения функции обновления данных



// START Основная функция для получения данных и их кэширования
function update_forex_pivot_point_data() {
    $forexTickers = [
        'EURUSD=X' => 'EUR/USD',
        'USDCAD=X' => 'USD/CAD',
        'USDCHF=X' => 'USD/CHF',
        'EURCHF=X' => 'EUR/CHF',
        'USDJPY=X' => 'USD/JPY',
        'GBPUSD=X' => 'GBP/USD',
        'AUDUSD=X' => 'AUD/USD',
        'EURPLN=X' => 'EUR/PLN',
    ];

    $dataForex = [];



    foreach ($forexTickers as $ticker => $pairName) {
    
        $url = "https://query1.finance.yahoo.com/v8/finance/chart/$ticker?interval=1d&range=5d";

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

        $dataForex[$ticker] = [
            'classic'   => calculate_forex_pp_classic($max, $min, $close),
            'fibonacci' => calculate_forex_pp_fibonacci($max, $min, $close),
            'camarilla' => calculate_forex_pp_camarilla($max, $min, $close),
            'vudi'      => calculate_forex_pp_vudi($max, $min, $close),
            'demark'    => calculate_forex_pp_demark($max, $min, $close, $open)
        ];
    }

    // Сохраняем данные в файл
    $file_path = __DIR__ . '/data/pivot-points-forex-data.json';
    file_put_contents($file_path, json_encode($dataForex, JSON_PRETTY_PRINT));

}



// START Функции расчёта уровней Pivot Points

function calculate_forex_pp_classic($max, $min, $close) {

    $pivot = ($max + $min + $close) / 3;
    return [
        'Pivot' => $pivot,
        'R1' => $pivot + ($pivot - $min),
        'R2' => $pivot + ($max - $min),
        'R3' => $max + 2 * ($pivot - $min),
        'S1' => $pivot - ($max - $pivot),
        'S2' => $pivot - ($max - $min),
        'S3' => $min - 2 * ($max - $pivot),
    ];
}



function calculate_forex_pp_fibonacci($max, $min, $close) {

    $pivot = ($max + $min + $close) / 3;

    $range = $max - $min;
    return [
        'Pivot' => $pivot,
        'R1' => $pivot + $range * 0.382,
        'R2' => $pivot + $range * 0.618,
        'R3' => $pivot + $range,
        'R4' => $pivot + $range * 1.618,
        'S1' => $pivot - $range * 0.382,
        'S2' => $pivot - $range * 0.618,
        'S3' => $pivot - $range,
        'S4' => $pivot - $range * 1.618,
    ];
}



function calculate_forex_pp_camarilla($max, $min, $close) {

    return [
        'S4' => $close - ($max - $min) * 1.1 / 2,
        'S3' => $close - ($max - $min) * 1.1 / 4,
        'S2' => $close - ($max - $min) * 1.1 / 6,
        'S1' => $close - ($max - $min) * 1.1 / 12,
        'Pivot' => null,
        'R1' => $close + ($max - $min) * 1.1 / 12,
        'R2' => $close + ($max - $min) * 1.1 / 6,
        'R3' => $close + ($max - $min) * 1.1 / 4,
        'R4' => $close + ($max - $min) * 1.1 / 2,
    ];
}



function calculate_forex_pp_vudi($max, $min, $close) {

    $pivot = ($max + $min + 2 * $close) / 4;

    return [
        'Pivot' => $pivot,
        'R1' => $pivot + ($pivot - $min),
        'R2' => $pivot + ($max - $min),
        'S1' => $pivot - ($max - $pivot),
        'S2' => $pivot - ($max - $min),
    ];
}



function calculate_forex_pp_demark($max, $min, $close, $open) {

    $pivot = $close < $open
        ? $max + 2 * $min + $close
        : ($close > $open
            ? 2 * $max + $min + $close
            : $max + $min + 2 * $close);
    return [
        'Pivot' => $pivot / 4,
        'R1' => $pivot / 2 + $max,
        'S1' => $pivot / 2 - $min,
    ];
}
// END Функции расчёта уровней Pivot Points



// START Регистрация REST API маршрута
add_action('rest_api_init', function () {
    register_rest_route('forex-pp/v1', '/data/', [
        'methods' => 'GET',
        'callback' => 'get_cached_pivot_points_forex_data',
    ]);
});
// END Регистрация REST API маршрута



// START Данные из файла
function get_cached_pivot_points_forex_data() {
    $file_path = __DIR__ . '/data/pivot-points-forex-data.json';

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
?>