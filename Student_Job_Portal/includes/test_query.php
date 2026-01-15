<?php
// Include the database connection
include('../includes/config.php');

// Test query for total students
$query = "SELECT COUNT(*) AS total_students FROM students";
$result = mysqli_query($conn, $query);

// Check if query is successful
if (!$result) {
    die("Error executing query: " . mysqli_error($conn));
} else {
    echo "Query executed successfully"; // Debugging line
}

// Fetch the result
$data = mysqli_fetch_assoc($result);
echo "Total Students: " . $data['total_students']; // Display the result
?>
