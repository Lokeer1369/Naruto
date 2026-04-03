<?php
require_once '../config.php';
checkMethod('POST');

$input = json_decode(file_get_contents('php://input'), true);
$token = trim($input['token'] ?? '');
$newPassword = trim($input['password'] ?? '');

if (empty($token) || empty($newPassword)) {
    sendError('Токен и новый пароль обязательны');
}

if (strlen($newPassword) < 6) {
    sendError('Пароль должен быть не менее 6 символов');
}

// Проверяем токен
$stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    sendError('Неверная или истёкшая ссылка восстановления');
}

// Обновляем пароль
$hash = password_hash($newPassword, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
$stmt->execute([$hash, $user['id']]);

sendJson(['success' => true, 'message' => 'Пароль успешно изменён']);
?>