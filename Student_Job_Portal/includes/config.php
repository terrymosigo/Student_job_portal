<?php

// Define database credentials
$host = "localhost";   // Change if using a different host
$user = "root";        // Default XAMPP user
$pass = "";            // Default XAMPP has no password
$dbname = "jobportal"; // Your database name

// Create a database connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character encoding to avoid issues with special characters
$conn->set_charset("utf8");

// Uncomment below to check if the connection is successful
// echo "Connected successfully";
?>
