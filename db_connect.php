<?php
$servername = "localhost";
$username = "root";   // default XAMPP username
$password = "";       // default XAMPP password is empty
$database = "student_information_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
