<style>
/* ==========================================================
   FOOTER
   ========================================================== */
.footer {
  background-color: #f7f2e9;
  color: #111;
  padding: 40px 8% 20px;
  font-family: Arial, sans-serif;
}

.footer-container,
.footer-bottom {
  background-color: #f7f2e9;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
  gap: 40px;
}

.footer-logo img {
  width: 140px;
  height: auto;
  margin-bottom: 12px;
}

.footer-column {
  display: flex;
  flex-direction: column;
  min-width: 150px;
}

.footer-column h3 {
  font-size: 1em;
  margin-bottom: 10px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.footer-column a {
  color: #111;
  text-decoration: none;
  margin-bottom: 6px;
  font-size: 0.9em;
  transition: color 0.3s;
}

.footer-column a:hover {
  text-decoration: underline;
  color: #000;
}

.footer hr {
  border: 0;
  border-top: 1px solid rgba(0, 0, 0, 0.25);
  margin: 25px 0;
}

.footer-bottom {
  text-align: center;
  font-size: 0.85em;
  padding-top: 10px;
}

.footer-bottom a {
  color: #111;
  text-decoration: none;
  margin: 0 5px;
}

.footer-bottom a:hover {
  text-decoration: underline;
}

/* ===== Floating Buttons (Scroll + Back) ===== */
.footer-floating-buttons {
  position: fixed;
  bottom: 20px;
  right: 25px;
  display: flex;
  gap: 15px;
  z-index: 1000;
}

.scroll-button,
.back-button {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 2em;
  color: #9c7c57;
  transition: transform 0.3s, color 0.3s;
}

.scroll-button:hover,
.back-button:hover {
  transform: scale(1.1);
  color: #6f5436;
}
</style>

<!-- ===== FOOTER ===== -->
<footer class="footer">
  <div class="footer-container">
    <!-- Logo -->
    <div class="footer-logo">
      <a href="index.php">
        <img src="logo/SereniTea_Logo.png" alt="SereniTea Logo">
      </a>
    </div>

    <!-- Our Company -->
    <div class="footer-column">
      <h3>Our Company</h3>
      <a href="ourstory.php">Our Story</a>
      <a href="storelocator.php">Store Locator</a>
    </div>

    <!-- Services -->
    <div class="footer-column">
      <h3>Services</h3>
      <a href="menu.php">Menu</a>
    </div>

    <!-- Customer Care -->
    <div class="footer-column">
      <h3>Customer Care</h3>
      <a href="contactus.php">Contact Us</a>
      <a href="faqs.php">FAQs</a>
    </div>
  </div>

  <hr>

  <div class="footer-bottom">
    <p>© 2025 SereniTea | <a href="privacy.php">Privacy Policy</a> | <a href="terms.php">Terms & Conditions</a></p>
  </div>
</footer>

<!-- Floating Buttons (Scroll + Back) -->
<div class="footer-floating-buttons">
  <button class="back-button" onclick="goBack()">
    <i class="bi bi-arrow-left-circle-fill"></i>
  </button>

  <button id="scrollButton" class="scroll-button">
    <i class="bi bi-arrow-up-circle-fill"></i>
  </button>
</div>

<script>
  const scrollButton = document.getElementById("scrollButton");

  window.onscroll = function() {
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
      scrollButton.style.display = "block";
    } else {
      scrollButton.style.display = "none";
    }
  };

  scrollButton.addEventListener("click", () => {
    window.scrollTo({
      top: 0,
      behavior: "smooth"
    });
  });

  function goBack() {
    if (document.referrer) {
      history.back();
    } else {
      window.location.href = "userdashboard.php"; // fallback page
    }
  }
</script>
