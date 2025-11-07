<?php
session_start();

// default credentials
$admin_username = "admin";  // change this
$admin_password = "12345";  // change this

if (isset($_POST['admin_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin'] = $username;
        header("Location: admindashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid admin credentials'); window.location='myaccount.php';</script>";
    }
}
?>
