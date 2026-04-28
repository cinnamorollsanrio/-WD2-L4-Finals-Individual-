<?php
session_start();

// PREVENT BACK BUTTON ACCESS AFTER LOGOUT
// These headers tell the browser not to cache this page.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Session Checking: If not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Landing Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <div class="welcome-section">
            <div class="welcome-content">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
                <p>You have successfully logged into your account.</p>
            </div>
            <img src="welcome.gif" alt="Welcome" class="welcome-image">
        </div>

        <div class="session-info">
            <strong>Session Details:</strong><br>
            Username: <?php echo htmlspecialchars($_SESSION['user_id']); ?><br>
            Session ID: <?php echo session_id(); ?><br>
            Logged in at: <?php echo $_SESSION['login_time']; ?>
        </div>

        <a href="logout.php" class="btn btn-danger">Log Out</a>
    </div>
</body>
</html>