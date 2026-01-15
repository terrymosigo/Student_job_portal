<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Tips</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar-custom { background-color: #b3cde0; border-bottom: 1px solid #8aa6c1; padding: 10px 0; }
        .profile-icon { font-size: 1.8rem; color: white; margin-left: 20px; }
        .job-card { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #fff; }
        .navbar-custom {
            background-color: #b3cde0; /* Pale Blue */
            border-bottom: 1px solid #8aa6c1;
            padding: 10px 0; /* Adds spacing to navbar */
        }

        .navbar-brand {
            margin-right: 20px; /* Spacing between logo and links */
        }

        .navbar-brand img {
            height: 40px; /* Keep navbar height unchanged */
            width: auto;
            transform: scale(2.9); /* Increase logo size */
            display: block; /* Prevent extra spacing */
        }
        .navbar-nav {
            gap: 15px; /* Spaces out nav items */
        }

        .navbar-custom .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 8px 15px; /* Uniform padding */
        }

        .navbar-custom .nav-link:hover {
            color: #f0f0f0 !important; /* Light gray hover */
        }

        /* Styling for "Find a Job" button */
        .navbar-custom .btn-find-job {
            border: 2px solid white;
            color: white;
            font-weight: 500;
            padding: 5px 15px;
            border-radius: 20px; /* Rounded button */
        }

        .navbar-custom .btn-find-job:hover {
            background-color: white;
            color: #b3cde0;
        }

        /* Profile Icon Styling */
        .profile-icon {
            font-size: 1.8rem;
            color: white;
            margin-left: 20px; /* Space between button and icon */
        }

        /* Dropdown Menu Styling */
        .navbar-custom .dropdown-menu {
            background-color: #b3cde0; /* Match navbar */
            border: none;
        }

        .navbar-custom .dropdown-item {
            color: white;
        }

        .navbar-custom .dropdown-item:hover {
            background-color: #8aa6c1; /* Darker blue hover */
        }

        /* No results found styling */
        .no-results {
            padding: 2rem;
            background-color: #f8f9fa;
            border-radius: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light navbar-custom">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
            <img src="images/logo.png" alt="Logo">
        </a>

        <!-- Navbar Toggler for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="my_applications.php">My Job Applications</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">My Job Alerts</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Resource Center
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="career_tips.php">Career Tips</a></li>
                       
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Help Center
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">FAQ</a></li>
                        <li><a class="dropdown-item" href="#">Contact Support</a></li>
                    </ul>
                </li>
                
                <!-- Profile Icon with Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle profile-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="student_profile.php">Career Profile</a></li>
                        <li><a class="dropdown-item" href="preference.php">Job Preferences</a></li>
                        <li><a class="dropdown-item" href="dashboard.php">My Dashboard</a></li>
                        <li><a class="dropdown-item" href="saved_jobs.php">My Saved Jobs</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Career Tips</h1>
        
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Resume Writing Tips</h5>
                <p class="card-text">Ensure your resume is clear, concise, and tailored to the job you are applying for. Highlight your skills and achievements.</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Job Searching Strategies</h5>
                <p class="card-text">Use multiple job boards, networking events, and career fairs to increase your chances of finding the right job.</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Interview Preparation</h5>
                <p class="card-text">Practice common interview questions, research the company, and dress appropriately for the job you are applying for.</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Career Growth</h5>
                <p class="card-text">Continue learning by taking online courses, attending workshops, and seeking mentorship to advance in your career.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
