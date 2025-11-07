<?php
session_start();
require 'connect.php'; // Connect to database

if (isset($_POST['register'])) {
  $fullname = trim($_POST['fullname']);
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  // Hash the password for security
  $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

  // Check if username or email already exists
  $checkQuery = "SELECT * FROM user WHERE username = ? OR email = ?";
  $stmt = mysqli_prepare($con, $checkQuery);
  mysqli_stmt_bind_param($stmt, "ss", $username, $email);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($result) > 0) {
      echo "<script>alert('Username or email already exists!');</script>";
  } else {
      // Insert new user
      $query = "INSERT INTO user (fullname, username, email, password) VALUES (?, ?, ?, ?)";
      $stmt = mysqli_prepare($con, $query);
      mysqli_stmt_bind_param($stmt, "ssss", $fullname, $username, $email, $hashedPassword);

      if (mysqli_stmt_execute($stmt)) {
          echo "<script>
                  alert('Registration Successful! You can now log in.');
                  window.location='myaccount.php';
                </script>";
          exit;
      } else {
          echo "<script>alert('Registration failed. Please try again.');</script>";
      }
  }
}

// Include header AFTER session_start
require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | SereniTea</title>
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

    .account-container h1 {
      color: #4a3c2a;
      margin-bottom: 20px;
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

    .privacy-text {
      font-size: 14px;
      color: #555;
      text-align: left;
      margin: 10px 0;
    }

    a {
      color: #a98c6d;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="account-container">
    <h1>Create an Account</h1>
    <form method="post">
      <input type="text" name="fullname" placeholder="Fullname" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>

      <p class="privacy-text">
        Your personal data will be used to support your experience throughout this website,
        to manage access to your account, and for other purposes described in our 
        <a href="privacy.php">privacy policy</a>.
      </p>

      <button class="btn" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="myaccount.php">Login here</a>.</p>
  </div>

</body>
</html>

<?php require 'footer.php'; ?>
