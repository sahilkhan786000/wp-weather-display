<?php
/**
 * Plugin Name: WP Weather Display
 * Plugin URI: https://github.com/yourusername/wp-weather-display
 * Description: A simple WordPress plugin to display current weather using OpenWeatherMap API. Includes shortcode, settings page, and REST API.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-weather-display
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define constants
define('WP_WEATHER_DISPLAY_VERSION', '1.0.0');
define('WP_WEATHER_DISPLAY_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WP_WEATHER_DISPLAY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WP_WEATHER_DISPLAY_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Autoload classes
spl_autoload_register(function ($class_name) {
    if (strpos($class_name, 'WP_Weather_Display\\') === 0) {
        $class_name = str_replace('WP_Weather_Display\\', '', $class_name);
        $class_name = str_replace('\\', '/', $class_name);
        $file_path = WP_WEATHER_DISPLAY_PLUGIN_DIR . 'includes/class-' . strtolower($class_name) . '.php';
        if (file_exists($file_path)) {
            require_once $file_path;
        }
    }
});

// Include core files
require_once WP_WEATHER_DISPLAY_PLUGIN_DIR . 'includes/class-activator.php';

// Activation and deactivation hooks
register_activation_hook(__FILE__, ['WP_Weather_Display\\Activator', 'activate']);
register_deactivation_hook(__FILE__, ['WP_Weather_Display\\Activator', 'deactivate']);

// Initialize the plugin
function wp_weather_display_init() {
    // Load textdomain
    load_plugin_textdomain('wp-weather-display', false, dirname(WP_WEATHER_DISPLAY_PLUGIN_BASENAME) . '/languages/');

    // Initialize classes
    new WP_Weather_Display\Admin\Admin();
    new WP_Weather_Display\Public\Public_Class();
    new WP_Weather_Display\Rest_Api();
}
add_action('plugins_loaded', 'wp_weather_display_init');