<?php
namespace WP_Weather_Display\Admin;

/**
 * Handles admin functionality.
 */
class Admin {

    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_scripts']);
    }

    /**
     * Add admin menu.
     */
    public function add_admin_menu() {
        add_options_page(
            __('WP Weather Display Settings', 'wp-weather-display'),
            __('Weather Display', 'wp-weather-display'),
            'manage_options',
            'wp-weather-display',
            [$this, 'settings_page']
        );
    }

    /**
     * Register settings.
     */
    public function register_settings() {
        register_setting(
            'wp_weather_display_settings',
            'wp_weather_display_api_key',
            ['sanitize_callback' => 'sanitize_text_field']
        );
        register_setting(
            'wp_weather_display_settings',
            'wp_weather_display_default_location',
            ['sanitize_callback' => 'sanitize_text_field']
        );
        register_setting(
            'wp_weather_display_settings',
            'wp_weather_display_units',
            ['type' => 'string', 'default' => 'metric']
        );
    }

    /**
     * Settings page content.
     */
    public function settings_page() {
        if (isset($_GET['settings-updated'])) {
            add_settings_error('wp_weather_display_messages', 'wp_weather_display_message', __('Settings Saved', 'wp-weather-display'), 'updated');
        }
        settings_errors('wp_weather_display_messages');
        ?>
        <div class="wrap">
            <h1><?php _e('WP Weather Display Settings', 'wp-weather-display'); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('wp_weather_display_settings');
                do_settings_sections('wp-weather-display');
                ?>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('OpenWeatherMap API Key', 'wp-weather-display'); ?></th>
                        <td>
                            <input type="text" name="wp_weather_display_api_key" value="<?php echo esc_attr(get_option('wp_weather_display_api_key')); ?>" class="regular-text" />
                            <p class="description"><?php _e('Get your free API key from <a href="https://openweathermap.org/api" target="_blank">OpenWeatherMap</a>.', 'wp-weather-display'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Default Location', 'wp-weather-display'); ?></th>
                        <td>
                            <input type="text" name="wp_weather_display_default_location" value="<?php echo esc_attr(get_option('wp_weather_display_default_location')); ?>" class="regular-text" />
                            <p class="description"><?php _e('Format: City,Country Code (e.g., London,GB)', 'wp-weather-display'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Units', 'wp-weather-display'); ?></th>
                        <td>
                            <select name="wp_weather_display_units">
                                <option value="metric" <?php selected(get_option('wp_weather_display_units'), 'metric'); ?>><?php _e('Celsius', 'wp-weather-display'); ?></option>
                                <option value="imperial" <?php selected(get_option('wp_weather_display_units'), 'imperial'); ?>><?php _e('Fahrenheit', 'wp-weather-display'); ?></option>
                            </select>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Enqueue admin scripts and styles.
     */
    public function enqueue_scripts($hook) {
        if ($hook !== 'settings_page_wp-weather-display') {
            return;
        }
        wp_enqueue_script('wp-weather-display-admin', WP_WEATHER_DISPLAY_PLUGIN_URL . 'admin/js/admin.js', ['jquery'], WP_WEATHER_DISPLAY_VERSION, true);
        wp_enqueue_style('wp-weather-display-admin', WP_WEATHER_DISPLAY_PLUGIN_URL . 'admin/css/admin.css', [], WP_WEATHER_DISPLAY_VERSION);
    }
}