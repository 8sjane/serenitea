<?php
if (!isset($_SESSION)) {
    session_start();
}
$username = $_SESSION['user'] ?? 'User';
?>

<div class="dashboard-container">

  <!-- ===== SIDEBAR ===== -->
  <nav id="sidebar">
      <ul class="sidebar-links">
        <h2 class="sidebar-title"><?= htmlspecialchars($username) ?>'s Dashboard</h2>
          <li><a href="userdashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'userdashboard.php' ? 'active' : '' ?>"><i class="bi bi-house-door"></i> Dashboard</a></li>
          <li><a href="myorder.php" class="<?= basename($_SERVER['PHP_SELF']) === 'myorder.php' ? 'active' : '' ?>"><i class="bi bi-cart-check"></i> My Orders</a></li>
          <li><a href="mycart.php" class="<?= basename($_SERVER['PHP_SELF']) === 'mycart.php' ? 'active' : '' ?>"><i class="bi bi-heart"></i> My cart</a></li>
          <li><a href="ordermenu.php" class="<?= basename($_SERVER['PHP_SELF']) === 'ordermenu.php' ? 'active' : '' ?>"><i class="bi bi-heart"></i> Menu</a></li>
          <li><a href="receipts.php" class="<?= basename($_SERVER['PHP_SELF']) === 'receipts.php' ? 'active' : '' ?>"><i class="bi bi-geo-alt"></i> Order History</a></li>
      </ul>

      <div class="profile-section">
          <div class="profile-info">
              <div class="profile-circle"><?= strtoupper(substr($username, 0, 1)) ?></div>
              <span class="profile-name"><?= htmlspecialchars($username) ?></span>
              <button class="profile-arrow" onclick="toggleDropdown()">
                  <i class="bi bi-caret-down-fill"></i>
              </button>
          </div>

          <div class="profile-dropdown-menu" id="profileDropdown">
              <a href="accsetting.php">Account Setting</a>
              <a href="logout.php" class="text-danger">Logout</a>
          </div>
      </div>
  </nav>

<!-- ===== STYLES (Matching Admin Dashboard Look) ===== -->
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #fefaf5;
  margin: 0;
  padding: 0;
}

/* Dashboard layout */
.dashboard-container {
  display: flex;
  gap: 30px;
  padding: 40px;
  background-color: #fefaf5;
  min-height: calc(60vh - 100px);
}

/* Sidebar */
#sidebar {
  background-color: #fff;
  width: 250px;
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 3px 12px rgba(0,0,0,0.08);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.sidebar-title {
  color: #4a3c2a;
  font-size: 1.3rem;
  margin-bottom: 20px;
  text-align: center;
}

.sidebar-links {
  list-style: none;
  padding: 0;
  margin: 0;
}

.sidebar-links li {
  margin: 10px 0;
}

.sidebar-links a {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  color: #5a4732;
  padding: 10px 15px;
  border-radius: 8px;
  font-size: 0.95rem;
  transition: all 0.3s ease;
}

.sidebar-links a:hover,
.sidebar-links a.active {
  background-color: #a98c6d;
  color: #fff;
}

/* Profile Section */
.profile-section {
  border-top: 1px solid #e2d8c5;
  padding-top: 15px;
  text-align: center;
}

.profile-info {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.profile-circle {
  background-color: #a98c6d;
  color: #fff;
  width: 38px;
  height: 38px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  font-weight: 600;
}

.profile-name {
  font-weight: 600;
  color: #5a4732;
}

.profile-arrow {
  background: none;
  border: none;
  color: #5a4732;
  cursor: pointer;
}

.profile-dropdown-menu {
  display: none;
  background-color: #fff8f0;
  border: 1px solid #e2d8c5;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  margin-top: 10px;
}

.profile-dropdown-menu.show {
  display: block;
}

.profile-dropdown-menu a {
  display: block;
  padding: 10px;
  color: #5a4732;
  text-decoration: none;
  transition: 0.2s;
}

.profile-dropdown-menu a:hover {
  background-color: #a98c6d;
  color: #fff;
}

/* Main Content */
.main-content {
  flex: 1;
  background-color: #fff;
  border-radius: 15px;
  padding: 40px;
  box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
  
  /* Keep it visually balanced */
  max-width: 10000px;
  min-height: 500px;
  
}



.main-content h3 {
  color: #4a3c2a;
  font-size: 1.8rem;
  margin-bottom: 10px;
}

.main-content p {
  color: #6c584c;
  font-size: 1rem;
}

/* Feature cards */
.dashboard-features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 25px;
  margin-top: 30px;
}

.feature-card {
  background-color: #fff8f0;
  border: 1px solid #e2d8c5;
  border-radius: 12px;
  padding: 25px;
  text-align: center;
}



.feature-card i {
  font-size: 2.5rem;
  color: #a98c6d;
  margin-bottom: 10px;
}

.feature-card h4 {
  color: #4a3c2a;
  font-size: 1.2rem;
  margin-bottom: 8px;
}

.feature-card p {
  color: #6c584c;
  font-size: 0.95rem;
}

.order-btn {
      display: flex;
      gap: 25px;
}

.order-btn a {
      color: #111;
      text-decoration: none;
      font-size: 0.85em;
      font-weight: 600;
      border-bottom: 2px solid transparent;
      transition: color 0.3s, border-bottom 0.3s;
}

.order-btn a:hover {
      color: #a98c6d;
      border-bottom: 2px solid #a98c6d;
}

/* Responsive */
@media (max-width: 768px) {
  .dashboard-container {
    flex-direction: center;
    padding: 20px;
  }

  #sidebar {
    width: 100%;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
  }

  .main-content {
    margin-top: 20px;
  }
.order-btn{
        flex-wrap: wrap;
        justify-content: center;
  }
}
</style>

<script>
function toggleDropdown() {
  document.getElementById("profileDropdown").classList.toggle("show");
}
window.onclick = function(event) {
  if (!event.target.closest('.profile-section')) {
    const dropdown = document.getElementById("profileDropdown");
    if (dropdown && dropdown.classList.contains("show")) {
      dropdown.classList.remove("show");
    }
  }
}
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

