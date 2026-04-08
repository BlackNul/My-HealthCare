<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

$user_id = $_SESSION["id"];

// Initialize variables
$goals = [];
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Fetch goals data
try {
    $stmt = $pdo->prepare("SELECT * FROM goals WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $goals = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $error = "Error fetching goals: " . $e->getMessage();
    // Even if there's an error, ensure $goals is an array to prevent count() error
    $goals = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goals - My HealthCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00d4ff;
            --secondary: #6366f1;
            --accent: #f72585;
            --purple: #7209b7;
            --bg-dark: #0a0a0f;
            --bg-card: #121218;
            --text-light: #ffffff;
            --text-gray: #a0a0b0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-light);
            min-height: 100vh;
            cursor: default;
            overflow-x: hidden;
        }

        /* Canvas Background */
        #canvas-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* Navigation - Refined */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.5rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(10, 10, 15, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        nav.scrolled {
            padding: 1rem 5%;
            background: rgba(10, 10, 15, 0.95);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            cursor: pointer;
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo::before {
            content: '❤️';
            position: absolute;
            left: -25px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(10px); }
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            transition: color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-links a::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            transform: translateX(-50%);
        }

        .nav-links a:hover::before {
            width: 100%;
        }

        /* Main Content */
        .main-content {
            margin-top: 100px;
            padding: 2rem 5%;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        .page-header {
            margin-bottom: 2rem;
            text-align: center;
        }

        .page-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: var(--text-gray);
            margin-bottom: 2rem;
        }

        /* Goals Grid */
        .goals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        /* Goal Card */
        .goal-card {
            background: linear-gradient(135deg, rgba(18, 18, 24, 0.9), rgba(18, 18, 24, 0.6));
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .goal-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            opacity: 0;
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: -1;
        }

        .goal-card:hover::before {
            opacity: 0.1;
        }

        .goal-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 30px 60px rgba(0, 212, 255, 0.2);
        }

        .goal-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .goal-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.3);
            transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .goal-card:hover .goal-icon {
            transform: rotateY(180deg) scale(1.1);
        }

        .goal-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-light);
        }

        .goal-category {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: rgba(0, 212, 255, 0.2);
            color: var(--primary);
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .goal-details {
            margin-bottom: 1.5rem;
        }

        .goal-target {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: var(--text-gray);
        }

        .goal-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .progress-container {
            margin: 1.5rem 0;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-gray);
        }

        .progress-bar {
            height: 12px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 6px;
            transition: width 1s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shine 2s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .status-badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-active {
            background: rgba(0, 212, 255, 0.2);
            color: var(--primary);
        }

        .status-in-progress {
            background: rgba(99, 102, 241, 0.2);
            color: var(--secondary);
        }

        .status-achieved {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }

        .status-missed {
            background: rgba(247, 37, 133, 0.2);
            color: var(--accent);
        }

        .goal-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn {
            padding: 0.7rem 1.2rem;
            border: none;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            flex: 1;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.3);
        }
                
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
        }
                
        .modal-content {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            margin: 5% auto;
            padding: 0;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            animation: modalAppear 0.3s ease-out;
        }
                
        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
                
        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
                
        .modal-header h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
                
        .close {
            font-size: 2rem;
            font-weight: bold;
            color: var(--text-gray);
            cursor: pointer;
            transition: all 0.3s ease;
        }
                
        .close:hover {
            color: var(--primary);
            transform: rotate(90deg);
        }
                
        .modal-body {
            padding: 2rem;
        }
                
        .form-group {
            margin-bottom: 1.5rem;
        }
                
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-light);
        }
                
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
                
        /* Fix for select dropdown options visibility */
        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2300d4ff' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
            cursor: pointer;
        }
                
        select.form-control option {
            background: var(--bg-card);
            color: var(--text-light);
            padding: 0.5rem;
        }
                
        select.form-control option:hover {
            background: var(--primary);
            color: white;
        }
                
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.2);
        }
                
        .form-row {
            display: flex;
            gap: 1rem;
        }
                
        .form-row .form-group {
            flex: 1;
        }
                
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
                
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
                
        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease-out;
        }
                
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
                
        .alert-success {
            background: rgba(46, 204, 113, 0.15);
            border: 1px solid rgba(46, 204, 113, 0.3);
            color: #2ecc71;
        }
                
        .alert-error {
            background: rgba(231, 76, 60, 0.15);
            border: 1px solid rgba(231, 76, 60, 0.3);
            color: #e74c3c;
        }
                
        .alert i {
            font-size: 1.2rem;
        }
        
        /* Page Actions */
        .page-actions {
            margin-bottom: 2rem;
            text-align: right;
        }
        
        .page-actions .btn {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, rgba(18, 18, 24, 0.9), rgba(18, 18, 24, 0.6));
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .empty-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: var(--text-light);
        }

        .empty-text {
            color: var(--text-gray);
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .goals-grid {
                grid-template-columns: 1fr;
            }
            
            .goal-actions {
                flex-direction: column;
            }
            
            .nav-links {
                gap: 1rem;
            }
        }
    </style>
