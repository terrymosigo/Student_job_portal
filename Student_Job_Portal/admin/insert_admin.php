<?php
require 'includes/config.php';

$password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT INTO admins (username, email, password) VALUES ('admin', 'admin@example.com', '$password')";

if ($conn->query($sql)) {
    echo "Admin created successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>
