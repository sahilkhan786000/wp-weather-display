<?php
/**
 * Fired when the plugin is uninstalled.
 */

// Prevent direct access
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete options
delete_option('wp_weather_display_api_key');
delete_option('wp_weather_display_default_location');
delete_option('wp_weather_display_units');

// Drop custom table
global $wpdb;
$table_name = $wpdb->prefix . 'weather_cache';
$wpdb->query("DROP TABLE IF EXISTS $table_name");

// Clean up transients
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_wp_weather_%'");
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_wp_weather_%'");