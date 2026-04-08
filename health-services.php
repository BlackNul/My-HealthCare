<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

$user_id = $_SESSION["id"];

// Initialize count variables to prevent undefined variable errors
$goals_count = 0;
$reminders_count = 0;
$blood_count = 0;
$allergies_count = 0;
$medications_count = 0;
$conditions_count = 0;

// Fetch counts for dashboard
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM goals WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $goals_count = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reminders WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $reminders_count = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM blood_bank WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $blood_count = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM allergies WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $allergies_count = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM medications WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $medications_count = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM medical_conditions WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $conditions_count = $stmt->fetchColumn();
    
} catch(PDOException $e) {
    $error = "Error fetching data: " . $e->getMessage();
    // Reset counts to zero in case of error
    $goals_count = 0;
    $reminders_count = 0;
    $blood_count = 0;
    $allergies_count = 0;
    $medications_count = 0;
    $conditions_count = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Services - My HealthCare</title>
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

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Service Card */
        .service-card {
            background: linear-gradient(135deg, rgba(18, 18, 24, 0.9), rgba(18, 18, 24, 0.6));
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            text-align: center;
        }

        .service-card::before {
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

        .service-card:hover::before {
            opacity: 0.1;
        }

        .service-card:hover {
            transform: translateY(-15px) scale(1.03);
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 30px 60px rgba(0, 212, 255, 0.2);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 15px 35px rgba(0, 212, 255, 0.3);
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .service-card:hover .service-icon {
            transform: rotateY(180deg) scale(1.2);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.5);
        }

        .service-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .service-description {
            color: var(--text-gray);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            font-size: 1.05rem;
        }

        .service-stats {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            text-decoration: none;
            display: inline-block;
            text-align: center;
            width: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.3);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 212, 255, 0.4);
        }

        /* Quick Stats Section */
        .stats-section {
            background: linear-gradient(135deg, rgba(18, 18, 24, 0.9), rgba(18, 18, 24, 0.6));
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .stats-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 1.5rem;
            border: 1px solid rgba(0, 212, 255, 0.2);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .stat-card:hover {
            background: rgba(0, 212, 255, 0.1);
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .stat-icon {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.75rem;
        }

        .stat-number {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-light);
            margin-bottom: 0.25rem;
        }

        .stat-name {
            font-size: 0.9rem;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .services-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
            <li><a href="health-services.php" class="active"><i class="fas fa-heartbeat"></i> Health Services</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1>Health Services</h1>
            <p class="page-subtitle">Access all your health management tools and services</p>
        </div>

        <!-- Quick Stats -->
        <div class="stats-section">
            <div class="stats-title">Your Health Overview</div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="stat-number"><?php echo $goals_count; ?></div>
                    <div class="stat-name">Goals</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="stat-number"><?php echo $reminders_count; ?></div>
                    <div class="stat-name">Reminders</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <div class="stat-number"><?php echo $blood_count; ?></div>
                    <div class="stat-name">Blood Records</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-allergies"></i>
                    </div>
                    <div class="stat-number"><?php echo $allergies_count; ?></div>
                    <div class="stat-name">Allergies</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="stat-number"><?php echo $medications_count; ?></div>
                    <div class="stat-name">Medications</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="stat-number"><?php echo $conditions_count; ?></div>
                    <div class="stat-name">Conditions</div>
                </div>
            </div>
        </div>

        <!-- Services Grid -->
        <div class="services-grid">
            <!-- Goals Service -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <div class="service-title">Health Goals</div>
                <div class="service-description">Set and track your wellness objectives with progress monitoring and achievement milestones.</div>
                <div class="service-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $goals_count; ?></div>
                        <div class="stat-label">Active Goals</div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="window.location.href='modern-goals.php'">
                    <i class="fas fa-arrow-right"></i> Manage Goals
                </button>
            </div>

            <!-- Reminders Service -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="service-title">Reminders</div>
                <div class="service-description">Never miss important health appointments, medication schedules, or wellness check-ins.</div>
                <div class="service-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $reminders_count; ?></div>
                        <div class="stat-label">Active Reminders</div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="window.location.href='modern-reminders.php'">
                    <i class="fas fa-arrow-right"></i> Set Reminders
                </button>
            </div>

            <!-- Blood Bank Service -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-tint"></i>
                </div>
                <div class="service-title">Blood Bank</div>
                <div class="service-description">Track your blood donation history, requests, and compatibility information.</div>
                <div class="service-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $blood_count; ?></div>
                        <div class="stat-label">Records</div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="window.location.href='modern-blood-bank.php'">
                    <i class="fas fa-arrow-right"></i> Blood Records
                </button>
            </div>

            <!-- Allergies Service -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-allergies"></i>
                </div>
                <div class="service-title">Allergies</div>
                <div class="service-description">Maintain your allergy information, severity levels, and reaction history for safety.</div>
                <div class="service-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $allergies_count; ?></div>
                        <div class="stat-label">Allergies</div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="window.location.href='modern-allergies.php'">
                    <i class="fas fa-arrow-right"></i> Manage Allergies
                </button>
            </div>

            <!-- Medications Service -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-pills"></i>
                </div>
                <div class="service-title">Medications</div>
                <div class="service-description">Keep track of your medications, dosages, schedules, and prescription history.</div>
                <div class="service-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $medications_count; ?></div>
                        <div class="stat-label">Medications</div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="window.location.href='modern-medications.php'">
                    <i class="fas fa-arrow-right"></i> Medication List
                </button>
            </div>

            <!-- Medical Conditions Service -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="service-title">Medical Conditions</div>
                <div class="service-description">Document your medical history, ongoing conditions, and treatment plans.</div>
                <div class="service-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo $conditions_count; ?></div>
                        <div class="stat-label">Conditions</div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="window.location.href='modern-medical-history.php'">
                    <i class="fas fa-arrow-right"></i> Medical History
                </button>
            </div>

            <!-- AI Assistant Service -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="service-title">AI Assistant</div>
                <div class="service-description">Get 24/7 personalized health advice, symptom checking, and wellness guidance.</div>
                <div class="service-stats">
                    <div class="stat-item">
                        <div class="stat-value">24/7</div>
                        <div class="stat-label">Available</div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="window.location.href='modern-ai-assistant.php'">
                    <i class="fas fa-arrow-right"></i> Chat Now
                </button>
            </div>
        </div>
    </div>

    <script>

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