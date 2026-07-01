<?php
// config/database.php

$host = 'localhost';
$dbname = 'php_crud_learning';
$username = 'root'; // Change if using a different MySQL user
$password = ''; // Change if using a password for root

try {
    // We connect to the MySQL server and specify the database name
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set PDO error mode to exception so we can see database errors easily
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>
