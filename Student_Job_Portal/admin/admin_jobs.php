<?php
// Include the database connection from config.php
include('../includes/config.php');

// Fetch job listings with employer details
$query = "SELECT jobs.*, users.company_name 
          FROM jobs 
          JOIN users ON jobs.employer_id = users.id";
$result = mysqli_query($conn, $query);

// Check for query error
if (!$result) {
    die("Error fetching jobs: " . mysqli_error($conn));
}

// Handle actions (delete only)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $job_id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'delete') {
        $delete_query = "DELETE FROM jobs WHERE id = $job_id";
        mysqli_query($conn, $delete_query);
    }

    // Redirect to prevent form resubmission
    header("Location: admin_jobs.php");
    exit;
}
?>

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Job Listings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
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
        .container {
            margin-left: 270px;
            margin-top: 50px;
        }
        .table th, .table td {
            text-align: center;
        }
    </style>
</head>
<body>

<!-- Sidebar Navigation -->
<div class="sidebar">
    <h4 class="text-center">Admin Panel</h4>
    <a href="admin_students.php">Manage Students</a>
    <a href="admin_employers.php">Manage Employers</a>
    <a href="admin_jobs.php" class="bg-primary">Manage Jobs</a>
</div>

<div class="container">
    <h1 class="text-center">Manage Job Listings</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Company</th>
                <th>Posted By</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo isset($row['company_name']) ? $row['company_name'] : 'N/A'; ?></td>
            <td><?php echo $row['employer_id']; ?></td>
            <td><?php echo isset($row['status']) ? ucfirst($row['status']) : 'Pending'; ?></td>
            <td>
                <?php if (!isset($row['status']) || $row['status'] != 'approved'): ?>
                    <a href="admin_jobs.php?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Approve</a>
                <?php endif; ?>
                <?php if (!isset($row['status']) || $row['status'] != 'rejected'): ?>
                    <a href="admin_jobs.php?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Reject</a>
                <?php endif; ?>
                <a href="admin_jobs.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this job?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>
    </table>
</div>

</body>
</html>
