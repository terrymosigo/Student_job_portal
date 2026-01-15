<?php
session_start();
include 'includes/config.php';

// Ensure user is logged in
if (!isset($_SESSION['employer_id']) && !isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Identify user type and set redirect path
if (isset($_SESSION['employer_id'])) {
    $user_id = $_SESSION['employer_id'];
    $table = "users"; // Employer table
    $redirect_page = "employer_dashboard.php"; // Redirect for employers
} elseif (isset($_SESSION['student_id'])) {
    $user_id = $_SESSION['student_id'];
    $table = "students"; // Student table
    $redirect_page = "student_dashboard.php"; // Redirect for students
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch existing password hash from database
    $query = "SELECT password FROM $table WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        die("User not found.");
    }

    $hashed_password = $row['password'];

    // Verify old password
    if (!password_verify($old_password, $hashed_password)) {
        $error = "Old password is incorrect!";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match!";
    } else {
        // Hash new password
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update password in database
        $update_query = "UPDATE $table SET password = ? WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("si", $new_hashed_password, $user_id);

        if ($stmt->execute()) {
            // Redirect to respective dashboard after success
            header("Location: $redirect_page?password_updated=success");
            exit();
        } else {
            $error = "Error updating password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Change Password</h2>
        <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
        
        <form method="POST">
            <div class="mb-3">
                <label>Old Password</label>
                <input type="password" name="old_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Password</button>
        </form>
    </div>
</body>
</html>
