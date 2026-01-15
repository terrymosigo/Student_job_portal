<?php

session_start();
include 'includes/config.php'; // Database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $terms = isset($_POST['terms']) ? 1 : 0;
    $user_type = 'employer'; // Set default user type

    if (empty($first_name) || empty($last_name) || empty($email) || empty($_POST['password'])) {
        $error = 'All fields are required.';
    } elseif (!$terms) {
        $error = 'You must agree to the Terms of Service.';
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email is already registered!";
        } else {
            // Insert employer into users table
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, user_type) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $first_name, $last_name, $email, $password, $user_type);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = 'Registration successful. Please log in.';
                header("Location: login.php");
                exit;
            } else {
                $error = 'Error in registration. Try again.';
            }
        }
        $stmt->close(); // Close statement
    }
}

$conn->close(); // Close database connection
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .register-container { max-width: 500px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
        .register-container h2 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <h2>Sign up for free</h2>
            <form action="" method="POST">
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Work Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="terms" class="form-check-input" required>
                    <label class="form-check-label">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
                </div>
                <button type="submit" class="btn btn-dark w-100">Create account</button>
            </form>
            <p class="mt-3 text-center">Already have an account? <a href="login.php">Log in</a></p>
        </div>
    </div>
</body>
</html>
