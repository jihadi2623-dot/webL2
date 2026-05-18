<?php
// login.php

// 1. Start the session (Must be the very first line)
session_start();

 $message = "";

// 2. Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Hardcoded credentials for demonstration
    $correct_username = "admin";
    $correct_password = "12345";

    $input_user = $_POST['username'];
    $input_pass = $_POST['password'];

    // 3. Validate credentials
    if ($input_user === $correct_username && $input_pass === $correct_password) {
        // SUCCESS: Store username in Session
        $_SESSION['username'] = $input_user;
        
        // Redirect to Dashboard
        header("Location: dashboard.php");
        exit(); // Stop script execution after redirect
    } else {
        // FAILURE
        $message = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        .login-box { width: 300px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        input { width: 90%; padding: 10px; margin: 5px 0; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Page</h2>
        
        <?php if($message): ?>
            <div class="error"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <label>Username:</label><br>
            <input type="text" name="username" required><br>
            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Login</button>
        </form>
        <p><small>Use: admin / 12345</small></p>
    </div>
</body>
</html>