<?php

// Aiven database connection
$host = "mysql-3cf77110-projectmusic37-b4c0.g.aivencloud.com";
$port = 15863;
$username = "avnadmin";
$password = "AVNS_LeFsZ75Mfpyw42gn7Nv";
$database = "elegant_events";

// Create database connection
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed.");
}

// Set character encoding
$conn->set_charset("utf8mb4");

?>