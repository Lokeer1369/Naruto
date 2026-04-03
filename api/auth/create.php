<?php
require_once '../config.php';
checkMethod('POST');

$input = json_decode(file_get_contents('php://input'), true);
$required = ['name', 'email', 'password', 'phone'];
foreach ($required as $field) {
    if (empty($input[$field])) sendError("Поле $field обязательно");
}

// Проверка уникальности email
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$input['email']]);
if ($stmt->fetch()) sendError('Пользователь с таким email уже существует');

$hash = password_hash($input['password'], PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
$stmt->execute([$input['name'], $input['email'], $input['phone'], $hash]);

sendJson(['success' => true, 'user_id' => $pdo->lastInsertId()]);