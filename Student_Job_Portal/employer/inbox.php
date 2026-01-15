<?php
session_start();
require '../includes/config.php';

if (!isset($_SESSION['employer_id'])) {
    header("Location: employer_login.php");
    exit();
}

$employer_id = $_SESSION['employer_id'];

$query = "
SELECT m.*, s.fullname AS student_name 
FROM messages m
JOIN students s ON m.receiver_id = s.id
WHERE m.sender_id = ?
ORDER BY m.sent_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inbox - Employer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h3>Sent Messages</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>To (Student)</th>
                <th>Message</th>
                <th>Sent At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
                <td><?= htmlspecialchars($row['message']) ?></td>
                <td><?= $row['sent_at'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
