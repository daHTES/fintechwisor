<?php
/**
 * Technical Profile: Dow Jones
 * Cron + REST + JSON генерация индикаторов
 */

add_action('init', function () {
    if (!wp_next_scheduled('update_technical_profile_dowjones')) {
        wp_schedule_event(time(), 'fifteen_minutes', 'update_technical_profile_dowjones');
    }
});

add_filter('cron_schedules', function ($schedules) {
    $schedules['fifteen_minutes'] = [
        'interval' => 15 * 60,
        'display'  => __('Каждые 15 минут')
    ];
    return $schedules;
});

add_action('update_technical_profile_dowjones', 'generate_technical_profile_dowjones');
add_action('rest_api_init', function () {
    register_rest_route('/dowjones/v1', '/technical-profile/', [
        'methods'  => 'GET',
        'callback' => 'get_technical_profile_dowjones'
    ]);
});

function get_technical_profile_dowjones() {
    $file = __DIR__ . '/data/technical-profile-dowjones.json';
    if (file_exists($file)) {
        $json = file_get_contents($file);
        return rest_ensure_response(json_decode($json, true));
    }
    return new WP_Error('no_data', 'Файл не найден', ['status' => 404]);
}

function generate_technical_profile_dowjones() {
    $symbol = '^DJI';
    $interval = '1d';
    $range = '60d';
    $url = "https://query1.finance.yahoo.com/v8/finance/chart/$symbol?interval=$interval&range=$range";

    $response = wp_remote_get($url);
    if (is_wp_error($response)) return;

    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (!isset($data['chart']['result'][0]['timestamp'])) return;

    $timestamps = $data['chart']['result'][0]['timestamp'];
    $quotes = $data['chart']['result'][0]['indicators']['quote'][0];

    $result = [];
    foreach ($timestamps as $i => $ts) {
        $result[] = [
            'date'  => gmdate('Y-m-d', $ts),
            'open'  => $quotes['open'][$i],
            'high'  => $quotes['high'][$i],
            'low'   => $quotes['low'][$i],
            'close' => $quotes['close'][$i],
        ];
    }

    $close = array_column($result, 'close');
    $high = array_column($result, 'high');
    $low  = array_column($result, 'low');

    // Индикаторы
    $rsi = calc_rsi_dowjones($close);
    $macd = calc_macd_dowjones($close);
    $adx = calc_adx_dowjones($high, $low, $close);
    $stoch = calc_stoch_dowjones($high, $low, $close);
    $ichimoku = calc_ichimoku_dowjones($high, $low, $close);
    $ao = calc_ao_dowjones($high, $low);

    $summary = [
        'MACD' => signal_text_dowjones($macd),
        'ADX'  => signal_text_dowjones($adx),
        'STOCH' => signal_text_dowjones($stoch),
        'Ichimoku' => signal_text_dowjones($ichimoku),
        'RSI' => signal_text_dowjones($rsi),
        'AO'  => signal_text_dowjones($ao)
    ];

    $votes = array_count_values($summary);
    $summary['verdict'] = 'Покупать (' . ($votes['Покупать'] ?? 0) . ' ЗА)';

    // === ОБЩИЕ ДАННЫЕ ===
    $last_index = array_key_last($close);
    $last_price = $close[$last_index];
    $day_high = $high[$last_index];
    $day_low  = $low[$last_index];

    $change_1d = ($close[$last_index] - $close[$last_index - 1]) / $close[$last_index - 1] * 100;
    $change_7d = ($close[$last_index] - $close[$last_index - 7]) / $close[$last_index - 7] * 100;
    $change_10d = ($close[$last_index] - $close[$last_index - 10]) / $close[$last_index - 10] * 100;
    $change_30d = ($close[$last_index] - $close[$last_index - 30]) / $close[$last_index - 30] * 100;

     $overview = [
        'last_price'   => round($last_price, 5),
        'day_range'    => round($day_low, 5) . ' - ' . round($day_high, 5),
        'change_1d'    => round($change_1d, 2) . '%',
        'change_7d'    => round($change_7d, 2) . '%',
        'change_10d'   => round($change_10d, 2) . '%',
        'change_30d'   => round($change_30d, 2) . '%',
    ];

    // === УРОВНИ ===
    $levels = [
        'high_day' => round($day_high, 5),
        'low_day'  => round($day_low, 5),
    ];

    // === СВЕЧИ за последние 7 дней ===
    $candles = array_slice($result, -7);

    // === Финальный JSON ===

    $final = [
    'last_updated' => current_time('d.m.Y H:i', false),
    'overview'      => $overview,
    'levels'       => $levels,
    'candles'      => array_map(function($candle) {
        return [
            'date'  => $candle['date'],
            'open'  => round($candle['open'], 5),
            'high'  => round($candle['high'], 5),
            'low'   => round($candle['low'], 5),
            'close' => round($candle['close'], 5),
        ];
    }, $candles),
    'summary'      => $summary,
    ];

    if (!file_exists(__DIR__ . '/data')) {
        mkdir(__DIR__ . '/data');
    }

    file_put_contents(__DIR__ . '/data/technical-profile-dowjones.json', json_encode($final, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function signal_text_dowjones($value) {
    if (!is_numeric($value)) return 'Удержаться';
    if ($value > 0.5) return 'Покупать';
    if ($value < -0.5) return 'Продавать';
    return 'Удержаться';
}

function calc_rsi_dowjones($prices, $period = 14) {
    $gains = $losses = [];
    for ($i = 1; $i < count($prices); $i++) {
        $delta = $prices[$i] - $prices[$i - 1];
        $gains[] = $delta > 0 ? $delta : 0;
        $losses[] = $delta < 0 ? abs($delta) : 0;
    }
    $avg_gain = array_sum(array_slice($gains, -$period)) / $period;
    $avg_loss = array_sum(array_slice($losses, -$period)) / $period;
    if ($avg_loss == 0) return 100;
    $rs = $avg_gain / $avg_loss;
    return 100 - (100 / (1 + $rs));
}

function calc_macd_dowjones($prices, $fast = 12, $slow = 26, $signal = 9) {
    $ema_fast = ema_dowjones($prices, $fast);
    $ema_slow = ema_dowjones($prices, $slow);
    $macd_line = array_map(fn($f, $s) => $f - $s, $ema_fast, $ema_slow);
    $signal_line = ema_dowjones($macd_line, $signal);
    return end($macd_line) - end($signal_line);
}

function ema_dowjones($data, $period) {
    $alpha = 2 / ($period + 1);
    $ema = [$data[0]];
    for ($i = 1; $i < count($data); $i++) {
        $ema[] = $alpha * $data[$i] + (1 - $alpha) * $ema[$i - 1];
    }
    return $ema;
}

function calc_adx_dowjones($high, $low, $close, $period = 14) {
    $tr = $plus_dm = $minus_dm = [];
    for ($i = 1; $i < count($high); $i++) {
        $tr[] = max($high[$i] - $low[$i], abs($high[$i] - $close[$i - 1]), abs($low[$i] - $close[$i - 1]));
        $plus_dm[] = $high[$i] > $high[$i - 1] ? $high[$i] - $high[$i - 1] : 0;
        $minus_dm[] = $low[$i - 1] > $low[$i] ? $low[$i - 1] - $low[$i] : 0;
    }
    $atr = array_sum(array_slice($tr, -$period)) / $period;
    $plus_di = 100 * (array_sum(array_slice($plus_dm, -$period)) / $atr);
    $minus_di = 100 * (array_sum(array_slice($minus_dm, -$period)) / $atr);
    $dx = abs($plus_di - $minus_di) / ($plus_di + $minus_di) * 100;
    return $dx;
}

function calc_stoch_dowjones($high, $low, $close, $k = 14) {
    $recent_high = max(array_slice($high, -$k));
    $recent_low = min(array_slice($low, -$k));
    return ($close[array_key_last($close)] - $recent_low) / ($recent_high - $recent_low) * 100;
}

function calc_ichimoku_dowjones($high, $low, $close) {
    $tenkan = (max(array_slice($high, -9)) + min(array_slice($low, -9))) / 2;
    $kijun = (max(array_slice($high, -26)) + min(array_slice($low, -26))) / 2;
    return ($tenkan > $kijun) ? 1 : -1;
}

function calc_ao_dowjones($high, $low) {
    $median = array_map(fn($h, $l) => ($h + $l) / 2, $high, $low);
    $sma5 = array_sum(array_slice($median, -5)) / 5;
    $sma34 = array_sum(array_slice($median, -34)) / 34;
    return $sma5 - $sma34;
}