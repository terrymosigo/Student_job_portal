<?php
require_once "includes/config.php";

if (isset($_GET['token'])) {
    $token = $_GET['token'];
} else {
    die("Invalid request.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // Find email linked to token
    $sql = "SELECT email FROM password_resets WHERE token = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $email = $row['email'];

        // Update password in students or employers table
        $sql1 = "UPDATE students SET password = ? WHERE email = ?";
        $sql2 = "UPDATE employers SET password = ? WHERE email = ?";

        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("ss", $new_password, $email);
        $stmt1->execute();

        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("ss", $new_password, $email);
        $stmt2->execute();

        // Delete token from database
        $sql = "DELETE FROM password_resets WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        echo "<p style='color: green;'>Password reset successfully! <a href='login.php'>Login here</a></p>";
    } else {
        echo "<p style='color: red;'>Invalid token!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Reset Password</h2>
        <form action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>" method="post">
            <label for="new_password">New Password:</label>
            <input type="password" name="new_password" required>
            <button type="submit">Reset Password</button>
        </form>
    </div>
</body>
</html>