</head>
<body>

    
    <!-- Canvas Background -->
    <canvas id="canvas-bg"></canvas>

    <!-- Navigation -->
    <nav>
        <div class="logo">My HealthCare</div>
        <ul class="nav-links">
            <li><a href="modern-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="modern-profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="health-services.php"><i class="fas fa-heartbeat"></i> Health Services</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1>Health Goals</h1>
            <p class="page-subtitle">Track and achieve your personal wellness objectives</p>
        </div>
        
        <!-- Success and Error Messages -->
        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Goal created successfully!
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (count($goals) > 0): ?>
            <div class="page-actions">
                <button class="btn btn-primary" onclick="showGoalForm()">
                    <i class="fas fa-plus"></i> Add New Goal
                </button>
            </div>
            
            <div class="goals-grid">
                <?php foreach ($goals as $goal): ?>
                    <div class="goal-card">
                        <div class="goal-header">
                            <div class="goal-icon">
                                <i class="fas fa-<?php 
                                    switch($goal['category']) {
                                        case 'fitness': echo 'dumbbell'; break;
                                        case 'nutrition': echo 'apple-alt'; break;
                                        case 'sleep': echo 'moon'; break;
                                        case 'mental-health': echo 'brain'; break;
                                        case 'medical': echo 'heartbeat'; break;
                                        default: echo 'bullseye';
                                    }
                                ?>"></i>
                            </div>
                            <div class="goal-title">
                                <?php echo htmlspecialchars($goal['goal_name']); ?>
                            </div>
                        </div>
                        
                        <div class="goal-category">
                            <?php echo ucfirst(str_replace('-', ' ', $goal['category'])); ?>
                        </div>
                        
                        <div class="goal-details">
                            <div class="goal-target">Target:</div>
                            <div class="goal-value">
                                <?php echo htmlspecialchars($goal['target_value'] . ' ' . $goal['unit']); ?>
                            </div>
                            
                            <div class="progress-container">
                                <div class="progress-label">
                                    <span>Progress</span>
                                    <span>
                                        <?php 
                                        $progress = $goal['target_value'] > 0 ? 
                                            min(100, ($goal['current_progress'] / $goal['target_value']) * 100) : 0;
                                        echo number_format($progress, 1) . '%';
                                        ?>
                                    </span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $progress; ?>%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="status-badge status-<?php echo $goal['status']; ?>">
                            <?php echo ucfirst(str_replace('-', ' ', $goal['status'])); ?>
                        </div>
                        
                        <div class="goal-actions">
                            <button class="btn btn-primary">
                                <i class="fas fa-edit"></i> Update Progress
                            </button>
                            <button class="btn btn-outline">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3 class="empty-title">No Goals Yet</h3>
                <p class="empty-text">Start your health journey by setting your first wellness goal</p>
                <button class="btn btn-primary" onclick="showGoalForm()">
                    <i class="fas fa-plus"></i> Set Your First Goal
                </button>
            </div>
        <?php endif; ?>
        
        <!-- Goal Creation Form Modal -->
        <div class="modal" id="goalModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Create New Goal</h2>
                    <span class="close" onclick="closeGoalForm()">&times;</span>
                </div>
                <div class="modal-body">
                    <form id="goalForm" method="POST" action="add-goal.php">
                        <div class="form-group">
                            <label for="goal_name">Goal Name</label>
                            <input type="text" id="goal_name" name="goal_name" class="form-control" placeholder="e.g., Walk 10,000 steps daily" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category" class="form-control" required>
                                <option value="">Select a category</option>
                                <option value="fitness">Fitness</option>
                                <option value="nutrition">Nutrition</option>
                                <option value="sleep">Sleep</option>
                                <option value="mental-health">Mental Health</option>
                                <option value="medical">Medical</option>
                                <option value="weight">Weight Management</option>
                                <option value="hydration">Hydration</option>
                                <option value="medication">Medication Adherence</option>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="target_value">Target Value</label>
                                <input type="number" id="target_value" name="target_value" class="form-control" placeholder="e.g., 10000" step="0.01" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="unit">Unit</label>
                                <select id="unit" name="unit" class="form-control" required>
                                    <option value="">Select unit</option>
                                    <option value="steps">Steps</option>
                                    <option value="km">Kilometers</option>
                                    <option value="miles">Miles</option>
                                    <option value="minutes">Minutes</option>
                                    <option value="hours">Hours</option>
                                    <option value="calories">Calories</option>
                                    <option value="ml">Milliliters</option>
                                    <option value="glasses">Glasses</option>
                                    <option value="kg">Kilograms</option>
                                    <option value="lbs">Pounds</option>
                                    <option value="times">Times</option>
                                    <option value="percentage">Percentage</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="frequency">Frequency</label>
                            <select id="frequency" name="frequency" class="form-control" required>
                                <option value="">Select frequency</option>
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                                <option value="one-time">One-time</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="deadline">Deadline (Optional)</label>
                            <input type="date" id="deadline" name="deadline" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Notes (Optional)</label>
                            <textarea id="notes" name="notes" class="form-control" placeholder="Add any additional notes or motivation for this goal"></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" onclick="closeGoalForm()">Cancel</button>
                            <button type="submit" class="btn btn-primary">Create Goal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function showGoalForm() {
            document.getElementById('goalModal').style.display = 'block';
        }
        
        function closeGoalForm() {
            document.getElementById('goalModal').style.display = 'none';
            document.getElementById('goalForm').reset();
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('goalModal');
            if (event.target == modal) {
                closeGoalForm();
            }
        }
        
        // Form validation
        document.getElementById('goalForm').addEventListener('submit', function(e) {
            const goalName = document.getElementById('goal_name').value.trim();
            const category = document.getElementById('category').value;
            const targetValue = document.getElementById('target_value').value;
            const unit = document.getElementById('unit').value;
            const frequency = document.getElementById('frequency').value;
            
            if (!goalName || !category || !targetValue || !unit || !frequency) {
                e.preventDefault();
                alert('Please fill in all required fields');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
            submitBtn.disabled = true;
        });
        
        // Auto-dismiss success messages
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(function() {
                    successAlert.style.opacity = '0';
                    successAlert.style.transform = 'translateY(-20px)';
                    setTimeout(function() {
                        successAlert.remove();
                    }, 300);
                }, 3000);
            }
        });


        // Canvas Background - Optimized
        const canvas = document.getElementById('canvas-bg');
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const particles = [];
        const particleCount = 100;

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.vx = (Math.random() - 0.5) * 0.5;
                this.vy = (Math.random() - 0.5) * 0.5;
                this.radius = Math.random() * 2;
            }

            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(0, 212, 255, 0.5)';
                ctx.fill();
            }

            update() {
                this.x += this.vx;
                this.y += this.vy;

                if (this.x < 0 || this.x > canvas.width) this.vx *= -1;
                if (this.y < 0 || this.y > canvas.height) this.vy *= -1;

                this.draw();
            }
        }

        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(particle => particle.update());

            particles.forEach((p1, i) => {
                particles.slice(i + 1).forEach(p2 => {
                    const dx = p1.x - p2.x;
                    const dy = p1.y - p2.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < 150) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(0, 212, 255, ${0.2 * (1 - distance / 150)})`;
                        ctx.lineWidth = 0.5;
                        ctx.moveTo(p1.x, p1.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.stroke();
                    }
                });
            });

            requestAnimationFrame(animate);
        }

        animate();

        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Navigation active state
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-links a');
            
            if (navLinks.length > 0) {
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        navLinks.forEach(l => l.classList.remove('active'));
                        this.classList.add('active');
                    });
                });
            }
        });
    </script>
</body>
</html>