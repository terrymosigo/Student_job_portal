<?php
session_start();
include 'includes/config.php';

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student applications
$sql = "SELECT a.id, a.applied_at, a.status, j.title, j.salary, j.location, u.company_name 
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        JOIN users u ON j.employer_id = u.id
        WHERE a.student_id = ?
        ORDER BY a.applied_at DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error); // Debugging output
}

$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa; /* Light gray background */
            margin: 0;
            padding: 0;
        }
        .header-bar {
            background-color: #C82333; /* Red header */
            color: white;
            padding: 20px;
            font-size: 22px;
            font-weight: bold;
            text-align: left;
            width: 100%;
        }
        .content-container {
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }
        .job-card {
            border: none;
            border-radius: 5px;
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
        }
        .job-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        .company-name {
            font-size: 16px;
            color: #666;
            font-weight: 500;
        }
        .job-meta {
            font-size: 15px;
            color: #777;
            margin-bottom: 5px;
        }
        .badge-status {
            font-size: 14px;
            padding: 7px 12px;
            border-radius: 4px;
        }
        .status-pending { background-color: orange; color: white; }
        .status-accepted { background-color: green; color: white; }
        .status-rejected { background-color: red; color: white; }
        .btn-back {
            background-color: black;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            display: inline-block;
            margin-top: 10px;
        }
        .btn-back:hover {
            background-color: #333;
        }
    </style>
</head>
<body>

    <div class="container mt-4">
        <div class="header-bar">Job Applications</div>
        <p class="mt-2">Manage and track the status of your job applications.</p>

        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="job-card">
                <h5 class="job-title"><?= htmlspecialchars($row['title']) ?></h5>
                <p class="company-name"><?= htmlspecialchars($row['company_name']) ?></p>
                <p class="job-meta"><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
                <p class="job-meta"><strong>Salary:</strong> KES 
                    <?= number_format((float) filter_var($row['salary'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)) ?>
                </p>
                <p class="job-meta"><strong>Application Date:</strong> <?= date('d M Y', strtotime($row['applied_at'])) ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge badge-status 
                        <?= ($row['status'] == 'pending') ? 'status-pending' : 
                            (($row['status'] == 'accepted') ? 'status-accepted' : 'status-rejected') ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </p>
            </div>
        <?php endwhile; ?>

        <a href="student_dashboard.php" class="btn btn-back">BACK</a>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
