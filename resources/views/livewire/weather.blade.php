<div class="weather-app {{ $backgroundClass }}" wire:poll.5s="updateDateTime">
    <style>
        .weather-app {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            overflow: hidden;
            transition: background 0.8s ease;
            position: relative;
        }

        /* Weather background classes */
        .sunny {
            background-image: url('/images/backgrounds/sunny.jpg');
            /* You can replace with: background-image: url('/images/backgrounds/sunny.jpg'); */
        }
        .cloudy {
            background-image: url('/images/backgrounds/cloudy.jpg');
            /* You can replace with: background-image: url('/images/backgrounds/cloudy.jpg'); */
        }
        .rainy {
            background-image: url('/images/backgrounds/rainy.jpg');
            /* You can replace with: background-image: url('/images/backgrounds/rainy.jpg'); */
        }
        .stormy {
            background-image: url('/images/backgrounds/stormy.jpg');
            /* You can replace with: background-image: url('/images/backgrounds/stormy.jpg'); */
        }
        .snowy {
            background-image: url('/images/backgrounds/snowy.jpg');
            /* You can replace with: background-image: url('/images/backgrounds/snowy.jpg'); */
        }
        .clear-night {
            background-image: url('/images/backgrounds/night.jpg');
            /* You can replace with: background-image: url('/images/backgrounds/night.jpg'); */
        }
        .foggy {
            background-image: url('/images/backgrounds/foggy.jpg');
            /* You can replace with: background-image: url('/images/backgrounds/foggy.jpg'); */
        }
        .default {
            background: linear-gradient(135deg, #74b9ff, #0984e3);
        }

        .weather-container {
            text-align: center;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 90%;
            position: relative;
        }

        .refresh-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s ease;
        }

        .refresh-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .location {
            font-size: 1.5rem;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .date-time {
            font-size: 4rem;
            font-weight: bold;
            margin: 20px 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .date {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.8;
        }

        .weather-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }

        .weather-icon {
            font-size: 4rem;
        }

        .temperature {
            font-size: 3rem;
            font-weight: bold;
        }

        .weather-description {
            font-size: 1.3rem;
            margin-bottom: 20px;
            text-transform: capitalize;
        }

        .weather-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        .detail-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .detail-label {
            opacity: 0.7;
            font-size: 0.8rem;
        }

        .detail-value {
            font-weight: bold;
            font-size: 1rem;
        }

        .loading, .error {
            font-size: 1.2rem;
            padding: 20px;
        }

        .error {
            color: #ff6b6b;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    <div class="weather-container">

        @if($isLoading && !$weatherData)
            <div class="loading">
                <div class="loading-spinner"></div>
                Loading weather data...
            </div>
        @elseif($error)
            <div class="error">
                {{ $error }}
                <br>
                <button wire:click="refreshWeather" style="margin-top: 10px; padding: 5px 15px; background: rgba(255,255,255,0.2); border: none; border-radius: 5px; color: white; cursor: pointer;">
                    Try Again
                </button>
            </div>
        @elseif($weatherData)
            <div class="location">{{ $location }}</div>
            <div class="date-time">{{ $currentTime }}</div>
            <div class="date">{{ $currentDate }}</div>

            <div class="weather-info">
                <div class="weather-icon">{{ $this->getWeatherIcon() }}</div>
                <div class="temperature">{{ round($weatherData['main']['temp']) }}°C</div>
            </div>

            <div class="weather-description">{{ $weatherData['weather'][0]['description'] }}</div>

            <div class="weather-details">
                <div class="detail-item">
                    <div class="detail-label">Feels like</div>
                    <div class="detail-value">{{ round($weatherData['main']['feels_like']) }}°C</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Humidity</div>
                    <div class="detail-value">{{ $weatherData['main']['humidity'] }}%</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Wind Speed</div>
                    <div class="detail-value">{{ $weatherData['wind']['speed'] ?? 0 }} m/s</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Pressure</div>
                    <div class="detail-value">{{ $weatherData['main']['pressure'] }} hPa</div>
                </div>
            </div>
        @endif
    </div>
</div>
