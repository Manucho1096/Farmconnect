<?php
session_start();
include("db.php");

if (!isset($_SESSION['user'])) {
    die("Login required");
}

$farmer_id = $_SESSION['user']['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$category = $_POST['category'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
move_uploaded_file($tmp, "../imgs/" . $image);

mysqli_query($conn, "INSERT INTO products(farmer_id, name, price, stock, image, category) VALUES('$farmer_id', '$name', '$price', '$stock', '$image', '$category')");

header("Location: ../dashboard/farmer_dashboard.php");
?>