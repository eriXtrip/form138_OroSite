<?php
// Database connection configuration
$servername = "localhost";  // Replace with your server name if not localhost
$username = "root";         // Replace with your MySQL username
$password = "";             // Replace with your MySQL password
$dbname = "form_138";  // Replace with your database name

// Create a new MySQL connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

return $conn;
?>