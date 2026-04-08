<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

$user_id = $_SESSION["id"];

// Initialize variables
$blood_records = [];
$user_blood = [];
$matching_donors = [];
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
$user_blood_group = ''; // Initialize to empty string
$user_full_name = '';

// Fetch user's blood group
try {
    $stmt = $pdo->prepare("SELECT blood_group, full_name FROM personal_info WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user_info = $stmt->fetch();
    
    if($user_info) {
        $user_blood_group = $user_info['blood_group'] ?? '';
        $user_full_name = $user_info['full_name'] ?? '';
        
        // Fetch matching donors with same blood type
        if($user_blood_group) {
            $stmt = $pdo->prepare("SELECT * FROM blood_bank WHERE blood_group = ? AND user_id != ? AND availability = 'available' ORDER BY created_at DESC");
            $stmt->execute([$user_blood_group, $user_id]);
            $matching_donors = $stmt->fetchAll();
        }
        
        // Fetch user's own blood bank records
        $stmt = $pdo->prepare("SELECT * FROM blood_bank WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        $blood_records = $stmt->fetchAll();
    }
    
} catch(PDOException $e) {
    $error = "Error fetching blood bank data: " . $e->getMessage();
    $blood_records = [];
    $matching_donors = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank - My HealthCare</title>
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
            overflow-x: hidden;
        }

        /* Background Canvas */
        #canvas-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.5rem 5%;
            background: rgba(10, 10, 15, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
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

        .nav-links a:hover {
            color: var(--primary);
        }

        /* Main Content */
        .main-content {
            margin-top: 100px;
            padding: 2rem 5%;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: var(--text-gray);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Blood Group Display */
        .blood-group-display {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .blood-group-title {
            font-size: 1.2rem;
            color: var(--text-gray);
            margin-bottom: 1rem;
        }

        .blood-group-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ff4757, #ff6b81);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        /* Sections */
        .section {
            margin-bottom: 3rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--bg-dark);
            transform: translateY(-3px);
        }

        /* Donor Cards */
        .donors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .donor-card {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .donor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border-color: var(--primary);
        }

        .donor-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .donor-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .donor-info h3 {
            font-size: 1.2rem;
            margin-bottom: 0.25rem;
        }

        .donor-info p {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        .donor-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 1rem;
        }

        .detail-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 0.75rem;
            border-radius: 10px;
        }

        .detail-label {
            font-size: 0.8rem;
            color: var(--text-gray);
            margin-bottom: 0.25rem;
        }

        .detail-value {
            font-weight: 600;
        }

        .availability-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .available {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }

        .unavailable {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
        }

        /* Empty State */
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

        /* Responsive */
        @media (max-width: 768px) {
            .donors-grid {
                grid-template-columns: 1fr;
            }
            
            .donor-details {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <canvas id="canvas-bg"></canvas>
    
    <nav>
        <div class="logo">My HealthCare</div>
        <ul class="nav-links">
            <li><a href="modern-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="modern-profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="health-services.php"><i class="fas fa-heartbeat"></i> Health Services</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <div class="page-header">
            <h1>Blood Bank</h1>
            <p class="page-subtitle">Find blood donors with matching blood types and manage your blood donation records</p>
        </div>
        
        <!-- Success and Error Messages -->
        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success === '1' ? 'Operation completed successfully!' : htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Blood Group Display -->
        <?php if($user_blood_group): ?>
            <div class="blood-group-display">
                <div class="blood-group-title">Your Blood Group</div>
                <div class="blood-group-value"><?php echo htmlspecialchars($user_blood_group); ?></div>
                <p>Matching donors available in your area</p>
            </div>
        <?php else: ?>
            <div class="blood-group-display" style="background: linear-gradient(135deg, rgba(255, 71, 87, 0.1), rgba(255, 107, 129, 0.1)); border-color: rgba(255, 71, 87, 0.3);">
                <div class="blood-group-title" style="color: var(--text-gray);">Blood Group Not Set</div>
                <div style="margin-top: 1rem; color: var(--text-gray);">
                    <i class="fas fa-info-circle"></i> Please add your blood group in your 
                    <a href="modern-profile.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Profile Settings</a> 
                    to see matching donors and request blood.
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Get Blood Section (Request Blood) -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Request Blood</h2>
                <button class="btn btn-primary" onclick="showBloodRequestForm()">
                    <i class="fas fa-plus"></i> Request Blood
                </button>
            </div>
            
            <p style="color: var(--text-gray); margin-bottom: 1rem;">Need blood urgently? Submit a request and we'll notify matching donors in your area.</p>
        </div>
        
        <!-- Matching Donors Section -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Matching Blood Donors</h2>
                <button class="btn btn-primary" onclick="showDonorRegistrationForm()">
                    <i class="fas fa-plus"></i> Register as Donor
                </button>
            </div>
            
            <?php if (count($matching_donors) > 0): ?>
                <div class="donors-grid">
                    <?php foreach ($matching_donors as $donor): ?>
                        <div class="donor-card">
                            <div class="donor-header">
                                <div class="donor-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="donor-info">
                                    <h3><?php echo htmlspecialchars($donor['full_name']); ?></h3>
                                    <p><?php echo htmlspecialchars($donor['blood_group']); ?> Blood Type</p>
                                </div>
                            </div>
                            
                            <div class="donor-details">
                                <div class="detail-item">
                                    <div class="detail-label">City</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($donor['city'] ?? 'Not specified'); ?></div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">Phone</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($donor['phone'] ?? 'Not available'); ?></div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">Email</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($donor['email'] ?? 'Not available'); ?></div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value">
                                        <span class="availability-badge <?php echo $donor['availability']; ?>">
                                            <?php echo ucfirst($donor['availability']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if($donor['last_donation']): ?>
                                <div class="detail-item" style="margin-top: 1rem;">
                                    <div class="detail-label">Last Donation</div>
                                    <div class="detail-value"><?php echo date('M j, Y', strtotime($donor['last_donation'])); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h3 class="empty-title">No Matching Donors Found</h3>
                    <p class="empty-text">No donors with <?php echo $user_blood_group ? htmlspecialchars($user_blood_group) : 'your blood type'; ?> are currently registered in our system.</p>
                    <button class="btn btn-primary" onclick="showDonorRegistrationForm()">
                        <i class="fas fa-plus"></i> Register as Donor
                    </button>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Your Blood Records -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Your Blood Donation History</h2>
                    <button class="btn btn-primary" onclick="showAddDonationRecord()">
                        <i class="fas fa-plus"></i> Add Donation
                    </button>
            </div>
            
            <?php if (count($blood_records) > 0): ?>
                <div class="donors-grid">
                    <?php foreach ($blood_records as $record): ?>
                        <div class="donor-card">
                            <div class="donor-header">
                                <div class="donor-avatar">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <div class="donor-info">
                                    <h3>Blood Donation</h3>
                                    <p>Record ID: <?php echo $record['record_id']; ?></p>
                                </div>
                            </div>
                            
                            <div class="donor-details">
                                <div class="detail-item">
                                    <div class="detail-label">Date</div>
                                    <div class="detail-value"><?php echo date('M j, Y', strtotime($record['created_at'])); ?></div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">Status</div>
                                    <div class="detail-value">
                                        <span class="availability-badge <?php echo $record['availability']; ?>">
                                            <?php echo ucfirst($record['availability']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3 class="empty-title">No Donation Records</h3>
                    <p class="empty-text">You haven't recorded any blood donations yet.</p>
                    <button class="btn btn-primary" onclick="showAddDonationRecord()">
                        <i class="fas fa-plus"></i> Add First Donation
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Canvas Background
        const canvas = document.getElementById('canvas-bg');
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const particles = [];
        const particleCount = 80;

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
                ctx.fillStyle = 'rgba(255, 71, 87, 0.5)';
                ctx.fill();
            }

            update() {
                this.x += this.vx;
                this.y += this.vy;

                if (this.x < 0 || this.x > canvas.width) this.vx *= -1;
                if (this.y < 0 || this.y > canvas.height) this.vy *= -1;
            }
        }

        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            particles.forEach(particle => {
                particle.update();
                particle.draw();
            });
            
            requestAnimationFrame(animate);
        }

        animate();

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

        // Responsive canvas
        window.addEventListener('resize', function() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
    </script>
</body>
</html>