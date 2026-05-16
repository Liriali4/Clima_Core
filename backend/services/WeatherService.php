<?php
// Weather service

class WeatherService {
    private $apiKey;
    private $baseUrl = 'https://api.openweathermap.org/data/2.5';
    
    public function __construct() {
        $this->apiKey = getenv('OPENWEATHER_API_KEY');
        
        if (!$this->apiKey) {
            throw new Exception('OpenWeather API key not configured');
        }
    }
    
    /**
     * Get current weather for a city
     */
    public function getCurrentWeather($city) {
        if (empty($city)) {
            throw new Exception('City name is required');
        }
        
        $url = $this->baseUrl . '/weather?' . http_build_query([
            'q' => $city,
            'appid' => $this->apiKey,
            'units' => 'metric'
        ]);
        
        $response = $this->makeRequest($url);
        
        if (!$response) {
            throw new Exception('Failed to fetch weather data');
        }
        
        return $this->formatWeatherData($response);
    }

    public function getCurrentWeatherByCoordinates($lat, $lon) {
        $url = $this->baseUrl . '/weather?' . http_build_query([
            'lat' => $lat,
            'lon' => $lon,
            'appid' => $this->apiKey,
            'units' => 'metric'
        ]);

        $response = $this->makeRequest($url);

        if (!$response) {
            throw new Exception('Failed to fetch weather data');
        }

        return $this->formatWeatherData($response);
    }
    
    /**
     * Get weather forecast for a city (5 day / 3 hour)
     */
    public function getForecast($city, $days = 5) {
        if (empty($city)) {
            throw new Exception('City name is required');
        }
        
        $url = $this->baseUrl . '/forecast?' . http_build_query([
            'q' => $city,
            'appid' => $this->apiKey,
            'units' => 'metric',
            'cnt' => min($days * 8, 40) // OpenWeather 5 day / 3 hour feed is capped at 40 points
        ]);
        
        $response = $this->makeRequest($url);
        
        if (!$response) {
            throw new Exception('Failed to fetch forecast data');
        }
        
        return $this->formatForecastData($response);
    }
    
    /**
     * Make HTTP request using cURL
     */
    private function makeRequest($url) {
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ]
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        if ($error) {
            throw new Exception('cURL Error: ' . $error);
        }
        
        if ($httpCode !== 200) {
            $errorData = json_decode($response, true);
            $message = isset($errorData['message']) ? $errorData['message'] : 'API request failed';
            throw new Exception($message, $httpCode);
        }
        
        return json_decode($response, true);
    }
    
    /**
     * Format current weather data
     */
    private function formatWeatherData($data) {
        return [
            'city' => $data['name'],
            'country' => $data['sys']['country'],
            'lat' => isset($data['coord']['lat']) ? (float) $data['coord']['lat'] : null,
            'lon' => isset($data['coord']['lon']) ? (float) $data['coord']['lon'] : null,
            'temperature' => round($data['main']['temp'], 1),
            'feels_like' => round($data['main']['feels_like'], 1),
            'temp_min' => round($data['main']['temp_min'], 1),
            'temp_max' => round($data['main']['temp_max'], 1),
            'pressure' => $data['main']['pressure'],
            'humidity' => $data['main']['humidity'],
            'description' => $data['weather'][0]['description'],
            'main' => $data['weather'][0]['main'],
            'icon' => $data['weather'][0]['icon'],
            'wind_speed' => $data['wind']['speed'],
            'wind_deg' => isset($data['wind']['deg']) ? $data['wind']['deg'] : null,
            'clouds' => $data['clouds']['all'],
            'visibility' => isset($data['visibility']) ? $data['visibility'] : null,
            'sunrise' => $data['sys']['sunrise'],
            'sunset' => $data['sys']['sunset'],
            'timezone' => $data['timezone'],
            'dt' => $data['dt']
        ];
    }
    
    /**
     * Format forecast data
     */
    private function formatForecastData($data) {
        $forecast = [];
        
        foreach ($data['list'] as $item) {
            $forecast[] = [
                'dt' => $item['dt'],
                'temperature' => round($item['main']['temp'], 1),
                'feels_like' => round($item['main']['feels_like'], 1),
                'temp_min' => round($item['main']['temp_min'], 1),
                'temp_max' => round($item['main']['temp_max'], 1),
                'pressure' => $item['main']['pressure'],
                'humidity' => $item['main']['humidity'],
                'description' => $item['weather'][0]['description'],
                'main' => $item['weather'][0]['main'],
                'icon' => $item['weather'][0]['icon'],
                'wind_speed' => $item['wind']['speed'],
                'clouds' => $item['clouds']['all'],
                'pop' => isset($item['pop']) ? $item['pop'] : 0 // Probability of precipitation
            ];
        }
        
        return [
            'city' => $data['city']['name'],
            'country' => $data['city']['country'],
            'forecast' => $forecast
        ];
    }
}
?>
