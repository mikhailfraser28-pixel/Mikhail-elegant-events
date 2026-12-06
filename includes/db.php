<?php

// Database connection settings
$host = "localhost";
$username = "root";
$password = "";
$database = "elegant_events";

// Create database connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character encoding
$conn->set_charset("utf8mb4");

?>