<?php
session_start();
include("db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$result = mysqli_query($conn, "SELECT * FROM farmers WHERE email='$email'");
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user;
    if ($user['role'] == 'admin') {
        header("Location: ../admin.php");
    } else {
        header("Location: ../dashboard/farmer_dashboard.php");
    }
} else {
    echo "Invalid login credentials";
}
?>