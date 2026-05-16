<?php
require_once 'utils/PdfGenerator.php';

class ExportController {
    private $pdo;
    private $weatherService;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->weatherService = new WeatherService();
    }

    public function exportWeatherReportPDF() {
        try {
            $userId = AuthMiddleware::getUserId();

            if (!$userId) {
                Response::error('User not authenticated', 401);
                return;
            }

            $city = isset($_GET['city']) ? trim($_GET['city']) : 'Luanda';
            $city = $city === '' ? 'Luanda' : $city;

            $currentWeather = $this->weatherService->getCurrentWeather($city);
            $forecastData = $this->weatherService->getForecast($city, 7);
            $dailyForecast = $this->buildDailyForecast($forecastData['forecast']);

            $userModel = new User($this->pdo);
            $user = $userModel->findById($userId);
            $userName = $user ? $user['username'] : 'User';

            $reportDate = date('d/m/Y H:i');
            $safeCity = preg_replace('/[^A-Za-z0-9_-]/', '_', $city);
            $fileName = 'weather_report_' . $safeCity . '_' . date('Ymd_His') . '.pdf';

            $pdf = new PdfGenerator();

            // Page background
            $pdf->setFillColor(0.98, 0.98, 0.97);
            $pdf->addRect(0, 0, 595, 842, true, false);

            // Header
            $pdf->setFillColor(0.12, 0.20, 0.38);
            $pdf->addRect(0, 0, 595, 96, true, false);
            $pdf->setTextColor(1, 1, 1);
            $pdf->setFontSize(22);
            $pdf->addText(32, 38, 'Weather Intelligence Report');
            $pdf->setFontSize(10);
            $pdf->addText(34, 58, 'Generated: ' . $reportDate);
            $pdf->addText(34, 72, 'User: ' . $userName);
            $pdf->addText(410, 58, 'City');
            $pdf->setFontSize(16);
            $pdf->addText(410, 78, $currentWeather['city'] . ', ' . $currentWeather['country']);

            // Current summary card
            $pdf->setFillColor(1, 1, 1);
            $pdf->setDrawColor(0.86, 0.86, 0.84);
            $pdf->addRect(28, 118, 539, 138, true, true);

            $pdf->setTextColor(0.10, 0.14, 0.25);
            $pdf->setFontSize(12);
            $pdf->addText(48, 142, 'Current weather');
            $pdf->setFontSize(34);
            $pdf->addText(48, 184, number_format($currentWeather['temperature'], 1) . ' C');
            $pdf->setFontSize(11);
            $pdf->setTextColor(0.36, 0.39, 0.46);
            $pdf->addText(50, 206, ucfirst($currentWeather['description']));
            $pdf->addText(50, 224, 'Feels like ' . number_format($currentWeather['feels_like'], 1) . ' C');

            $pdf->drawWeatherIcon($currentWeather['main'], 430, 136, 92);

            // Metrics cards
            $metrics = [
                ['Humidity', $currentWeather['humidity'] . '%'],
                ['Pressure', $currentWeather['pressure'] . ' hPa'],
                ['Wind', number_format($currentWeather['wind_speed'], 1) . ' m/s'],
                ['Visibility', $currentWeather['visibility'] ? number_format($currentWeather['visibility'] / 1000, 1) . ' km' : 'N/A']
            ];

            $metricY = 282;
            $metricW = 124;
            foreach ($metrics as $index => $metric) {
                $x = 28 + ($index * 138);
                $pdf->setFillColor(1, 1, 1);
                $pdf->setDrawColor(0.86, 0.86, 0.84);
                $pdf->addRect($x, $metricY, $metricW, 74, true, true);
                $pdf->setTextColor(0.42, 0.45, 0.52);
                $pdf->setFontSize(9);
                $pdf->addText($x + 14, $metricY + 24, strtoupper($metric[0]));
                $pdf->setTextColor(0.10, 0.14, 0.25);
                $pdf->setFontSize(15);
                $pdf->addText($x + 14, $metricY + 50, $metric[1]);
            }

            // Sun timeline
            $pdf->setFillColor(0.94, 0.96, 0.99);
            $pdf->setDrawColor(0.78, 0.84, 0.94);
            $pdf->addRect(28, 376, 539, 54, true, true);
            $pdf->setTextColor(0.10, 0.14, 0.25);
            $pdf->setFontSize(11);
            $pdf->addText(48, 400, 'Sunrise: ' . date('H:i', $currentWeather['sunrise']));
            $pdf->addText(260, 400, 'Sunset: ' . date('H:i', $currentWeather['sunset']));
            $pdf->setTextColor(0.42, 0.45, 0.52);
            $pdf->setFontSize(9);
            $pdf->addText(48, 416, 'Times are based on the weather provider location data.');

            // Forecast table
            $pdf->setTextColor(0.10, 0.14, 0.25);
            $pdf->setFontSize(15);
            $pdf->addText(28, 468, 'Weekly forecast');

            $tableX = 28;
            $tableY = 486;
            $tableW = 539;
            $rowH = 34;
            $columns = [42, 142, 250, 390, 482];

            $pdf->setFillColor(0.12, 0.20, 0.38);
            $pdf->addRect($tableX, $tableY, $tableW, 30, true, false);
            $pdf->setTextColor(1, 1, 1);
            $pdf->setFontSize(9);
            $pdf->addText($columns[0], $tableY + 19, 'Day');
            $pdf->addText($columns[1], $tableY + 19, 'Min / Max');
            $pdf->addText($columns[2], $tableY + 19, 'Condition');
            $pdf->addText($columns[3], $tableY + 19, 'Rain');
            $pdf->addText($columns[4], $tableY + 19, 'Wind');

            $currentY = $tableY + 30;
            foreach ($dailyForecast as $index => $item) {
                $pdf->setFillColor($index % 2 === 0 ? 1 : 0.96, $index % 2 === 0 ? 1 : 0.97, $index % 2 === 0 ? 1 : 0.98);
                $pdf->setDrawColor(0.88, 0.88, 0.86);
                $pdf->addRect($tableX, $currentY, $tableW, $rowH, true, true);

                $pdf->setTextColor(0.12, 0.15, 0.24);
                $pdf->setFontSize(9);
                $pdf->addText($columns[0], $currentY + 21, date('D, d/m', $item['dt']));
                $pdf->addText($columns[1], $currentY + 21, number_format($item['temp_min'], 1) . ' / ' . number_format($item['temp_max'], 1) . ' C');
                $pdf->addText($columns[2], $currentY + 21, ucfirst(substr($item['description'], 0, 24)));
                $pdf->addText($columns[3], $currentY + 21, number_format(($item['pop'] ?? 0) * 100, 0) . '%');
                $pdf->addText($columns[4], $currentY + 21, number_format($item['wind_speed'], 1) . ' m/s');
                $currentY += $rowH;
            }

            // Footer
            $pdf->setDrawColor(0.82, 0.82, 0.80);
            $pdf->addLine(28, 770, 567, 770);
            $pdf->setTextColor(0.42, 0.45, 0.52);
            $pdf->setFontSize(9);
            $pdf->addText(28, 790, 'Generated by Weather Forecast Platform');
            $pdf->addText(360, 790, 'Data source: OpenWeatherMap');

            $pdf->output($fileName);

        } catch (Exception $e) {
            Response::error($e->getMessage(), 500);
        }
    }

    private function buildDailyForecast($items) {
        $days = [];

        foreach ($items as $item) {
            $key = date('Y-m-d', $item['dt']);
            if (!isset($days[$key])) {
                $days[$key] = $item;
            } else {
                $days[$key]['temp_min'] = min($days[$key]['temp_min'], $item['temp_min']);
                $days[$key]['temp_max'] = max($days[$key]['temp_max'], $item['temp_max']);
                $days[$key]['humidity'] = max($days[$key]['humidity'], $item['humidity']);
                $days[$key]['wind_speed'] = max($days[$key]['wind_speed'], $item['wind_speed']);
                $days[$key]['pop'] = max($days[$key]['pop'], $item['pop']);
            }
        }

        return array_slice(array_values($days), 0, 7);
    }
}
?>
