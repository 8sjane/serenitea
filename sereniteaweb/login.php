<?php
session_start();
require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | SereniTea</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      background-color: #fff4fb;
      font-family: Arial, sans-serif;
    }
    .account-container {
      max-width: 400px;
      margin: 80px auto;
      padding: 30px;
      background: white;
      border-radius: 20px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    .account-container input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .btn {
  background-color: #a98c6d;
  color: #fff;
  border: none;
  padding: 10px 25px;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s, transform 0.3s;
}

.btn:hover {
  background-color: #8c7255;
  transform: scale(1.03);
}
  </style>
</head>
<body>

  <div class="account-container">
    <h1>Login to SereniTea</h1>
    <form action="verifylogin.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn" name="login">Login</button>
    </form>
    <p>Don’t have an account? <a href="register.php">Register here</a>.</p>
  </div>

</body>
</html>

<?php require 'footer.php'; ?>
