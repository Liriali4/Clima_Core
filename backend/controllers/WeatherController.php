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
            
            if (!$city) {
                Response::error('City parameter is required', 400);
                return;
            }
            
            $weather = $this->weatherService->getCurrentWeather($city);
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
            $city = isset($_GET['city']) ? trim($_GET['city']) : null;
            $days = isset($_GET['days']) ? intval($_GET['days']) : 5;
            
            if (!$city) {
                Response::error('City parameter is required', 400);
                return;
            }
            
            if ($days < 1 || $days > 5) {
                Response::error('Days must be between 1 and 5', 400);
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