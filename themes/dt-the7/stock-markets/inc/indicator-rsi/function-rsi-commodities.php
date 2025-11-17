<?php
// START Регистрация Cron-задачи для индексов
function register_rsi_commodities_cron_job() {
    if (!wp_next_scheduled('update_rsi_commodities_data_event')) {
        wp_schedule_event(time(), 'every_30_minutes', 'update_rsi_commodities_data_event');
    }
}
add_action('wp', 'register_rsi_commodities_cron_job');

// Хук для выполнения функции обновления данных
add_action('update_rsi_commodities_data_event', 'update_rsi_commodities_data');

// Основная функция для получения данных и их кэширования
function update_rsi_commodities_data() {
    $commoditiesTickers = [
        'GC=F',    // Gold
        'SI=F',   // Silver
        'PL=F',  // Platinum
        'CL=F',   // WTI
        'BZ=F',   // Brent
        'NG=F',   // Gas
    ];

    $periods = [2, 5, 7, 9, 14, 21, 50];

    $datacommodities = [];

    foreach ($commoditiesTickers as $ticker) {
        $url = "https://query1.finance.yahoo.com/v8/finance/chart/$ticker?interval=1d&range=100d";

        $response = wp_remote_get($url);

        if (is_wp_error($response)) {
            continue;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        $prices = $body['chart']['result'][0]['indicators']['quote'][0]['close'] ?? [];
        if (empty($prices)) {
            continue;
        }

        $datacommodities[$ticker] = calculate_rsi_values($prices, $periods);
    }

    // Сохраняем данные в файл
    $file_path = __DIR__ . '/data/rsi-commodities-data.json';
    file_put_contents($file_path, json_encode($datacommodities, JSON_PRETTY_PRINT));
}

// Регистрация REST API маршрута для индексов
add_action('rest_api_init', function () {
    register_rest_route('rsi-commodities/v1', '/data/', [
        'methods' => 'GET',
        'callback' => 'get_cached_rsi_commodities_data',
    ]);
});

// Данные из файла для индексов
function get_cached_rsi_commodities_data() {
    $file_path = __DIR__ . '/data/rsi-commodities-data.json';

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

    if (empty($data)) {
        return new WP_REST_Response(['message' => 'Данные в файле отсутствуют.'], 404);
    }

    return new WP_REST_Response($data, 200);
}

// START Добавление пользовательского интервала для Cron
add_filter('cron_schedules', function($schedules) {
    $schedules['every_30_minutes'] = [
        'interval' => 1800,
        'display'  => __('Каждые 30 минут'),
    ];
    return $schedules;
});
?>