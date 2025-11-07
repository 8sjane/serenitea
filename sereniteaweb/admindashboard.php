<?php
session_start(); 
require 'admindash.php'; ?> 

<!-- ===== MAIN CONTENT ===== -->
  <div class="main-content">
      <h3>Welcome, <?= htmlspecialchars($username) ?>!</h3>
      <p>Here’s your personal dashboard — manage orders, manage users, manage payments, and change store status.</p>

      <div class="dashboard-features">
          <div class="feature-card">
              <i class="bi bi-cart-check"></i>
              <h4>Manage orders</h4>
              <p>View your recent orders, delivery progress, and order history.</p>
          </div>

          <div class="feature-card">
              <i class="bi bi-heart"></i>
              <h4>Manage Menu</h4>
              <p>View your favorites and wishlist.</p>
          </div>

          <div class="feature-card">
              <i class="bi bi-geo-alt"></i>
              <h4>Manage users</h4>
              <p>Manage your delivery addresses for quicker checkout.</p>
          </div>

          <div class="feature-card">
              <i class="bi bi-download"></i>
              <h4>Store status</h4>
              <p>Update your profile, change your email, or edit your password.</p>
          </div>
      </div>
  </div>
</div><!-- Sidebar navigation -->

<?php require 'footer.php'; ?>
