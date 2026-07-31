<?php
$servername = "localhost";
$username = "root"; // Default username for XAMPP
$password = "YOUR_PASSWORD";     // Default password for XAMPP
$dbname = "parking_system";

$con = mysqli_connect($servername, $username, $password, $dbname);
//$con = mysqli_connect("localhost", "root", "", "parking_system");

// Check connection
if (!$con) {     
	die("Connection failed: " .mysqli_error($con));
}
?>
