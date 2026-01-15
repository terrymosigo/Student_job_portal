<?php
session_start();
include 'includes/config.php';

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Ensure the student is logged in
if (!isset($_SESSION['student_id'])) {
    $_SESSION['message'] = "You must be logged in to apply.";
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
$cover_letter = isset($_POST['cover_letter']) ? trim($_POST['cover_letter']) : '';

// Debug: var_dump to inspect variables
var_dump($student_id);  // Check the student ID
var_dump($job_id);  // Check the job ID
var_dump($cover_letter);  // Check the cover letter

if ($job_id <= 0) {
    die("Invalid job ID.");
}

if (empty($cover_letter)) {
    $_SESSION['message'] = "Cover letter is required.";
    header("Location: job_details.php?id=$job_id");
    exit();
}

if (!isset($_FILES['resume']) || $_FILES['resume']['error'] != UPLOAD_ERR_OK) {
    $_SESSION['message'] = "Resume upload failed.";
    header("Location: job_details.php?id=$job_id");
    exit();
}

// Check if the student has already applied
$sql_check = "SELECT id FROM applications WHERE student_id = ? AND job_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ii", $student_id, $job_id);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    $_SESSION['message'] = "You have already applied for this job.";
    header("Location: job_details.php?id=$job_id");
    exit();
}

// Handle file upload
$target_dir = "uploads/resumes/";

// Ensure the directory exists
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Debug: Log the upload directory path
error_log("Upload directory: " . $target_dir);

// Sanitize file name and check file extension
$file_name = pathinfo($_FILES["resume"]["name"], PATHINFO_FILENAME);
$file_extension = strtolower(pathinfo($_FILES["resume"]["name"], PATHINFO_EXTENSION));

// Debug: var_dump file details
var_dump($_FILES['resume']);  // Check the file array
error_log("Uploaded file: " . $_FILES["resume"]["name"] . " Extension: " . $file_extension);

$allowed_extensions = ['pdf'];
if (!in_array($file_extension, $allowed_extensions)) {
    $_SESSION['message'] = "Only PDF files are allowed.";
    header("Location: job_details.php?id=$job_id");
    exit();
}

// Check file size (Max 5MB)
if ($_FILES["resume"]["size"] > 5 * 1024 * 1024) {
    $_SESSION['message'] = "Resume file size exceeds the maximum allowed size of 5MB.";
    header("Location: job_details.php?id=$job_id");
    exit();
}

// Sanitize the file name to avoid issues with special characters or directory traversal
$sanitized_file_name = preg_replace('/[^a-zA-Z0-9-_\.]/', '_', $file_name);
$unique_filename = $sanitized_file_name . "_" . time() . "." . $file_extension;
$target_file = $target_dir . $unique_filename;

// Verify MIME type for security
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$file_mime_type = finfo_file($finfo, $_FILES["resume"]["tmp_name"]);
finfo_close($finfo);

if ($file_mime_type !== 'application/pdf') {
    $_SESSION['message'] = "The uploaded file is not a valid PDF.";
    header("Location: job_details.php?id=$job_id");
    exit();
}

// Debug: Log the file path
error_log("File uploaded to: " . $target_file);

// Move file to target directory
if (!move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file)) {
    $_SESSION['message'] = "Failed to upload resume.";
    header("Location: job_details.php?id=$job_id");
    exit();
}

// Debug: var_dump before inserting into the database
var_dump($job_id, $student_id, $cover_letter, $target_file);

// Insert application into the database
$sql_apply = "INSERT INTO applications (job_id, student_id, cover_letter, resume, status, applied_at) 
              VALUES (?, ?, ?, ?, 'pending', NOW())";
$stmt_apply = $conn->prepare($sql_apply);
$stmt_apply->bind_param("iiss", $job_id, $student_id, $cover_letter, $target_file);

// Debug: Log the SQL query and parameters
error_log("SQL Query: " . $sql_apply);
error_log("Job ID: " . $job_id . " Student ID: " . $student_id . " Cover Letter: " . $cover_letter . " Resume: " . $target_file);

if (!$stmt_apply->execute()) {
    // Log any errors
    error_log("Error during application insert: " . $stmt_apply->error);
    $_SESSION['message'] = "Error: " . $stmt_apply->error;
    header("Location: job_details.php?id=$job_id");
    exit();
} else {
    $_SESSION['message'] = "Application submitted successfully!";
}

// Redirect to job details page
header("Location: job_details.php?id=$job_id");
exit();
?>
