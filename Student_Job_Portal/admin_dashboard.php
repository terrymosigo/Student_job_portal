<?php
// Include the database connection from config.php
include('../includes/config.php');

// Function to execute query and check for errors
function execute_query($conn, $query) {
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die('Error executing query: ' . $query . ' - ' . mysqli_error($conn));  // Print the query and the error message
    }
    return $result;
}

// Fetch total students
$students_query = "SELECT COUNT(*) AS total_students FROM students";
$students_result = execute_query($conn, $students_query);

// Fetch total employers (users)
$employers_query = "SELECT COUNT(*) AS total_employers FROM users"; // No need for WHERE clause since all are employers
$employers_result = execute_query($conn, $employers_query);

// Fetch total jobs
$jobs_query = "SELECT COUNT(*) AS total_jobs FROM jobs";
$jobs_result = execute_query($conn, $jobs_query);

// Fetch total applications
$applications_query = "SELECT COUNT(*) AS total_applications FROM applications";
$applications_result = execute_query($conn, $applications_query);

// Fetch data from the result set
$students_data = mysqli_fetch_assoc($students_result);
$employers_data = mysqli_fetch_assoc($employers_result);
$jobs_data = mysqli_fetch_assoc($jobs_result);
$applications_data = mysqli_fetch_assoc($applications_result);
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container my-4">
        <h2 class="text-center mb-4">Admin Dashboard</h2>

        <div class="row">
            <!-- Total Students -->
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Total Students</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $students_data['total_students'] ?></h4>
                    </div>
                </div>
            </div>

            <!-- Total Employers (Users) -->
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Total Employers (Users)</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $employers_data['total_employers'] ?></h4>
                    </div>
                </div>
            </div>

            <!-- Total Jobs -->
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-header">Total Jobs</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $jobs_data['total_jobs'] ?></h4>
                    </div>
                </div>
            </div>

            <!-- Total Applications -->
            <div class="col-md-3">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-header">Total Applications</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $applications_data['total_applications'] ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="row">
            <div class="col-md-12">
                <canvas id="dashboardChart" height="400"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Chart.js code
        const ctx = document.getElementById('dashboardChart').getContext('2d');
        const dashboardChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Students', 'Employers', 'Jobs', 'Applications'],
                datasets: [{
                    label: 'System Activity',
                    data: [<?= $students_data['total_students'] ?>, <?= $employers_data['total_employers'] ?>, <?= $jobs_data['total_jobs'] ?>, <?= $applications_data['total_applications'] ?>],
                    backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545'],
                    borderColor: ['#007bff', '#28a745', '#ffc107', '#dc3545'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
