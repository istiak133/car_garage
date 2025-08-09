<?php
// navbar.php
session_start();

// Dynamically generate the base URL
$baseUrl = "http://" . $_SERVER['HTTP_HOST'] . "/garaj";

// Display the navbar only if the user is logged in
if (isset($_SESSION['user_id'])): ?>
<nav>
    <ul>
        <li><a href="<?php echo $baseUrl; ?>/index.php">Home</a></li>
        <li><a href="<?php echo $baseUrl; ?>/profile.php">User Profile</a></li>
        <li><a href="<?php echo $baseUrl; ?>/dashboard.php">User Dashboard</a></li>
        <li><a href="<?php echo $baseUrl; ?>/booking.php">Book Appointment</a></li>
        <li><a href="<?php echo $baseUrl; ?>/appointments.php">My Appointments</a></li>
        <li><a href="<?php echo $baseUrl; ?>/history.php">Service History</a></li>
        <li><a href="<?php echo $baseUrl; ?>/logout.php">Logout</a></li>
    </ul>
</nav>
<?php endif; ?>

