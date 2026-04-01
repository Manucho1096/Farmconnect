<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
include("backend/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - FarmConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .admin-container { max-width: 1200px; margin: 100px auto 40px; padding: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--primary); color: white; padding: 25px; border-radius: 20px; text-align: center; }
        .stat-number { font-size: 36px; font-weight: bold; }
        .admin-card { background: var(--white); padding: 25px; border-radius: 20px; margin-bottom: 30px; box-shadow: var(--shadow-md); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: var(--primary); color: white; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo" onclick="location.href='index.php'">
        <img src="assets/images/logo.png" alt="FarmConnect">
        <span>FarmConnect Admin</span>
    </div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="logout.php">Logout</a>
        <button class="dark-toggle" onclick="toggleDarkMode()">🌙</button>
    </div>
</nav>

<div class="admin-container">
    <div class="stats-grid">
        <?php
        $farmers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM farmers WHERE role='farmer'"));
        $products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"));
        $orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"));
        $revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM orders"));
        ?>
        <div class="stat-card"><div class="stat-number"><?php echo $farmers['total']; ?></div><div>Farmers</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $products['total']; ?></div><div>Products</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $orders['total']; ?></div><div>Orders</div></div>
        <div class="stat-card"><div class="stat-number">Ksh <?php echo number_format($revenue['total'] ?? 0); ?></div><div>Revenue</div></div>
    </div>

    <div class="admin-card">
        <h3>All Farmers</h3>
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th></tr></thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM farmers WHERE role='farmer' ORDER BY id DESC");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['phone']}</td><td>{$row['created_at']}</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <h3>All Products</h3>
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Farmer</th><th>Price</th><th>Stock</th><th>Category</th></tr></thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT p.*, f.name as farmer_name FROM products p JOIN farmers f ON p.farmer_id = f.id ORDER BY p.id DESC");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['farmer_name']}</td><td>Ksh {$row['price']}</td><td>{$row['stock']}</td><td>{$row['category']}</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <h3>Recent Orders</h3>
        <table>
            <thead><tr><th>ID</th><th>Product</th><th>Quantity</th><th>Total</th><th>Phone</th><th>Date</th></tr></thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT o.*, p.name as product_name FROM orders o JOIN products p ON o.product_id = p.id ORDER BY o.id DESC LIMIT 20");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr><td>{$row['id']}</td><td>{$row['product_name']}</td><td>{$row['quantity']}</td><td>Ksh {$row['total']}</td><td>{$row['phone']}</td><td>{$row['created_at']}</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>