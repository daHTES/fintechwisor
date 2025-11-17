<?php 
// Подключение ПРОКСИ решения для yahoo-finance
require __DIR__ . '/function-proxy-yahoo-finance.php';

/*** START - БЛОК ДЛЯ Подключение функций/скриптов/стилей ИНДИКАТОРА Ишимоку ****/

// START Подключение Основной логики Echimoku
require get_template_directory() . '/stock-markets/inc/indicator-echimoku/function-echimoku-forex.php';
require get_template_directory() . '/stock-markets/inc/indicator-echimoku/function-echimoku-crypto.php';
require get_template_directory() . '/stock-markets/inc/indicator-echimoku/function-echimoku-indices.php';
require get_template_directory() . '/stock-markets/inc/indicator-echimoku/function-echimoku-commodities.php';
// END Подключение Основной логики Echimoku

//START Подключение Основного скрипта-js для ФОРЕКС
function stock_markets_echimoku_forex_enqueue_scripts(){
    
    if (is_page(13732)) {
        
	wp_enqueue_script(
		'echimoku-forex-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-echimoku/function-echimoku-forex.js', 
		array(), 
		'1.0', 
		true);
		
    }
}

function stock_markets_echimoku_crypto_enqueue_scripts(){
    
    if (is_page(22330)) {
        
	wp_enqueue_script(
		'echimoku-crypto-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-echimoku/function-echimoku-crypto.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
function stock_markets_echimoku_indices_enqueue_scripts(){
    
    if (is_page(13734)) {
        
	wp_enqueue_script(
		'echimoku-indices-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-echimoku/function-echimoku-indices.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
function stock_markets_echimoku_commodities_enqueue_scripts(){
    
    if (is_page(13736)) {
        
	wp_enqueue_script(
		'echimoku-commodities-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-echimoku/function-echimoku-commodities.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
//END Подключение Основного скрипта-js для ФОРЕКС

//START Регистрация JS
add_action('wp_enqueue_scripts', 'stock_markets_echimoku_forex_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_echimoku_crypto_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_echimoku_indices_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_echimoku_commodities_enqueue_scripts');
//END Регистрация JS


/*************** END - БЛОК ДЛЯ Подключение функций/скриптов/стилей ИНДИКАТОРА Ишимоку ****************/


/*** START - БЛОК ДЛЯ Подключение функций/скриптов/стилей ИНДИКАТОРА Moving Avarage ****/
// START Подключение Основной логики MA
require get_template_directory() . '/stock-markets/inc/indicator-ma/function-ma-forex.php';
require get_template_directory() . '/stock-markets/inc/indicator-ma/function-ma-indices.php';
require get_template_directory() . '/stock-markets/inc/indicator-ma/function-ma-commodities.php';
require get_template_directory() . '/stock-markets/inc/indicator-ma/function-ma-crypto.php';
// END Подключение Основной логики MA

// /***********START БЛОК Подключения JS для MA ***********/
// //START Подключение Основного скрипта-js для ФОРЕКС
function stock_markets_ma_forex_enqueue_scripts(){
    
    if (is_page(13732)) {
        
	wp_enqueue_script(
		'ma-forex-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-ma/function-ma-forex.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
// //END Подключение Основного скрипта-js для ФОРЕКС

// //START Подключение Основного скрипта-js для ИНДЕКСЫ
function stock_markets_ma_indices_enqueue_scripts(){
    
    if (is_page(13734)) {
        
	wp_enqueue_script(
		'ma-indices-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-ma/function-ma-indices.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
// //END Подключение Основного скрипта-js для ИНДЕКСЫ

// //START Подключение Основного скрипта-js для СЫРЬЯ
function stock_markets_ma_commodities_enqueue_scripts(){
    
    if (is_page(13736)) {
        
	wp_enqueue_script(
		'ma-commodities-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-ma/function-ma-commodities.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
// //END Подключение Основного скрипта-js для СЫРЬЯ

// //START Подключение Основного скрипта-js для КРИПТЫ
function stock_markets_ma_crypto_enqueue_scripts(){
    
    if (is_page(22330)) {
        
	wp_enqueue_script(
		'ma-crypto-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-ma/function-ma-crypto.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
// //END Подключение Основного скрипта-js для КРИПТЫ
// /***********END БЛОК Подключения JS ***********/

// /***********END БЛОК Подключения JS ***********/

// //START Регистрация JS
add_action('wp_enqueue_scripts', 'stock_markets_ma_forex_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_ma_indices_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_ma_commodities_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_ma_crypto_enqueue_scripts');
// //END Регистрация JS

// /***********START БЛОК Подключения CSS для MA ***********/
//START Подключение Доп. стилей MA
function stock_markets_main_ma_enqueue_style(){
	wp_enqueue_style(
		'main-ma-style-css', 
		get_template_directory_uri() . '/stock-markets/style/indicator-ma/main-ma-style.css'
	);
}
// //END Подключение Доп. стилей MA

// //START Подключение Главных стилей для ВСЕХ ТАБЛИЦ
function stock_markets_main_table_style_enqueue_style(){
	wp_enqueue_style(
		'main-table-style', 
		get_template_directory_uri() . '/stock-markets/style/table/table-style.css'
	);
}
// //END Подключение Главных стилей для ВСЕХ ТАБЛИЦ

// /***********END БЛОК Подключения CSS ***********/

//START Подключение Главных стилей Планшетов для ВСЕХ ТАБЛИЦ
function stock_markets_main_tablet_table_style_enqueue_style(){
	wp_enqueue_style(
		'main-tablet-table-style', 
		get_template_directory_uri() . '/stock-markets/style/table/tablet/tablet-table-style.css'
	);
}
// //END Подключение Главных стилей Планшетов для ВСЕХ ТАБЛИЦ

// /***********END БЛОК Подключения CSS ***********/

// //START Регистрация CSS
add_action('wp_enqueue_scripts', 'stock_markets_main_ma_enqueue_style');
add_action('wp_enqueue_scripts', 'stock_markets_main_table_style_enqueue_style');
add_action('wp_enqueue_scripts', 'stock_markets_main_tablet_table_style_enqueue_style');
// //END Регистрация CSS
// /*************** END - БЛОК ДЛЯ Подключение функций/скриптов/стилей ИНДИКАТОРА Moving Avarage ****************/


// /*************** START - БЛОК ДЛЯ Подключение функций/скриптов/стилей ИНДИКАТОРА RSI ****************/
// // START Подключение Основной логики RSI
require get_template_directory() . '/stock-markets/inc/indicator-rsi/function-rsi-forex.php';
require get_template_directory() . '/stock-markets/inc/indicator-rsi/function-rsi-indices.php';
require get_template_directory() . '/stock-markets/inc/indicator-rsi/function-rsi-commodities.php';
require get_template_directory() . '/stock-markets/inc/indicator-rsi/function-rsi-crypto.php';
// // END Подключение Основной логики RSI

// /***********START БЛОК Подключения JS для RSI ***********/
// //START Подключение Основного скрипта-js для ФОРЕКС
function stock_markets_rsi_forex_enqueue_scripts(){
    
    if(is_page(13732)) {
        
	wp_enqueue_script(
		'rsi-forex-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-rsi/function-rsi-forex.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
// //END Подключение Основного скрипта-js для ФОРЕКС

// //START Подключение Основного скрипта-js для ИНДЕКСЫ
function stock_markets_rsi_indices_enqueue_scripts(){

        if(is_page(13734)) {
	wp_enqueue_script(
		'rsi-indices-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-rsi/function-rsi-indices.js', 
		array(), 
		'1.0', 
		true);
}
}
// //END Подключение Основного скрипта-js для ИНДЕКСЫ

// //START Подключение Основного скрипта-js для СЫРЬЯ
function stock_markets_rsi_commodities_enqueue_scripts(){
    
    if(is_page(13736)) {
	wp_enqueue_script(
		'rsi-commodities-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-rsi/function-rsi-commodities.js', 
		array(), 
		'1.0', 
		true);
    }
}
// //END Подключение Основного скрипта-js для СЫРЬЯ

// //START Подключение Основного скрипта-js для КРИПТЫ
function stock_markets_rsi_crypto_enqueue_scripts(){
    
     if(is_page(22330)){
	wp_enqueue_script(
		'rsi-crypto-js', 
		get_template_directory_uri() . '/stock-markets/js/indicator-rsi/function-rsi-crypto.js', 
		array(), 
		'1.0', 
		true);
     }
}
// //END Подключение Основного скрипта-js для КРИПТЫ

// /***********END БЛОК Подключения JS для RSI ***********/

// //START Регистрация JS
add_action('wp_enqueue_scripts', 'stock_markets_rsi_forex_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_rsi_indices_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_rsi_commodities_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_rsi_crypto_enqueue_scripts');
// //END Регистрация JS

// /*************** END - БЛОК ДЛЯ Подключение функций/скриптов/стилей ИНДИКАТОРА RSI ****************/



// /*************** START - БЛОК ДЛЯ Подключение функций/скриптов/стилей PIVOT POINTS ****************/
// // START Подключение Основной логики PP
require get_template_directory() . '/stock-markets/inc/pivot-points/function-pp-forex.php';
require get_template_directory() . '/stock-markets/inc/pivot-points/function-pp-indices.php';
require get_template_directory() . '/stock-markets/inc/pivot-points/function-pp-commodities.php';
require get_template_directory() . '/stock-markets/inc/pivot-points/function-pp-crypto.php';
// // END Подключение Основной логики PP

// /***********START БЛОК Подключения JS для PP ***********/
// //START Подключение Основного скрипта-js для ФОРЕКС
function stock_markets_pp_forex_enqueue_scripts(){
    
    if (is_page(13732)) {
        
	wp_enqueue_script(
		'pp-forex-js', 
		get_template_directory_uri() . '/stock-markets/js/pivot-points/function-pp-forex.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
// //END Подключение Основного скрипта-js для ФОРЕКС

// //START Подключение Основного скрипта-js для ИНДЕКСЫ
function stock_markets_pp_indices_enqueue_scripts(){
    
    if (is_page(13734)) {
        
	wp_enqueue_script(
		'pp-indices-js', 
		get_template_directory_uri() . '/stock-markets/js/pivot-points/function-pp-indices.js', 
		array(), 
		'1.0', 
		true);
		
    }
		
}
// //END Подключение Основного скрипта-js для ИНДЕКСЫ

// //START Подключение Основного скрипта-js для СЫРЬЯ
function stock_markets_pp_commodities_enqueue_scripts(){
    
    if (is_page(13736)) {
        
	wp_enqueue_script(
		'pp-commodities-js', 
		get_template_directory_uri() . '/stock-markets/js/pivot-points/function-pp-commodities.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
// //END Подключение Основного скрипта-js для СЫРЬЯ

// //START Подключение Основного скрипта-js для КРИПТО
function stock_markets_pp_crypto_enqueue_scripts(){
    
    if (is_page(22330)) {
        
	wp_enqueue_script(
		'pp-crypto-js', 
		get_template_directory_uri() . '/stock-markets/js/pivot-points/function-pp-crypto.js', 
		array(), 
		'1.0', 
		true);
		
    }
}
// //END Подключение Основного скрипта-js для КРИПТО

// //START Регистрация JS
add_action('wp_enqueue_scripts', 'stock_markets_pp_forex_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_pp_indices_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_pp_commodities_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_pp_crypto_enqueue_scripts');
// //END Регистрация JS


// /*** START - БЛОК ДЛЯ Подключение функций/скриптов/стилей Технического индивидуального анализа ****/

// // START Подключение Основной логики Форекс

// // START USD-JPY
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-usd-jpy/technical-analysis-usd-jpy.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-usd-jpy/pivot-points/functions-pp-usd-jpy.php';
// // END USD-JPY

// // START USD-CAD
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-usd-cad/technical-analysis-usd-cad.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-usd-cad/pivot-points/functions-pp-usd-cad.php';
// // END USD-CAD

// // START USD-GBP
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-usd-gbp/technical-analysis-usd-gbp.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-usd-gbp/pivot-points/functions-pp-usd-gbp.php';
// // END USD-GBP

// // START USD-GHF
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-usd-chf/technical-analysis-usd-chf.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-usd-chf/pivot-points/functions-pp-usd-chf.php';
// // END USD-GHF

// // START AUD-USD
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-aud-usd/technical-analysis-aud-usd.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-aud-usd/pivot-points/functions-pp-aud-usd.php';
// // END AUD-USD

// // START EUR-CHF
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-eur-chf/technical-analysis-eur-chf.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-eur-chf/pivot-points/functions-pp-eur-chf.php';
// // END EUR-CHF

// // START EUR-USD
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-eur-usd/technical-analysis-eur-usd.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-eur-usd/pivot-points/functions-pp-eur-usd.php';
// // END EUR-USD

// // START EUR-PLN
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-eur-pln/technical-analysis-eur-pln.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/forex/technical-analysis-eur-pln/pivot-points/functions-pp-eur-pln.php';
// // END EUR-PLN

// // END Подключение Основной логики Форекс

// // START Подключение Основной логики Индексов

// START Dow Jones
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-dow-jones/technical-analysis-dow-jones.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-dow-jones/pivot-points/functions-pp-dow-jones.php';
// END Dow Jones

// START Nasdaq
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-nasdaq/technical-analysis-nasdaq.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-nasdaq/pivot-points/functions-pp-nasdaq.php';
// END Nasdaq

// START SP
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-sp/technical-analysis-sp.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-sp/pivot-points/functions-pp-sp.php';
// END SP

// START DAX
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-dax/technical-analysis-dax.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-dax/pivot-points/functions-pp-dax.php';
// END DAX

// START FTSE
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-ftse/technical-analysis-ftse.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/indices/technical-analysis-ftse/pivot-points/functions-pp-ftse.php';
// END FTSE

// // END Подключение Основной логики Индексов

// // START Подключение Основной логики Сырья

// START Brent
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-brent/technical-analysis-brent.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-brent/pivot-points/functions-pp-brent.php';
// END Brent

// START Gas
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-gas/technical-analysis-gas.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-gas/pivot-points/functions-pp-gas.php';
// END Gas

// START Gold
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-gold/technical-analysis-gold.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-gold/pivot-points/functions-pp-gold.php';
// END Gold

// // START WTI
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-wti/technical-analysis-wti.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-wti/pivot-points/functions-pp-wti.php';
// // END WTI

// // START platinum
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-platinum/technical-analysis-platinum.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-platinum/pivot-points/functions-pp-platinum.php';
// // END platinum

// // START silver
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-silver/technical-analysis-silver.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/commodities/technical-analysis-silver/pivot-points/functions-pp-silver.php';
// // END silver

// // END Подключение Основной логики Сырья

// // START Подключение Основной логики Крипты

// START Tether
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-tether/technical-analysis-tether.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-tether/pivot-points/functions-pp-tether.php';
// END Tether

// START Ethereum
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-ethereum/technical-analysis-ethereum.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-ethereum/pivot-points/functions-pp-ethereum.php';
// END Ethereum

// START Litecoin
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-litecoin/technical-analysis-litecoin.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-litecoin/pivot-points/functions-pp-litecoin.php';
// END Litecoin

// START Tron
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-tron/technical-analysis-tron.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-tron/pivot-points/functions-pp-tron.php';
// END Tron

// START Solana
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-solana/technical-analysis-solana.php';
require get_template_directory() . '/stock-markets/inc/technical-analysis/crypto/technical-analysis-solana/pivot-points/functions-pp-solana.php';
// END Solana

// // END Подключение Основной логики Крипты

// /***********END БЛОК Подключения Логики ***********/


//START Подключение Основного скрипта-js ФОРЕКС

// START USD-JPY
function stock_markets_technical_analysis_usd_jpy_js() {

    wp_enqueue_script('technical_analysis_usd_jpy_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-usd-jpy/technical-analysis-usd-jpy.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_usd_jpy_js() {

    wp_enqueue_script('technical_analysis_pp_usd_jpy_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-usd-jpy/pivot-points/functions-pp-usd-jpy.js', 
    array(), 
    '1.0', 
    true);
 
}

// END USD-JPY


//START USD-CAD
function stock_markets_technical_analysis_usd_cad_js() {

    wp_enqueue_script('technical_analysis_usd_cad_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-usd-cad/technical-analysis-usd-cad.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_usd_cad_js() {

    wp_enqueue_script('technical_analysis_pp_usd_cad_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-usd-cad/pivot-points/functions-pp-usd-cad.js', 
    array(), 
    '1.0', 
    true);
 
}
// END USD-CAD

//USD-GBP
function stock_markets_technical_analysis_usd_gbp_js() {

    wp_enqueue_script('technical_analysis_usd_gbp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-usd-gbp/technical-analysis-usd-gbp.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_usd_gbp_js() {

    wp_enqueue_script('technical_analysis_pp_usd_gbp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-usd-gbp/pivot-points/functions-pp-usd-gbp.js', 
    array(), 
    '1.0', 
    true);
 
}
// END USD-GBP

// START USD-GHF
function stock_markets_technical_analysis_usd_chf_js() {

    wp_enqueue_script('technical_analysis_usd_chf_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-usd-chf/technical-analysis-usd-chf.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_usd_chf_js() {

    wp_enqueue_script('technical_analysis_pp_usd_chf_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-usd-chf/pivot-points/functions-pp-usd-chf.js', 
    array(), 
    '1.0', 
    true);
 
}
// END USD-GHF

// START AUD-USD
function stock_markets_technical_analysis_aud_usd_js() {

    wp_enqueue_script('technical_analysis_aud_usd_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-aud-usd/technical-analysis-aud-usd.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_aud_usd_js() {

    wp_enqueue_script('technical_analysis_pp_aud_usd_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-aud-usd/pivot-points/functions-pp-aud-usd.js', 
    array(), 
    '1.0', 
    true);
 
}
// END AUD-USD

// START EUR-CHF
function stock_markets_technical_analysis_eur_chf_js() {

    wp_enqueue_script('technical_analysis_eur_chf_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-eur-chf/technical-analysis-eur-chf.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_eur_chf_js() {

    wp_enqueue_script('technical_analysis_pp_eur_chf_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-eur-chf/pivot-points/functions-pp-eur-chf.js', 
    array(), 
    '1.0', 
    true);
 
}
// END EUR-CHF

// START EUR-USD
function stock_markets_technical_analysis_eur_usd_js() {

    wp_enqueue_script('technical_analysis_eur_usd_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-eur-usd/technical-analysis-eur-usd.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_eur_usd_js() {

    wp_enqueue_script('technical_analysis_pp_eur_usd_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-eur-usd/pivot-points/functions-pp-eur-usd.js', 
    array(), 
    '1.0', 
    true);
 
}
// END EUR-USD

// START EUR-PLN
function stock_markets_technical_analysis_eur_pln_js() {

    wp_enqueue_script('technical_analysis_eur_pln_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-eur-pln/technical-analysis-eur-pln.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_eur_pln_js() {

    wp_enqueue_script('technical_analysis_pp_eur_pln_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/forex/technical-analysis-eur-pln/pivot-points/functions-pp-eur-pln.js', 
    array(), 
    '1.0', 
    true);
 
}
// END EUR-PLN

//END Подключение Основного скрипта-js ФОРЕКС

/***********END БЛОК Подключения JS ***********/

//START Подключение Основного скрипта-js ИНДЕКСОВ

// START Dow Jones
function stock_markets_technical_analysis_dow_jones_js() {

    wp_enqueue_script('technical_analysis_dow_jones_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-dow-jones/technical-analysis-dow-jones.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_dowjones_js() {

    wp_enqueue_script('technical_analysis_pp_dow_jones_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-dow-jones/pivot-points/functions-pp-dow-jones.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Dow Jones

// START Nasdaq
function stock_markets_technical_analysis_nasdaq_js() {

    wp_enqueue_script('technical_analysis_nasdaq_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-nasdaq/technical-analysis-nasdaq.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_nasdaq_js() {

    wp_enqueue_script('technical_analysis_pp_nasdaq_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-nasdaq/pivot-points/functions-pp-nasdaq.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Nasdaq

// START SP&500
function stock_markets_technical_analysis_sp_js() {

    wp_enqueue_script('technical_analysis_sp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-sp/technical-analysis-sp.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_sp_js() {

    wp_enqueue_script('technical_analysis_pp_sp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-sp/pivot-points/functions-pp-sp.js', 
    array(), 
    '1.0', 
    true);
 
}
// END SP&500

// START DAX
function stock_markets_technical_analysis_dax_js() {

    wp_enqueue_script('technical_analysis_dax_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-dax/technical-analysis-dax.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_dax_js() {

    wp_enqueue_script('technical_analysis_pp_dax_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-dax/pivot-points/functions-pp-dax.js', 
    array(), 
    '1.0', 
    true);
 
}
// END DAX

// START FTSE
function stock_markets_technical_analysis_ftse_js() {

    wp_enqueue_script('technical_analysis_ftse_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-ftse/technical-analysis-ftse.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_pp_ftse_js() {

    wp_enqueue_script('technical_analysis_pp_ftse_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/indices/technical-analysis-ftse/pivot-points/functions-pp-ftse.js', 
    array(), 
    '1.0', 
    true);
 
}
// END FTSE

//END Подключение Основного скрипта-js ИНДЕКСОВ

//START Подключение Основного скрипта-js Сырья

// START Brent
function stock_markets_technical_analysis_brent_js() {

    wp_enqueue_script('technical_analysis_brent_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-brent/technical-analysis-brent.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_brent_pp_js() {

    wp_enqueue_script('technical_analysis_brent_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-brent/pivot-points/functions-pp-brent.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Brent

// START Gas
function stock_markets_technical_analysis_gas_js() {

    wp_enqueue_script('technical_analysis_gas_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-gas/technical-analysis-gas.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_gas_pp_js() {

    wp_enqueue_script('technical_analysis_gas_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-gas/pivot-points/functions-pp-gas.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Gas

// START Gold
function stock_markets_technical_analysis_gold_js() {

    wp_enqueue_script('technical_analysis_gold_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-gold/technical-analysis-gold.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_gold_pp_js() {

    wp_enqueue_script('technical_analysis_gold_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-gold/pivot-points/functions-pp-gold.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Gold

// START WTI
function stock_markets_technical_analysis_wti_js() {

    wp_enqueue_script('technical_analysis_wti_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-wti/technical-analysis-wti.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_wti_pp_js() {

    wp_enqueue_script('technical_analysis_wti_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-wti/pivot-points/functions-pp-wti.js', 
    array(), 
    '1.0', 
    true);
 
}
// END WTI

// START Platinum
function stock_markets_technical_analysis_platinum_js() {

    wp_enqueue_script('technical_analysis_platinum_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-platinum/technical-analysis-platinum.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_platinum_pp_js() {

    wp_enqueue_script('technical_analysis_platinum_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-platinum/pivot-points/functions-pp-platinum.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Platinum

// START Silver
function stock_markets_technical_analysis_silver_js() {

    wp_enqueue_script('technical_analysis_silver_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-silver/technical-analysis-silver.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_silver_pp_js() {

    wp_enqueue_script('technical_analysis_silver_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/commodities/technical-analysis-silver/pivot-points/functions-pp-silver.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Silver

//END Подключение Основного скрипта-js Сырья

//START Подключение Основного скрипта-js Крипта

// START Tether
function stock_markets_technical_analysis_tether_js() {

    wp_enqueue_script('technical_analysis_tether_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-tether/technical-analysis-tether.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_tether_pp_js() {

    wp_enqueue_script('technical_analysis_tether_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-tether/pivot-points/functions-pp-tether.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Tether

// START Ethereum
function stock_markets_technical_analysis_ethereum_js() {

    wp_enqueue_script('technical_analysis_ethereum_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-ethereum/technical-analysis-ethereum.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_ethereum_pp_js() {

    wp_enqueue_script('technical_analysis_ethereum_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-ethereum/pivot-points/functions-pp-ethereum.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Ethereum

// START Litecoin
function stock_markets_technical_analysis_litecoin_js() {

    wp_enqueue_script('technical_analysis_litecoin_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-litecoin/technical-analysis-litecoin.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_litecoin_pp_js() {

    wp_enqueue_script('technical_analysis_litecoin_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-litecoin/pivot-points/functions-pp-litecoin.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Litecoin

// START Tron
function stock_markets_technical_analysis_tron_js() {

    wp_enqueue_script('technical_analysis_tron_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-tron/technical-analysis-tron.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_tron_pp_js() {

    wp_enqueue_script('technical_analysis_tron_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-tron/pivot-points/functions-pp-tron.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Tron

// START Solana
function stock_markets_technical_analysis_solana_js() {

    wp_enqueue_script('technical_analysis_solana_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-solana/technical-analysis-solana.js', 
    array(), 
    '1.0', 
    true);
 
}

function stock_markets_technical_analysis_solana_pp_js() {

    wp_enqueue_script('technical_analysis_solana_pp_js', get_template_directory_uri() . '/stock-markets/js/technical-analysis/crypto/technical-analysis-solana/pivot-points/functions-pp-solana.js', 
    array(), 
    '1.0', 
    true);
 
}
// END Solana

//END Подключение Основного скрипта-js Крипта

/***********END БЛОК Подключения JS ***********/


// START Регистрация JS Форекс
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_usd_jpy_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_usd_jpy_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_usd_cad_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_usd_cad_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_usd_gbp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_usd_gbp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_usd_chf_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_usd_chf_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_aud_usd_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_aud_usd_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_eur_chf_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_eur_chf_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_eur_usd_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_eur_usd_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_eur_pln_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_eur_pln_js');
// END Регистрация JS Форекс

// START Регистрация JS ИНДЕКСОВ
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_dow_jones_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_dowjones_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_nasdaq_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_nasdaq_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_sp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_sp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_dax_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_dax_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_ftse_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_pp_ftse_js');
// END Регистрация JS ИНДЕКСОВ

// START Регистрация JS Сырья
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_brent_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_brent_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_gas_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_gas_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_gold_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_gold_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_wti_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_wti_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_silver_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_silver_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_platinum_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_platinum_pp_js');
// END Регистрация JS Сырья

// START Регистрация JS Крипты
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_tether_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_tether_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_ethereum_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_ethereum_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_litecoin_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_litecoin_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_tron_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_tron_pp_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_solana_js');
add_action('wp_enqueue_scripts', 'stock_markets_technical_analysis_solana_pp_js');
//END Регистрация JS Крипты

/*** START - БЛОК ДЛЯ Подключение функций/скриптов/стилей Тех. Профиля ****/

// START - БЛОК ДЛЯ Подключение Логики //
//Start - Forex
require get_template_directory() . '/stock-markets/inc/technical-profile/forex/technical-profile-eur-usd/technical-profile-eur-usd.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/forex/technical-profile-usd-jpy/technical-profile-usd-jpy.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/forex/technical-profile-usd-cad/technical-profile-usd-cad.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/forex/technical-profile-eur-chf/technical-profile-eur-chf.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/forex/technical-profile-gbp-usd/technical-profile-gbp-usd.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/forex/technical-profile-eur-pln/technical-profile-eur-pln.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/forex/technical-profile-aud-usd/technical-profile-aud-usd.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/forex/technical-profile-usd-chf/technical-profile-usd-chf.php';
// END - Forex

//Start - INDEX
require get_template_directory() . '/stock-markets/inc/technical-profile/indices/technical-profile-dow-jones/technical-profile-dow-jones.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/indices/technical-profile-dax/technical-profile-dax.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/indices/technical-profile-ftse/technical-profile-ftse.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/indices/technical-profile-nasdaq/technical-profile-nasdaq.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/indices/technical-profile-sp-500/technical-profile-sp-500.php';
// END - INDEX

//Start - Commodities
require get_template_directory() . '/stock-markets/inc/technical-profile/commodities/technical-profile-wti/technical-profile-wti.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/commodities/technical-profile-brent/technical-profile-brent.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/commodities/technical-profile-gas/technical-profile-gas.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/commodities/technical-profile-gold/technical-profile-gold.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/commodities/technical-profile-platinum/technical-profile-platinum.php';
require get_template_directory() . '/stock-markets/inc/technical-profile/commodities/technical-profile-silver/technical-profile-silver.php';
// END - Commodities

// END - БЛОК ДЛЯ Подключение Логики //

//START Подключение Основного скрипта-js для ФОРЕКС
//EUR-USD
function stock_markets_technical_profile_eurusd_enqueue_scripts(){
    
    if (is_page(13754)) {
        
	wp_enqueue_script(
		'profile-eurusd-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/forex/technical-profile-eur-usd/technical-profile-eur-usd.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
//EUR-USD

//USD-JPY
function stock_markets_technical_profile_usdjpy_enqueue_scripts(){
    
    if (is_page(13758)) {
        
	wp_enqueue_script(
		'profile-usdjpy-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/forex/technical-profile-usd-jpy/technical-profile-usd-jpy.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
//USD-JPY

//USD-CAD
function stock_markets_technical_profile_usdcad_enqueue_scripts(){
    
    if (is_page(13762)) {
        
	wp_enqueue_script(
		'profile-usdcad-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/forex/technical-profile-usd-cad/technical-profile-usd-cad.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
//USD-CAD

//EUR-CHF
function stock_markets_technical_profile_eurchf_enqueue_scripts(){
    
    if (is_page(20826)) {
        
	wp_enqueue_script(
		'profile-eurchf-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/forex/technical-profile-eur-chf/technical-profile-eur-chf.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
//EUR-CHF

//GBP-USD
function stock_markets_technical_profile_gbpusd_enqueue_scripts(){
    
    if (is_page(13756)) {
        
	wp_enqueue_script(
		'profile-gbpusd-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/forex/technical-profile-gbp-usd/technical-profile-gbp-usd.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
//GBP-USD

//EUR-PLN
function stock_markets_technical_profile_eurpln_enqueue_scripts(){
    
    if (is_page(14539)) {
        
	wp_enqueue_script(
		'profile-eurpln-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/forex/technical-profile-eur-pln/technical-profile-eur-pln.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
//EUR-PLN

//AUD-USD
function stock_markets_technical_profile_audusd_enqueue_scripts(){
    
    if (is_page(13760)) {
        
	wp_enqueue_script(
		'profile-audusd-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/forex/technical-profile-aud-usd/technical-profile-aud-usd.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
//AUD-USD

//USD-CHF
function stock_markets_technical_profile_usdchf_enqueue_scripts(){
    
    if (is_page(21009)) {
        
	wp_enqueue_script(
		'profile-usdchf-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/forex/technical-profile-usd-chf/technical-profile-usd-chf.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
//USD-CHF
//END Подключение Основного скрипта-js для ФОРЕКС

//START Подключение Основного скрипта-js для Индексов

// DOW JONES
function stock_markets_technical_profile_dowjones_enqueue_scripts(){
    
    /*$arr_pages_dow_jones = array(20903, 28427);*/
    
    if (is_page(20903)) {
        
	wp_enqueue_script(
		'profile-dowjones-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/indices/technical-profile-dow-jones/technical-profile-dow-jones.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END DOW JONES

// DAX
function stock_markets_technical_profile_dax_enqueue_scripts(){
    
    if (is_page(13752)) {
        
	wp_enqueue_script(
		'profile-dax-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/indices/technical-profile-dax/technical-profile-dax.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END DAX

// FTSE
function stock_markets_technical_profile_ftse_enqueue_scripts(){
    
    if (is_page(13750)) {
        
	wp_enqueue_script(
		'profile-ftse-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/indices/technical-profile-ftse/technical-profile-ftse.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END FTSE

// NASDAQ
function stock_markets_technical_profile_nasdaq_enqueue_scripts(){
    
    if (is_page(13449)) {
        
	wp_enqueue_script(
		'profile-nasdaq-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/indices/technical-profile-nasdaq/technical-profile-nasdaq.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END NASDAQ

// SP500
function stock_markets_technical_profile_sp500_enqueue_scripts(){
    
    if (is_page(13746)) {
        
	wp_enqueue_script(
		'profile-sp500-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/indices/technical-profile-sp-500/technical-profile-sp-500.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END SP500

//END Подключение Основного скрипта-js для Индексов

//START Подключение Основного скрипта-js для Сырья

// WTI
function stock_markets_technical_profile_wti_enqueue_scripts(){
    
    if (is_page(13764)) {
        
	wp_enqueue_script(
		'profile-wti-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/commodities/technical-profile-wti/technical-profile-wti.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END WTI

// BRENT
function stock_markets_technical_profile_brent_enqueue_scripts(){
    
    if (is_page(13766)) {
        
	wp_enqueue_script(
		'profile-brent-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/commodities/technical-profile-brent/technical-profile-brent.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END BRENT

// GAS
function stock_markets_technical_profile_gas_enqueue_scripts(){
    
    if (is_page(21026)) {
        
	wp_enqueue_script(
		'profile-gas-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/commodities/technical-profile-gas/technical-profile-gas.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END GAS

// GOLD
function stock_markets_technical_profile_gold_enqueue_scripts(){
    
    if (is_page(13768)) {
        
	wp_enqueue_script(
		'profile-gold-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/commodities/technical-profile-gold/technical-profile-gold.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END GOLD

// PLATINUM
function stock_markets_technical_profile_platinum_enqueue_scripts(){
    
    if (is_page(13772)) {
        
	wp_enqueue_script(
		'profile-platinum-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/commodities/technical-profile-platinum/technical-profile-platinum.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END PLATINUM

// SILVER
function stock_markets_technical_profile_silver_enqueue_scripts(){
    
    if (is_page(13770)) {
        
	wp_enqueue_script(
		'profile-silver-js', 
		get_template_directory_uri() . '/stock-markets/js/technical-profile/commodities/technical-profile-silver/technical-profile-silver.js', 
		array(), 
		'1.0', 
		true);
		
     }
}
// END SILVER

//END Подключение Основного скрипта-js для Сырья

//START Регистрация JS
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_eurusd_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_usdjpy_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_usdcad_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_eurchf_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_gbpusd_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_eurpln_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_audusd_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_usdchf_enqueue_scripts');

add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_dowjones_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_dax_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_ftse_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_nasdaq_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_sp500_enqueue_scripts');

add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_wti_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_brent_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_gas_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_gold_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_platinum_enqueue_scripts');
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_silver_enqueue_scripts');
//END Регистрация JS




//START Подключение Главных стилей 
function stock_markets_technical_profile_main_enqueue_style(){
	wp_enqueue_style(
		'profile-main-style', 
		get_template_directory_uri() . '/stock-markets/style/technical-profile/main-technical-profile.css'
	);
}
// //END Подключение Главных стилей

// /***********END БЛОК Подключения CSS ***********/

// //START Регистрация CSS
add_action('wp_enqueue_scripts', 'stock_markets_technical_profile_main_enqueue_style');
// //END Регистрация CSS

/*** END - БЛОК ДЛЯ Подключение функций/скриптов/стилей Тех. Профиля ****/