<?php
// config/database.php - Kết nối PDO đến database 'glasses'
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
