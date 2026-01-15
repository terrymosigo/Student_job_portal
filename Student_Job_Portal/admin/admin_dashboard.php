<?php
// Include the database connection from config.php
include('../includes/config.php');

// Fetch all employers
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);

// Check for query error
if (!$result) {
    die("Error fetching employers: " . mysqli_error($conn));
}

// Handle actions (approve, suspend)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $employer_id = $_GET['id'];
    $action = $_GET['action'];

    // Approve employer
    if ($action == 'approve') {
        $approve_query = "UPDATE users SET approved = 1 WHERE id = $employer_id";
        mysqli_query($conn, $approve_query);
    }

    // Suspend employer
    if ($action == 'suspend') {
        $suspend_query = "UPDATE users SET suspended = 1 WHERE id = $employer_id";
        mysqli_query($conn, $suspend_query);
    }

    // Redirect to prevent resubmission of the form
    header("Location: admin_employers.php");
    exit;
}

// Fetch total students, employers, jobs, and applications
$total_students_query = "SELECT COUNT(*) AS total_students FROM students";
$total_students_result = mysqli_query($conn, $total_students_query);
$total_students = mysqli_fetch_assoc($total_students_result)['total_students'];

$total_employers_query = "SELECT COUNT(*) AS total_employers FROM users";
$total_employers_result = mysqli_query($conn, $total_employers_query);
$total_employers = mysqli_fetch_assoc($total_employers_result)['total_employers'];

$total_jobs_query = "SELECT COUNT(*) AS total_jobs FROM jobs";
$total_jobs_result = mysqli_query($conn, $total_jobs_query);
$total_jobs = mysqli_fetch_assoc($total_jobs_result)['total_jobs'];

$total_applications_query = "SELECT COUNT(*) AS total_applications FROM applications";
$total_applications_result = mysqli_query($conn, $total_applications_query);
$total_applications = mysqli_fetch_assoc($total_applications_result)['total_applications'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Employers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            margin-top: 50px;
        }

        .table th, .table td {
            text-align: center;
        }

        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            background-color: #343a40;
            padding-top: 20px;
            padding-left: 20px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .content {
            margin-left: 280px;
        }

        .navbar {
            background-color: #007bff;
        }

        .navbar a {
            color: white;
            font-size: 18px;
        }

        .card-deck .card {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-white"><a href="admin_dashboard.php">Admin Dashboard</a></h4>
        <a href="admin_students.php">Manage Students</a>
        <a href="admin_employers.php">Manage Employers</a>
        <a href="admin_jobs.php">Manage Jobs</a>
        <a href="admin_applications.php">Manage Applications</a>
        <a href="admin_reports.php">Reports</a>
    </div>

    <!-- Content Area -->
    <div class="content">
        

        <div class="container">
            <h1 class="text-center">Dashboard</h1>

            <!-- Stats Cards -->
            <div class="card-deck">
                <div class="card text-white bg-primary">
                    <div class="card-header">Total Students</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $total_students; ?></h5>
                    </div>
                </div>
                <div class="card text-white bg-success">
                    <div class="card-header">Total Employers</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $total_employers; ?></h5>
                    </div>
                </div>
                <div class="card text-white bg-info">
                    <div class="card-header">Total Jobs</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $total_jobs; ?></h5>
                    </div>
                </div>
                <div class="card text-white bg-warning">
                    <div class="card-header">Total Applications</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $total_applications; ?></h5>
                    </div>
                </div>
            </div>

            
        </div>
    </div>
</body>
</html>
