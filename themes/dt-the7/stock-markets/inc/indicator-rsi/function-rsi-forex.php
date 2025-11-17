<?php
// START Регистрация Cron-задачи раз в час
function register_rsi_forex_cron_job() {
    if (!wp_next_scheduled('update_rsi_forex_data_event')) {
        wp_schedule_event(time(), 'every_30_minutes', 'update_rsi_forex_data_event');
    }
}
add_action('wp', 'register_rsi_forex_cron_job');
// END Регистрация Cron-задачи раз в час

// START Хук для выполнения функции обновления данных
add_action('update_rsi_forex_data_event', 'update_rsi_forex_data');
// START Основная функция для получения данных и их кэширования

function update_rsi_forex_data() {
    $forexTickers = [
        'EURUSD=X', 
        'USDCAD=X', 
        'USDCHF=X', 
        'EURCHF=X', 
        'USDJPY=X', 
        'GBPUSD=X', 
        'AUDUSD=X',
        'EURPLN=X',
    ];

    $periods = [2, 5, 7, 9, 14, 21, 50];

    $dataForex = [];

    foreach ($forexTickers as $ticker) {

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

        $dataForex[$ticker] = calculate_rsi_values($prices, $periods);
    }

    // Сохраняем данные в файл
    $file_path = __DIR__ . '/data/rsi-forex-data.json';
    file_put_contents($file_path, json_encode($dataForex, JSON_PRETTY_PRINT));
}



// START Функция расчета RSI
function calculate_rsi_values($prices, $periods) {

    $result = [];
    foreach ($periods as $period) {

        $gains = [];
        $losses = [];

        for ($i = 1; $i < count($prices); $i++) {
            $change = $prices[$i] - $prices[$i - 1];

            if ($change > 0) {
                $gains[] = $change;
                $losses[] = 0;
            } else {
                $gains[] = 0;
                $losses[] = abs($change);
            }
        }

        $avg_gain = array_sum(array_slice($gains, 0, $period)) / $period;
        $avg_loss = array_sum(array_slice($losses, 0, $period)) / $period;

        for ($i = $period; $i < count($gains); $i++) {
            $avg_gain = (($avg_gain * ($period - 1)) + $gains[$i]) / $period;
            $avg_loss = (($avg_loss * ($period - 1)) + $losses[$i]) / $period;
        }

        $rs = $avg_loss === 0 ? INF : $avg_gain / $avg_loss;
        $rsi = 100 - (100 / (1 + $rs));
        $signal = ($rsi > 70) ? 'Продавать' : (($rsi < 30) ? 'Покупать' : 'Удержаться');

        $result["RSI$period"] = [
            'value' => round($rsi, 2),
            'signal' => $signal
        ];
    }
    return $result;
}



// START Регистрация REST API маршрута
add_action('rest_api_init', function () {
    register_rest_route('rsi-forex/v1', '/data/', [
        'methods' => 'GET',
        'callback' => 'get_cached_rsi_forex_data',
    ]);
});

// START Данные из файла
function get_cached_rsi_forex_data() {
    $file_path = __DIR__ . '/data/rsi-forex-data.json';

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
    $schedules['every_30_minutes'] = [
        'interval' => 1800,
        'display'  => __('Каждые 30 минут'),
    ];
    return $schedules;
});
// END Добавление пользовательского интервала для Cron
?>