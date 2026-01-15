<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Job Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .register-container {
            max-width: 900px;
            margin: 50px auto;
            text-align: center;
        }
        .register-box {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: #fff;
            transition: 0.3s;
        }
        .register-box:hover {
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
   <!-- Navigation Bar -->
   <nav class="navbar">
   <a class="navbar-brand" href="index.php">
            <img src="images/logo.png" alt="Logo">
        </a></div>
        <ul class="nav-links">
            <li><a href="#">CV Builder</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Contact.html</a></li>
        </ul>
        <div class="nav-buttons">
            
            <a href="login.php" class="btn login">Login</a>
        </div>
    </nav>

    <!-- Registration Selection -->
    <div class="container register-container">
        <h2>Create your Account</h2>
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="register-box">
                  
                    <h4>Student</h4>
                    <p>Are you looking for flexible job that aligns with your skills? Sign up as a job seeker.</p>
                    <a href="register_seeker.php" class="btn btn-danger">Sign up as seeker</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="register-box">
                    
                    <h4>Employer</h4>
                    <p>Are you looking for quality candidates? Sign up as an employer.</p>
                    <a href="register_employer.php" class="btn btn-danger">Sign up as employer</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
