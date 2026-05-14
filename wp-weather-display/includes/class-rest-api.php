<?php
namespace WP_Weather_Display;

/**
 * Handles REST API endpoints.
 */
class Rest_Api {

    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    /**
     * Register REST API routes.
     */
    public function register_routes() {
        register_rest_route('wp-weather-display/v1', '/weather', [
            'methods' => 'GET',
            'callback' => [$this, 'get_weather'],
            'permission_callback' => [$this, 'permissions_check'],
            'args' => [
                'location' => [
                    'required' => false,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field'
                ],
                'units' => [
                    'required' => false,
                    'type' => 'string',
                    'enum' => ['metric', 'imperial'],
                    'default' => 'metric'
                ]
            ]
        ]);
    }

    /**
     * Get weather data via REST API.
     */
    public function get_weather(\WP_REST_Request $request) {
        $location = $request->get_param('location') ?: get_option('wp_weather_display_default_location');
        $units = $request->get_param('units') ?: 'metric';

        $weather_api = new Weather_Api();
        $weather_data = $weather_api->get_weather($location, $units);

        if (is_wp_error($weather_data)) {
            return new \WP_Error('weather_error', $weather_data->get_error_message(), ['status' => 400]);
        }

        return new \WP_REST_Response($weather_data, 200);
    }

    /**
     * Check permissions for REST API access.
     */
    public function permissions_check() {
        // Allow public access for now, but in production you might want to restrict
        return true;
    }
}