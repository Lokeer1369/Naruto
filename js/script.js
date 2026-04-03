// ========================================
// КОРЗИНА
// ========================================

let cart = [];

// Загрузка корзины из localStorage
function loadCart() {
    const savedCart = localStorage.getItem('flowwowCart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
    }
    updateCartCount();
}

// Сохранение корзины в localStorage
function saveCart() {
    localStorage.setItem('flowwowCart', JSON.stringify(cart));
    updateCartCount();
}

// Обновление счетчика корзины
function updateCartCount() {
    const countElements = document.querySelectorAll('.cart-count');
    // Проверяем, что cart - массив, и суммируем только числа
    const totalItems = Array.isArray(cart) 
        ? cart.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0) 
        : 0;
    countElements.forEach(el => {
        el.textContent = totalItems;
    });
}

// Добавление в корзину
function addToCart(id, name, price, image, description = '') {
    const existingItem = cart.find(item => item.id === id);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            image: image,
            description: description,
            quantity: 1
        });
    }
    
    saveCart();
    showCartNotification();
}

// Показ уведомления о добавлении в корзину
function showCartNotification() {
    // Создаем уведомление если его нет
    let notification = document.getElementById('cartNotification');
    
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'cartNotification';
        notification.className = 'cart-notification';
        notification.innerHTML = `
            <div class="cart-notification-icon">🛒</div>
            <span class="cart-notification-text">товар добавлен в корзину</span>
        `;
        document.body.appendChild(notification);
    }
    
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Удаление из корзины
function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    saveCart();
    if (typeof renderCart === 'function') {
        
    }
}

// Изменение количества
function changeQuantity(id, change) {
    const item = cart.find(item => item.id === id);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(id);
        } else {
            saveCart();
            if (typeof renderCart === 'function') {
                
            }
        }
    }
}

// ========================================
// МОБИЛЬНОЕ МЕНЮ
// ========================================

document.addEventListener('DOMContentLoaded', () => {
    // Загрузка корзины
    loadCart();
    
    
    // Мобильное меню
    const hamburger = document.querySelector('.hamburger');
    const navMain = document.querySelector('.nav-main');
    
    if (hamburger && navMain) {
        hamburger.addEventListener('click', () => {
            navMain.classList.toggle('active');
        });
    }
    
    // Кнопка наверх
    const scrollTop = document.querySelector('.scroll-top');
    
    if (scrollTop) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollTop.classList.add('active');
            } else {
                scrollTop.classList.remove('active');
            }
        });

        scrollTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Слайдер отзывов
    const testimonialCards = document.querySelectorAll('.testimonial-card');
    let currentTestimonial = 0;

    if (testimonialCards.length > 0) {
        function showTestimonial(index) {
            testimonialCards.forEach((card, i) => {
                card.classList.remove('active');
                if (i === index) {
                    card.classList.add('active');
                }
            });
        }

        setInterval(() => {
            currentTestimonial = (currentTestimonial + 1) % testimonialCards.length;
            showTestimonial(currentTestimonial);
        }, 5000);
    }
});

// ========================================
// СТРАНИЦА КОРЗИНЫ
// ========================================

// Отрисовка корзины (если мы на странице корзины)
function renderCart() {
    const cartItems = document.getElementById('cartItems');
    const cartEmpty = document.getElementById('cartEmpty');
    const cartContent = document.getElementById('cartContent');
    
    if (!cartItems) return; // Мы не на странице корзины
    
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
                <div class="cart-item-image" style="background-image: url('${item.image}')"></div>
                <div class="cart-item-info">
                    <h3>${item.name || 'Букет'}</h3>
                    p>${item.description || ''}</p>
                    <div class="cart-item-price">${item.price.toLocaleString()} ₽</div>
                </div>
                <div class="cart-item-quantity">
                    <button class="quantity-btn" onclick="changeQuantity(${item.id}, -1)">-</button>
                    <span class="quantity-value">${item.quantity}</span>
                    <button class="quantity-btn" onclick="changeQuantity(${item.id}, 1)">+</button>
                    <button class="cart-item-remove" onclick="removeFromCart(${item.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    cartItems.innerHTML = html;
    
    // Обновление итогов
    const summaryItems = document.getElementById('summaryItems');
    const summaryDelivery = document.getElementById('summaryDelivery');
    const summaryTotal = document.getElementById('summaryTotal');
    
    if (summaryItems) summaryItems.textContent = total.toLocaleString() + ' ₽';
    if (summaryDelivery) summaryDelivery.textContent = '0 ₽';
    if (summaryTotal) summaryTotal.textContent = total.toLocaleString() + ' ₽';
}

// Оформление заказа
function checkout() {
    if (cart.length === 0) {
        alert('Корзина пуста!');
        return;
    }
    
    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    alert(`Заказ оформлен на сумму ${total.toLocaleString()} ₽\nМенеджер свяжется с вами в ближайшее время!`);
    cart = [];
    saveCart();
    window.location.href = 'order.html';
}