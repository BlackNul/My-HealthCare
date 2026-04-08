<?php
// Logout script for My HealthCare application
session_start();

// Unset all of the session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to modern login page
header("location: modern-login-ref.html");
exit;
?>