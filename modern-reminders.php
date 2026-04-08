<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

$user_id = $_SESSION["id"];

// Initialize variables
$reminders = [];
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Fetch reminders data
try {
    $stmt = $pdo->prepare("SELECT * FROM reminders WHERE user_id = ? ORDER BY remind_at DESC");
    $stmt->execute([$user_id]);
    $reminders = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $error = "Error fetching reminders: " . $e->getMessage();
    // Even if there's an error, ensure $reminders is an array to prevent count() error
    $reminders = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reminders - My HealthCare</title>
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

        /* Reminders Grid */
        .reminders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        /* Reminder Card */
        .reminder-card {
            background: linear-gradient(135deg, rgba(18, 18, 24, 0.9), rgba(18, 18, 24, 0.6));
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
                
        .reminder-card::before {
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
                
        .reminder-card:hover::before {
            opacity: 0.1;
        }
                
        .reminder-card:hover {
            transform: translateY(-5px) scale(1.01);
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.2);
        }
                
        .reminder-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }
                
        .reminder-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 212, 255, 0.3);
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }
                
        .reminder-card:hover .reminder-icon {
            transform: scale(1.1);
        }
                
        .reminder-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-light);
            flex-grow: 1;
        }
                
        .reminder-description {
            color: var(--text-gray);
            line-height: 1.5;
            margin: 0.5rem 0;
            font-size: 0.95rem;
        }

        .reminder-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin: 0.5rem 0;
        }
        
        .meta-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .meta-label {
            font-size: 0.75rem;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .meta-value {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-light);
        }
        
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
            align-self: flex-start;
        }
        
        .status-pending {
            background: rgba(0, 212, 255, 0.15);
            color: var(--primary);
        }
        
        .status-completed {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
        }
        
        .status-overdue {
            background: rgba(247, 37, 133, 0.15);
            color: var(--accent);
        }
        
        .reminder-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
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

        .btn-success {
            background: rgba(16, 185, 129, 0.2);
            border: 2px solid #10b981;
            color: #10b981;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.3);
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
                
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }
                
        /* Form Styling */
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
                
        input[type="checkbox"] {
            width: auto;
            margin-right: 0.5rem;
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

        /* Responsive */
        @media (max-width: 768px) {
            .reminders-grid {
                grid-template-columns: 1fr;
            }
            
            .reminder-actions {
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
            <h1>Reminders</h1>
            <p class="page-subtitle">Never miss important health appointments and medication schedules</p>
        </div>
        
        <!-- Success and Error Messages -->
        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Reminder created successfully!
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (count($reminders) > 0): ?>
            <div class="page-actions">
                <button class="btn btn-primary" onclick="showReminderForm()">
                    <i class="fas fa-plus"></i> Add New Reminder
                </button>
            </div>
            
            <div class="reminders-grid">
                <?php foreach ($reminders as $reminder): ?>
                    <div class="reminder-card">
                        <div class="reminder-header">
                            <div class="reminder-icon">
                                <i class="fas fa-<?php 
                                    switch($reminder['reminder_type']) {
                                        case 'medication': echo 'pills'; break;
                                        case 'appointment': echo 'calendar-check'; break;
                                        case 'goal': echo 'bullseye'; break;
                                        default: echo 'bell';
                                    }
                                ?>"></i>
                            </div>
                            <div class="reminder-title">
                                <?php echo htmlspecialchars($reminder['title']); ?>
                            </div>
                            <div class="status-badge status-<?php 
                                $now = new DateTime();
                                $remind_time = new DateTime($reminder['remind_at']);
                                if ($reminder['is_completed']) {
                                    echo 'completed';
                                } elseif ($remind_time < $now) {
                                    echo 'overdue';
                                } else {
                                    echo 'pending';
                                }
                            ?>">
                                <?php 
                                if ($reminder['is_completed']) {
                                    echo 'Completed';
                                } elseif ($remind_time < $now) {
                                    echo 'Overdue';
                                } else {
                                    echo 'Pending';
                                }
                                ?>
                            </div>
                        </div>
                        
                        <div class="reminder-meta">
                            <div class="meta-item">
                                <div class="meta-label">Type</div>
                                <div class="meta-value"><?php echo ucfirst(str_replace('-', ' ', $reminder['reminder_type'])); ?></div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-label">Time</div>
                                <div class="meta-value"><?php echo date('M j, Y \a\t g:i A', strtotime($reminder['remind_at'])); ?></div>
                            </div>
                        </div>
                        
                        <?php if ($reminder['description']): ?>
                            <div class="reminder-description">
                                <?php echo htmlspecialchars($reminder['description']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="reminder-actions">
                            <?php if (!$reminder['is_completed']): ?>
                                <button class="btn btn-success">
                                    <i class="fas fa-check"></i> Mark Complete
                                </button>
                            <?php endif; ?>
                            <button class="btn btn-outline">
                                <i class="fas fa-edit"></i> Edit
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
                    <i class="fas fa-bell-slash"></i>
                </div>
                <h3 class="empty-title">No Reminders</h3>
                <p class="empty-text">Set up your first health reminder to stay on track with your wellness goals</p>
                <button class="btn btn-primary" onclick="showReminderForm()">
                    <i class="fas fa-plus"></i> Create Reminder
                </button>
            </div>
        <?php endif; ?>
        
        <!-- Reminder Creation Form Modal -->
        <div class="modal" id="reminderModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Create New Reminder</h2>
                    <span class="close" onclick="closeReminderForm()">&times;</span>
                </div>
                <div class="modal-body">
                    <form id="reminderForm" method="POST" action="add-reminder.php">
                        <div class="form-group">
                            <label for="title">Reminder Title</label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="e.g., Take morning medication" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description (Optional)</label>
                            <textarea id="description" name="description" class="form-control" placeholder="Add details about this reminder"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="reminder_type">Reminder Type</label>
                            <select id="reminder_type" name="reminder_type" class="form-control" required>
                                <option value="">Select type</option>
                                <option value="medication">Medication</option>
                                <option value="appointment">Appointment</option>
                                <option value="goal">Goal Progress</option>
                                <option value="general">General Health</option>
                                <option value="exercise">Exercise</option>
                                <option value="meal">Meal Time</option>
                                <option value="hydration">Hydration</option>
                                <option value="sleep">Sleep Schedule</option>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="remind_date">Date</label>
                                <input type="date" id="remind_date" name="remind_date" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="remind_time">Time</label>
                                <input type="time" id="remind_time" name="remind_time" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="is_recurring">
                                <input type="checkbox" id="is_recurring" name="is_recurring" value="1">
                                Recurring Reminder
                            </label>
                        </div>
                        
                        <div class="form-group" id="recurrence_options" style="display: none;">
                            <label for="recurrence_pattern">Repeat Every</label>
                            <select id="recurrence_pattern" name="recurrence_pattern" class="form-control">
                                <option value="daily">Day</option>
                                <option value="weekly">Week</option>
                                <option value="monthly">Month</option>
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" onclick="closeReminderForm()">Cancel</button>
                            <button type="submit" class="btn btn-primary">Create Reminder</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function showReminderForm() {
            document.getElementById('reminderModal').style.display = 'block';
        }
        
        function closeReminderForm() {
            document.getElementById('reminderModal').style.display = 'none';
            document.getElementById('reminderForm').reset();
            document.getElementById('recurrence_options').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('reminderModal');
            if (event.target == modal) {
                closeReminderForm();
            }
        }
        
        // Toggle recurrence options
        document.getElementById('is_recurring').addEventListener('change', function() {
            const recurrenceOptions = document.getElementById('recurrence_options');
            recurrenceOptions.style.display = this.checked ? 'block' : 'none';
        });
        
        // Set min date to today
        document.getElementById('remind_date').min = new Date().toISOString().split('T')[0];
        
        // Form validation
        document.getElementById('reminderForm').addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const reminderType = document.getElementById('reminder_type').value;
            const remindDate = document.getElementById('remind_date').value;
            const remindTime = document.getElementById('remind_time').value;
            
            if (!title || !reminderType || !remindDate || !remindTime) {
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