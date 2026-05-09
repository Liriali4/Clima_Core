<?php
// Mock Weather Service for testing without API key

class WeatherServiceMock {
    
    /**
     * Get mock current weather data
     */
    public function getCurrentWeather($city) {
        // Simulate API delay
        usleep(500000); // 0.5 seconds
        
        return [
            'city' => ucfirst($city),
            'country' => 'AO',
            'temperature' => rand(20, 35),
            'feels_like' => rand(20, 35),
            'temp_min' => rand(18, 25),
            'temp_max' => rand(28, 38),
            'pressure' => rand(1010, 1020),
            'humidity' => rand(40, 80),
            'description' => $this->getRandomDescription(),
            'main' => 'Clear',
            'icon' => '01d',
            'wind_speed' => rand(2, 10),
            'wind_deg' => rand(0, 360),
            'clouds' => rand(0, 50),
            'visibility' => 10000,
            'sunrise' => strtotime('06:00:00'),
            'sunset' => strtotime('18:30:00'),
            'timezone' => 3600,
            'dt' => time()
        ];
    }
    
    /**
     * Get mock forecast data
     */
    public function getForecast($city, $days = 5) {
        $forecast = [];
        $baseTime = time();
        
        for ($i = 0; $i < ($days * 8); $i++) {
            $forecast[] = [
                'dt' => $baseTime + ($i * 3 * 3600),
                'temperature' => rand(20, 35),
                'feels_like' => rand(20, 35),
                'temp_min' => rand(18, 25),
                'temp_max' => rand(28, 38),
                'pressure' => rand(1010, 1020),
                'humidity' => rand(40, 80),
                'description' => $this->getRandomDescription(),
                'main' => 'Clear',
                'icon' => '01d',
                'wind_speed' => rand(2, 10),
                'clouds' => rand(0, 50),
                'pop' => rand(0, 100) / 100
            ];
        }
        
        return [
            'city' => ucfirst($city),
            'country' => 'AO',
            'forecast' => $forecast
        ];
    }
    
    private function getRandomDescription() {
        $descriptions = [
            'clear sky',
            'few clouds',
            'scattered clouds',
            'broken clouds',
            'light rain',
            'moderate rain',
            'sunny',
            'partly cloudy'
        ];
        
        return $descriptions[array_rand($descriptions)];
    }
}
?>