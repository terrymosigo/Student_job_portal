<?php
session_start();
require_once "includes/config.php"; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Search in both students and users tables using UNION
    $sql = "
        SELECT id, password, first_name, 'student' AS user_type FROM students WHERE email = ?
        UNION
        SELECT id, password, first_name, 'employer' AS user_type FROM users WHERE email = ?
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error in query preparation: " . $conn->error);
    }

    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Verify password securely
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['first_name'];
        $_SESSION['user_type'] = $user['user_type'];

        if ($user['user_type'] === "student") {
            $_SESSION['student_id'] = $user['id'];
            $_SESSION['student_name'] = $user['first_name'];
            header("Location: student_dashboard.php");
        } else {
            $_SESSION['employer_id'] = $user['id'];
            $_SESSION['employer_name'] = $user['first_name'];
            header("Location: employer_dashboard.php");
        }
        exit();
    } else {
        $_SESSION['error'] = "Invalid email or password.";
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #007bff;
    padding: 15px 50px;
    color: white;
}

.logo {
    font-size: 24px;
    font-weight: bold;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 20px;
}

.nav-links li {
    display: inline;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 18px;
}

.nav-buttons {
    display: flex;
    gap: 15px;
}
.navbar-brand {
    height: 60px; /* Match your navbar height */
  width: 150px; /* Set a fixed width for logo area */
  overflow: visible; /* Let the logo extend outside its container */
  position: relative; /* Create positioning context */   
}
.navbar-brand img{
    height: 130px; /* Larger than the navbar height */
  width: auto; /* Maintain aspect ratio */
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
 }
.btn {
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 5px;
}

.signup {
    background: white;
    color: #007bff;
    border: 2px solid white;
}

.login {
    background: #ff9800;
    color: white;
}
        .login-container { max-width: 400px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
        .login-container h2 { text-align: center; margin-bottom: 20px; }
        .social-login { display: flex; justify-content: space-between; }
        .social-btn { width: 48%; padding: 10px; border: 1px solid #ccc; text-align: center; border-radius: 5px; cursor: pointer; }
        .social-btn img { width: 20px; margin-right: 8px; }
        .divider { text-align: center; margin: 15px 0; font-weight: bold; }
        .password-wrapper { position: relative; }
        .password-wrapper input { width: 100%; padding-right: 40px; }
        .toggle-password { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; }
        .btn-orange { background-color: orange; border: none; color: white; padding: 10px; width: 100%; border-radius: 5px; }
    </style>
</head>
<body>
      <!-- Navigation Bar -->
      <nav class="navbar">
      <a class="navbar-brand" href="index.php">
            <img src="images/logo.png" alt="Logo">
        </a></div>
        <ul class="nav-links">
            <li><a href="cv_builder.php">CV Builder</a></li>
            <li><a href="about_us.htm">about us </a></li>
            <li><a href="Contact.html">contact </a></li>
        </ul>
        <div class="nav-buttons">
            <a href="register.php" class="btn signup">Sign Up</a>
            <a href="login.php" class="btn login">Login</a>
        </div>
    </nav>
    <div class="container">
        <div class="login-container">
            <h2>Login</h2>

            <div class="social-login">
                <div class="social-btn" onclick="alert('Google Login')">
                    <img src="images/google.png" alt="Google"> Google
                </div>
                <div class="social-btn" onclick="alert('LinkedIn Login')">
                    <img src="images/linkendin.png" alt="LinkedIn"> LinkedIn
                </div>
            </div>

            <div class="divider">OR</div>

            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php } ?>

            <form action="login.php" method="post">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>

                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                    <span class="toggle-password" onclick="togglePassword()">👁️</span>
                </div>

                <button type="submit" class="btn-orange mt-3">LOGIN</button>
            </form>

            <p class="mt-3 text-center">
                <a href="forgot_password.php">Forgot your password?</a>
            </p>
            <p class="text-center">
                Not a member yet? <a href="register.php">Sign up Now</a>
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }
    </script>
</body>
</html>
