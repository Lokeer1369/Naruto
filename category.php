<?php
require_once 'config/db.php';

$slug = $_GET['cat'] ?? '';

if (empty($slug) || $slug === 'all') {
    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
    $category = ['name' => 'Все букеты', 'description' => 'Полный каталог букетов'];
} else {
    $stmt = $pdo->prepare("SELECT c.*, p.* FROM categories c LEFT JOIN products p ON c.id = p.category_id WHERE c.slug = ?");
    $stmt->execute([$slug]);
    $rows = $stmt->fetchAll();
    
    if (empty($rows)) {
        $category = null;
        $products = [];
    } else {
        $category = [
            'id' => $rows[0]['id'],
            'name' => $rows[0]['name'],
            'description' => $rows[0]['description'],
            'slug' => $rows[0]['slug']
        ];
        $products = [];
        foreach ($rows as $row) {
            if ($row['id'] !== null) $products[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($category['name'] ?? 'Категория') ?> - Flowwow</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="container">
            <div class="header-top">
                <a href="index.html" class="logo">
                    <i class="fas fa-seedling"></i>
                    Flowwow
                </a>
                <nav class="nav-main">
                    <ul>
                        <li><a href="index.html">Главная</a></li>
                        <li><a href="catalog.html">Букеты</a></li>
                        <li><a href="about.html">О нас</a></li>
                        <li><a href="order.html">Заказать</a></li>
                    </ul>
                </nav>
                <div class="header-icons">
                    <a href="tel:+78005551615">
                        <i class="fas fa-phone"></i>
                        8‒800‒555‒16‒15
                    </a>
                    <a href="auth.html" class="btn-login">
                        <i class="fas fa-user"></i>
                        Войти
                    </a>
                    <a href="cart.html" class="cart-icon-header">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <button class="hamburger">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Хлебные крошки -->
    <div class="breadcrumbs">
        <div class="container">
            <ul>
                <li><a href="index.html">Главная</a></li>
                <li><a href="catalog.html">Букеты</a></li>
                <li><?= htmlspecialchars($category['name'] ?? 'Категория') ?></li>
            </ul>
        </div>
    </div>

    <!-- Заголовок категории -->
    <section class="category-header">
        <div class="container">
            <h1><?= htmlspecialchars($category['name'] ?? 'Категория') ?></h1>
            <p><?= htmlspecialchars($category['description'] ?? '') ?></p>
        </div>
    </section>

    <!-- Список товаров -->
    <section class="category-products">
        <div class="container">
            <div class="product-grid">
                <?php if (empty($products)): ?>
                    <p style="text-align: center; grid-column: 1/-1;">В этой категории пока нет букетов.</p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-img" style="background-image: url('<?= htmlspecialchars($product['image']) ?>');">
                            <?php if ($product['is_hit']): ?>
                                <span class="product-badge">Хит продаж</span>
                            <?php endif; ?>
                            <?php if ($product['is_new']): ?>
                                <span class="product-badge new">Новинка</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p><?= htmlspecialchars($product['description']) ?></p>
                            <div class="product-price">
                                <span class="current-price"><?= number_format($product['price'], 0, '.', ' ') ?> ₽</span>
                                <?php if ($product['old_price']): ?>
                                    <span class="old-price"><?= number_format($product['old_price'], 0, '.', ' ') ?> ₽</span>
                                <?php endif; ?>
                            </div>
                            <button class="btn btn-small" onclick="addToCart(<?= $product['id'] ?>, '<?= htmlspecialchars($product['name']) ?>', <?= $product['price'] ?>, '<?= htmlspecialchars($product['image']) ?>', '<?= htmlspecialchars($product['description']) ?>')">Заказать</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Магазин</h3>
                    <ul>
                        <li><a href="index.html">Главная</a></li>
                        <li><a href="catalog.html">Букеты</a></li>
                        <li><a href="about.html">О нас</a></li>
                        <li><a href="order.html">Заказать</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Контакты</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> г. Ростов-на-Дону</li>
                        <li><i class="fas fa-phone"></i> 8‒800‒555‒16‒15</li>
                        <li><i class="fas fa-envelope"></i> info@flower.ru</li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Часы работы</h3>
                    <ul>
                        <li>Пн-Пт: 9:00 - 20:00</li>
                        <li>Сб-Вс: 10:00 - 18:00</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Flowwow. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <button class="scroll-top"><i class="fas fa-arrow-up"></i></button>

    <div class="cart-notification" id="cartNotification">
        <div class="cart-notification-icon">🛒</div>
        <span class="cart-notification-text">товар добавлен в корзину</span>
    </div>

    <script>
        let cart = [];
        function loadCart() { const savedCart = localStorage.getItem('flowwowCart'); if (savedCart) cart = JSON.parse(savedCart); updateCartCount(); }
        function saveCart() { localStorage.setItem('flowwowCart', JSON.stringify(cart)); updateCartCount(); }
        function updateCartCount() { const countElements = document.querySelectorAll('.cart-count'); const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0); countElements.forEach(el => el.textContent = totalItems); }
        function addToCart(id, name, price, image, description = '') { const existingItem = cart.find(item => item.id === id); if (existingItem) { existingItem.quantity += 1; } else { cart.push({ id, name, price, image, description, quantity: 1 }); } saveCart(); showCartNotification(); }
        function showCartNotification() { const notification = document.getElementById('cartNotification'); if (notification) { notification.classList.add('show'); setTimeout(() => notification.classList.remove('show'), 3000); } }
        document.addEventListener('DOMContentLoaded', () => { loadCart(); const hamburger = document.querySelector('.hamburger'); const navMain = document.querySelector('.nav-main'); if (hamburger && navMain) { hamburger.addEventListener('click', () => navMain.classList.toggle('active')); } const scrollTop = document.querySelector('.scroll-top'); if (scrollTop) { window.addEventListener('scroll', () => { if (window.scrollY > 300) scrollTop.classList.add('active'); else scrollTop.classList.remove('active'); }); scrollTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' })); } });
    </script>
</body>
</html>