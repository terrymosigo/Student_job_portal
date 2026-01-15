<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/config.php'; // Database connection

// Check if job ID is set in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid job ID.");
}

// Get job details
$job_id = intval($_GET['id']);
$query = "SELECT jobs.id, jobs.title, jobs.description, jobs.job_type, jobs.location, users.company_name
          FROM jobs
          JOIN users ON jobs.employer_id = users.id
          WHERE jobs.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Job not found.");
}
$job = $result->fetch_assoc();

// Check if the student has already applied
$student_id = $_SESSION['student_id'];
$sql_check = "SELECT id FROM applications WHERE student_id = ? AND job_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ii", $student_id, $job_id);
$stmt_check->execute();
$stmt_check->store_result();
$already_applied = $stmt_check->num_rows > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($job['title']); ?> - Job Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* Navbar Styling - BrighterMonday Style */
        .navbar-custom {
            background-color: #b3cde0; /* Pale Blue */
            border-bottom: 1px solid #8aa6c1;
            padding: 10px 0;
        }
        .navbar-brand img {
            height: 40px;
            transform: scale(2.9);
            display: block;
        }
        .navbar-custom .nav-link, .navbar-custom .btn-find-job {
            color: white !important;
            font-weight: 500;
        }
        .navbar-custom .btn-find-job {
            border: 2px solid white;
            border-radius: 20px;
            padding: 5px 15px;
        }
        .navbar-custom .btn-find-job:hover {
            background-color: white;
            color: #b3cde0;
        }
        .profile-icon {
            font-size: 1.8rem;
            color: white;
        }
        .navbar-custom .dropdown-menu {
            background-color: #b3cde0;
        }
        .navbar-custom .dropdown-item {
            color: white;
        }
        .navbar-custom .dropdown-item:hover {
            background-color: #8aa6c1;
        }

        /* Job Description Styling */
        .job-description {
            overflow: hidden;
            max-height: 100px;
            transition: max-height 0.3s ease-in-out;
        }
        .expanded {
            max-height: none;
        }
        .see-more {
            color: blue;
            cursor: pointer;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="student_dashboard.php">
            <img src="images/logo.png" alt="Logo">
        </a>
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item"><a class="nav-link" href="my_applications.php">My Job Applications</a></li>
               
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Resource Center</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="career_tips.php">Career Tips</a></li>
                        
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Help Center</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">FAQ</a></li>
                        <li><a class="dropdown-item" href="#">Contact Support</a></li>
                    </ul>
                </li>
                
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

<!-- Job Details -->
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title"><?php echo htmlspecialchars($job['title']); ?></h2>
            <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
            <p><strong>Job Type:</strong> <?php echo htmlspecialchars($job['job_type']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
            <hr>
            
            <h4>Job Description</h4>
            <p class="job-description" id="jobDesc"><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
            <span class="see-more" id="toggleBtn">See More</span>

            <hr>
            <!-- Apply Section -->
            <?php if ($already_applied): ?>
                <button class="btn btn-success" disabled>Applied</button>
            <?php else: ?>
                <h4>Apply for this Job</h4>
                <form action="apply_job.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
                    <div class="mb-3">
                        <label for="cover_letter" class="form-label">Cover Letter</label>
                        <textarea name="cover_letter" id="cover_letter" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="resume" class="form-label">Upload Resume (PDF only)</label>
                        <input type="file" name="resume" id="resume" class="form-control" accept=".pdf" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Apply Now</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    $("#toggleBtn").click(function() {
        $("#jobDesc").toggleClass("expanded");
        $(this).text($("#jobDesc").hasClass("expanded") ? "See Less" : "See More");
    });
</script>

</body>
</html>
