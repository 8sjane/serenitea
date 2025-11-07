<?php
session_start();
require 'userdash.php';
?> 

<!-- ===== MAIN CONTENT ===== -->
  <div class="main-content">  
      <h3>Welcome, <?= htmlspecialchars($username) ?>!</h3>
      <p>Here’s your personal dashboard — view your orders, update account details, and manage your saved addresses.</p>

      <div class="dashboard-features">
          <div class="feature-card">
              <i class="bi bi-cart-check"></i>
              <h4>My Orders</h4>
              <p>View your recent orders, delivery progress, and order history.</p>
          </div>

          <div class="feature-card">
              <i class="bi bi-cart"></i>
              <h4>My Cart</h4>
              <p>View what's on your cart, favorites, and wishlist.</p>
          </div>

          <div class="feature-card">
              <i class="bi bi-book"></i>
              <h4>Menu</h4>
              <p>Find the right beverage and snack for you. You may check out our complete line of products here.</p>
          </div>

          <div class="feature-card">
              <i class="bi bi-download"></i>
              <h4>Order History</h4>
              <p>View all your order history/saved receipts here.</p>
          </div>

          <div class="feature-card">
              <i class="bi bi-person"></i>
              <h4>Account Setting</h4>
              <p>Update your profile, change your email, or edit your password.</p>
          </div>
      </div>
    </div>
  </div>

<?php require 'footer.php'; ?>

<style>
.dashboard-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.feature-card {
    background-color: #fffaf3;
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.feature-card i {
    font-size: 2.5rem;
    color: #a98c6d;
    margin-bottom: 10px;
}

.feature-card h4 {
    font-size: 1.2rem;
    margin-bottom: 8px;
}

.feature-card p {
    font-size: 0.9rem;
    color: #6c584c;
}

@media (max-width: 768px) {
    .dashboard-features {
        grid-template-columns: 1fr;
    }
}
</style>