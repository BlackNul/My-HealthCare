<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

$user_id = $_SESSION["id"];

// Initialize conditions variable to prevent undefined variable error
$conditions = [];

// Fetch medical conditions data
try {
    $stmt = $pdo->prepare("SELECT * FROM medical_conditions WHERE user_id = ? ORDER BY diagnosed_date DESC");
    $stmt->execute([$user_id]);
    $conditions = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $error = "Error fetching medical conditions data: " . $e->getMessage();
    // Even if there's an error, ensure $conditions is an array to prevent count() error
    $conditions = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Conditions - My HealthCare</title>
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
            cursor: none;
            overflow-x: hidden;
        }

        /* Enhanced Custom Cursor - Faster & Smoother */
        .cursor {
            width: 20px;
            height: 20px;
            border: 2px solid var(--primary);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: all 0.08s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: translate(-50%, -50%);
            mix-blend-mode: difference;
        }

        .cursor-follower {
            width: 40px;
            height: 40px;
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9998;
            transition: all 0.15s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform: translate(-50%, -50%);
        }

        .cursor.expand {
            width: 60px;
            height: 60px;
            background: rgba(0, 212, 255, 0.15);
            transition: all 0.2s cubic-bezier(0.68, -0.55, 0.265, 1.55);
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

        /* Conditions Grid */
        .conditions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        /* Condition Card */
        .condition-card {
            background: linear-gradient(135deg, rgba(18, 18, 24, 0.9), rgba(18, 18, 24, 0.6));
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .condition-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            opacity: 0;
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: -1;
        }

        .condition-card:hover::before {
            opacity: 0.1;
        }

        .condition-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: 0 30px 60px rgba(99, 102, 241, 0.2);
        }

        .condition-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .condition-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
            transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .condition-card:hover .condition-icon {
            transform: rotateY(180deg) scale(1.1);
        }

        .condition-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-light);
        }

        .condition-type {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: rgba(99, 102, 241, 0.2);
            color: var(--secondary);
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .condition-details {
            margin-bottom: 1.5rem;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            margin-bottom: 0.5rem;
            border-left: 3px solid var(--secondary);
        }

        .detail-label {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        .detail-value {
            color: var(--text-light);
            font-weight: 600;
        }

        .treatment-list {
            margin: 1rem 0;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            border-left: 3px solid var(--primary);
        }

        .treatment-list h4 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .treatment-item {
            color: var(--text-gray);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
            padding-left: 1rem;
            position: relative;
        }

        .treatment-item::before {
            content: '•';
            position: absolute;
            left: 0;
            color: var(--primary);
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
            background: rgba(247, 37, 133, 0.2);
            color: var(--accent);
        }

        .status-managed {
            background: rgba(0, 212, 255, 0.2);
            color: var(--primary);
        }

        .status-resolved {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }

        .condition-actions {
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
            border: 2px solid var(--secondary);
            color: var(--secondary);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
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
            color: var(--secondary);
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
            .conditions-grid {
                grid-template-columns: 1fr;
            }
            
            .condition-actions {
                flex-direction: column;
            }
            
            .nav-links {
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Custom Cursor -->
    <div class="cursor"></div>
    <div class="cursor-follower"></div>
    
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
            <h1>Medical Conditions</h1>
            <p class="page-subtitle">Track your medical history and ongoing conditions</p>
        </div>

        <?php if (count($conditions) > 0): ?>
            <div class="conditions-grid">
                <?php foreach ($conditions as $condition): ?>
                    <div class="condition-card">
                        <div class="condition-header">
                            <div class="condition-icon">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div class="condition-title">
                                <?php echo htmlspecialchars($condition['condition_name']); ?>
                            </div>
                        </div>
                        
                        <div class="condition-type">
                            <?php echo ucfirst(str_replace('-', ' ', $condition['condition_type'])); ?>
                        </div>
                        
                        <div class="condition-details">
                            <div class="detail-item">
                                <span class="detail-label">Diagnosed</span>
                                <span class="detail-value"><?php echo date('M j, Y', strtotime($condition['diagnosed_date'])); ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Severity</span>
                                <span class="detail-value"><?php echo ucfirst($condition['severity']); ?></span>
                            </div>
                            
                            <?php if ($condition['diagnosing_doctor']): ?>
                                <div class="detail-item">
                                    <span class="detail-label">Doctor</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($condition['diagnosing_doctor']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($condition['treatment_plan']): ?>
                                <div class="treatment-list">
                                    <h4>Treatment Plan</h4>
                                    <?php 
                                    $treatments = explode(',', $condition['treatment_plan']);
                                    foreach ($treatments as $treatment): ?>
                                        <div class="treatment-item"><?php echo htmlspecialchars(trim($treatment)); ?></div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($condition['notes']): ?>
                                <div class="detail-item">
                                    <span class="detail-label">Notes</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($condition['notes']); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="status-badge status-<?php echo $condition['status']; ?>">
                            <?php echo ucfirst(str_replace('-', ' ', $condition['status'])); ?>
                        </div>
                        
                        <div class="condition-actions">
                            <button class="btn btn-primary">
                                <i class="fas fa-edit"></i> Update Record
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
                    <i class="fas fa-clipboard-medical"></i>
                </div>
                <h3 class="empty-title">No Medical Conditions</h3>
                <p class="empty-text">Keep track of your medical history for better healthcare management</p>
                <button class="btn btn-primary" onclick="window.location.href='health-services.php'">
                    <i class="fas fa-plus"></i> Add Medical Condition
                </button>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Enhanced Custom Cursor - Faster Response
        const cursor = document.querySelector('.cursor');
        const follower = document.querySelector('.cursor-follower');
        let mouseX = 0, mouseY = 0;
        let cursorX = 0, cursorY = 0;
        let followerX = 0, followerY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        // Smooth cursor animation with requestAnimationFrame
        function animateCursor() {
            // Faster lerp for main cursor (0.25 = very responsive)
            cursorX += (mouseX - cursorX) * 0.25;
            cursorY += (mouseY - cursorY) * 0.25;

            // Slower lerp for follower (0.12 = smooth trail)
            followerX += (mouseX - followerX) * 0.12;
            followerY += (mouseY - followerY) * 0.12;

            cursor.style.left = cursorX + 'px';
            cursor.style.top = cursorY + 'px';
            follower.style.left = followerX + 'px';
            follower.style.top = followerY + 'px';

            requestAnimationFrame(animateCursor);
        }

        animateCursor();

        document.querySelectorAll('a, button, .condition-card').forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('expand'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('expand'));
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
                ctx.fillStyle = 'rgba(99, 102, 241, 0.5)';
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
                        ctx.strokeStyle = `rgba(99, 102, 241, ${0.2 * (1 - distance / 150)})`;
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