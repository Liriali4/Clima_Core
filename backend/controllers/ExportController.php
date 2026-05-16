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
            $fileName = 'weather_report_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $city) . '_' . date('Ymd_His') . '.pdf';

            $pdf = new PdfGenerator();
            $pdf->setFontSize(20);
            $pdf->setDrawColor(0.18, 0.29, 0.55);
            $pdf->setFillColor(0.95, 0.96, 0.98);
            $pdf->addRect(15, 20, 565, 30, true, false);
            $pdf->setTextColor(0.13, 0.22, 0.5);
            $pdf->setFontSize(22);
            $pdf->addText(20, 32, 'Relatório Meteorológico');
            $pdf->setFontSize(10);
            $pdf->setTextColor(0.35, 0.4, 0.52);
            $pdf->addText(20, 42, 'Gerado em: ' . $reportDate);
            $pdf->addText(20, 52, 'Utilizador: ' . $userName);
            $pdf->addText(20, 62, 'Local: ' . $currentWeather['city'] . ', ' . $currentWeather['country']);

            $pdf->setTextColor(0.1, 0.14, 0.3);
            $pdf->setFontSize(12);
            $pdf->addText(320, 32, 'Condição: ' . ucfirst($currentWeather['description']));
            $pdf->addText(320, 42, 'Temperatura: ' . number_format($currentWeather['temperature'], 1) . ' °C');
            $pdf->addText(320, 52, 'Sensação térmica: ' . number_format($currentWeather['feels_like'], 1) . ' °C');
            $pdf->addText(320, 62, 'Humidade: ' . $currentWeather['humidity'] . '%');
            $pdf->addText(320, 72, 'Pressão: ' . $currentWeather['pressure'] . ' hPa');
            $pdf->addText(320, 82, 'Vento: ' . number_format($currentWeather['wind_speed'], 1) . ' m/s');
            $pdf->addText(320, 92, 'Visibilidade: ' . ($currentWeather['visibility'] ? number_format($currentWeather['visibility'] / 1000, 1) . ' km' : 'N/A'));
            $pdf->addText(320, 102, 'Nascer do Sol: ' . date('H:i', $currentWeather['sunrise']));
            $pdf->addText(320, 112, 'Pôr do Sol: ' . date('H:i', $currentWeather['sunset']));

            $pdf->drawWeatherIcon($currentWeather['main'], 28, 90, 80);

            $pdf->setDrawColor(0.78, 0.78, 0.82);
            $pdf->addLine(15, 125, 580, 125);
            $pdf->setFontSize(14);
            $pdf->setTextColor(0.14, 0.18, 0.4);
            $pdf->addText(20, 140, 'Previsão da Semana');

            $headerY = 150;
            $rowHeight = 20;
            $columns = [20, 110, 230, 360, 460];

            $pdf->setFontSize(10);
            $pdf->setTextColor(0.1, 0.18, 0.36);
            $pdf->addText($columns[0], $headerY, 'Dia');
            $pdf->addText($columns[1], $headerY, 'Mín / Máx');
            $pdf->addText($columns[2], $headerY, 'Condição');
            $pdf->addText($columns[3], $headerY, 'Humidade');
            $pdf->addText($columns[4], $headerY, 'Vento');

            $currentY = $headerY + 16;
            foreach ($dailyForecast as $item) {
                $day = date('D, d/m', $item['dt']);
                $pdf->addText($columns[0], $currentY, $day);
                $pdf->addText($columns[1], $currentY, number_format($item['temp_min'], 1) . '° / ' . number_format($item['temp_max'], 1) . '°');
                $pdf->addText($columns[2], $currentY, ucfirst($item['description']));
                $pdf->addText($columns[3], $currentY, $item['humidity'] . '%');
                $pdf->addText($columns[4], $currentY, number_format($item['wind_speed'], 1) . ' m/s');
                $currentY += $rowHeight;
            }

            $pdf->setTextColor(0.32, 0.35, 0.42);
            $pdf->setFontSize(10);
            $pdf->addText(20, 780, 'Gerado por Weather Forecast Platform');
            $pdf->addText(20, 790, 'Dados fornecidos por OpenWeatherMap');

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
