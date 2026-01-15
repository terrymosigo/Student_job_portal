<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header("Location: login_student.php");
    exit();
}

require 'includes/config.php';

$student_id = $_SESSION['user_id']; // Ensure this matches session key for student ID
$msg = "";

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employment_availability = $_POST['employment_availability'];
    $about_me = $_POST['about_me'];
    $work_experience = $_POST['work_experience'];
    // Fix: Using the correct form field name for education
    $education = isset($_POST['education']) ? $_POST['education'] : ""; //  // Changed from $_POST['education']
    $skills = $_POST['skills'];
    
    // Retrieve new fields
    $preferred_categories = $_POST['categories'];
    $preferred_location = $_POST['location'];
    $salary_range = $_POST['salary_range'];
    $job_type = $_POST['job_type'];

    // Check if student profile exists
    $check = $conn->prepare("SELECT id FROM student_profiles WHERE student_id = ?");
    $check->bind_param("i", $student_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Update existing preferences
        $stmt = $conn->prepare("UPDATE student_profiles 
            SET employment_availability = ?, about_me = ?, work_experience = ?, 
                education = ?, skills = ?, preferred_categories = ?, preferred_location = ?, 
                salary_range = ?, job_type = ?, updated_at = NOW() 
            WHERE student_id = ?");
        $stmt->bind_param("sssssssssi", $employment_availability, $about_me, $work_experience, 
                          $education, $skills, $preferred_categories, $preferred_location, 
                          $salary_range, $job_type, $student_id);
    } else {
        // Insert new preferences
        $stmt = $conn->prepare("INSERT INTO student_profiles 
            (student_id, employment_availability, about_me, work_experience, 
             education, skills, preferred_categories, preferred_location, 
             salary_range, job_type) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssssss", $student_id, $employment_availability, $about_me, 
                          $work_experience, $education, $skills, $preferred_categories, 
                          $preferred_location, $salary_range, $job_type);
    }

    if ($stmt->execute()) {
        $msg = "Preferences saved successfully!";
    } else {
        die("SQL Error (Save Preferences): " . $conn->error);
    }

    $stmt->close();
    $check->close();
}

