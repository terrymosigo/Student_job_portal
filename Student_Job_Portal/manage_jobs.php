<?php
session_start();
require_once "includes/config.php";

// Ensure only logged-in employers can access this page
if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['employer_id'];
$job_id = $_GET['id'] ?? null;

// Redirect if job ID is missing
if (!$job_id) {
    header("Location: job_listings.php");
    exit();
}

$success_message = $error_message = "";

// Handle Delete action
if (isset($_POST['delete_job'])) {
    $sql = "DELETE FROM jobs WHERE id = ? AND employer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $job_id, $employer_id);
    if ($stmt->execute()) {
        header("Location: job_listings.php?deleted=1");
        exit();
    } else {
        $error_message = "Failed to delete the job.";
    }
    $stmt->close();
}

// Handle Edit/Update action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_job'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $location = trim($_POST['location']);
    $salary = trim($_POST['salary']);
    $job_type = trim($_POST['job_type']);

    if (!empty($title) && !empty($description) && !empty($category) && !empty($location) && !empty($salary) && !empty($job_type)) {
        $sql = "UPDATE jobs SET title=?, description=?, category=?, location=?, salary=?, job_type=? WHERE id=? AND employer_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssii", $title, $description, $category, $location, $salary, $job_type, $job_id, $employer_id);
        if ($stmt->execute()) {
            $success_message = "Job updated successfully!";
        } else {
            $error_message = "Failed to update job.";
        }
        $stmt->close();
    } else {
        $error_message = "Please fill all fields.";
    }
}

// Fetch job data
$sql = "SELECT * FROM jobs WHERE id = ? AND employer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $job_id, $employer_id);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();
$stmt->close();

// Redirect if job not found
if (!$job) {
    header("Location: job_listings.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit or Delete Job</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
            background: #f8f9fa;}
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
<div class="container mt-5">
    <h2>Edit or Delete Job</h2>

    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php elseif (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Job Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($job['title']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($job['description']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($job['category']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($job['location']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Salary</label>
            <input type="text" name="salary" class="form-control" value="<?php echo htmlspecialchars($job['salary']); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Job Type</label>
            <select name="job_type" class="form-select">
                <option value="full-time" <?php if ($job['job_type'] == 'full-time') echo 'selected'; ?>>Full-time</option>
                <option value="part-time" <?php if ($job['job_type'] == 'part-time') echo 'selected'; ?>>Part-time</option>
                <option value="internship" <?php if ($job['job_type'] == 'internship') echo 'selected'; ?>>Internship</option>
                <option value="freelance" <?php if ($job['job_type'] == 'freelance') echo 'selected'; ?>>Freelance</option>
            </select>
        </div>

        <!-- Update and Delete Buttons -->
        <button type="submit" name="update_job" class="btn btn-primary">Update Job</button>
        <button type="submit" name="delete_job" class="btn btn-danger ms-2" onclick="return confirm('Are you sure you want to delete this job?');">Delete Job</button>
    </form>
</div>
</body>
</html>
