<?php
session_start();

// Ensure only logged-in employers can access this page
if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

// Include database connection
require_once "includes/config.php";

// Initialize variables for form data and errors
$title = $description = $category = $location = $salary = $job_type = "";
$success_message = $error_message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $location = trim($_POST['location']);
    $salary = trim($_POST['salary']);
    $job_type = trim($_POST['job_type']);
    $required_skills = trim($_POST['required_skills']); // ✅ Capturing required_skills
    $employer_id = $_SESSION['employer_id'];

    if (!empty($title) && !empty($description) && !empty($category) && !empty($location) && !empty($salary) && !empty($job_type) && !empty($required_skills)) {
        $sql = "INSERT INTO jobs (employer_id, title, description, category, location, salary, job_type, required_skills, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssssssss", $employer_id, $title, $description, $category, $location, $salary, $job_type, $required_skills);

            if ($stmt->execute()) {
                $success_message = "Job posted successfully!";
                $title = $description = $category = $location = $salary = $job_type = $required_skills = "";
            } else {
                $error_message = "SQL Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_message = "Error in preparing SQL statement.";
        }
    } else {
        $error_message = "Please fill in all fields.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post a Job</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background:rgb(233, 175, 121);
        }
        .container { max-width: 700px; margin-top: 40px; }
        .form-section { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-section h2 { margin-bottom: 20px; }
        .btn-orange { background-color: orange; border: none; color: white; }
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
        <div class="form-section">
            <h2>Post a Job</h2>

            <!-- Display Success or Error Messages -->
            <?php if (!empty($success_message)) { ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php } elseif (!empty($error_message)) { ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php } ?>

            <!-- Job Posting Form -->
            <form method="post" action="post_job.php">
                <div class="mb-3">
                    <label for="title" class="form-label">Job Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Job Description</label>
                    <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($description); ?></textarea>
                </div>
                <div class="mb-3">
                   <label for="required_skills" class="form-label">Required Skills</label>
                   <textarea name="required_skills" class="form-control" rows="3" required><?php echo htmlspecialchars($required_skills ?? ''); ?></textarea>
                   <small class="text-muted">Separate skills with commas (e.g., PHP, MySQL, JavaScript)</small>
               </div>

               <div class="mb-3">
    <label for="category" class="form-label">Job Category</label>
    <select name="category" class="form-select" required>
        <option value="">-- Select Job Category --</option>
        <option value="Information Technology" <?php if ($category == 'Information Technology') echo 'selected'; ?>>Information Technology</option>
        <option value="Marketing & Advertising" <?php if ($category == 'Marketing & Advertising') echo 'selected'; ?>>Marketing & Advertising</option>
        <option value="Sales & Customer Support" <?php if ($category == 'Sales & Customer Support') echo 'selected'; ?>>Sales & Customer Support</option>
        <option value="Education & Tutoring" <?php if ($category == 'Education & Tutoring') echo 'selected'; ?>>Education & Tutoring</option>
        <option value="Engineering & Technical Jobs" <?php if ($category == 'Engineering & Technical Jobs') echo 'selected'; ?>>Engineering & Technical Jobs</option>
        <option value="Finance & Accounting" <?php if ($category == 'Finance & Accounting') echo 'selected'; ?>>Finance & Accounting</option>
        <option value="Healthcare & Medical" <?php if ($category == 'Healthcare & Medical') echo 'selected'; ?>>Healthcare & Medical</option>
        <option value="Hospitality & Tourism" <?php if ($category == 'Hospitality & Tourism') echo 'selected'; ?>>Hospitality & Tourism</option>
        <option value="Media & Journalism" <?php if ($category == 'Media & Journalism') echo 'selected'; ?>>Media & Journalism</option>
        <option value="Freelance & Remote Jobs" <?php if ($category == 'Freelance & Remote Jobs') echo 'selected'; ?>>Freelance & Remote Jobs</option>
        <option value="Internships & Traineeships" <?php if ($category == 'Internships & Traineeships') echo 'selected'; ?>>Internships & Traineeships</option>
        <option value="Government & NGO Jobs" <?php if ($category == 'Government & NGO Jobs') echo 'selected'; ?>>Government & NGO Jobs</option>
        <option value="Part-time & Gig Jobs" <?php if ($category == 'Part-time & Gig Jobs') echo 'selected'; ?>>Part-time & Gig Jobs</option>
    </select>
</div>


<div class="mb-3">
    <label>Preferred Location</label>
    <select name="location" class="form-control" required>
        <option value="">-- Select County --</option>
        <?php
        $kenya_counties = [
            "Mombasa", "Kwale", "Kilifi", "Tana River", "Lamu", 
            "Taita Taveta", "Garissa", "Wajir", "Mandera", 
            "Marsabit", "Isiolo", "Meru", "Tharaka Nithi", 
            "Embu", "Kitui", "Machakos", "Makueni", "Nyandarua", 
            "Nyeri", "Kirinyaga", "Murang'a", "Kiambu", "Turkana", 
            "West Pokot", "Samburu", "Trans Nzoia", "Uasin Gishu", 
            "Elgeyo Marakwet", "Nandi", "Baringo", "Laikipia", 
            "Nakuru", "Narok", "Kajiado", "Kericho", "Bomet", 
            "Kakamega", "Vihiga", "Bungoma", "Busia", "Siaya", 
            "Kisumu", "Homa Bay", "Migori", "Kisii", "Nyamira", 
            "Nairobi"
        ];

        $selected_location = $preferences['preferred_location'] ?? '';

        foreach ($kenya_counties as $county) {
            $selected = ($county == $selected_location) ? "selected" : "";
            echo "<option value='$county' $selected>$county</option>";
        }
        ?>
    </select>
</div>


                <div class="mb-3">
                    <label for="salary" class="form-label">Salary</label>
                    <input type="text" name="salary" class="form-control" value="<?php echo htmlspecialchars($salary); ?>" required>
                </div>

                <!-- Dropdown for ENUM job_type -->
                <div class="mb-3">
                    <label for="job_type" class="form-label">Job Type</label>
                    <select name="job_type" class="form-select" required>
                            <option value="">-- Select Job Type --</option>
                            <option value="full-time" <?php if ($job_type == 'full-time') echo 'selected'; ?>>Full-time</option>
                            <option value="part-time" <?php if ($job_type == 'part-time') echo 'selected'; ?>>Part-time</option>
                            <option value="internship" <?php if ($job_type == 'internship') echo 'selected'; ?>>Internship</option>
                            <option value="freelance" <?php if ($job_type == 'freelance') echo 'selected'; ?>>Freelance</option>
                    </select>

                </div>

                <button type="submit" class="btn btn-orange">Post Job</button>
            </form>
        </div>
    </div>
</body>
</html>
