<?php  
	$con = new mysqli("localhost", "root", "", "serenitea_db");

	if (!$con) {
		die("Database connection failed: " . mysqli_connect_error());
	}
?>