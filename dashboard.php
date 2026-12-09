<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Dashboard</h2>
        <p>Welcome, 
            <?php echo htmlspecialchars($_SESSION['username']); ?>!
        </p>
        <p>You have successfully logged in.</p>
        <a class="logout" href="logout.php">Logout</a>
    </div>
</body>
</html>