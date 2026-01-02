<?php
require_once 'config.php';

/**
 * WeatherService Class
 * Purpose: Handle all weather API operations
 * OOP Principle: Encapsulation - all weather logic in one place
 */
class WeatherService
{
    private string $apiKey;
    private string $baseUrl;

    /**
     * Constructor - runs when you create a new WeatherService object
     */
    public function __construct(string $apiKey, string $baseUrl)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = $baseUrl;
    }

    /**
     * Fetch current weather for a city
     * @param string $city - City name
     * @param string $units - metric or imperial
     * @return array|null - Weather data or null if error
     */
    public function getCurrentWeather(string $city, string $units = 'metric'): ?array
    {
        $url = $this->buildUrl('weather', [
            'q' => $city,
            'units' => $units,
            'appid' => $this->apiKey
        ]);

        $response = $this->makeRequest($url);
        
        if ($response && isset($response['main'])) {
            return $this->formatWeatherData($response, $units);
        }

        return null;
    }

    /**
     * Fetch 5-day weather forecast
     */
    public function getForecast(string $city, string $units = 'metric'): ?array
    {
        $url = $this->buildUrl('forecast', [
            'q' => $city,
            'units' => $units,
            'appid' => $this->apiKey
        ]);

        $response = $this->makeRequest($url);
        
        if ($response && isset($response['list'])) {
            return $this->formatForecastData($response, $units);
        }

        return null;
    }

    /**
     * Build API URL (DRY - used by multiple methods)
     */
    private function buildUrl(string $endpoint, array $params): string
    {
        return $this->baseUrl . $endpoint . '?' . http_build_query($params);
    }

    /**
     * Make HTTP request to API (DRY - reusable for all API calls)
     */
    private function makeRequest(string $url): ?array
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'ignore_errors' => true
            ]
        ]);

        $response = @file_get_contents($url, false, $context);
        
        if ($response === false) {
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Format weather data for display
     */
    private function formatWeatherData(array $data, string $units): array
    {
        return [
            'city' => $data['name'],
            'country' => $data['sys']['country'],
            'temperature' => round($data['main']['temp'], 1),
            'feels_like' => round($data['main']['feels_like'], 1),
            'temp_min' => round($data['main']['temp_min'], 1),
            'temp_max' => round($data['main']['temp_max'], 1),
            'humidity' => $data['main']['humidity'],
            'pressure' => $data['main']['pressure'],
            'description' => ucfirst($data['weather'][0]['description']),
            'icon' => $data['weather'][0]['icon'],
            'wind_speed' => $data['wind']['speed'],
            'units' => $units,
            'timestamp' => time()
        ];
    }

    /**
     * Format forecast data
     */
    private function formatForecastData(array $data, string $units): array
    {
        $forecast = [];
        $dailyData = [];

        // Group by day
        foreach ($data['list'] as $item) {
            $date = date('Y-m-d', $item['dt']);
            
            if (!isset($dailyData[$date])) {
                $dailyData[$date] = [];
            }
            
            $dailyData[$date][] = $item;
        }

        // Get one forecast per day (around noon)
        $count = 0;
        foreach ($dailyData as $date => $items) {
            if ($count >= 5) break;
            
            // Find item closest to noon
            $noonItem = $items[0];
            foreach ($items as $item) {
                $hour = date('H', $item['dt']);
                if ($hour >= 12 && $hour < 15) {
                    $noonItem = $item;
                    break;
                }
            }

            $forecast[] = [
                'date' => date('D, M j', strtotime($date)),
                'temp' => round($noonItem['main']['temp'], 1),
                'description' => ucfirst($noonItem['weather'][0]['description']),
                'icon' => $noonItem['weather'][0]['icon']
            ];
            
            $count++;
        }

        return $forecast;
    }

    /**
     * Convert temperature between Celsius and Fahrenheit using BCMath (PHP 8.4)
     * This shows precise calculation for your boss!
     */
    public function convertTemperature(float $temp, string $from = 'C', string $to = 'F'): string
    {
        if ($from === 'C' && $to === 'F') {
            // Formula: (C × 9/5) + 32
            $result = bcadd(bcmul((string)$temp, '1.8', 2), '32', 2);
        } elseif ($from === 'F' && $to === 'C') {
            // Formula: (F - 32) × 5/9
            $result = bcmul(bcsub((string)$temp, '32', 2), '0.5555555556', 2);
        } else {
            $result = (string)$temp;
        }

        return $result;
    }
}
