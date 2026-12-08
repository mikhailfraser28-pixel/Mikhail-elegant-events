<?php
$host = getenv('mysql-3249bd57-mikhailfraser28-b222.d.aivencloud.com');
$port = getenv('11420');
$db   = getenv('elegant_events');
$user = getenv('avnadmin');
$pass = getenv('AVNS_Vje89l5l2pnxDuVnBNS');

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>