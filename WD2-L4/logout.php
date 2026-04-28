<?php
session_start();

// clear all session data
$_SESSION = array();

// remove session cookie if exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// end session
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logged Out</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Logged Out</h2>
        <p>Thank you for using the application!</p>
        <img src="bye.jpg" alt="Welcome" class="logout-image">
        <a href="login.php" class="btn">Log In Again</a>
    </div>
</body>
</html>