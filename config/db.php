<?php
$host = 'localhost';
$dbname = 'flowwow_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Логируем ошибку, но не показываем детали пользователю
    error_log('Database connection error: ' . $e->getMessage());
    die('Ошибка подключения к базе данных. Попробуйте позже.');
}
?>