<?php
// Database Configuration with Cloud/Local Hybrid Support
// Fallback to local XAMPP settings if environment variables are not set

$servername = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "";
$database = getenv('DB_NAME') ?: "afyasmart_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set Charset for international character support (e.g., KSh symbol, names)
$conn->set_charset("utf8mb4");
?>

