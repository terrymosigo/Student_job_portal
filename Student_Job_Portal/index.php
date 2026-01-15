<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Job Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        footer {
            background-color: #4a4a4a;  /* Dark gray background */
            color: #ffffff;              /* White text */
            padding: 30px 5% 15px;       /* Top/bottom padding with 5% side padding */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            text-align: left;
        }

        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: #2CD4D9;  /* Teal color for headings */
            font-weight: 600;
        }

        .footer-section p, 
        .footer-section a {
            color: #ffffff;
            text-decoration: none;
            line-height: 1.6;
            margin-bottom: 0.5rem;
            display: block;
            font-size: 0.95rem;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .social-icons {
            display: flex;
            gap: 0.8rem;
            margin-top: 1rem;
        }

        .social-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #ffffff;
            color: #4a4a4a;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background-color: #2CD4D9;
            color: #ffffff;
        }

        .copyright {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .footer-content {
                grid-template-columns: 1fr;
            }
        }
        .contact-cta {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: var(--white);
            text-align: center;
            padding: 4rem 5%;
            margin-top: 4rem;
        }
        
        .contact-cta h2 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <a class="navbar-brand" href="index.php">
            <img src="images/logo.png" alt="Logo">
        </a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="cv_builder.php">CV Builder</a></li>
            <li><a href="about_us.html">About us</a></li>
            <li><a href="contact.html">Contact us</a></li>
        </ul>
        <div class="nav-buttons">
            <a href="register.php" class="btn signup">Sign Up</a>
            <a href="login.php" class="btn login">Login</a>
        </div>
    </nav>
    <div id="carouselExample" class="carousel slide">
  
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="images/image1.PNG" class="d-block w-100" alt="Slide 1">
        </div>
           </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var carousel = new bootstrap.Carousel(document.getElementById("carouselExample"), {
        interval: 3000,
        ride: "carousel"
    });
});
</script>

    <!-- Hero Section -->
<style>
.hero {
    background: linear-gradient(90deg, #36d1dc,rgb(13, 75, 211));
    color: white;
    text-align: center;
    padding: 60px 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.hero h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.hero p {
    font-size: 1.2rem;
    margin-bottom: 30px;
}

.hero .btn.explore {
    background-color: #ff6b6b;
    color: white;
    padding: 12px 28px;
    font-size: 1rem;
    border: none;
    border-radius: 25px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.hero .btn.explore:hover {
    background-color: #ff5252;
}
</style>

<header class="hero">
    <h1>Ready to Join Our Community?</h1>
    <p>Whether you're a student looking for meaningful work or an employer seeking talented individuals, we're here to help.</p>
    <a href="login.php" class="btn explore">Explore Jobs</a>
</header>

    
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>StudentWork Connect</h3>
                <p>Bridging the gap between education and employment since 2025.</p>
                <div class="social-icons">
                    <a href="#" class="social-icon">f</a>
                    <a href="#" class="social-icon">in</a>
                    <a href="#" class="social-icon">ig</a>
                    <a href="#" class="social-icon">tw</a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about_us.html">About Us</a></li>
                    <li><a href="login.php">Find Jobs</a></li>
                    <li><a href="regiter_employer.php">For Employers</a></li>
                    <li><a href="#">Resources</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Support</h3>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <p>123 Campus Drive</p>
                <p>Suite 500</p>
                <p>College Town, CT 06520</p>
                <p>info@studentjobportal.com</p>
                <p>(555) 123-4567</p>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2025 studentjobportal Connect. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>