<?php
require_once '../config.php';
checkMethod('POST');

$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');

if (empty($email)) {
    sendError('Укажите email');
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    sendJson(['success' => true, 'message' => 'Если такой email существует, инструкция отправлена']);
    exit; // обязательно!
}

// Убедимся, что колонки существуют
$pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token VARCHAR(64) NULL");
$pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_expires DATETIME NULL");

$token = bin2hex(random_bytes(32));
$expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

$stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
$stmt->execute([$token, $expires, $user['id']]);

$resetLink = "http://localhost/flowwow/reset-password.html?token=$token";
sendJson(['success' => true, 'reset_link' => $resetLink, 'message' => 'Скопируйте ссылку для сброса (локальный режим)']);
?>