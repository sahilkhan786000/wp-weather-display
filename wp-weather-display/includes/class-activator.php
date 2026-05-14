<?php
namespace WP_Weather_Display;

/**
 * Fired during plugin activation and deactivation.
 */
class Activator {

    /**
     * Activate the plugin.
     */
    public static function activate() {
        // Create custom table for caching weather data
        self::create_weather_cache_table();

        // Set default options
        add_option('wp_weather_display_api_key', '');
        add_option('wp_weather_display_default_location', 'New York,US');
        add_option('wp_weather_display_units', 'metric');
    }

    /**
     * Deactivate the plugin.
     */
    public static function deactivate() {
        // Clean up transients
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_wp_weather_%'");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_wp_weather_%'");
    }

    /**
     * Create custom table for weather cache.
     */
    private static function create_weather_cache_table() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'weather_cache';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            location varchar(255) NOT NULL,
            weather_data longtext NOT NULL,
            cached_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            expires_at datetime NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY location (location)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}