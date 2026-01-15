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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Employers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 50px;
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
    <h1 class="text-center">Manage Employers</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['approved'] ? 'Approved' : 'Pending'; ?></td>
                    <td>
                        <?php if (!$row['approved']): ?>
                            <a href="admin_employers.php?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-success">Approve</a>
                        <?php endif; ?>
                        <a href="admin_employers.php?action=suspend&id=<?php echo $row['id']; ?>" class="btn btn-warning">Suspend</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
