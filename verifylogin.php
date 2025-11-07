<?php
session_start();
require 'connect.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $check = mysqli_query($con, "SELECT * FROM user WHERE username='$username'");
    $row = mysqli_fetch_assoc($check);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['user'] = $row['username'];
        echo "<script>alert('Welcome, $username!'); window.location='userdashboard.php';</script>";
    } else {
        echo "<script>alert('Invalid username or password.'); window.location='myaccount.php';</script>";
    }
}
?>
