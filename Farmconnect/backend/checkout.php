<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM cart");
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = " . $row['product_id']));
    $total += $product['price'] * $row['quantity'];
}

$phone = $_POST['phone'];

// Clear cart
mysqli_query($conn, "DELETE FROM cart");

echo json_encode(["total" => $total]);
?>