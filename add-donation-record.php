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
    $donation_date = trim($_POST["donation_date"]);
    $donation_location = trim($_POST["donation_location"]);
    $donation_type = trim($_POST["donation_type"]);
    $donation_notes = isset($_POST["donation_notes"]) ? trim($_POST["donation_notes"]) : '';
    
    // Validate required fields
    if(empty($donation_date) || empty($donation_location) || empty($donation_type)){
        header("location: modern-blood-bank.php?error=Please fill in all required fields");
        exit;
    }
    
    // Validate donation date (not in future)
    $today = date('Y-m-d');
    if($donation_date > $today){
        header("location: modern-blood-bank.php?error=Donation date cannot be in the future");
        exit;
    }
    
    // Insert donation record
    try {
        $stmt = $pdo->prepare("INSERT INTO blood_donations (user_id, donation_date, location, donation_type, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_id, 
            $donation_date, 
            $donation_location, 
            $donation_type, 
            $donation_notes
        ]);
        
        header("location: modern-blood-bank.php?success=Donation record added successfully! Thank you for your contribution.");
    } catch(PDOException $e){
        header("location: modern-blood-bank.php?error=Error adding record: " . $e->getMessage());
    }
} else {
    header("location: modern-blood-bank.php");
}
?>
