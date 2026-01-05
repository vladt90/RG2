<?php
// Начало сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Конфигурация базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'd99363w9_shop');
define('DB_PASS', 'Myshop2026');
define('DB_NAME', 'd99363w9_shop');

// Подключение к базе данных
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Ошибка подключения: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}
?>

