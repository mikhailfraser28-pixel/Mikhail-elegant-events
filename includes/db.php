<?php

// Aiven database connection
$host = "mysql-3249bd57-mikhailfraser28-b222.d.aivencloud.com";
$port = 11420;
$username = "avnadmin";
$password = "AVNS_Vje89l5l2pnxDuVnBNS";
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