<?php
session_start();

// go to landing page if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: landing.php");
    exit();
}

// Ssample users
$users_db = [
    "fymbythat" => [
        "password" => "iloveu123", 
        "name" => "Princess",
        "role" => "User"
    ],
    "admin" => [
        "password" => "admin123", 
        "name" => "System Admin",
        "role" => "Administrator"
    ]
];

$error_msg = "";

// when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // check credentials
    if (array_key_exists($username, $users_db) && $users_db[$username]['password'] === $password) {
        
        // save user info in session
        $_SESSION['user_id'] = $username;
        $_SESSION['name'] = $users_db[$username]['name'];
        $_SESSION['login_time'] = date("Y-m-d H:i:s");
        
        // go to landing page
        header("Location: landing.php");
        exit();
    } else {
        // invalid credentials
        $error_msg = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Social Media Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Log In</h2>
        
        <?php if($error_msg): ?>
            <div class="error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Log In</button>
        </form>
    </div>
</body>
</html>