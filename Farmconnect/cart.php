<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - FarmConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo" onclick="location.href='index.php'">
        <img src="assets/images/logo.png" alt="FarmConnect">
        <span>FarmConnect</span>
    </div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
        <a href="cart.php" class="cart-icon">🛒 <span class="cart-count">0</span></a>
        <button class="dark-toggle" onclick="toggleDarkMode()">🌙</button>
    </div>
</nav>

<div class="cart-container">
    <h2>🛒 Your Shopping Cart</h2>
    <div id="cartItems"></div>
    <div id="cartTotal" class="cart-total"></div>
    <div style="display: flex; gap: 10px; margin-top: 20px;">
        <button class="btn-clear" onclick="clearCart()">Clear Cart</button>
        <button class="btn-checkout" onclick="proceedToCheckout()">Proceed to Checkout →</button>
    </div>
</div>

<footer class="footer">
    <div class="footer-grid">
        <div class="footer-col"><h4>🌾 FarmConnect</h4><p>Connecting farmers to consumers</p></div>
        <div class="footer-col"><h4>Quick Links</h4><p><a href="shop.php" style="color:white;">Continue Shopping</a></p></div>
        <div class="footer-col"><h4>Contact</h4><p>📞 +254 700 000 000</p></div>
    </div>
    <div class="footer-bottom"><p>&copy; 2026 FarmConnect</p></div>
</footer>

<div class="whatsapp-float" onclick="contactWhatsApp()">💬</div>

<script src="assets/js/main.js"></script>
<script>
    let cartItems = [];
    
    function loadCart() {
        fetch('backend/get_cart.php')
            .then(res => res.json())
            .then(data => { cartItems = data; displayCart(); updateCartCount(); });
    }
    
    function displayCart() {
        const container = document.getElementById('cartItems');
        const totalContainer = document.getElementById('cartTotal');
        
        if (cartItems.length === 0) {
            container.innerHTML = '<div class="empty-cart">🛒 Your cart is empty. <a href="shop.php" style="color: var(--primary);">Start shopping</a></div>';
            totalContainer.innerHTML = '';
            return;
        }
        
        let subtotal = 0;
        container.innerHTML = '';
        
        cartItems.forEach(item => {
            const itemTotal = item.price * (item.quantity || 1);
            subtotal += itemTotal;
            container.innerHTML += `
                <div class="cart-item">
                    <div class="cart-item-info"><h3>${item.name}</h3><p class="cart-item-price">Ksh ${item.price} each</p></div>
                    <div class="item-quantity">
                        <button class="qty-btn" onclick="updateQuantity(${item.id}, ${(item.quantity || 1) - 1})">-</button>
                        <span style="min-width:30px;text-align:center;">${item.quantity || 1}</span>
                        <button class="qty-btn" onclick="updateQuantity(${item.id}, ${(item.quantity || 1) + 1})">+</button>
                    </div>
                    <div class="item-subtotal">Ksh ${itemTotal}</div>
                    <button class="btn-remove" onclick="removeFromCart(${item.id})">Remove</button>
                </div>
            `;
        });
        
        const deliveryFee = subtotal > 500 ? 0 : 100;
        const total = subtotal + deliveryFee;
        
        totalContainer.innerHTML = `
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div style="display:flex;justify-content:space-between;padding:10px 0;"><span>Subtotal</span><span>Ksh ${subtotal}</span></div>
                <div style="display:flex;justify-content:space-between;padding:10px 0;"><span>Delivery Fee</span><span>Ksh ${deliveryFee}</span></div>
                <div style="display:flex;justify-content:space-between;padding:15px 0;margin-top:10px;border-top:2px solid var(--primary);font-size:24px;font-weight:bold;"><span>Total</span><span>Ksh ${total}</span></div>
            </div>
        `;
    }
    
    function updateQuantity(id, newQuantity) {
        if (newQuantity < 1) { removeFromCart(id); return; }
        fetch('backend/update_cart.php', { method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded'}, body: `id=${id}&quantity=${newQuantity}` }).then(() => loadCart());
    }
    
    function removeFromCart(id) {
        fetch('backend/remove_cart.php', { method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded'}, body: `id=${id}` }).then(() => { showToast('Item removed', 'success'); loadCart(); });
    }
    
    function clearCart() { if(confirm('Clear cart?')) fetch('backend/clear_cart.php').then(() => loadCart()); }
    function proceedToCheckout() { if(cartItems.length > 0) window.location.href = 'checkout.php'; else showToast('Cart empty', 'error'); }
    
    loadCart();
</script>
</body>
</html>