<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

$user_id = $_SESSION["id"];

// Initialize variables
$allergies = [];
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Fetch allergies data
try {
    $stmt = $pdo->prepare("SELECT * FROM allergies WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $allergies = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $error = "Error fetching allergies: " . $e->getMessage();
    $allergies = [];
}

// Sample diet recommendations based on common allergies
$diet_recommendations = [
    'dairy' => [
        'title' => 'Dairy-Free Diet Recommendations',
        'foods' => ['Almond milk', 'Soy yogurt', 'Coconut cheese', 'Oat milk', 'Rice milk'],
        'avoid' => ['Milk', 'Cheese', 'Butter', 'Ice cream', 'Yogurt']
    ],
    'nuts' => [
        'title' => 'Nut-Free Diet Recommendations',
        'foods' => ['Sunflower seeds', 'Pumpkin seeds', 'Tahini', 'Coconut flakes', 'Hemp hearts'],
        'avoid' => ['Almonds', 'Walnuts', 'Peanuts', 'Cashews', 'Pecans']
    ],
    'gluten' => [
        'title' => 'Gluten-Free Diet Recommendations',
        'foods' => ['Quinoa', 'Rice', 'Corn', 'Buckwheat', 'Potatoes'],
        'avoid' => ['Wheat', 'Barley', 'Rye', 'Bread', 'Pasta']
    ],
    'shellfish' => [
        'title' => 'Shellfish-Free Diet Recommendations',
        'foods' => ['Chicken', 'Turkey', 'Salmon', 'Tuna', 'Tofu'],
        'avoid' => ['Shrimp', 'Crab', 'Lobster', 'Mussels', 'Oysters']
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allergies - My HealthCare</title>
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

        #canvas-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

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

        .allergies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .allergy-card {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .allergy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border-color: var(--accent);
        }

        .allergy-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .allergy-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #ff6b81);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .allergy-info h3 {
            font-size: 1.2rem;
            margin-bottom: 0.25rem;
        }

        .allergy-info p {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        .severity-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .mild {
            background: rgba(241, 196, 15, 0.2);
            color: #f1c40f;
        }

        .moderate {
            background: rgba(230, 126, 34, 0.2);
            color: #e67e22;
        }

        .severe {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
        }

        .recommendations-section {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            margin-top: 2rem;
        }

        .recommendations-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .recommendation-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .recommendation-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 1.5rem;
        }

        .recommendation-card h4 {
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .food-list {
            list-style: none;
        }

        .food-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .food-list li:last-child {
            border-bottom: none;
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

        @media (max-width: 768px) {
            .allergies-grid {
                grid-template-columns: 1fr;
            }
            
            .recommendation-grid {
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
            <h1>Allergies</h1>
            <p class="page-subtitle">Manage your allergies and get personalized diet recommendations to avoid allergic reactions</p>
        </div>
        
        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Allergy <?php echo $success === '1' ? 'added' : 'updated'; ?> successfully!
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Your Allergies</h2>
                <button class="btn btn-primary" onclick="showAllergyForm()">
                    <i class="fas fa-plus"></i> Add Allergy
                </button>
            </div>
            
            <?php if (count($allergies) > 0): ?>
                <div class="allergies-grid">
                    <?php foreach ($allergies as $allergy): ?>
                        <div class="allergy-card">
                            <div class="allergy-header">
                                <div class="allergy-icon">
                                    <i class="fas fa-allergies"></i>
                                </div>
                                <div class="allergy-info">
                                    <h3><?php echo htmlspecialchars($allergy['allergy_name']); ?></h3>
                                    <p>Added on <?php echo date('M j, Y', strtotime($allergy['created_at'])); ?></p>
                                </div>
                            </div>
                            
                            <div style="margin-bottom: 1rem;">
                                <span class="severity-badge <?php echo $allergy['severity']; ?>">
                                    <?php echo ucfirst($allergy['severity']); ?> Severity
                                </span>
                            </div>
                            
                            <?php if($allergy['reaction']): ?>
                                <div style="margin-bottom: 1rem;">
                                    <strong>Reaction:</strong> 
                                    <p style="color: var(--text-gray); margin-top: 0.25rem;"><?php echo htmlspecialchars($allergy['reaction']); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <?php if($allergy['notes']): ?>
                                <div>
                                    <strong>Notes:</strong>
                                    <p style="color: var(--text-gray); margin-top: 0.25rem;"><?php echo htmlspecialchars($allergy['notes']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-allergies"></i>
                    </div>
                    <h3 class="empty-title">No Allergies Recorded</h3>
                    <p class="empty-text">Add your allergies to get personalized diet recommendations and avoid allergic reactions</p>
                    <button class="btn btn-primary" onclick="showAllergyForm()">
                        <i class="fas fa-plus"></i> Add Your First Allergy
                    </button>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Diet Recommendations Section -->
        <?php if (count($allergies) > 0): ?>
            <div class="recommendations-section">
                <h3 class="recommendations-title">Personalized Diet Recommendations</h3>
                
                <div class="recommendation-grid">
                    <div class="recommendation-card">
                        <h4><i class="fas fa-check-circle"></i> Safe Foods</h4>
                        <ul class="food-list">
                            <li><i class="fas fa-leaf"></i> Fresh fruits and vegetables</li>
                            <li><i class="fas fa-leaf"></i> Lean proteins</li>
                            <li><i class="fas fa-leaf"></i> Whole grains</li>
                            <li><i class="fas fa-leaf"></i> Plant-based alternatives</li>
                            <li><i class="fas fa-leaf"></i> Homemade meals</li>
                        </ul>
                    </div>
                    
                    <div class="recommendation-card">
                        <h4><i class="fas fa-exclamation-triangle"></i> Foods to Avoid</h4>
                        <ul class="food-list">
                            <?php foreach ($allergies as $allergy): ?>
                                <li><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($allergy['allergy_name']); ?></li>
                            <?php endforeach; ?>
                            <li><i class="fas fa-times-circle"></i> Processed foods</li>
                            <li><i class="fas fa-times-circle"></i> Restaurant meals</li>
                        </ul>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 2rem; padding: 1.5rem; background: rgba(0, 212, 255, 0.1); border-radius: 15px;">
                    <h4 style="color: var(--primary); margin-bottom: 1rem;">Pro Tips</h4>
                    <p style="color: var(--text-gray);">Always read food labels carefully, inform restaurants about your allergies, and carry emergency medication if prescribed.</p>
                </div>
            </div>
        <?php endif; ?>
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
                ctx.fillStyle = 'rgba(247, 37, 133, 0.5)';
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

        function showAllergyForm() {
            alert('Allergy management form coming soon! This will allow you to add, edit, and track your allergies with personalized diet recommendations.');
        }

        // Auto-dismiss success messages
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(function() {
                    successAlert.style.opacity = '0';
                    successAlert.style.transform = 'translateY(-20px)';
                    setTimeout(function() {
                        successAlert.remove();
                    }, 3000);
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