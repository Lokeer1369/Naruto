<?php
require_once 'includes/auth.php';
require_once '../config/db.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Получаем список категорий для выпадающего списка
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)$_POST['category_id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $old_price = $_POST['old_price'] !== '' ? (float)$_POST['old_price'] : null;
    $image = trim($_POST['image']);
    $is_hit = isset($_POST['is_hit']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;

    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, old_price, image, is_hit, is_new) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$category_id, $name, $description, $price, $old_price, $image, $is_hit, $is_new]);
        header('Location: products.php');
        exit;
    } elseif ($action === 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, old_price=?, image=?, is_hit=?, is_new=? WHERE id=?");
        $stmt->execute([$category_id, $name, $description, $price, $old_price, $image, $is_hit, $is_new, $id]);
        header('Location: products.php');
        exit;
    }
}

// Удаление
if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: products.php');
    exit;
}

// Получение списка товаров
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();

// Данные для редактирования
$editProduct = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $editProduct = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление товарами | Flowwow Admin</title>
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
        .btn-edit, .btn-delete { padding: 5px 10px; margin-right: 5px; text-decoration: none; color: #fff; border-radius: 3px; }
        .btn-edit { background: #28a745; }
        .btn-delete { background: #dc3545; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .form-check { display: flex; align-items: center; gap: 10px; }
        .btn-submit { background: #e83e8c; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>Flowwow Admin</h3>
            <a href="index.php">Главная</a>
            <a href="users.php">Пользователи</a>
            <a href="categories.php">Категории</a>
            <a href="products.php" class="active">Товары</a>
            <a href="orders.php">Заказы</a>
            <a href="logout.php">Выход</a>
        </div>
        <div class="content">
            <h1>Управление товарами</h1>

            <?php if ($action === 'add' || $action === 'edit'): ?>
                <h2><?= $action === 'add' ? 'Добавить товар' : 'Редактировать товар' ?></h2>
                <form method="post">
                    <div class="form-group">
                        <label>Категория</label>
                        <select name="category_id" required>
                            <option value="">Выберите категорию</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($editProduct && $editProduct['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Название</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Описание</label>
                        <textarea name="description" rows="3"><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Цена (₽)</label>
                        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($editProduct['price'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Старая цена (₽)</label>
                        <input type="number" step="0.01" name="old_price" value="<?= htmlspecialchars($editProduct['old_price'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>URL изображения</label>
                        <input type="text" name="image" value="<?= htmlspecialchars($editProduct['image'] ?? '') ?>">
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="is_hit" id="is_hit" <?= ($editProduct && $editProduct['is_hit']) ? 'checked' : '' ?>>
                        <label for="is_hit">Хит продаж</label>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="is_new" id="is_new" <?= ($editProduct && $editProduct['is_new']) ? 'checked' : '' ?>>
                        <label for="is_new">Новинка</label>
                    </div>
                    <button type="submit" class="btn-submit">Сохранить</button>
                    <a href="products.php" class="btn-submit" style="background:#6c757d; text-decoration:none;">Отмена</a>
                </form>
            <?php else: ?>
                <a href="products.php?action=add" class="btn-submit" style="display:inline-block; margin-bottom:20px;">Добавить товар</a>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Категория</th>
                            <th>Название</th>
                            <th>Цена</th>
                            <th>Хит</th>
                            <th>Новинка</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $prod): ?>
                        <tr>
                            <td><?= $prod['id'] ?></td>
                            <td><?= htmlspecialchars($prod['category_name']) ?></td>
                            <td><?= htmlspecialchars($prod['name']) ?></td>
                            <td><?= number_format($prod['price'], 2) ?> ₽</td>
                            <td><?= $prod['is_hit'] ? 'Да' : 'Нет' ?></td>
                            <td><?= $prod['is_new'] ? 'Да' : 'Нет' ?></td>
                            <td>
                                <a href="products.php?action=edit&id=<?= $prod['id'] ?>" class="btn-edit">Редактировать</a>
                                <a href="products.php?action=delete&id=<?= $prod['id'] ?>" class="btn-delete" onclick="return confirm('Удалить товар?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>