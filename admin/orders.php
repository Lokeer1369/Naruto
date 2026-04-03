<?php
require_once 'includes/auth.php';
require_once '../config/db.php';

// Получение списка заказов
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление заказами | Flowwow Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container { display: flex; }
        .sidebar { width: 250px; background: #333; color: #fff; padding: 20px; }
        .sidebar a { display: block; color: #fff; padding: 10px; margin-bottom: 10px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #e83e8c; }
        .content { flex: 1; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>Flowwow Admin</h3>
            <a href="index.php">Главная</a>
            <a href="users.php">Пользователи</a>
            <a href="categories.php">Категории</a>
            <a href="products.php">Товары</a>
            <a href="orders.php" class="active">Заказы</a>
            <a href="logout.php">Выход</a>
        </div>
        <div class="content">
            <h1>Заказы</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Телефон</th>
                        <th>Адрес</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['full_name']) ?></td>
                        <td><?= htmlspecialchars($order['phone']) ?></td>
                        <td><?= htmlspecialchars($order['address']) ?></td>
                        <td><?= number_format($order['total_price'], 2) ?> ₽</td>
                        <td><?= htmlspecialchars($order['status']) ?></td>
                        <td><?= $order['created_at'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>