<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

// Check if form was submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user_id = $_SESSION["id"];
    
    // Get form data
    $title = trim($_POST["title"] ?? '');
    $description = trim($_POST["description"] ?? '');
    $reminder_type = trim($_POST["reminder_type"] ?? '');
    $remind_date = trim($_POST["remind_date"] ?? '');
    $remind_time = trim($_POST["remind_time"] ?? '');
    $is_recurring = isset($_POST["is_recurring"]) ? 1 : 0;
    $recurrence_pattern = $is_recurring ? trim($_POST["recurrence_pattern"] ?? '') : null;
    
    // Validate required fields
    if(empty($title) || empty($reminder_type) || empty($remind_date) || empty($remind_time)){
        $error = "Please fill in all required fields.";
    } else {
        // Combine date and time
        $remind_datetime = $remind_date . ' ' . $remind_time . ':00';
        
        // Insert reminder into database
        try {
            $sql = "INSERT INTO reminders (user_id, title, description, reminder_type, remind_at, is_recurring, recurrence_pattern) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id, $title, $description, $reminder_type, $remind_datetime, $is_recurring, $recurrence_pattern]);
            
            // Success - redirect back to reminders page
            header("location: modern-reminders.php?success=1");
            exit;
        } catch(PDOException $e) {
            $error = "Error creating reminder: " . $e->getMessage();
        }
    }
}

// If there's an error or form wasn't submitted, redirect back with error
if(isset($error)){
    header("location: modern-reminders.php?error=" . urlencode($error));
} else {
    header("location: modern-reminders.php");
}
exit;
?>