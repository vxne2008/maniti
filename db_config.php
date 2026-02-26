<?php
// db_config.php - Fixed for Vercel serverless environment

// Get database credentials from environment variables
$servername = getenv('DB_HOST') ?: 'localhost';
$username   = getenv('DB_USER') ?: 'root';
$password   = getenv('DB_PASS') ?: '';
$dbname     = getenv('DB_NAME') ?: 'cfsiportal_db';

// For Vercel, we need to connect to an external MySQL database
// You need to configure a MySQL database (e.g., ClearDB, PlanetScale, or any MySQL provider)

// Create connection with error handling
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // In production, log error instead of showing it
    error_log("Database connection failed: " . $conn->connect_error);
    die(json_encode(["error" => "Database connection failed"]));
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Helper function to get connection (for reuse in functions)
function getDBConnection() {
    global $conn;
    return $conn;
}
?>
