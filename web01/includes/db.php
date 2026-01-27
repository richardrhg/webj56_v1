<?php
$host = 'localhost';
$db   = 'funtech_db';
$user = 'root'; // XAMPP default
$pass = '';     // XAMPP default
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Only attempt connection if we need it. 
    // In a real contest, you'd create the DB first. 
    // This try-catch ensures the page doesn't crash if DB is missing during UI dev.
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Fail gracefully for layout demo
    // throw new \PDOException($e->getMessage(), (int)$e->getCode());
    $pdo = null; 
}
?>
