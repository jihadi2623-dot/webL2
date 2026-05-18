<?php
// dashboard.php

// 1. Start the session to access stored data
session_start();

// 2. SECURITY CHECK: Is the user logged in?
if (!isset($_SESSION['username'])) {
    // If session data is missing, redirect to login
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        .container { border: 1px solid #ddd; display: inline-block; padding: 30px; border-radius: 8px; background: #f9f9f9; }
        .btn-logout { padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dashboard</h1>
        
        <!-- 3. Display data from the Session -->
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        
        <p>You are now logged in. The server remembers you because of the Session.</p>
        <br>
        
        <!-- Link to Logout -->
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</body>
</html>