// Fetch existing data
$data = [];
$fetch = $conn->prepare("SELECT * FROM student_profiles WHERE student_id = ?");
$fetch->bind_param("i", $student_id);
$fetch->execute();
$result = $fetch->get_result();
if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
}
$fetch->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Preferences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; }
        .btn-warning { background-color: #ff8c00; border: none; }
        .btn-warning:hover { background-color: #e67600; }
        /* Navbar Styling - BrighterMonday Style */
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
    font-size: 1.8rem;
    color: white;
    margin-left: 20px; /* Space between button and icon */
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

    </style>
</head>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light navbar-custom">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="student_dashboard.php">
                <img src="images/logo.png" alt="Logo">
            </a>

            <!-- Navbar links -->
            <div class="collapse navbar-collapse justify-content-end">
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
                            <li><a class="dropdown-item" href="#">Career Tips</a></li>
                            <li><a class="dropdown-item" href="#">Guides</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Help Center
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">FAQ</a></li>
                            <li><a class="dropdown-item" href="#">Contact Support</a></li>
                        </ul>
                    </li>
                    <li class="nav-item mx-2">
                        <a href="#" class="btn btn-outline btn-find-job">Find a Job</a>
                    </li>
                 <!-- Profile Icon with Dropdown -->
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
<body>

<div class="container mt-4">
    <h3 class="mb-4">Job Preferences</h3>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST">
        <!-- Employment Availability -->
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5>Employment Availability</h5>
                <select name="employment_availability" class="form-control">
                    <option value="immediately, I am actively applying" <?php echo ($data['employment_availability'] ?? '') == 'immediately, I am actively applying' ? 'selected' : ''; ?>>immediately, I am actively applying</option>
                    <option value="Flexible, I am casually looking" <?php echo ($data['employment_availability'] ?? '') == 'Flexible, I am casually looking' ? 'selected' : ''; ?>>Flexible, I am casually looking</option>
                    
                </select>
            </div>  
        </div>

        <!-- About Me -->
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5>About Me</h5>
                <textarea name="about_me" class="form-control" placeholder="Tell employers about yourself"><?php echo htmlspecialchars($data['about_me'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        </div>

        <!-- Work Experience -->
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5>Work Experience</h5>
                <textarea name="work_experience" class="form-control" placeholder="Describe your previous work experience"><?php echo htmlspecialchars($data['work_experience'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        </div>

        
        <!-- Education - Fixed field name -->
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5>Education</h5>
                <textarea name="education" class="form-control" placeholder="Describe your previous work experience"><?php echo htmlspecialchars($data['education'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        </div>


        <!-- Skills -->
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5>Skills</h5>
                <input type="text" name="skills" class="form-control" placeholder="e.g., Web Development, Data Analysis" value="<?php echo htmlspecialchars($data['skills'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
        </div>
        <div class="mb-3">
    <label>Preferred Job Category</label>
    <select name="categories" class="form-control" required>
        <option value="">-- Select Job Category --</option>
        <?php
        $job_categories = [
            "Information Technology (Software Development, Web Design, Data Analysis)",
            "Marketing & Advertising (Social Media, Digital Marketing, SEO, Copywriting)",
            "Sales & Customer Support (Retail, Call Center, Client Support)",
            "Education & Tutoring (Teaching Assistant, Online Tutoring)",
            "Engineering & Technical Jobs (Mechanical, Electrical, Civil Engineering)",
            "Finance & Accounting (Bookkeeping, Financial Analysis, Auditing)",
            "Healthcare & Medical (Nursing Assistant, Medical Research, Pharmacy)",
            "Hospitality & Tourism (Hotel Staff, Travel Assistant, Event Planning)",
            "Media & Journalism (Photography, Videography, Content Writing)",
            "Freelance & Remote Jobs (Graphic Design, Virtual Assistance, Translation)",
            "Government & NGO Jobs (Public Service, Non-Profit Organizations)",
            "Part-time & Gig Jobs (Delivery, Ride-sharing, Handyman Services)"
        ];

        $selected_category = $data['preferred_categories'] ?? '';

        foreach ($job_categories as $category) {
            $selected = ($category == $selected_category) ? "selected" : "";
            echo "<option value='$category' $selected>$category</option>";
        }
        ?>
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

        $selected_location = $data['preferred_location'] ?? '';

        foreach ($kenya_counties as $county) {
            $selected = ($county == $selected_location) ? "selected" : "";
            echo "<option value='$county' $selected>$county</option>";
        }
        ?>
    </select>
    </div>
       <div class="mb-3">
            <label>Salary Range</label>
            <input type="text" name="salary_range" class="form-control" value="<?= htmlspecialchars($data['salary_range'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label>Job Type</label>
            <select name="job_type" class="form-control">
                <option value="Full-time" <?= ($data['job_type'] ?? '') == 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                <option value="Part-time" <?= ($data['job_type'] ?? '') == 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                <option value="Internship" <?= ($data['job_type'] ?? '') == 'Internship' ? 'selected' : '' ?>>Internship</option>
                <option value="Freelance" <?= ($data['job_type'] ?? '') == 'Freelance' ? 'selected' : '' ?>>Freelance</option>
            </select>
        </div>       

        <button type="submit" class="btn btn-warning w-100 py-2">Save Preferences</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let educationData = [];

function addEducation(edu = {}) {
    const index = educationData.length;
    educationData.push(edu);

    const container = document.createElement('div');
    container.className = 'border rounded p-3 mb-3 education-entry';
    container.innerHTML = `
        <div class="mb-2">
            <label>Name of Institution</label>
            <input type="text" class="form-control" name="institution_${index}" value="${edu.institution || ''}" required>
        </div>
        <div class="mb-2">
            <label>Qualification</label>
            <input type="text" class="form-control" name="qualification_${index}" value="${edu.qualification || ''}" required>
        </div>
        <div class="mb-2">
            <label>Minimum Qualification</label>
            <select class="form-control" name="min_qualification_${index}">
                <option value="">Select...</option>
                <option value="Certificate" ${edu.min_qualification === 'Certificate' ? 'selected' : ''}>Certificate</option>
                <option value="Diploma" ${edu.min_qualification === 'Diploma' ? 'selected' : ''}>Diploma</option>
                <option value="Degree" ${edu.min_qualification === 'Degree' ? 'selected' : ''}>Degree</option>
                <option value="Masters" ${edu.min_qualification === 'Masters' ? 'selected' : ''}>Masters</option>
            </select>
        </div>
        <div class="mb-2 row">
            <div class="col">
                <label>Start Date</label>
                <input type="month" class="form-control" name="start_${index}" value="${edu.start || ''}">
            </div>
            <div class="col">
                <label>End Date</label>
                <input type="month" class="form-control" name="end_${index}" value="${edu.end || ''}" ${edu.still_studying ? 'disabled' : ''}>
            </div>
        </div>
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="still_studying_${index}" ${edu.still_studying ? 'checked' : ''} onchange="toggleEndDate(this, ${index})">
            <label class="form-check-label">I am still studying this</label>
        </div>
        <div class="mb-2">
            <label>Description</label>
            <textarea class="form-control" name="description_${index}" rows="2">${edu.description || ''}</textarea>
        </div>
        <button type="button" class="btn btn-sm btn-danger" onclick="removeEducation(this, ${index})">Remove</button>
    `;

    document.getElementById('education-list').appendChild(container);
}

function removeEducation(button, index) {
    educationData[index] = null;
    button.closest('.education-entry').remove();
}

function toggleEndDate(checkbox, index) {
    const endInput = checkbox.closest('.education-entry').querySelector(`input[name="end_${index}"]`);
    if (checkbox.checked) {
        endInput.disabled = true;
        endInput.value = '';
    } else {
        endInput.disabled = false;
    }
}

document.querySelector("form").addEventListener("submit", function(e) {
    const entries = document.querySelectorAll(".education-entry");
    const compiled = [];

    entries.forEach((entry, index) => {
        if (!educationData[index]) return;
        compiled.push({
            institution: entry.querySelector(`[name="institution_${index}"]`).value,
            qualification: entry.querySelector(`[name="qualification_${index}"]`).value,
            min_qualification: entry.querySelector(`[name="min_qualification_${index}"]`).value,
            start: entry.querySelector(`[name="start_${index}"]`).value,
            end: entry.querySelector(`[name="end_${index}"]`).value,
            still_studying: entry.querySelector(`[name="still_studying_${index}"]`).checked,
            description: entry.querySelector(`[name="description_${index}"]`).value
        });
    });

    document.getElementById('education-json').value = JSON.stringify(compiled);
});
</script>

</body>
</html>