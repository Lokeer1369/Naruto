<?php
require_once 'includes/auth.php';
require_once '../config/db.php';

// Получение статистики
$categoriesCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$ordersCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель | Flowwow</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: #333;
            color: #fff;
            padding: 20px;
        }
        .sidebar a {
            display: block;
            color: #fff;
            padding: 10px;
            margin-bottom: 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #e83e8c;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .stat-card {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-card h3 {
            margin-bottom: 10px;
            font-size: 2rem;
            color: #e83e8c;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>Flowwow Admin</h3>
            <a href="index.php" class="active">Главная</a>
            <a href="users.php">Пользователи</a>
            <a href="categories.php">Категории</a>
            <a href="products.php">Товары</a>
            <a href="orders.php">Заказы</a>
            <a href="logout.php">Выход</a>
        </div>
        <div class="content">
            <h1>Добро пожаловать, <?= htmlspecialchars($_SESSION['admin_username']) ?>!</h1>
            <div class="stats">
                <div class="stat-card">
                    <h3><?= $categoriesCount ?></h3>
                    <p>Категорий</p>
                </div>
                <div class="stat-card">
                    <h3><?= $productsCount ?></h3>
                    <p>Товаров</p>
                </div>
                <div class="stat-card">
                    <h3><?= $ordersCount ?></h3>
                    <p>Заказов</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>