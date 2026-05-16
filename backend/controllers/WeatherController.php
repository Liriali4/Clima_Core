<?php
// Weather controller

class WeatherController {
    private $weatherService;
    
    public function __construct() {
        $this->weatherService = new WeatherService();
    }
    
    /**
     * Get current weather for a city
     * GET /weather/current?city=Luanda
     */
    public function current() {
        try {
            $city = isset($_GET['city']) ? trim($_GET['city']) : null;
            $lat = isset($_GET['lat']) ? trim($_GET['lat']) : null;
            $lon = isset($_GET['lon']) ? trim($_GET['lon']) : null;
            
            if ($lat !== null && $lon !== null && is_numeric($lat) && is_numeric($lon)) {
                $weather = $this->weatherService->getCurrentWeatherByCoordinates((float) $lat, (float) $lon);
            } else {
                $weather = $this->weatherService->getCurrentWeather($city ?: 'Luanda');
            }

            Response::success($weather, 'Weather data retrieved successfully');
            
        } catch (Exception $e) {
            $statusCode = $e->getCode() ?: 500;
            Response::error($e->getMessage(), $statusCode);
        }
    }
    
    /**
     * Get weather forecast for a city
     * GET /weather/forecast?city=Luanda&days=5
     */
    public function forecast() {
        try {
            $city = isset($_GET['city']) ? trim($_GET['city']) : 'Luanda';
            $days = isset($_GET['days']) ? intval($_GET['days']) : 5;
            
            $city = $city ?: 'Luanda';
            
            if ($days < 1 || $days > 7) {
                Response::error('Days must be between 1 and 7', 400);
                return;
            }
            
            $forecast = $this->weatherService->getForecast($city, $days);
            Response::success($forecast, 'Forecast data retrieved successfully');
            
        } catch (Exception $e) {
            $statusCode = $e->getCode() ?: 500;
            Response::error($e->getMessage(), $statusCode);
        }
    }
    
    /**
     * Search cities (placeholder for future implementation)
     * GET /weather/search?q=Luan
     */
    public function search() {
        try {
            $query = isset($_GET['q']) ? trim($_GET['q']) : null;
            
            if (!$query) {
                Response::error('Search query is required', 400);
                return;
            }
            
            // For now, return the query as a suggestion
            // In production, you might want to use OpenWeather's geocoding API
            Response::success([
                'suggestions' => [$query]
            ]);
            
        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }
}
?>
