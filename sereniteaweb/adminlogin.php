<?php
session_start();
require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | SereniTea</title>
<link rel="stylesheet" href="style.css">
<style>
  body { background: #fff4fb; font-family: Arial; }
  .login-form {
    max-width: 400px; margin: 80px auto; background: #fff;
    border-radius: 20px; padding: 30px; text-align: center;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
  }
  input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 8px; }
  .btn { background: #a98c6d; color: #fff; border: none; padding: 10px 25px; border-radius: 6px; cursor: pointer; }
  .btn:hover { background: #8c7255; }
</style>
</head>
<body>

<section class="login-form">
  <h1>Admin Login</h1>
  <form method="post" action="verifyadmin.php">
    <input type="text" name="username" placeholder="Admin Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button class="btn" name="adminlogin">Login</button>
  </form>
</section>

</body>
</html>

<?php require 'footer.php'; ?>
