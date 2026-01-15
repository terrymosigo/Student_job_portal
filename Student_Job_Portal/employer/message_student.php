<?php
session_start();
require '../includes/config.php';

if (!isset($_SESSION['employer_id'])) {
    header("Location: employer_login.php");
    exit();
}

$student_id = $_GET['student_id'] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Message to Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h3>Send Message</h3>
    <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST" action="send_message.php">
        <input type="hidden" name="student_id" value="<?= $student_id ?>">
        <div class="mb-3">
            <label for="message">Message:</label>
            <textarea name="message" class="form-control" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</div>
</body>
</html>
