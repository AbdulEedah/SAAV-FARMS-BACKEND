<?php
// includes/db.php

$host = 'localhost';
$db_name = 'saav_farms';
$username = 'root'; // Default for XAMPP
$password = '';     // Default for XAMPP

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    // Set error mode to exception to see errors during development
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die();
}
?>