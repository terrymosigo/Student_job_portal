<?php
// Include the database connection from config.php
include('../includes/config.php');

// Fetch Job Trends (for example, jobs posted per month)
$job_trends_query = "SELECT MONTH(created_at) AS month, COUNT(*) AS total_jobs FROM jobs GROUP BY MONTH(created_at)";
$job_trends_result = mysqli_query($conn, $job_trends_query);

// Fetch Application Rates (for example, applications per month)
$applications_query = "SELECT MONTH(applied_at) AS month, COUNT(*) AS total_applications FROM applications GROUP BY MONTH(applied_at)";
$applications_result = mysqli_query($conn, $applications_query);

// Fetch Active Users (active students and employers)
$active_users_query = "SELECT COUNT(DISTINCT student_id) AS total_active_users FROM applications WHERE status = 'accepted'";
$active_users_result = mysqli_query($conn, $active_users_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .container {
            margin-top: 50px;
        }
        .card {
            margin-bottom: 20px;
            margin-left: 270px;
        }
        .table th, .table td {
            text-align: center;
        }
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            background-color: #343a40;
            padding-top: 20px;
            color: white;
        }
        .sidebar a {
            padding: 10px 20px;
            display: block;
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
    </style>
</head>
<body>
<!-- Sidebar Navigation -->
<div class="sidebar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_students.php">Manage Students</a>
    <a href="admin_employers.php">Manage Employers</a>
    <a href="admin_jobs.php">Manage Jobs</a>
    <a href="admin_reports.php">Reports</a>
</div>

<!-- Report Page Content -->
<div class="container">
    <h1 class="text-center">Admin Reports</h1>

    <!-- Job Trends Section -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Job Trends</h5>
            <canvas id="jobTrendsChart"></canvas>
        </div>
    </div>

    <!-- Application Rates Section -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Application Rates</h5>
            <canvas id="applicationRatesChart"></canvas>
        </div>
    </div>

    <!-- Active Users Section -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Active Users</h5>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Total Active Users</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($active_users_result): ?>
                        <tr>
                            <td><?php echo mysqli_fetch_assoc($active_users_result)['total_active_users']; ?></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="1">No data available</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Export Report Buttons -->
<div class="container mt-4">
    <div class="row">
        <div class="col-6">
            <button class="btn btn-primary btn-block">Export to PDF</button>
        </div>
        <div class="col-6">
            <button class="btn btn-success btn-block">Export to CSV</button>
        </div>
    </div>
</div>

<!-- Script for generating charts -->
<script>
    const jobTrendsData = {
        labels: [<?php while ($row = mysqli_fetch_assoc($job_trends_result)) { echo '"' . $row['month'] . '",'; } ?>],
        datasets: [{
            label: 'Jobs Posted per Month',
            data: [<?php mysqli_data_seek($job_trends_result, 0); while ($row = mysqli_fetch_assoc($job_trends_result)) { echo '"' . $row['total_jobs'] . '",'; } ?>],
            borderColor: 'rgba(75, 192, 192, 1)',
            fill: false
        }]
    };

    const applicationRatesData = {
        labels: [<?php while ($row = mysqli_fetch_assoc($applications_result)) { echo '"' . $row['month'] . '",'; } ?>],
        datasets: [{
            label: 'Applications per Month',
            data: [<?php mysqli_data_seek($applications_result, 0); while ($row = mysqli_fetch_assoc($applications_result)) { echo '"' . $row['total_applications'] . '",'; } ?>],
            borderColor: 'rgba(255, 99, 132, 1)',
            fill: false
        }]
    };

    const jobTrendsChart = new Chart(document.getElementById('jobTrendsChart'), {
        type: 'line',
        data: jobTrendsData
    });

    const applicationRatesChart = new Chart(document.getElementById('applicationRatesChart'), {
        type: 'line',
        data: applicationRatesData
    });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

</body>
</html>
