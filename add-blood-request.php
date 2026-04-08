<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user_id = $_SESSION["id"];
    
    // Get and sanitize input data
    $patient_name = trim($_POST["patient_name"]);
    $blood_group_required = trim($_POST["blood_group_required"]);
    $units_needed = intval($_POST["units_needed"]);
    $urgency = trim($_POST["urgency"]);
    $hospital_name = trim($_POST["hospital_name"]);
    $contact_phone = trim($_POST["contact_phone"]);
    $request_notes = isset($_POST["request_notes"]) ? trim($_POST["request_notes"]) : '';
    
    // Validate required fields
    if(empty($patient_name) || empty($blood_group_required) || empty($urgency) || empty($hospital_name) || empty($contact_phone)){
        header("location: modern-blood-bank.php?error=Please fill in all required fields");
        exit;
    }
    
    // Validate units needed
    if($units_needed < 1 || $units_needed > 10){
        header("location: modern-blood-bank.php?error=Units needed must be between 1 and 10");
        exit;
    }
    
    // Insert blood request into database
    try {
        $stmt = $pdo->prepare("INSERT INTO blood_requests (user_id, patient_name, blood_group_required, units_needed, urgency, hospital_name, contact_phone, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([
            $user_id, 
            $patient_name, 
            $blood_group_required, 
            $units_needed, 
            $urgency, 
            $hospital_name, 
            $contact_phone, 
            $request_notes
        ]);
        
        header("location: modern-blood-bank.php?success=Blood request submitted successfully! We'll notify matching donors.");
    } catch(PDOException $e){
        header("location: modern-blood-bank.php?error=Error submitting request: " . $e->getMessage());
    }
} else {
    header("location: modern-blood-bank.php");
}
?>
