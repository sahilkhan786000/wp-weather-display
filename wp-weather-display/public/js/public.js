(function($) {
    'use strict';

    class WeatherDisplay {
        constructor(element) {
            this.element = element;
            this.location = element.dataset.location;
            this.units = element.dataset.units;
            this.showIcon = element.dataset.showIcon === 'true';
            this.init();
        }

        init() {
            this.loadWeather();
        }

        async loadWeather() {
            try {
                const response = await fetch(`${wpWeatherDisplay.rest_url}?location=${encodeURIComponent(this.location)}&units=${this.units}`);
                if (!response.ok) {
                    throw new Error('Failed to fetch weather data');
                }
                const data = await response.json();
                this.displayWeather(data);
            } catch (error) {
                this.element.innerHTML = '<div class="weather-error">Unable to load weather data.</div>';
                console.error('Weather display error:', error);
            }
        }

        displayWeather(data) {
            const temp = Math.round(data.main.temp);
            const description = data.weather[0].description;
            const iconCode = data.weather[0].icon;
            const city = data.name;
            const country = data.sys.country;

            let html = `<div class="weather-info">`;
            html += `<div class="weather-location">${city}, ${country}</div>`;
            if (this.showIcon) {
                html += `<img src="https://openweathermap.org/img/wn/${iconCode}@2x.png" alt="${description}" class="weather-icon">`;
            }
            html += `<div class="weather-temp">${temp}°${this.units === 'metric' ? 'C' : 'F'}</div>`;
            html += `<div class="weather-description">${description}</div>`;
            html += `</div>`;

            this.element.innerHTML = html;
        }
    }

    $(document).ready(function() {
        $('.wp-weather-display').each(function() {
            new WeatherDisplay(this);
        });
    });

})(jQuery);