<?php
require_once 'includes/auth.php';
require_once '../config/db.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Обработка добавления / редактирования
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($action === 'add') {
        if (empty($name) || empty($email) || empty($password)) {
            $error = 'Заполните имя, email и пароль';
        } else {
            // Проверка уникальности email
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Пользователь с таким email уже существует';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $hash]);
                header('Location: users.php');
                exit;
            }
        }
    } elseif ($action === 'edit' && $id) {
        $updates = [];
        $params = [];
        if (!empty($name)) { $updates[] = "name = ?"; $params[] = $name; }
        if (!empty($email)) { $updates[] = "email = ?"; $params[] = $email; }
        if (!empty($phone)) { $updates[] = "phone = ?"; $params[] = $phone; }
        if (!empty($password)) {
            $updates[] = "password = ?";
            $params[] = password_hash($password, PASSWORD_DEFAULT);
        }
        if (!empty($updates)) {
            $params[] = $id;
            $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
        header('Location: users.php');
        exit;
    }
}

// Удаление пользователя
if ($action === 'delete' && $id) {
    // Не даём удалить самого себя (если админ залогинен и пытается удалить свой аккаунт)
    if ($id == $_SESSION['admin_id']) {
        $error = 'Нельзя удалить самого себя';
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }
    header('Location: users.php');
    exit;
}

// Получение списка пользователей
$users = $pdo->query("SELECT id, name, email, phone, created_at FROM users ORDER BY id DESC")->fetchAll();

// Данные для редактирования
$editUser = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $editUser = $stmt->fetch();
    if (!$editUser) {
        header('Location: users.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление пользователями | Flowwow Admin</title>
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
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-submit { background: #e83e8c; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>Flowwow Admin</h3>
            <a href="index.php">Главная</a>
            <a href="users.php" class="active">Пользователи</a>
            <a href="categories.php">Категории</a>
            <a href="products.php">Товары</a>
            <a href="orders.php">Заказы</a>
            <a href="logout.php">Выход</a>
        </div>
        <div class="content">
            <h1>Управление пользователями</h1>

            <?php if ($action === 'add' || $action === 'edit'): ?>
                <h2><?= $action === 'add' ? 'Добавить пользователя' : 'Редактировать пользователя' ?></h2>
                <?php if (isset($error)): ?>
                    <div class="error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="form-group">
                        <label>Имя</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($editUser['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($editUser['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($editUser['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label><?= $action === 'edit' ? 'Новый пароль (оставьте пустым, чтобы не менять)' : 'Пароль' ?></label>
                        <input type="password" name="password" <?= $action === 'add' ? 'required' : '' ?>>
                    </div>
                    <button type="submit" class="btn-submit">Сохранить</button>
                    <a href="users.php" class="btn-submit" style="background:#6c757d; text-decoration:none;">Отмена</a>
                </form>
            <?php else: ?>
                <a href="users.php?action=add" class="btn-submit" style="display:inline-block; margin-bottom:20px;">Добавить пользователя</a>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Телефон</th>
                            <th>Дата регистрации</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= htmlspecialchars($user['phone']) ?></td>
                            <td><?= $user['created_at'] ?></td>
                            <td>
                                <a href="users.php?action=edit&id=<?= $user['id'] ?>" class="btn-edit">Редактировать</a>
                                <a href="users.php?action=delete&id=<?= $user['id'] ?>" class="btn-delete" onclick="return confirm('Удалить пользователя?')">Удалить</a>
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