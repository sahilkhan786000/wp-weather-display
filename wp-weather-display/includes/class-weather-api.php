<?php
namespace WP_Weather_Display;

/**
 * Handles API calls to OpenWeatherMap.
 */
class Weather_Api {

    private $api_key;
    private $base_url = 'https://api.openweathermap.org/data/2.5/weather';

    public function __construct() {
        $this->api_key = get_option('wp_weather_display_api_key');
    }

    /**
     * Get weather data for a location.
     */
    public function get_weather($location, $units = 'metric') {
        if (empty($this->api_key)) {
            return new \WP_Error('no_api_key', __('API key not configured.', 'wp-weather-display'));
        }

        // Check cache first
        $cached_data = $this->get_cached_weather($location);
        if ($cached_data) {
            return $cached_data;
        }

        // Make API call
        $url = add_query_arg([
            'q' => $location,
            'appid' => $this->api_key,
            'units' => $units
        ], $this->base_url);

        $response = wp_remote_get($url);

        if (is_wp_error($response)) {
            return $response;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (isset($data['cod']) && $data['cod'] != 200) {
            return new \WP_Error('api_error', $data['message'] ?? __('Unknown API error.', 'wp-weather-display'));
        }

        // Cache the data
        $this->cache_weather($location, $data);

        return $data;
    }

    /**
     * Get cached weather data.
     */
    private function get_cached_weather($location) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'weather_cache';
        $now = current_time('mysql');

        $result = $wpdb->get_row($wpdb->prepare(
            "SELECT weather_data FROM $table_name WHERE location = %s AND expires_at > %s",
            $location, $now
        ));

        if ($result) {
            return json_decode($result->weather_data, true);
        }

        return false;
    }

    /**
     * Cache weather data.
     */
    private function cache_weather($location, $data) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'weather_cache';
        $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $wpdb->replace(
            $table_name,
            [
                'location' => $location,
                'weather_data' => wp_json_encode($data),
                'expires_at' => $expires_at
            ],
            ['%s', '%s', '%s']
        );
    }
}