<?php
session_start();
include 'includes/config.php';

// Ensure employer is logged in
if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['employer_id'];

// Fetch job applications
$sql = "SELECT a.id, a.cover_letter, a.resume, a.status, a.applied_at, 
               CONCAT(s.first_name, ' ', s.last_name) AS student_name, 
               s.email AS student_email, 
               j.title AS job_title 
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        JOIN students s ON a.student_id = s.id
        WHERE j.employer_id = ?
        ORDER BY a.applied_at DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error); // Debugging output
}

$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Job Applications</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .container {
            background: #ffffff;
            padding: 20px;
            margin-top: 40px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .card {
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        .btn-status {
            width: 100%;
        }
        textarea {
            background: #f1f1f1;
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
    
    <div class="container">
        <h2 class="text-danger text-center">Manage Job Applications</h2>
        <p class="text-center">Review applications and update their status.</p>
        <a href="employer/message_student.php?student_id=<?= $student['id'] ?>" class="btn btn-sm btn-primary">Message</a>


        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title text-primary"><?= htmlspecialchars($row['student_name']) ?></h5>
                    <p><strong>Email:</strong> <?= htmlspecialchars($row['student_email']) ?></p>
                    <p><strong>Applied for:</strong> <span class="text-success"><?= htmlspecialchars($row['job_title']) ?></span></p>
                    <p><strong>Applied on:</strong> <?= date('d M Y', strtotime($row['applied_at'])) ?></p>
                    
                    <p><strong>Cover Letter:</strong></p>
                    <textarea class="form-control" rows="4" readonly><?= htmlspecialchars($row['cover_letter']) ?></textarea>

                    <p><strong>Resume:</strong> 
                        <a href="<?= htmlspecialchars($row['resume']) ?>" target="_blank" class="btn btn-primary btn-sm">Download CV</a>
                    </p>

                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?php 
                            echo ($row['status'] == 'pending') ? 'warning' : 
                                 (($row['status'] == 'accepted') ? 'success' : 'danger');
                        ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </p>

                    <!-- Form to Update Status -->
                    <form method="POST" action="update_application_status.php">
                        <input type="hidden" name="application_id" value="<?= $row['id'] ?>">
                        <select name="status" class="form-select">
                            <option value="pending" <?= ($row['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="accepted" <?= ($row['status'] == 'accepted') ? 'selected' : '' ?>>Accepted</option>
                            <option value="rejected" <?= ($row['status'] == 'rejected') ? 'selected' : '' ?>>Rejected</option>
                        </select>
                        <button type="submit" class="btn btn-success mt-2 btn-status">Update Status</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>

        <a href="employer_dashboard.php" class="btn btn-secondary w-100">Back to Dashboard</a>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>