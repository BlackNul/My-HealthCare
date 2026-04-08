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
    $goal_name = trim($_POST["goal_name"] ?? '');
    $category = trim($_POST["category"] ?? '');
    $target_value = trim($_POST["target_value"] ?? '');
    $unit = trim($_POST["unit"] ?? '');
    $frequency = trim($_POST["frequency"] ?? '');
    $deadline = !empty($_POST["deadline"]) ? $_POST["deadline"] : null;
    $notes = trim($_POST["notes"] ?? '');
    
    // Validate required fields
    if(empty($goal_name) || empty($category) || empty($target_value) || empty($unit) || empty($frequency)){
        $error = "Please fill in all required fields.";
    } else {
        // Insert goal into database
        try {
            $sql = "INSERT INTO goals (user_id, goal_name, category, target_value, unit, frequency, deadline, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id, $goal_name, $category, $target_value, $unit, $frequency, $deadline, $notes]);
            
            // Success - redirect back to goals page
            header("location: modern-goals.php?success=1");
            exit;
        } catch(PDOException $e) {
            $error = "Error creating goal: " . $e->getMessage();
        }
    }
}

// If there's an error or form wasn't submitted, redirect back with error
if(isset($error)){
    header("location: modern-goals.php?error=" . urlencode($error));
} else {
    header("location: modern-goals.php");
}
exit;
?>