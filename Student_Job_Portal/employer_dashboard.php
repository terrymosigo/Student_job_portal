<?php
session_start();
if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/config.php';

// Get employer's ID
$employer_id = $_SESSION['employer_id'];

// Count jobs posted by the employer
$query_jobs = "SELECT COUNT(*) AS job_count FROM jobs WHERE employer_id = ?";
$stmt = $conn->prepare($query_jobs);
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result_jobs = $stmt->get_result();
$row_jobs = $result_jobs->fetch_assoc();
$job_count = $row_jobs['job_count'];

// Count applications for the posted jobs
$query_applications = "SELECT COUNT(*) AS application_count FROM applications WHERE job_id IN (SELECT id FROM jobs WHERE employer_id = ?)";
$stmt = $conn->prepare($query_applications);
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result_applications = $stmt->get_result();
$row_applications = $result_applications->fetch_assoc();
$application_count = $row_applications['application_count'];

// Count pending reviews (applications with status = 'pending')
$query_pending = "SELECT COUNT(*) AS pending_count FROM applications WHERE job_id IN (SELECT id FROM jobs WHERE employer_id = ?) AND status = 'pending'";
$stmt = $conn->prepare($query_pending);
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result_pending = $stmt->get_result();
$row_pending = $result_pending->fetch_assoc();
$pending_count = $row_pending['pending_count'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background:rgb(238, 217, 193);
        }
        .sidebar {
            height: 100vh;
            background-color:rgb(1, 3, 7);
            padding-top: 20px;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 15px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background:rgb(130, 245, 22);
        }
        .navbar-custom {
            background-color: #0d6efd;
        }
        .navbar-custom .nav-link, .navbar-custom .navbar-brand {
            color: #fff;
        }
        .navbar-custom .nav-link:hover {
            color: #dcdcdc;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: 0.3s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .dropdown-menu a:hover {
            background: #f8f9fa;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="employer_dashboard.php">Employer Panel</a>
            <div class="ms-auto d-flex align-items-center">
                <a class="nav-link me-3 text-white" href="employer_dashboard.php">Dashboard</a>
                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <a class="btn btn-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo $_SESSION['employer_name']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile_settings.php">Profile Settings</a></li>
                        
                        <li><a class="dropdown-item text-danger" href="change_password.php">Change Password</a></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
     <!-- Display Password Change Success Message -->
     <?php if (isset($_GET['password_updated']) && $_GET['password_updated'] == 'success') { ?>
            <div class="alert alert-success">Password updated successfully!</div>
        <?php } ?>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 sidebar">
                <a href="post_job.php">Post a Job</a>
                <a href="my_jobs.php">Manage Jobs</a>
                <a href="view_applicant.php">View Applicants</a>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-4 py-4">
                <h2>Welcome, <?php echo $_SESSION['employer_name']; ?>!</h2>
                <div class="row mt-4 g-4">
                    <div class="col-md-4">
                        <div class="card p-4 text-center">
                            <h5><a href="my_jobs.php" class="stretched-link text-decoration-none">Jobs Posted</a></h5>
                            <p><?php echo $job_count; ?> Jobs</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p-4 text-center">
                            <h5>Applications Received</h5>
                            <p><?php echo $application_count; ?> Applications</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p-4 text-center">
                            <h5>Pending Reviews</h5>
                            <p><?php echo $pending_count; ?> Pending</p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Optional Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>

</html>
