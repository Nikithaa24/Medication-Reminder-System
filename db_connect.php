<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$username = "root";
$password = "";
$database = "medication_reminder";
$port = 3308;

// Create connection
$conn = new mysqli($host, $username, $password, $database, $port);

// Log connection status
file_put_contents('log.txt', "DB Connection status: " . 
    ($conn->connect_error ? "❌ Failed: " . $conn->connect_error : "✅ Success") . 
    " at " . date("Y-m-d H:i:s") . "\n", FILE_APPEND);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
 
 