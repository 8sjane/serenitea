<?php 
require 'header.php';
require 'connect.php';

// Fetch store status
$statQuery = mysqli_query($con, "SELECT status FROM store_status WHERE id = 1");
$statRow = mysqli_fetch_assoc($statQuery);
$storeStatus = $statRow['status'] ?? "Open";

?>
<!-- HERO SECTION -->
<section class="hero-section">
  <div class="store-status-badge 
    <?php 
      if ($storeStatus == 'Open') echo 'open';
      elseif ($storeStatus == 'On Vacation') echo 'vacation';
      else echo 'closed';
    ?>">
    <?= htmlspecialchars($storeStatus) ?>
  </div>

  <img src="logo/SereniTea_Logo.png" alt="SereniTea Logo">
</section>



<!-- ===== MENU SECTION ===== -->
<section class="menu-section">
  <div class="menu-content">
    <div class="menu-image">
      <img src="photos\menusample.jpg"  alt="Serenitea Menu Drink">
    </div>
    <div class="menu-text">
      <h2>Menu</h2>
      <p>
        Find the perfect blend of tea and flavor. Explore our wide range of milk teas,
        fruit teas, and signature Serenitea beverages.
      </p>
      <button class="btn" onclick="window.location.href='ordermenu.php'">View Menu</button>
    </div>
  </div>
</section>


<!-- ===== PROMOS & ANNOUNCEMENTS ===== -->
<section class="promo-announcement-section">
  <div class="section-header">
    <h2>Promos & Announcements</h2>
    <p>Stay updated with our latest offers and events!</p>
  </div>

  <div class="promo-ann-row">
    <!-- PROMO BOX (LEFT) -->
    <div class="promo-box">
      <h3>Exciting Promos</h3>
      <p>Check out our current discounts, bundles, and special offers!</p>
      <div class="promo-images">
        <img src="products/promo.jpg" alt="Promo 1">
        <img src="products/b1t1.jpg" alt="Promo 2">
        <img src="products/series.jpg" alt="Promo 3">
      </div>
    </div>

    <!-- ANNOUNCEMENT BOX (RIGHT) -->
    <div class="announcement-box">
      <h3>Latest Announcements</h3>
      <p>Stay informed about store openings, new items, and events.</p>
      <div class="announcement-images">
        <img src="products\announcement.jpg" alt="Announcement 1">
        <img src="products\series.jpg" alt="Announcement 2">
        <img src="products\series1.jpg" alt="Announcement 3">
      </div>
    </div>
  </div>
</section>


<!-- ===== HAVE A MOMENT OF SERENITEA (GALLERY) ===== -->
<section class="moment-section section-light">
  <div class="section-header">
    <h2>Have a Moment of SereniTea</h2>
    <p>A collage of people, drinks, and cozy SereniTea moments.</p>
  </div>

  <div class="moment-collage">
  <div class="media-box"><img src="photos\gallery.jpg" alt=""></div>
  <div class="media-box"><img src="photos\gallery1.jpg" alt=""></div>
  <div class="media-box"><img src="photos\gallery2.jpg" alt=""></div>
  <div class="media-box"><img src="photos\gallery3.jpg" alt=""></div>
  <div class="media-box"><img src="photos\gallery.jpg" alt=""></div>
  <div class="media-box"><img src="photos\gallery1.jpg" alt=""></div>
  <div class="media-box"><img src="photos\gallery2.jpg" alt=""></div>
  <div class="media-box"><img src="photos\gallery3.jpg" alt=""></div>
    <div class="footer-bottom">
      <div class="social-icons">
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-twitter-x"></i></a>
        <a href="#"><i class="bi bi-tiktok"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- ===== ABOUT SERENITEA ===== -->
<section class="about-section section-accent">
  <div class="about-content">
    <div class="media-box">
      <img src="photos\serenity.jpg" alt="SereniTea" />
    </div>
    <div class="text">
      <h2>About SereniTea</h2>
      <p>Founded in 2008, SereniTea brought authentic Taiwanese tea culture to the Philippines. Each cup is crafted for serenity and delight — a moment to savor.</p>
      <button class="btn" onclick="window.location.href='aboutus.php'">LEARN MORE</button>
    </div>
  </div>
</section>



<?php 
require 'footer.php';
?>
