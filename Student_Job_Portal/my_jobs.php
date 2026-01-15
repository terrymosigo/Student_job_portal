<?php
session_start();

if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

require_once "includes/config.php";

$employer_id = $_SESSION['employer_id'];

$sql = "SELECT * FROM jobs WHERE employer_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Jobs | Employer Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color:rgb(247, 196, 131);
        }
        .container { 
            max-width: 1000px; 
            margin-top: 50px; 
        }
        .job-card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .job-card:hover {
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }
        .job-header h4 {
            margin-bottom: 5px;
        }
        .job-meta {
            font-size: 0.9rem;
            color: #6c757d;
        }
        .job-actions a {
            margin-right: 10px;
        }
        .btn-orange { 
            background-color: orange; 
            border: none; 
            color: white; 
        }
        .no-jobs {
            background: #fff;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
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
                        <li><a class="dropdown-item text-danger" href="index.php">Change Profile Picture</a></li>
                        <li><a class="dropdown-item text-danger" href="index.php">Change Password</a></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <div class="container">
        <h2 class="mb-4">📋 My Posted Jobs</h2>
        <a href="employer_dashboard.php" class="btn btn-orange">⬅ Back to Dashboard</a>

        <?php if ($result->num_rows > 0) { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="job-card">
                    <div class="job-header">
                        <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                        <p class="job-meta">
                            <?php echo htmlspecialchars($row['location'] ?? 'N/A'); ?> | 
                            <?php echo ucfirst($row['job_type']); ?> | 
                            Posted on <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                        </p>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($row['category'] ?? 'N/A'); ?></p>
                    <p><strong>Salary:</strong> <?php echo htmlspecialchars($row['salary'] ?? 'Negotiable'); ?></p>
                    <div class="job-actions mt-3">
                        <a href="edit_job.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="delete_job.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this job?');">Delete</a>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="no-jobs">
                <h5>No jobs posted yet</h5>
                <p>Start by posting your first job to find great candidates!</p>
                <a href="post_job.php" class="btn btn-orange">Post a Job</a>
            </div>
        <?php } ?>
    </div>
</body>

</html>
