<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}
include("../backend/db.php");

$user = $_SESSION['user'];
$farmer_id = $user['id'];

$products = mysqli_query($conn, "SELECT * FROM products WHERE farmer_id = $farmer_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard - FarmConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-container { max-width: 1200px; margin: 100px auto 40px; padding: 20px; }
        .welcome-card { background: var(--primary); color: white; padding: 30px; border-radius: 20px; margin-bottom: 30px; }
        .form-card, .products-card { background: var(--white); padding: 25px; border-radius: 20px; margin-bottom: 30px; box-shadow: var(--shadow-md); }
        .form-card input, .form-card select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 10px; }
        .form-card button { background: var(--primary); color: white; padding: 12px; border: none; border-radius: 10px; cursor: pointer; width: 100%; }
        .products-table { width: 100%; border-collapse: collapse; }
        .products-table th, .products-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .products-table th { background: var(--primary); color: white; }
        .logout-btn { background: var(--danger); color: white; padding: 10px 20px; border: none; border-radius: 10px; cursor: pointer; margin-left: 15px; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo" onclick="location.href='../index.php'">
        <img src="../assets/images/logo.png" alt="FarmConnect">
        <span>FarmConnect</span>
    </div>
    <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="../shop.php">Shop</a>
        <a href="../cart.php">Cart</a>
        <button class="logout-btn" onclick="location.href='../logout.php'">Logout</button>
        <button class="dark-toggle" onclick="toggleDarkMode()">🌙</button>
    </div>
</nav>

<div class="dashboard-container">
    <div class="welcome-card">
        <h2>Welcome, <?php echo $user['name']; ?>! 🌾</h2>
        <p>Manage your farm products and track orders</p>
    </div>

    <div class="form-card">
        <h3>Upload New Product</h3>
        <form action="../backend/upload.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" name="price" placeholder="Price (Ksh)" required>
            <input type="number" name="stock" placeholder="Stock Quantity" required>
            <select name="category" required>
                <option value="vegetables">🥬 Vegetables</option>
                <option value="fruits">🍎 Fruits</option>
                <option value="dairy">🥛 Dairy</option>
                <option value="grains">🌾 Grains</option>
            </select>
            <input type="file" name="image" required>
            <button type="submit">Upload Product</button>
        </form>
    </div>

    <div class="products-card">
        <h3>Your Products</h3>
        <table class="products-table">
            <thead>
                <tr><th>Image</th><th>Name</th><th>Price</th><th>Stock</th><th>Category</th></tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($products)): ?>
                <tr>
                    <td><img src="../imgs/<?php echo $row['image']; ?>" width="50" height="50" style="object-fit:cover; border-radius:10px;"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td>Ksh <?php echo $row['price']; ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td><?php echo ucfirst($row['category']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>