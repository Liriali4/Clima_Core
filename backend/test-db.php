<?php
// Test database connection

header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'weather_forecast';
$user = 'developer';
$pass = 'liriali4mysql_18';

try {
    // Test connection without database
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE 'weather_forecast'");
    $dbExists = $stmt->rowCount() > 0;
    
    if (!$dbExists) {
        echo json_encode([
            'success' => false,
            'error' => 'Database does not exist',
            'message' => 'Please run: mysql -u developer -p < database/schema.sql'
        ]);
        exit();
    }
    
    // Connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo json_encode([
        'success' => true,
        'message' => 'Database connection successful',
        'database' => $dbname,
        'tables' => $tables
    ], JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Connection failed',
        'message' => $e->getMessage(),
        'hint' => 'Make sure MySQL is running and credentials are correct'
    ], JSON_PRETTY_PRINT);
}
?>
