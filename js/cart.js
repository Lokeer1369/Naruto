// ========== КОРЗИНА (localStorage) ==========
let cart = [];

function loadCart() {
    const saved = localStorage.getItem('flowwowCart');
    if (saved) {
        try {
            cart = JSON.parse(saved);
            if (!Array.isArray(cart)) cart = [];
        } catch(e) {
            cart = [];
        }
    } else {
        cart = [];
    }
    updateCartCount();
}

function saveCart() {
    localStorage.setItem('flowwowCart', JSON.stringify(cart));
    updateCartCount();
}

function updateCartCount() {
    const totalItems = cart.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
    document.querySelectorAll('.cart-count').forEach(el => el.textContent = totalItems);
}

function addToCart(id, name, price, image, description) {
    const existing = cart.find(item => item.id == id);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ id, name, price, image, description, quantity: 1 });
    }
    saveCart();
    showCartNotification();
}

function showCartNotification() {
    let notification = document.getElementById('cartNotification');
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'cartNotification';
        notification.className = 'cart-notification';
        notification.innerHTML = `<div class="cart-notification-icon">🛒</div><span class="cart-notification-text">товар добавлен в корзину</span>`;
        document.body.appendChild(notification);
    }
    notification.style.width = 'auto';
    notification.style.maxWidth = 'none';
    notification.style.whiteSpace = 'normal';
    notification.style.overflow = 'visible';
    notification.style.textOverflow = 'clip';
    notification.style.minWidth = '280px';
    notification.classList.add('show');
    setTimeout(() => notification.classList.remove('show'), 3000);
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id != id);
    saveCart();
    if (typeof renderCart === 'function') renderCart();
}

function changeQuantity(id, delta) {
    const item = cart.find(item => item.id == id);
    if (item) {
        item.quantity += delta;
        if (item.quantity <= 0) {
            removeFromCart(id);
        } else {
            saveCart();
            if (typeof renderCart === 'function') renderCart();
        }
    }
}

function renderCart() {
    const cartItems = document.getElementById('cartItems');
    const cartEmpty = document.getElementById('cartEmpty');
    const cartContent = document.getElementById('cartContent');
    if (!cartItems) return;
    if (cart.length === 0) {
        if (cartContent) cartContent.style.display = 'none';
        if (cartEmpty) cartEmpty.style.display = 'block';
        return;
    }
    if (cartContent) cartContent.style.display = 'grid';
    if (cartEmpty) cartEmpty.style.display = 'none';
    let html = '';
    let total = 0;
    cart.forEach(item => {
        total += item.price * item.quantity;
        html += `
            <div class="cart-item">
                <div class="cart-item-image" style="background-image: url('${escapeHtml(item.image)}')"></div>
                <div class="cart-item-info">
                    <h3>${escapeHtml(item.name) || 'Букет'}</h3>
                    <p>${escapeHtml(item.description) || ''}</p>
                    <div class="cart-item-price">${Number(item.price).toLocaleString()} ₽</div>
                </div>
                <div class="cart-item-quantity">
                    <button class="quantity-btn" onclick="changeQuantity(${item.id}, -1)">-</button>
                    <span class="quantity-value">${item.quantity}</span>
                    <button class="quantity-btn" onclick="changeQuantity(${item.id}, 1)">+</button>
                    <button class="cart-item-remove" onclick="removeFromCart(${item.id})"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        `;
    });
    cartItems.innerHTML = html;
    const summaryItems = document.getElementById('summaryItems');
    const summaryTotal = document.getElementById('summaryTotal');
    if (summaryItems) summaryItems.textContent = total.toLocaleString() + ' ₽';
    if (summaryTotal) summaryTotal.textContent = total.toLocaleString() + ' ₽';
}

function checkout() {
    if (cart.length === 0) {
        alert('Корзина пуста!');
        return;
    }
    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    const full_name = prompt('Введите ваше имя') || 'Гость';
    const phone = prompt('Введите телефон') || '';
    const address = prompt('Введите адрес доставки') || '';
    if (!phone || !address) {
        alert('Телефон и адрес обязательны');
        return;
    }
    const items = cart.map(item => ({
        product_id: item.id,
        quantity: item.quantity,
        price: item.price
    }));
    const orderData = { full_name, phone, address, total_price: total, items };
    fetch('/flowwow/api/orders/create.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(orderData)
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            alert(`Заказ оформлен! Номер: ${result.order_id}`);
            cart = [];
            saveCart();
            if (typeof renderCart === 'function') renderCart();
            window.location.href = 'index.html';
        } else {
            alert('Ошибка: ' + result.error);
        }
    })
    .catch(err => alert('Ошибка соединения: ' + err));
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, m => m === '&' ? '&amp;' : (m === '<' ? '&lt;' : '&gt;'));
}

// Автоматическая инициализация на всех страницах
document.addEventListener('DOMContentLoaded', () => {
    loadCart();
    if (document.getElementById('cartItems')) renderCart();
});