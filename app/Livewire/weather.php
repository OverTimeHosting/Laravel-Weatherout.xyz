<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class weather extends Component
{
    public $weatherData = null;
    public $location = null;
    public $currentTime;
    public $currentDate;
    public $isLoading = true;
    public $error = null;
    public $backgroundClass = 'default';

    protected $weatherIcons = [
        '01d' => '☀️', '01n' => '🌙',
        '02d' => '⛅', '02n' => '☁️',
        '03d' => '☁️', '03n' => '☁️',
        '04d' => '☁️', '04n' => '☁️',
        '09d' => '🌧️', '09n' => '🌧️',
        '10d' => '🌦️', '10n' => '🌧️',
        '11d' => '⛈️', '11n' => '⛈️',
        '13d' => '❄️', '13n' => '❄️',
        '50d' => '🌫️', '50n' => '🌫️'
    ];

    public function mount()
    {
        $this->updateDateTime();
        $this->fetchWeatherData();
    }

    public function updateDateTime()
    {
        $this->currentTime = now()->format('H:i');
        $this->currentDate = now()->format('l, F j, Y');
    }

    public function fetchWeatherData($lat = null, $lon = null)
    {
        try {
            $this->isLoading = true;
            $this->error = null;

            // Default to London if no coordinates provided
            $latitude = $lat ?? 51.5074;
            $longitude = $lon ?? -0.1278;

            // Get API key from .env file via config
            $apiKey = config('services.openweather.key');

            if (!$apiKey) {
                throw new \Exception('OpenWeatherMap API key not found. Please add OPENWEATHER_API_KEY to your .env file');
            }

            // Debug: Log the API key (first few characters only for security)
            \Log::info('API Key found: ' . substr($apiKey, 0, 8) . '...');

            // Cache weather data for 10 minutes
            $cacheKey = "weather_data_{$latitude}_{$longitude}";

            $this->weatherData = Cache::remember($cacheKey, 600, function () use ($latitude, $longitude, $apiKey) {
                $url = 'https://api.openweathermap.org/data/2.5/weather';
                $params = [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'appid' => $apiKey,
                    'units' => 'metric'
                ];

                // Debug: Log the request URL and params
                \Log::info('Making request to: ' . $url);
                \Log::info('With params: ', $params);

                $response = Http::get($url, $params);

                // Debug: Log response details
                \Log::info('Response status: ' . $response->status());
                \Log::info('Response body: ' . $response->body());

                if ($response->failed()) {
                    $errorBody = $response->json();
                    $errorMessage = 'API Error: ' . ($errorBody['message'] ?? 'Unknown error');
                    \Log::error('API request failed: ' . $errorMessage);
                    throw new \Exception($errorMessage . ' (Status: ' . $response->status() . ')');
                }

                return $response->json();
            });

            $this->location = $this->weatherData['name'] . ', ' . $this->weatherData['sys']['country'];
            $this->setBackgroundClass();

        } catch (\Exception $e) {
            \Log::error('Weather fetch error: ' . $e->getMessage());
            $this->error = $e->getMessage();
        } finally {
            $this->isLoading = false;
        }
    }

    public function refreshWeather()
    {
        $this->fetchWeatherData();
    }

    private function setBackgroundClass()
    {
        if (!$this->weatherData) return;

        $weatherMain = strtolower($this->weatherData['weather'][0]['main']);
        $icon = $this->weatherData['weather'][0]['icon'];
        $isNight = str_contains($icon, 'n');

        $this->backgroundClass = match($weatherMain) {
            'clear' => $isNight ? 'clear-night' : 'sunny',
            'clouds' => 'cloudy',
            'rain', 'drizzle' => 'rainy',
            'thunderstorm' => 'stormy',
            'snow' => 'snowy',
            'mist', 'fog', 'haze' => 'foggy',
            default => 'cloudy'
        };
    }

    public function getWeatherIcon()
    {
        if (!$this->weatherData) return '🌤️';

        $iconCode = $this->weatherData['weather'][0]['icon'];
        return $this->weatherIcons[$iconCode] ?? '🌤️';
    }

    public function render()
    {
        return view('livewire.weather');
    }
}
