<?php
include("db.php");

$id = $_POST['id'];
$quantity = $_POST['quantity'];

mysqli_query($conn, "UPDATE cart SET quantity = $quantity WHERE id = $id");
echo "updated";
?>