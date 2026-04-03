<?php
session_start();
require_once '../config.php';
checkMethod('POST');

$input = json_decode(file_get_contents('php://input'), true);
if (empty($input['email']) || empty($input['password'])) {
    sendError('Email и пароль обязательны');
}

$stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->execute([$input['email']]);
$user = $stmt->fetch();

if ($user && password_verify($input['password'], $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    sendJson([
        'success' => true,
        'user' => ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']]
    ]);
} else {
    sendError('Неверный email или пароль');
}