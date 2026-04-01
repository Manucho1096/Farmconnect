// ========== LOADER ==========
window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    if (loader) {
        setTimeout(() => {
            loader.style.opacity = '0';
            setTimeout(() => loader.remove(), 500);
        }, 1000);
    }
});

// ========== DARK MODE ==========
function toggleDarkMode() {
    document.body.classList.toggle('dark');
    localStorage.setItem('darkMode', document.body.classList.contains('dark'));
}

if (localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('dark');
}

// ========== NAVBAR SCROLL ==========
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (navbar && window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else if (navbar) {
        navbar.classList.remove('scrolled');
    }
});

// ========== TOAST ==========
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `${type === 'success' ? '✅' : '⚠️'} ${message}`;
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.animation = 'slideInRight 0.3s reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ========== CART FUNCTIONS ==========
function addToCart(productId) {
    fetch('backend/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `product_id=${productId}`
    })
    .then(() => {
        showToast('Added to cart! 🛒');
        updateCartCount();
    })
    .catch(() => showToast('Error adding to cart', 'error'));
}

function buyNow(productId) {
    window.location.href = `checkout.php?product_id=${productId}`;
}

function updateCartCount() {
    fetch('backend/get_cart.php')
        .then(res => res.json())
        .then(data => {
            document.querySelectorAll('.cart-count').forEach(el => {
                el.textContent = data.length;
            });
        })
        .catch(() => {});
}

// ========== PRODUCT DISPLAY ==========
let allProducts = [];

function loadProducts(products, containerId = 'productsGrid') {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    container.innerHTML = '';
    
    products.forEach(product => {
        const stockClass = product.stock < 10 ? 'low' : 'high';
        const stockText = product.stock < 10 ? `🔥 Only ${product.stock} left!` : `✅ ${product.stock} in stock`;
        
        container.innerHTML += `
            <div class="product-card fade-up">
                ${product.stock < 10 ? '<div class="product-badge">🔥 Low Stock</div>' : ''}
                <img src="imgs/${product.image}" class="product-image" alt="${product.name}" onerror="this.src='assets/images/placeholder.jpg'">
                <div class="product-info">
                    <h3>${product.name}</h3>
                    <div class="product-price">Ksh ${product.price}</div>
                    <div class="product-stock ${stockClass}">${stockText}</div>
                    <div class="product-actions">
                        <button class="btn-cart" onclick="addToCart(${product.id})">🛒 Add to Cart</button>
                        <button class="btn-buy" onclick="buyNow(${product.id})">⚡ Buy Now</button>
                    </div>
                </div>
            </div>
        `;
    });
}

function searchProducts() {
    const query = document.getElementById('searchInput')?.value.toLowerCase() || '';
    const filtered = allProducts.filter(p => p.name.toLowerCase().includes(query));
    loadProducts(filtered);
}

fetch('backend/get_products.php')
    .then(res => res.json())
    .then(data => {
        allProducts = data;
        loadProducts(data);
        updateCartCount();
    });

// ========== COUNTER ANIMATION ==========
function animateCounter(elementId, target) {
    let current = 0;
    const increment = Math.ceil(target / 50);
    const interval = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(interval);
        }
        const el = document.getElementById(elementId);
        if (el) el.textContent = current;
    }, 30);
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            animateCounter('farmersCount', 150);
            animateCounter('productsCount', 500);
            animateCounter('ordersCount', 1200);
            observer.disconnect();
        }
    });
});

const countersSection = document.querySelector('.counters');
if (countersSection) observer.observe(countersSection);

// ========== LIVE ACTIVITY ==========
const buyerNames = ['John Mwangi', 'Mary Wanjiku', 'Peter Omondi', 'Faith Achieng', 'James Kamau'];
const productNames = ['Fresh Maize', 'Organic Tomatoes', 'Farm Milk', 'Green Veggies', 'Free Eggs'];

setInterval(() => {
    const name = buyerNames[Math.floor(Math.random() * buyerNames.length)];
    const product = productNames[Math.floor(Math.random() * productNames.length)];
    
    const popup = document.createElement('div');
    popup.className = 'activity-popup';
    popup.innerHTML = `🛍️ ${name} just bought ${product}`;
    document.body.appendChild(popup);
    setTimeout(() => popup.remove(), 4000);
}, 10000);

// ========== WHATSAPP ==========
function contactWhatsApp() {
    window.open('https://wa.me/2547XXXXXXXX?text=Hello%20FarmConnect%2C%20I%20want%20to%20buy%20farm%20products', '_blank');
}

function scrollToProducts() {
    document.getElementById('productsSection')?.scrollIntoView({ behavior: 'smooth' });
}

// ========== DEAL TIMER ==========
function updateDealTimer() {
    const timerElement = document.getElementById('dealTimer');
    if (!timerElement) return;
    
    const targetDate = new Date();
    targetDate.setDate(targetDate.getDate() + 7);
    targetDate.setHours(23, 59, 59, 999);
    
    function update() {
        const now = new Date();
        const diff = targetDate - now;
        
        if (diff <= 0) {
            document.getElementById('dealTimer').innerHTML = 'Deal Expired!';
            return;
        }
        
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        
        document.getElementById('days').textContent = days;
        document.getElementById('hours').textContent = hours;
        document.getElementById('minutes').textContent = minutes;
        document.getElementById('seconds').textContent = seconds;
    }
    
    update();
    setInterval(update, 1000);
}

if (document.getElementById('dealTimer')) updateDealTimer();

// ========== CHECKOUT ==========
function proceedToPayment() {
    const phone = document.getElementById('phone')?.value;
    if (!phone || phone.length < 10) {
        showToast('Enter valid phone number (2547XXXXXXXX)', 'error');
        return;
    }
    
    fetch('backend/checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `phone=${phone}`
    })
    .then(res => res.json())
    .then(data => {
        showToast(`STK Push sent! Pay Ksh ${data.total}`, 'success');
        setTimeout(() => window.location.href = 'shop.php', 3000);
    })
    .catch(() => showToast('Payment failed', 'error'));
}