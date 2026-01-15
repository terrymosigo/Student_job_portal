<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect users who are not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit();
    }
}

// Logout function
function logout() {
    session_unset(); // Unset session variables
    session_destroy(); // Destroy session
    header("Location: ../login.php");
    exit();
}
?>
