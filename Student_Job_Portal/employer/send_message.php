<?php
session_start();
require '../includes/config.php';

if (!isset($_SESSION['employer_id'])) {
    header("Location: employer_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sender_id = $_SESSION['employer_id'];
    $receiver_id = $_POST['student_id'];
    $message = trim($_POST['message']);

    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $sender_id, $receiver_id, $message);
        $stmt->execute();

        // Insert notification
        $msg_id = $stmt->insert_id;
        $notify_stmt = $conn->prepare("INSERT INTO message_notification (message_id, user_id, notified) VALUES (?, ?, 0)");
        $notify_stmt->bind_param("ii", $msg_id, $receiver_id);
        $notify_stmt->execute();

        $success = "Message sent successfully!";
    } else {
        $error = "Message cannot be empty.";
    }
}
?>
