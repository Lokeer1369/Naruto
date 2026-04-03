<?php
require_once 'includes/auth.php';
require_once '../config/db.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Обработка формы добавления/редактирования
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description, slug, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $description, $slug, $image]);
        header('Location: categories.php');
        exit;
    } elseif ($action === 'edit' && $id) {
        $stmt = $pdo->prepare("UPDATE categories SET name=?, description=?, slug=?, image=? WHERE id=?");
        $stmt->execute([$name, $description, $slug, $image, $id]);
        header('Location: categories.php');
        exit;
    }
}

// Удаление
if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: categories.php');
    exit;
}

// Получение списка категорий
$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();

// Если редактирование, получаем данные категории
$editCategory = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $editCategory = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление категориями | Flowwow Admin</title>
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
        .form-group input, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-submit { background: #e83e8c; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>Flowwow Admin</h3>
            <a href="index.php">Главная</a>
            <a href="users.php">Пользователи</a>
            <a href="categories.php" class="active">Категории</a>
            <a href="products.php">Товары</a>
            <a href="orders.php">Заказы</a>
            <a href="logout.php">Выход</a>
        </div>
        <div class="content">
            <h1>Управление категориями</h1>

            <?php if ($action === 'add' || $action === 'edit'): ?>
                <h2><?= $action === 'add' ? 'Добавить категорию' : 'Редактировать категорию' ?></h2>
                <form method="post">
                    <div class="form-group">
                        <label>Название</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($editCategory['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Описание</label>
                        <textarea name="description" rows="3"><?= htmlspecialchars($editCategory['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Slug (уникальный)</label>
                        <input type="text" name="slug" value="<?= htmlspecialchars($editCategory['slug'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>URL изображения</label>
                        <input type="text" name="image" value="<?= htmlspecialchars($editCategory['image'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-submit">Сохранить</button>
                    <a href="categories.php" class="btn-submit" style="background:#6c757d; text-decoration:none;">Отмена</a>
                </form>
            <?php else: ?>
                <a href="categories.php?action=add" class="btn-submit" style="display:inline-block; margin-bottom:20px;">Добавить категорию</a>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Slug</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?= $cat['id'] ?></td>
                            <td><?= htmlspecialchars($cat['name']) ?></td>
                            <td><?= htmlspecialchars($cat['slug']) ?></td>
                            <td>
                                <a href="categories.php?action=edit&id=<?= $cat['id'] ?>" class="btn-edit">Редактировать</a>
                                <a href="categories.php?action=delete&id=<?= $cat['id'] ?>" class="btn-delete" onclick="return confirm('Удалить категорию?')">Удалить</a>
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