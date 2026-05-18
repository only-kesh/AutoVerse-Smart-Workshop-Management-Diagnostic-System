<?php
session_start();
// Secure check: If not logged in, kick back to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AutoVerse - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #121212; color: #ffffff; font-family: sans-serif; text-align: center; padding-top: 100px;">
    <h1 style="letter-spacing: 2px;">AUTO<span style="color: #00A3FF;">VERSE</span> DASHBOARD</h1>
    <h3 style="color: #888; margin-top: 20px;">Welcome back, <?php echo $_SESSION['user_name']; ?>!</h3>
    <p style="margin-top: 15px;">You have successfully logged into the system.</p>
</body>
</html>