<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: modern-login-ref.html");
    exit;
}

require_once "config.php";

$user_id = $_SESSION["id"];

// Initialize variables
$medications = [];
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Fetch medications data
try {
    $stmt = $pdo->prepare("SELECT * FROM medications WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $medications = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $error = "Error fetching medications: " . $e->getMessage();
    $medications = [];
}

// Sample medicine database for search functionality
$medicine_database = [
    ['name' => 'Paracetamol', 'type' => 'Pain Reliever', 'price' => '₹15', 'stores' => ['Apollo Pharmacy', 'MedPlus', 'PharmEasy']],
    ['name' => 'Ibuprofen', 'type' => 'Anti-inflammatory', 'price' => '₹25', 'stores' => ['Apollo Pharmacy', 'Netmeds', '1mg']],
    ['name' => 'Amoxicillin', 'type' => 'Antibiotic', 'price' => '₹45', 'stores' => ['MedPlus', 'PharmEasy', 'Apollo Pharmacy']],
    ['name' => 'Lisinopril', 'type' => 'Blood Pressure', 'price' => '₹35', 'stores' => ['1mg', 'Netmeds', 'MedPlus']],
    ['name' => 'Metformin', 'type' => 'Diabetes', 'price' => '₹30', 'stores' => ['PharmEasy', 'Apollo Pharmacy', '1mg']],
    ['name' => 'Atorvastatin', 'type' => 'Cholesterol', 'price' => '₹40', 'stores' => ['Netmeds', 'MedPlus', 'PharmEasy']],
    ['name' => 'Omeprazole', 'type' => 'Acid Reflux', 'price' => '₹20', 'stores' => ['Apollo Pharmacy', '1mg', 'Netmeds']],
    ['name' => 'Levothyroxine', 'type' => 'Thyroid', 'price' => '₹50', 'stores' => ['MedPlus', 'PharmEasy', 'Apollo Pharmacy']]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medications - My HealthCare</title>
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

        .search-section {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 3rem;
        }

        .search-box {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .search-input {
            flex: 1;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.2);
        }

        .btn {
            padding: 1rem 1.5rem;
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

        .medications-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .medicine-card {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .medicine-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border-color: var(--primary);
        }

        .medicine-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .medicine-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .medicine-info h3 {
            font-size: 1.2rem;
            margin-bottom: 0.25rem;
        }

        .medicine-info p {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        .medicine-details {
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

        .frequency-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
            background: rgba(102, 102, 255, 0.2);
            color: #6666ff;
        }

        .search-results {
            margin-top: 2rem;
        }

        .result-card {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .result-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            border-color: var(--accent);
        }

        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .result-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .result-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
        }

        .stores-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .store-tag {
            background: rgba(247, 37, 133, 0.15);
            color: var(--accent);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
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
            .medications-grid {
                grid-template-columns: 1fr;
            }
            
            .medicine-details {
                grid-template-columns: 1fr;
            }
            
            .search-box {
                flex-direction: column;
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
            <h1>Medications</h1>
            <p class="page-subtitle">Search for medicines, find nearby stores, and manage your medication inventory</p>
        </div>
        
        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Medication <?php echo $success === '1' ? 'added' : 'updated'; ?> successfully!
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Medicine Search Section -->
        <div class="search-section">
            <h3 style="font-family: 'Space Grotesk', sans-serif; margin-bottom: 1.5rem; text-align: center;">
                <i class="fas fa-search"></i> Search Medicines
            </h3>
            <div class="search-box">
                <input type="text" id="medicineSearch" class="search-input" placeholder="Search for medicines, brands, or conditions...">
                <button class="btn btn-primary" onclick="searchMedicines()">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
            <div id="searchResults" class="search-results"></div>
        </div>
        
        <!-- Your Medications -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Your Medications</h2>
                <button class="btn btn-primary" onclick="showMedicineForm()">
                    <i class="fas fa-plus"></i> Add Medication
                </button>
            </div>
            
            <?php if (count($medications) > 0): ?>
                <div class="medications-grid">
                    <?php foreach ($medications as $med): ?>
                        <div class="medicine-card">
                            <div class="medicine-header">
                                <div class="medicine-icon">
                                    <i class="fas fa-pills"></i>
                                </div>
                                <div class="medicine-info">
                                    <h3><?php echo htmlspecialchars($med['medication_name']); ?></h3>
                                    <p>Dosage: <?php echo htmlspecialchars($med['dosage']); ?></p>
                                </div>
                            </div>
                            
                            <div class="medicine-details">
                                <div class="detail-item">
                                    <div class="detail-label">Frequency</div>
                                    <div class="detail-value">
                                        <span class="frequency-badge">
                                            <?php echo str_replace('-', ' ', $med['frequency']); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">Added</div>
                                    <div class="detail-value">
                                        <?php echo date('M j, Y', strtotime($med['created_at'])); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if($med['start_date']): ?>
                                <div class="detail-item" style="margin-top: 1rem;">
                                    <div class="detail-label">Start Date</div>
                                    <div class="detail-value">
                                        <?php echo date('M j, Y', strtotime($med['start_date'])); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if($med['notes']): ?>
                                <div style="margin-top: 1rem;">
                                    <strong>Notes:</strong>
                                    <p style="color: var(--text-gray); margin-top: 0.25rem;"><?php echo htmlspecialchars($med['notes']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <h3 class="empty-title">No Medications Added</h3>
                    <p class="empty-text">Add your medications to track your treatment and get reminders</p>
                    <button class="btn btn-primary" onclick="showMedicineForm()">
                        <i class="fas fa-plus"></i> Add Your First Medication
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
                ctx.fillStyle = 'rgba(102, 102, 255, 0.5)';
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

        // Medicine search functionality
        const medicineDatabase = [
            {name: 'Paracetamol', type: 'Pain Reliever', price: '₹15', stores: ['Apollo Pharmacy', 'MedPlus', 'PharmEasy']},
            {name: 'Ibuprofen', type: 'Anti-inflammatory', price: '₹25', stores: ['Apollo Pharmacy', 'Netmeds', '1mg']},
            {name: 'Amoxicillin', type: 'Antibiotic', price: '₹45', stores: ['MedPlus', 'PharmEasy', 'Apollo Pharmacy']},
            {name: 'Lisinopril', type: 'Blood Pressure', price: '₹35', stores: ['1mg', 'Netmeds', 'MedPlus']},
            {name: 'Metformin', type: 'Diabetes', price: '₹30', stores: ['PharmEasy', 'Apollo Pharmacy', '1mg']},
            {name: 'Atorvastatin', type: 'Cholesterol', price: '₹40', stores: ['Netmeds', 'MedPlus', 'PharmEasy']},
            {name: 'Omeprazole', type: 'Acid Reflux', price: '₹20', stores: ['Apollo Pharmacy', '1mg', 'Netmeds']},
            {name: 'Levothyroxine', type: 'Thyroid', price: '₹50', stores: ['MedPlus', 'PharmEasy', 'Apollo Pharmacy']}
        ];

        function searchMedicines() {
            const searchTerm = document.getElementById('medicineSearch').value.toLowerCase().trim();
            const resultsContainer = document.getElementById('searchResults');
            
            if (!searchTerm) {
                resultsContainer.innerHTML = '<p style="text-align: center; color: var(--text-gray);">Please enter a medicine name to search</p>';
                return;
            }
            
            const results = medicineDatabase.filter(med => 
                med.name.toLowerCase().includes(searchTerm) || 
                med.type.toLowerCase().includes(searchTerm)
            );
            
            if (results.length === 0) {
                resultsContainer.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="empty-title">No Results Found</h3>
                        <p class="empty-text">Try searching with different keywords or check the spelling</p>
                    </div>
                `;
                return;
            }
            
            let resultsHTML = '<h3 style="margin-bottom: 1rem; text-align: center;">Search Results</h3>';
            
            results.forEach(med => {
                resultsHTML += `
                    <div class="result-card">
                        <div class="result-header">
                            <div class="result-title">${med.name}</div>
                            <div class="result-price">${med.price}</div>
                        </div>
                        <p style="color: var(--text-gray); margin-bottom: 1rem;">${med.type}</p>
                        <div>
                            <strong>Available at:</strong>
                            <div class="stores-list">
                                ${med.stores.map(store => `<span class="store-tag">${store}</span>`).join('')}
                            </div>
                        </div>
                        <div style="margin-top: 1rem; text-align: center;">
                            <button class="btn btn-outline" onclick="orderMedicine('${med.name}')">
                                <i class="fas fa-shopping-cart"></i> Order Now
                            </button>
                        </div>
                    </div>
                `;
            });
            
            resultsContainer.innerHTML = resultsHTML;
        }

        function orderMedicine(medicineName) {
            alert(`Order placed for ${medicineName}! You will be redirected to the nearest pharmacy for pickup.`);
        }

        function showMedicineForm() {
            alert('Medicine management form coming soon! This will allow you to add, track, and manage your medications with reminders.');
        }

        // Auto-search on Enter key
        document.getElementById('medicineSearch').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchMedicines();
            }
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