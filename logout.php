<?php
// logout.php
require_once 'config/db.php';

startSecureSession();

// Destroy the session and redirect to login page
session_unset();
session_destroy();

redirect('login.php');
?>
