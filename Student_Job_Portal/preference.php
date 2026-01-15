<?php
session_start();
include 'includes/config.php';

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch existing preferences
$stmt = $conn->prepare("SELECT * FROM student_preferences WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$preferences = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $categories = $_POST['categories'];
    $location = $_POST['location'];
    $salary_range = $_POST['salary_range'];
    $job_type = $_POST['job_type'];

    if ($preferences) {
        // Update existing preferences
        $stmt = $conn->prepare("UPDATE student_preferences SET preferred_categories=?, preferred_location=?, salary_range=?, job_type=? WHERE student_id=?");
        $stmt->bind_param("ssssi", $categories, $location, $salary_range, $job_type, $student_id);
    } else {
        // Insert new preferences
        $stmt = $conn->prepare("INSERT INTO student_preferences (student_id, preferred_categories, preferred_location, salary_range, job_type) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $student_id, $categories, $location, $salary_range, $job_type);
    }
    $stmt->execute();
    $stmt->close();
    header("Location: preferences.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Preferences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
            font-family: Arial, sans-serif;
        }
        .container h2 {
            color: #007bff;
            font-weight: bold;
            text-align: center;
        }
        .container .form-label {
            font-weight: bold;
        }
        .container .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .container .btn-primary:hover {
            background-color: #0056b3;
        }
        .container 
        h2 {
            color: #007bff;
            font-weight: bold;
            text-align: center;
        }
        .form-label {
            font-weight: bold;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .alert-success {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mt-4">Set Your Job Preferences</h2>
    <?php if (isset($_GET['success'])) echo "<div class='alert alert-success'>Preferences updated successfully!</div>"; ?>
    <form method="post" action="preferences.php">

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
            "Internships & Traineeships (Graduate Training, Industrial Attachment)",
            "Government & NGO Jobs (Public Service, Non-Profit Organizations)",
            "Part-time & Gig Jobs (Delivery, Ride-sharing, Handyman Services)"
        ];

        $selected_category = $preferences['preferred_categories'] ?? '';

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

        $selected_location = $preferences['preferred_location'] ?? '';

        foreach ($kenya_counties as $county) {
            $selected = ($county == $selected_location) ? "selected" : "";
            echo "<option value='$county' $selected>$county</option>";
        }
        ?>
    </select>
</div>

        <div class="mb-3">
            <label>Salary Range</label>
            <input type="text" name="salary_range" class="form-control" value="<?= htmlspecialchars($preferences['salary_range'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label>Job Type</label>
            <select name="job_type" class="form-control">
                <option value="Full-time" <?= ($preferences['job_type'] ?? '') == 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                <option value="Part-time" <?= ($preferences['job_type'] ?? '') == 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                <option value="Internship" <?= ($preferences['job_type'] ?? '') == 'Internship' ? 'selected' : '' ?>>Internship</option>
                <option value="Freelance" <?= ($preferences['job_type'] ?? '') == 'Freelance' ? 'selected' : '' ?>>Freelance</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Save Preferences</button>
    </form>
</div>
</body>
</html>
