# WP Weather Display

A simple WordPress plugin that allows you to display current weather information on your website using the OpenWeatherMap API.

## Features

- **Easy Integration**: Use the `[weather_display]` shortcode to display weather anywhere on your site
- **Customizable Settings**: Configure API key, default location, and temperature units in the admin panel
- **REST API Endpoint**: Access weather data programmatically via REST API
- **Caching**: Built-in caching to minimize API calls and improve performance
- **Responsive Design**: Clean, responsive weather display that works on all devices

## Installation

1. Upload the `wp-weather-display` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Settings > Weather Display to configure your OpenWeatherMap API key
4. Use the `[weather_display]` shortcode in your posts, pages, or widgets

## Configuration

### Getting an API Key
1. Visit [OpenWeatherMap](https://openweathermap.org/api) and sign up for a free account
2. Generate an API key in your account dashboard
3. Enter the API key in the plugin settings

### Settings Options
- **API Key**: Your OpenWeatherMap API key
- **Default Location**: The default city and country code (e.g., "London,GB")
- **Units**: Choose between Celsius (metric) or Fahrenheit (imperial)

## Usage

### Shortcode
```
[weather_display]
```

### Shortcode with Parameters
```
[weather_display location="Paris,FR" units="metric" show_icon="true"]
```

### REST API
```
GET /wp-json/wp-weather-display/v1/weather?location=London,GB&units=metric
```

## Frequently Asked Questions

### Is the API key free?
Yes, OpenWeatherMap offers a free tier with 1,000 API calls per day.

### Can I display weather for multiple locations?
Yes, use the `location` parameter in the shortcode for different locations.

### How often is the weather data updated?
Weather data is cached for 1 hour to minimize API calls and improve performance.

## Screenshots

1. **Settings Page**: Configure your API key and default settings
2. **Weather Display**: Clean weather widget showing current conditions

## Changelog

### 1.0.0
- Initial release
- Basic weather display functionality
- REST API endpoint
- Admin settings page
- Shortcode support

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This plugin is licensed under the GPL v2 or later.

## Credits

- Weather data provided by [OpenWeatherMap](https://openweathermap.org/)
- Icons from OpenWeatherMap