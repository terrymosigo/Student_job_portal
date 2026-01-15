<?php
// Include the database connection from config.php
include('../includes/config.php');

// Fetch all job applications with student and job details
$query = "SELECT a.id, s.first_name, s.last_name, s.email, j.title AS job_title, a.status, a.applied_at, a.resume, a.cover_letter
          FROM applications a
          JOIN students s ON a.student_id = s.id
          JOIN jobs j ON a.job_id = j.id
          ORDER BY a.applied_at DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching applications: " . mysqli_error($conn));
}

// Handle actions (accept, reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $application_id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'accept') {
        $update_query = "UPDATE applications SET status = 'accepted' WHERE id = $application_id";
    } elseif ($action == 'reject') {
        $update_query = "UPDATE applications SET status = 'rejected' WHERE id = $application_id";
    }
    
    if (isset($update_query)) {
        mysqli_query($conn, $update_query);
        header("Location: admin_applications.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container { margin-top: 50px; }
        .table th, .table td { text-align: center; }
        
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
     <!-- Sidebar -->
     <div class="sidebar">
        <h4 class="text-white"><a href="admin_dashboard.php">Admin Dashboard</a></h4>
        <a href="admin_students.php">Manage Students</a>
        <a href="admin_employers.php">Manage Employers</a>
        <a href="admin_jobs.php">Manage Jobs</a>
        <a href="admin_applications.php">Manage Applications</a>
    </div>
    <div class="container">
        <h1 class="text-center">Manage Job Applications</h1>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Applicant</th>
                    <th>Email</th>
                    <th>Job Title</th>
                    <th>Status</th>
                    <th>Applied On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['job_title']; ?></td>
                        <td>
                            <span class="badge bg-<?php echo ($row['status'] == 'accepted') ? 'success' : (($row['status'] == 'rejected') ? 'danger' : 'warning'); ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row['applied_at'])); ?></td>
                        <td>
                            <a href="admin_applications.php?action=accept&id=<?php echo $row['id']; ?>" class="btn btn-success">Accept</a>
                            <a href="admin_applications.php?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-danger">Reject</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
