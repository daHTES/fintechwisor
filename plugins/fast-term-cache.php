<?php
/*
Plugin Name: Fast Term Cache
Description: Ускоряет загрузку категорий и меток в админке WordPress с помощью кэширования термов. Не требует Redis.
Version: 1.0
Author: Fintechwisor Team
*/

/**
 * Кэшируем термы (категории и метки)
 */
add_filter('get_terms', function($terms, $taxonomies, $args, $term_query) {

    // Только в админке, при редактировании или создании поста
    if (!is_admin() || (!did_action('load-post.php') && !did_action('load-post-new.php'))) {
        return $terms;
    }

    // Кэшируем только категории и метки
    $allowed_taxonomies = ['category', 'post_tag'];
    if (empty(array_intersect((array)$taxonomies, $allowed_taxonomies))) {
        return $terms;
    }

    // Уникальный ключ по аргументам
    $cache_key = 'fast_terms_' . md5(serialize([$taxonomies, $args]));
    $cached = wp_cache_get($cache_key, 'terms_cache');

    if ($cached !== false) {
        return $cached;
    }

    // Кэшируем на 10 минут (600 секунд)
    wp_cache_set($cache_key, $terms, 'terms_cache', 600);

    return $terms;

}, 10, 4);


/**
 * Кэшируем иерархию дочерних термов (для категорий)
 */
add_filter('get_term_children', function($children, $term_id, $taxonomy, $args) {

    if (!is_admin()) {
        return $children;
    }

    $cache_key = 'fast_term_children_' . $taxonomy . '_' . $term_id;
    $cached = wp_cache_get($cache_key, 'terms_cache');

    if ($cached !== false) {
        return $cached;
    }

    wp_cache_set($cache_key, $children, 'terms_cache', 600);

    return $children;

}, 10, 4);


/**
 * Автоматическая очистка кэша при изменении категорий или меток
 */
add_action('created_term', 'clear_terms_cache', 10, 3);
add_action('edited_term',  'clear_terms_cache', 10, 3);
add_action('delete_term',  'clear_terms_cache', 10, 3);

function clear_terms_cache($term_id, $tt_id, $taxonomy) {
    global $wp_object_cache;

    if (method_exists($wp_object_cache, 'delete_group')) {
        $wp_object_cache->delete_group('terms_cache');
    } else {
        if (function_exists('wp_cache_flush_group')) {
            wp_cache_flush_group('terms_cache');
        } else {
            // Фолбэк для встроенного кэша
            wp_cache_flush();
        }
    }
}
