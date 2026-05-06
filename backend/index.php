<?php
// Entry point for the Weather Forecast API

require_once 'config/database.php';
require_once 'routes/api.php';

// Basic routing
// This will be expanded in future phases

echo json_encode(['message' => 'Weather Forecast API']);
?>