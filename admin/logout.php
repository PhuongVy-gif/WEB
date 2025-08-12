<?php
session_start();
session_unset();
session_destroy();
$loginUrl = (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : '') . '/WEB/authentication-login.php';
header('Location: ' . $loginUrl);
exit;
