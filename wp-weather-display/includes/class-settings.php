<?php
namespace WP_Weather_Display;

/**
 * Handles plugin settings.
 */
class Settings {

    /**
     * Get all settings.
     */
    public static function get_settings() {
        return [
            'api_key' => get_option('wp_weather_display_api_key', ''),
            'default_location' => get_option('wp_weather_display_default_location', 'New York,US'),
            'units' => get_option('wp_weather_display_units', 'metric')
        ];
    }

    /**
     * Update settings.
     */
    public static function update_settings($settings) {
        if (isset($settings['api_key'])) {
            update_option('wp_weather_display_api_key', sanitize_text_field($settings['api_key']));
        }
        if (isset($settings['default_location'])) {
            update_option('wp_weather_display_default_location', sanitize_text_field($settings['default_location']));
        }
        if (isset($settings['units'])) {
            update_option('wp_weather_display_units', in_array($settings['units'], ['metric', 'imperial']) ? $settings['units'] : 'metric');
        }
    }

    /**
     * Sanitize settings input.
     */
    public static function sanitize_settings($input) {
        $sanitized = [];

        if (isset($input['api_key'])) {
            $sanitized['api_key'] = sanitize_text_field($input['api_key']);
        }
        if (isset($input['default_location'])) {
            $sanitized['default_location'] = sanitize_text_field($input['default_location']);
        }
        if (isset($input['units'])) {
            $sanitized['units'] = in_array($input['units'], ['metric', 'imperial']) ? $input['units'] : 'metric';
        }

        return $sanitized;
    }
}