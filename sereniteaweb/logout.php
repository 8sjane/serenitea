<?php
session_start();
unset($_SESSION['cart']);
session_destroy();
header("Location: login.php");


echo "<script>
  alert('You have been logged out.');
  window.location = 'myaccount.php';
</script>";
exit;
?>
