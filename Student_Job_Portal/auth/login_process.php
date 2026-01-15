<?php
session_start();
include('config.php'); // Include your database connection file

if (isset($_POST['login'])) {
    // Retrieve form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Create a query to check if the email exists in the database
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Store user data in session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type']; // e.g., student or employer

            // Redirect based on user type (either to a student or employer dashboard)
            if ($user['user_type'] == 'student') {
                header("Location: student_dashboard.php");
            } else if ($user['user_type'] == 'employer') {
                header("Location: employer_dashboard.php");
            }
            exit();
        } else {
            // Password incorrect
            echo "Invalid password. Please try again.";
        }
    } else {
        // Email not found
        echo "No user found with that email address.";
    }
}
?>
