<?php
session_start();
include 'includes/config.php';

// Ensure employer is logged in
if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $application_id = $_POST['application_id'];
    $status = $_POST['status'];

    // Validate status
    $valid_statuses = ['pending', 'accepted', 'rejected'];
    if (!in_array($status, $valid_statuses)) {
        die("Invalid status value.");
    }

    // Update query
    $sql = "UPDATE applications SET status = ? WHERE id = ?";
    
    // Prepare the statement
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $conn->error); // Debugging error message
    }

    // Bind parameters
    $stmt->bind_param("si", $status, $application_id);

    // Execute query
    if ($stmt->execute()) {
        $_SESSION['message'] = "Application status updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating status: " . $stmt->error;
    }

    // Close statement and redirect
    $stmt->close();
    $conn->close();
    header("Location: view_applicant.php");
    exit();
}
?>
