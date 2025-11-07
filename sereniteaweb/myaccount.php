<?php
session_start();
require 'header.php';
?>

<section class="account-section">
  <?php if (isset($_SESSION['user']) || isset($_SESSION['admin'])): ?>
    <!-- ===============================
         LOGGED-IN DASHBOARD VIEW
    ================================ -->
    <h1>Welcome, 
      <?php 
        if (isset($_SESSION['admin'])) {
          echo '<span style="color:#a98c6d;">' . htmlspecialchars($_SESSION['admin']) . '</span>';
        } else {
          echo '<span style="color:#a98c6d;">' . htmlspecialchars($_SESSION['user']) . '</span>';
        }
      ?>
    </h1>
    <p>You're now logged in to SereniTea.</p>

    <?php if (isset($_SESSION['admin'])): ?>
      <div class="dashboard-options">
        <a href="admindashboard.php" class="btn">Go to Admin Dashboard</a>
      </div>
    <?php else: ?>
      <div class="dashboard-options">
        <a href="userdashboard.php" class="btn">Go to Your Dashboard</a>
      </div>
    <?php endif; ?>

  <?php else: ?>
    <!-- ===============================
         LOGIN & ROLE SELECTION VIEW
    ================================ -->
    <h1>My Account</h1>

    <div class="role-select">
      <label for="roleSelect">Choose your role:</label>
      <select id="roleSelect" onchange="showForm()">
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <!-- USER LOGIN FORM -->
    <form id="userForm" method="post" action="verifylogin.php">
      <h3>User Login</h3>
      <input type="text" name="username" placeholder="Enter your username" required>
      <input type="password" name="password" placeholder="Enter your password" required>
      <button class="btn" name="login">Login</button>
      <div class="switch-link">
        <p>Don’t have an account yet? <a href="register.php">Register here</a>.</p>
      </div>
    </form>

    <!-- ADMIN LOGIN FORM -->
    <form id="adminForm" method="post" action="verifyadmin.php" style="display:none;">
      <h3>Admin Login</h3>
      <input type="text" name="username" placeholder="Admin username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button class="btn" name="admin_login">Login</button>
    </form>

    <div class="divider">or continue with</div>

    <div class="social-login">
      <button onclick="alert('Login with Gmail feature coming soon!')">
        <i class="bi bi-google"></i> Continue with Gmail
      </button>
      <button onclick="alert('Login with phone number feature coming soon!')">
        <i class="bi bi-telephone"></i> Continue with Phone Number
      </button>
      <button onclick="alert('Login with Facebook feature coming soon!')">
        <i class="bi bi-facebook"></i> Continue with Facebook
      </button>
      <button onclick="alert('Login with Twitter feature coming soon!')">
        <i class="bi bi-twitter"></i> Continue with Twitter
      </button>
    </div>
  <?php endif; ?>
</section>

<style>
  body {
    background-color: #fff4fb;
    font-family: 'Poppins', Arial, sans-serif;
    color: #222;
  }

  .account-section {
    max-width: 420px;
    margin: 80px auto;
    background: #fff;
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s ease-in-out;
  }

  h1 {
    color: #4a3c2a;
    font-size: 26px;
    margin-bottom: 10px;
  }

  h3 {
    color: #6c584c;
    margin-bottom: 20px;
    font-size: 18px;
  }

  .role-select {
    margin-bottom: 25px;
  }

  label {
    font-weight: 600;
    display: block;
    margin-bottom: 8px;
  }

  select {
    width: 80%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #bbb;
    font-size: 15px;
    outline: none;
    transition: border-color 0.3s;
  }

  select:focus {
    border-color: #a98c6d;
  }

  input[type="text"], input[type="password"] {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: 0.3s;
  }

  input:focus {
    border-color: #a98c6d;
    box-shadow: 0 0 3px rgba(169, 140, 109, 0.4);
  }

  .btn {
    background-color: #a98c6d;
    color: #fff;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    letter-spacing: 0.3px;
    transition: background-color 0.3s, transform 0.3s;
    margin-top: 10px;
    display: inline-block;
  }

  .btn:hover {
    background-color: #8c7255;
    transform: scale(1.03);
  }

  .switch-link {
    margin-top: 18px;
    font-size: 14px;
    color: #555;
  }

  .switch-link a {
    color: #a98c6d;
    text-decoration: none;
    font-weight: 600;
  }

  .switch-link a:hover {
    text-decoration: underline;
  }

  .divider {
    margin: 25px 0;
    display: flex;
    align-items: center;
    text-align: center;
    color: #888;
    font-size: 14px;
  }

  .divider::before,
  .divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #ccc;
  }

  .divider:not(:empty)::before { margin-right: 0.75em; }
  .divider:not(:empty)::after { margin-left: 0.75em; }

  .social-login {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .social-login button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background-color: #f2f2f2;
    border: none;
    border-radius: 8px;
    padding: 10px;
    cursor: pointer;
    transition: 0.3s;
  }

  .social-login button:hover {
    background-color: #e5e5e5;
  }

  .social-login i {
    font-size: 1.3em;
  }

  .dashboard-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 25px;
  }
</style>

<script>
function showForm() {
  const role = document.getElementById('roleSelect').value;
  const userForm = document.getElementById('userForm');
  const adminForm = document.getElementById('adminForm');
  const divider = document.querySelector('.divider');
  const socialLogin = document.querySelector('.social-login');

  if (role === 'admin') {
    userForm.style.display = 'none';
    adminForm.style.display = 'block';
    divider.style.display = 'none';
    socialLogin.style.display = 'none';
  } else {
    userForm.style.display = 'block';
    adminForm.style.display = 'none';
    divider.style.display = 'flex';
    socialLogin.style.display = 'flex';
  }
}
</script>

<?php require 'footer.php'; ?>
