<?php
include("db.php");

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$phone = $_POST['phone'];

$check = mysqli_query($conn, "SELECT * FROM farmers WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    die("Email already registered");
}

mysqli_query($conn, "INSERT INTO farmers(name, email, password, phone) VALUES('$name', '$email', '$password', '$phone')");
header("Location: ../login.php");
?>