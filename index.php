<?php
// Index page for My HealthCare application
// Redirects logged in users to dashboard, shows homepage to guests

session_start();

// Check if user is logged in
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    // User is logged in, redirect to modern dashboard
    header("location: modern-dashboard.php");
    exit;
} else {
    // User not logged in, redirect to modern homepage
    header("location: modern-index-ref.html");
    exit;
}
?>