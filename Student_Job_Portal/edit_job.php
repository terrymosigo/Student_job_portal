<?php
session_start();
require_once "includes/config.php";

if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $job_id = $_GET['id'];
    $employer_id = $_SESSION['employer_id'];

    // Fetch job details
    $sql = "SELECT * FROM jobs WHERE id = ? AND employer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $job_id, $employer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();

    if (!$job) {
        header("Location: my_jobs.php?error=Job not found");
        exit();
    }
}

// Handle job update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $category = $_POST['category'];
    $salary = $_POST['salary'];
    $job_type = $_POST['job_type'];

    $sql = "UPDATE jobs SET title=?, description=?, location=?, category=?, salary=?, job_type=? WHERE id=? AND employer_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssii", $title, $description, $location, $category, $salary, $job_type, $job_id, $employer_id);

    if ($stmt->execute()) {
        header("Location: my_jobs.php?success=Job updated successfully");
    } else {
        header("Location: edit_job.php?id=$job_id&error=Update failed");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Job</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Job</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Job Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($job['title']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?php echo htmlspecialchars($job['description']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($job['location']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($job['category']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Salary</label>
            <input type="text" name="salary" class="form-control" value="<?php echo htmlspecialchars($job['salary']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Job Type</label>
            <select name="job_type" class="form-control">
                <option value="full-time" <?php if ($job['job_type'] == 'full-time') echo 'selected'; ?>>Full-Time</option>
                <option value="part-time" <?php if ($job['job_type'] == 'part-time') echo 'selected'; ?>>Part-Time</option>
                <option value="internship" <?php if ($job['job_type'] == 'internship') echo 'selected'; ?>>Internship</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update Job</button>
        <a href="my_jobs.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
