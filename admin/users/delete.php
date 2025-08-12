<?php
// admin/users/delete.php - Delete user
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$id = intval($_GET['id']);
$stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
$stmt->execute([$id]);
header('Location: index.php');
exit();
