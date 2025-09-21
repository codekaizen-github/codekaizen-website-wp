<?php
/**
 * Plugin Name: Debug Log
 */
if (!function_exists('debug_log')) {
    function debug_log()
    {
        $log_location = untrailingslashit( WP_CONTENT_DIR ) . '/test-debug.log';
        $datetime = new DateTime('NOW');
        $timestamp = $datetime->format('Y-m-d H:i:s');
        $args = func_get_args();
        $formatted = array_map(function($item) {return print_r($item, true);}, $args);
        array_unshift($formatted, $timestamp);
        $joined = implode(' ', $formatted) . "\n";
        error_log($joined, 3, $log_location);
    }
}
