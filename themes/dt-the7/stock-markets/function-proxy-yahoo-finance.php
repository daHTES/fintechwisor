<?php

//START Получение данных по ПРОКСИ

function get_yahoo_finance_data() {

    $ticker = sanitize_text_field($_GET['ticker']);

    $url = "https://query1.finance.yahoo.com/v8/finance/chart/$ticker?interval=1d&range=2d";



    $response = wp_remote_get($url);



    if (is_wp_error($response)) {

        wp_send_json_error(['message' => 'Ошибка запроса']);

    }



    $body = wp_remote_retrieve_body($response);

    wp_send_json_success(json_decode($body));

}

add_action('wp_ajax_get_finance_data', 'get_yahoo_finance_data');

add_action('wp_ajax_nopriv_get_finance_data', 'get_yahoo_finance_data');

//END Получение данных по ПРОКСИ
?>