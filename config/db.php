<?php
$host = 'localhost';
$db   = 'db_dirt_bound';
$user = 'root';
$pass = ''; 

try {
    // We create the $pdo variable here
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If this fails, it will tell us exactly why
    die("DATABASE CONNECTION ERROR: " . $e->getMessage());
}
?>