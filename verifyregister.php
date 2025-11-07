<?php
include 'connect.php';

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];

    $check = mysqli_query($con, "SELECT * FROM user WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username or Email already exists.'); window.location='register.php';</script>";
        exit;
    }

    $query = "INSERT INTO user (fullname, username, email, password, phone)
              VALUES ('$fullname', '$username', '$email', '$password', '$phone')";
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Registration successful! You can now login.'); window.location='verifylogin.php';</script>";
    } else {
        echo "<script>alert('Error registering account.'); window.location='register.php';</script>";
    }
}
?>
