<?php
// header.php
require_once 'config/db.php';
startSecureSession();

// Define base path for navigation
$basePath = "/garaj";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GARAJ</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <?php if (isLoggedIn()): ?>
            <!-- Show welcome message and navbar only if logged in -->
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
            <nav>
                <ul>
                    <li><a href="<?php echo $basePath; ?>/index.php">Home</a></li>
                    <li><a href="<?php echo $basePath; ?>/profile.php">User Profile</a></li>
                    <li><a href="<?php echo $basePath; ?>/dashboard.php">User Dashboard</a></li>
                    <li><a href="<?php echo $basePath; ?>/booking.php">Book Appointment</a></li>
                    <li><a href="<?php echo $basePath; ?>/appointments.php">My Appointments</a></li>
                    <li><a href="<?php echo $basePath; ?>/history.php">Service History</a></li>
                </ul>
            </nav>
        <?php else: ?>
            <!-- Show simple header for non-logged in users -->
            <h1>GARAJ - Car Service Center</h1>
        <?php endif; ?>
    </header>