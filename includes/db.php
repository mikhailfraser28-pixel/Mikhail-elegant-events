<?php

// Railway database connection
$host = getenv("mysql.railway.internal");
$port = getenv("3306");
$username = getenv("root");
$password = getenv("UyvRcjqECMaLhbzLYTyQwdKLviWIloaV");
$database = getenv("railway");

// Create database connection
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);

// Check the connection
if ($conn->connect_error) {
    die("Database connection failed.");
}

// Set character encoding
$conn->set_charset("utf8mb4");

?>