<?php
// config/database.php - Database connection
// This file contains the database connection settings for the application.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "glasses";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
