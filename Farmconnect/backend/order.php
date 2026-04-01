<?php
include("db.php");

$id=$_POST['product_id'];
$q=$_POST['quantity'];
$phone=$_POST['phone'];

$p=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));

$total=$p['price']*$q;

mysqli_query($conn,"INSERT INTO orders(product_id,quantity,total,phone,status)
VALUES('$id','$q','$total','$phone','pending')");

mysqli_query($conn,"UPDATE products SET stock=stock-$q WHERE id=$id");

echo json_encode(["total"=>$total]);
?>