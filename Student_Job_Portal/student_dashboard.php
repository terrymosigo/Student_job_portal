<?php
session_start();
include 'includes/config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Only allow logged-in students
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student profile data (skills and preferred categories)
$stmt = $conn->prepare("SELECT skills, preferred_categories FROM student_profiles WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Debug: Check what data we're getting from the profile
// echo "<pre>Student Profile: " . print_r($profile, true) . "</pre>";

// Initialize query components
$where_clauses = [];
$params = [];
$types = "";

// Modified approach: Create ONE combined set of conditions for more flexible matching
$all_conditions = [];

// Handle student skills (split into array)
if (!empty($profile['skills'])) {
    $skills = explode(',', $profile['skills']);
    foreach ($skills as $skill) {
        $skill = trim($skill);
        // Handle singular/plural variations (e.g., physician/physicians)
        $all_conditions[] = "jobs.required_skills LIKE ?";
        $params[] = "%" . $skill . "%";
        $types .= "s";
        
        // Also check for singular/plural variations by adding/removing "s"
        if (substr($skill, -1) === 's') {
            $singular = substr($skill, 0, -1);
            $all_conditions[] = "jobs.required_skills LIKE ?";
            $params[] = "%" . $singular . "%";
            $types .= "s";
        } else {
            $plural = $skill . "s";
            $all_conditions[] = "jobs.required_skills LIKE ?";
            $params[] = "%" . $plural . "%";
            $types .= "s";
        }
    }
}

// Handle preferred categories
if (!empty($profile['preferred_categories'])) {
    $categories = explode(',', $profile['preferred_categories']);
    foreach ($categories as $category) {
        $category = trim($category);
        // For categories, just match the main category before any parentheses
        if (strpos($category, '(') !== false) {
            $category = trim(substr($category, 0, strpos($category, '(')));
        }
        $all_conditions[] = "jobs.category LIKE ?";
        $params[] = "%" . $category . "%";
        $types .= "s";
    }
}

// Construct WHERE clause - using OR between all conditions for more matches
$where_sql = "";
if (!empty($all_conditions)) {
    $where_sql = " WHERE " . implode(" OR ", $all_conditions);
}

// Debug: Show the constructed query
// echo "WHERE clause: $where_sql <br>";
// echo "Parameters: " . print_r($params, true) . "<br>";

// Query to fetch matching jobs
$sql = "SELECT jobs.id, jobs.title, jobs.description, jobs.job_type, jobs.location, 
               COALESCE(jobs.salary, 'N/A') AS salary, jobs.category, jobs.created_at, 
               users.company_name
        FROM jobs 
        JOIN users ON jobs.employer_id = users.id
        $where_sql
        ORDER BY jobs.created_at DESC
        LIMIT 50"; // Add limit for safety

// Debug: Show the full SQL query
// echo "SQL Query: $sql <br>";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

// Execute the statement and check for errors
if (!$stmt->execute()) {
    echo "Error executing query: " . $stmt->error;
    exit();
}

$recommended_jobs = $stmt->get_result();
// Fetch student first and last name
$stmt = $conn->prepare("SELECT first_name, last_name FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

// Default initials in case of missing data
$initials = "U"; // "U" for Unknown user

if ($student) {
    $firstInitial = !empty($student['first_name']) ? strtoupper(substr($student['first_name'], 0, 1)) : "";
    $lastInitial = !empty($student['last_name']) ? strtoupper(substr($student['last_name'], 0, 1)) : "";
    
    // Only update if at least one initial exists
    if ($firstInitial || $lastInitial) {
        $initials = $firstInitial . $lastInitial;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Listings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar-custom { background-color: #b3cde0; border-bottom: 1px solid #8aa6c1; padding: 10px 0; }
        .profile-icon { font-size: 1.8rem; color: white; margin-left: 20px; }
        .job-card { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #fff; }
        .navbar-custom {
            background-color: #b3cde0; /* Pale Blue */
            border-bottom: 1px solid #8aa6c1;
            padding: 10px 0; /* Adds spacing to navbar */
        }

        .navbar-brand {
            margin-right: 20px; /* Spacing between logo and links */
        }

        .navbar-brand img {
            height: 40px; /* Keep navbar height unchanged */
            width: auto;
            transform: scale(2.9); /* Increase logo size */
            display: block; /* Prevent extra spacing */
        }
        .navbar-nav {
            gap: 15px; /* Spaces out nav items */
        }

        .navbar-custom .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 8px 15px; /* Uniform padding */
        }

        .navbar-custom .nav-link:hover {
            color: #f0f0f0 !important; /* Light gray hover */
        }

        /* Styling for "Find a Job" button */
        .navbar-custom .btn-find-job {
            border: 2px solid white;
            color: white;
            font-weight: 500;
            padding: 5px 15px;
            border-radius: 20px; /* Rounded button */
        }

        .navbar-custom .btn-find-job:hover {
            background-color: white;
            color: #b3cde0;
        }

        /* Profile Icon Styling */
        .profile-icon {
    width: 40px;
    height: 40px;
    background-color: #ffffff; /* White background */
    color: #b3cde0; /* Pale Blue text */
    font-weight: bold;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    text-transform: uppercase;
    border: 2px solid #b3cde0; /* Border to match navbar */
}


        /* Dropdown Menu Styling */
        .navbar-custom .dropdown-menu {
            background-color: #b3cde0; /* Match navbar */
            border: none;
        }

        .navbar-custom .dropdown-item {
            color: white;
        }

        .navbar-custom .dropdown-item:hover {
            background-color: #8aa6c1; /* Darker blue hover */
        }

        /* No results found styling */
        .no-results {
            padding: 2rem;
            background-color: #f8f9fa;
            border-radius: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light navbar-custom">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
            <img src="images/logo.png" alt="Logo">
        </a>

        <!-- Navbar Toggler for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="my_applications.php">My Job Applications</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">My Job Alerts</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Resource Center
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="career_tips.php">Career Tips</a></li>
                        <li><a class="dropdown-item" href="#">Guides</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Help Center
                    </a>
                    <ul class="dropdown-menu">
                        
                        <li><a class="dropdown-item" href="Contact.html">Contact Support</a></li>
                    </ul>
                </li>
                <li class="nav-item mx-2">
                    <a href="student_dashboard.php" class="btn btn-outline btn-find-job">Find a Job</a>
                </li>
                <!-- Profile Icon with Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <div class="profile-icon"><?php echo $initials; ?></div>

                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="student_profile.php">Career Profile</a></li>
                        
                       
                        
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="mb-4 text-center">Recommended Jobs</h2>
    
    <?php if ($recommended_jobs && $recommended_jobs->num_rows > 0): ?>
        <?php while ($job = $recommended_jobs->fetch_assoc()): ?>
            <div class="job-card shadow-sm">
                <h5><a href="job_details.php?id=<?php echo $job['id']; ?>" class="text-primary fw-bold"><?php echo htmlspecialchars($job['title']); ?></a></h5>
                <p class="text-muted mb-1"><?php echo htmlspecialchars($job['company_name']); ?></p>
                <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($job['location']); ?></span>
                <span class="badge bg-secondary"><?php echo htmlspecialchars(ucfirst($job['job_type'])); ?></span>
                <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($job['salary']); ?></span>
                <p class="small text-muted mt-2"><?php echo substr(strip_tags($job['description']), 0, 150); ?>...</p>
                <div class="d-flex">
                    <a href="apply_job.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-primary me-2">Apply Now</a>
                    <a href="save_job.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-bookmark"></i> Save
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-results shadow-sm">
            <i class="bi bi-search fs-1 text-muted"></i>
            <p class="text-center text-muted mt-3 mb-1">No job recommendations available.</p>
            <p class="text-center small">Try updating your skills and preferences in your profile.</p>
            <a href="student_profile.php" class="btn btn-primary mt-2">Update Preferences</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>