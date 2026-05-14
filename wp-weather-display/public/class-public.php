<?php
namespace WP_Weather_Display\Public;

/**
 * Handles public-facing functionality.
 */
class Public_Class {

    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_shortcode('weather_display', [$this, 'weather_shortcode']);
    }

    /**
     * Enqueue public scripts and styles.
     */
    public function enqueue_scripts() {
        wp_enqueue_script('wp-weather-display-public', WP_WEATHER_DISPLAY_PLUGIN_URL . 'public/js/public.js', ['jquery'], WP_WEATHER_DISPLAY_VERSION, true);
        wp_enqueue_style('wp-weather-display-public', WP_WEATHER_DISPLAY_PLUGIN_URL . 'public/css/public.css', [], WP_WEATHER_DISPLAY_VERSION);
        wp_localize_script('wp-weather-display-public', 'wpWeatherDisplay', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'rest_url' => rest_url('wp-weather-display/v1/weather')
        ]);
    }

    /**
     * Weather display shortcode.
     */
    public function weather_shortcode($atts) {
        $atts = shortcode_atts([
            'location' => get_option('wp_weather_display_default_location'),
            'units' => get_option('wp_weather_display_units'),
            'show_icon' => 'true'
        ], $atts, 'weather_display');

        $location = sanitize_text_field($atts['location']);
        $units = in_array($atts['units'], ['metric', 'imperial']) ? $atts['units'] : 'metric';
        $show_icon = filter_var($atts['show_icon'], FILTER_VALIDATE_BOOLEAN);

        ob_start();
        ?>
        <div class="wp-weather-display" data-location="<?php echo esc_attr($location); ?>" data-units="<?php echo esc_attr($units); ?>" data-show-icon="<?php echo $show_icon ? 'true' : 'false'; ?>">
            <div class="weather-loading"><?php _e('Loading weather...', 'wp-weather-display'); ?></div>
        </div>
        <?php
        return ob_get_clean();
    }
}