<?php
session_start();
require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | SereniTea</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>

  <!-- CONTACT INFO + FORM -->
<section class="contact-section">
  <h1 class="contact-title">CONTACT US</h1>

  <div class="contact-card">
    <div class="contact-form">
      <h2>We'd love to hear from you!</h2>
      <p>Use the form below to send us a message</p>
      <form method="POST" action="">
        <label for="name">Name<span class="required">*</span></label>
        <input type="text" id="name" name="name" required>

        <label for="contact">Contact Number<span class="required">*</span></label>
        <input type="tel" id="contact" name="contact" required>

        <label for="email">Email<span class="required">*</span></label>
        <input type="email" id="email" name="email" required>

        <label for="message">Message<span class="required">*</span></label>
        <textarea id="message" name="message" rows="4" required></textarea>

        <button type="submit">Send Message</button>
        <script> alert('Message sent! Thank you for reaching out. Have a nice day! :)'); window.location='index.php'; </script>";
      </form>
    </div>

    <div class="contact-image">
      <img src="https://iloveserenitea.com/wp-content/uploads/2020/12/contact-us-image-02.jpg" alt="SereniTea Branch">
    </div>
  </div>
</section>

<?php
require 'footer.php';
?>

