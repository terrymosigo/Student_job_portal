<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/config.php'; // Your DB connection

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        /* Navbar Styling - BrighterMonday Style */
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
        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .progress-section {
            background: #0d6efd;
            color: #fff;
            border-radius: 8px;
            padding: 20px;
        }
        .job-card {
            border: 1px solid #dee2e6;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 8px;
        }
        .job-title {
            color: #0d6efd;
            font-weight: bold;
        }
        .badge-remote, .badge-fulltime {
            background: #ffc107;
            color: #000;
            font-size: 0.75rem;
            margin-right: 5px;
        }
    </style>
</head>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light navbar-custom">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="index.php">
                <img src="images/logo.png" alt="Logo">
            </a>

            <!-- Navbar links -->
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="my_application.php">My Job Applications</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">My Job Alerts</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Resource Center
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Career Tips</a></li>
                            <li><a class="dropdown-item" href="#">Guides</a></li>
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
                    <li class="nav-item mx-2">
                        <a href="#" class="btn btn-outline btn-find-job">Find a Job</a>
                    </li>
                 <!-- Profile Icon with Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle profile-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="student_profile.php">Career Profile</a></li>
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
<body>



<!-- Main Content -->
<div class="container mt-4">
    <div class="row">
        <!-- Progress / Profile Completion -->
        <div class="col-md-4">
            <div class="progress-section">
                <h5>36% Complete</h5>
                <p>Complete Your Profile to Get Better Matches</p>
                <ul class="list-unstyled">
                    <li>✔ About Me</li>
                    <li>✔ Upload CV</li>
                    <li>✖ Preferred Location</li>
                    <li>✖ Preferred Job Function</li>
                </ul>
            </div>
        </div>

        <!-- Jobs For You Section -->
        <div class="col-md-8">
            <h4>Jobs For You</h4>

            <?php
            $query = "SELECT jobs.id, jobs.title, jobs.description, jobs.job_type, jobs.location, 
                             users.company_name 
                      FROM jobs
                      JOIN users ON jobs.employer_id = users.id
                      ORDER BY jobs.created_at DESC 
                      LIMIT 5";

            $result = $conn->query($query);

            if ($result->num_rows > 0):
                while ($job = $result->fetch_assoc()):
            ?>
                <div class="job-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                            <small>
                                <?php echo htmlspecialchars($job['company_name']); ?> |
                                <span class="badge badge-remote"><?php echo htmlspecialchars($job['job_type']); ?></span>
                                <span class="badge badge-fulltime"><?php echo htmlspecialchars($job['location']); ?></span>
                            </small>
                        </div>
                        <div>
                            <i class="bi bi-bookmark" style="cursor:pointer;"></i>
                        </div>
                    </div>
                    <p class="mt-2"><?php echo substr(htmlspecialchars($job['description']), 0, 120) . '...'; ?></p>
                    <a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn btn-primary btn-sm">View More</a>
                </div>
            <?php 
                endwhile;
            else:
                echo "<p>No job postings available at the moment.</p>";
            endif;
            ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
