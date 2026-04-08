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
$conditions = [];
$allergies = [];
$medications = [];
$messages = [];
$user_info = [];

// Fetch user data for AI recommendations
try {
    // Get user info
    $stmt = $pdo->prepare("SELECT * FROM personal_info WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user_info = $stmt->fetch();
    
    // Get goals
    $stmt = $pdo->prepare("SELECT * FROM goals WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $goals = $stmt->fetchAll();
    
    // Get medical conditions
    $stmt = $pdo->prepare("SELECT * FROM medical_conditions WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $conditions = $stmt->fetchAll();
    
    // Get allergies
    $stmt = $pdo->prepare("SELECT * FROM allergies WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $allergies = $stmt->fetchAll();
    
    // Get medications
    $stmt = $pdo->prepare("SELECT * FROM medications WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $medications = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $error = "Error fetching user data: " . $e->getMessage();
}

// Sample AI recommendations database
$ai_knowledge_base = [
    'weight_loss' => [
        'diet' => ['Calorie deficit of 500 calories daily', 'High protein foods', 'Green vegetables', 'Water intake 8-10 glasses', 'Small frequent meals'],
        'workout' => ['30 minutes cardio daily', 'Strength training 3x/week', 'Walking 10,000 steps', 'HIIT 2x/week', 'Yoga for flexibility']
    ],
    'muscle_gain' => [
        'diet' => ['Calorie surplus of 300-500 calories', 'Protein 1.6-2.2g per kg body weight', 'Complex carbohydrates', 'Healthy fats', 'Post-workout nutrition'],
        'workout' => ['Compound movements 4x/week', 'Progressive overload', 'Adequate rest 7-9 hours', 'Core strengthening', 'Consistency training']
    ],
    'general_fitness' => [
        'diet' => ['Balanced macro nutrition', '5-9 servings of fruits/vegetables', 'Lean protein sources', 'Whole grain carbohydrates', 'Adequate hydration'],
        'workout' => ['150 minutes moderate cardio', 'Strength training 2x/week', 'Flexibility exercises', 'Consistent activity', 'Rest and recovery']
    ],
    'diabetes_management' => [
        'diet' => ['Low glycemic index foods', 'Fiber-rich foods', 'Regular meal timing', 'Portion control', 'Lean protein emphasis'],
        'workout' => ['Post-meal walks 15-30 min', 'Resistance training 2x/week', 'Regular monitoring', 'Gentle yoga', 'Stress management']
    ],
    'heart_health' => [
        'diet' => ['Omega-3 fatty acids', 'Low sodium diet', 'Whole grains', 'Antioxidant foods', 'Limited saturated fats'],
        'workout' => ['Moderate cardio 30+ minutes', 'Regular activity', 'Strength training', 'Flexibility work', 'Stress reduction']
    ]
];

// AI message generation logic
function generateAIResponse($user_data, $request_type, $knowledge_base) {
    $age = isset($user_data['date_of_birth']) ? 
           (date('Y') - date('Y', strtotime($user_data['date_of_birth']))) : 30;
    $weight = $user_data['weight_kg'] ?? 70;
    $height = $user_data['height_cm'] ?? 170;
    $gender = $user_data['gender'] ?? 'other';
    
    $bmi = $weight / (($height/100) * ($height/100));
    
    $recommendations = [
        'diet' => [],
        'workout' => []
    ];
    
    // BMI-based recommendations
    if ($bmi < 18.5) {
        $type = 'muscle_gain';
        $additional_note = 'Consider gradual weight gain with nutritious foods';
    } elseif ($bmi >= 18.5 && $bmi < 25) {
        $type = 'general_fitness';
        $additional_note = 'You are in healthy BMI range';
    } elseif ($bmi >= 25 && $bmi < 30) {
        $type = 'weight_loss';
        $additional_note = 'Healthy weight management approach';
    } else {
        $type = 'weight_loss';
        $additional_note = 'Weight reduction and health improvements';
    }
    
    // Adjust based on gender
    if ($gender === 'male' && $bmi >= 25) {
        $additional_note = 'Lean bulking approach recommended over harsh calorie cutting';
    } elseif ($gender === 'female' && $bmi >= 25) {
        $additional_note = 'Gentle weight management with hormonal considerations';
    }
    
    // Medical conditions adjustments
    if (isset($user_data['conditions']) && count($user_data['conditions']) > 0) {
        foreach ($user_data['conditions'] as $condition) {
            $condition_key = strtolower(str_replace(' ', '_', $condition['condition_name']));
            if (isset($knowledge_base[$condition_key])) {
                $type = $condition_key;
                $additional_note = 'Recommendations adjusted for ' . $condition['condition_name'];
                break;
            }
        }
    }
    
    // Allergies adjustments
    if (isset($user_data['allergies']) && count($user_data['allergies']) > 0) {
        $additional_note .= ' with allergen considerations';
    }
    
    $recommendations['diet'] = $knowledge_base[$type]['diet'];
    $recommendations['workout'] = $knowledge_base[$type]['workout'];
    $recommendations['note'] = $additional_note;
    $recommendations['bmi'] = round($bmi, 1);
    $recommendations['category'] = $type;
    
    return $recommendations;
}

// Generate AI recommendations if user data is available
$ai_recommendations = [];
if ($user_info) {
    $user_data = [
        'date_of_birth' => $user_info['date_of_birth'] ?? '',
        'weight_kg' => $user_info['weight_kg'] ?? 0,
        'height_cm' => $user_info['height_cm'] ?? 0,
        'gender' => $user_info['gender'] ?? '',
        'conditions' => $conditions,
        'allergies' => $allergies
    ];
    
    $ai_recommendations = generateAIResponse($user_data, 'general', $ai_knowledge_base);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant - My HealthCare</title>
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
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
        }

        .chat-container {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            height: 70vh;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .chat-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 15px;
        }

        .message {
            margin-bottom: 1.5rem;
            max-width: 80%;
        }

        .user-message {
            margin-left: auto;
            text-align: right;
        }

        .ai-message {
            margin-right: auto;
        }

        .message-content {
            padding: 1rem 1.5rem;
            border-radius: 18px;
            display: inline-block;
        }

        .user-message .message-content {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
        }

        .ai-message .message-content {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .message-sender {
            font-size: 0.8rem;
            margin-bottom: 0.25rem;
            opacity: 0.7;
        }

        .chat-input {
            display: flex;
            gap: 1rem;
        }

        .message-input {
            flex: 1;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .message-input:focus {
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

        .sidebar {
            background: linear-gradient(135deg, var(--bg-card), #1a1a24);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            height: fit-content;
        }

        .sidebar-section {
            margin-bottom: 2rem;
        }

        .sidebar-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }

        .quick-actions {
            display: grid;
            gap: 0.75rem;
        }

        .action-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 0.75rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .action-btn:hover {
            background: rgba(0, 212, 255, 0.1);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .user-stats {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-item {
            margin-bottom: 1rem;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--text-gray);
            margin-bottom: 0.25rem;
        }

        .stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
        }

        .recommendations-card {
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(247, 37, 133, 0.1));
            border-radius: 15px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .recommendations-card h4 {
            color: var(--primary);
            margin-bottom: 1rem;
            text-align: center;
        }

        .recommendation-list {
            list-style: none;
            margin-bottom: 1rem;
        }

        .recommendation-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .recommendation-list li:last-child {
            border-bottom: none;
        }

        .ai-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .typing-indicator {
            display: none;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            width: fit-content;
        }

        .typing-indicator span {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
            margin: 0 2px;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-indicator span:nth-child(1) { animation-delay: 0s; }
        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }

        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                order: -1;
            }
        }

        @media (max-width: 768px) {
            .chat-container {
                height: 60vh;
            }
            
            .chat-header h1 {
                font-size: 1.5rem;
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
        <div class="chat-container">
            <div class="chat-header">
                <h1>AI Health Assistant</h1>
                <p>Get personalized diet and workout recommendations based on your health data</p>
            </div>
            
            <div class="chat-messages" id="chatMessages">
                <div class="message ai-message">
                    <div class="message-content">
                        <div class="message-sender">
                            <i class="fas fa-robot"></i> AI Assistant
                        </div>
                        Hello! I'm your AI health assistant. I can help you with personalized diet and workout recommendations based on your health profile. What would you like to know?
                    </div>
                </div>
                
                <?php if (!empty($ai_recommendations)): ?>
                    <div class="message ai-message">
                        <div class="message-content">
                            <div class="message-sender">
                                <i class="fas fa-robot"></i> AI Assistant
                            </div>
                            Based on your health profile, I've generated personalized recommendations for you:
                            <br><br>
                            <strong>BMI:</strong> <?php echo $ai_recommendations['bmi']; ?> (<?php echo ucfirst(str_replace('_', ' ', $ai_recommendations['category'])); ?> range)
                            <br>
                            <strong>Note:</strong> <?php echo $ai_recommendations['note']; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="typing-indicator" id="typingIndicator">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            
            <div class="chat-input">
                <input type="text" id="messageInput" class="message-input" placeholder="Ask about diet, workout, or health recommendations...">
                <button class="btn btn-primary" onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i> Send
                </button>
            </div>
        </div>
        
        <div class="sidebar">
            <div class="sidebar-section">
                <h3 class="sidebar-title">Quick Actions</h3>
                <div class="quick-actions">
                    <div class="action-btn" onclick="askQuestion('diet')">
                        <i class="fas fa-utensils"></i> Diet Recommendations
                    </div>
                    <div class="action-btn" onclick="askQuestion('workout')">
                        <i class="fas fa-dumbbell"></i> Workout Plan
                    </div>
                    <div class="action-btn" onclick="askQuestion('bmi')">
                        <i class="fas fa-calculator"></i> BMI Analysis
                    </div>
                    <div class="action-btn" onclick="askQuestion('goals')">
                        <i class="fas fa-bullseye"></i> Goal Setting
                    </div>
                </div>
            </div>
            
            <?php if ($user_info): ?>
                <div class="sidebar-section">
                    <h3 class="sidebar-title">Your Health Stats</h3>
                    <div class="user-stats">
                        <div class="stat-item">
                            <div class="stat-label">Age</div>
                            <div class="stat-value">
                                <?php 
                                echo isset($user_info['date_of_birth']) ? 
                                     (date('Y') - date('Y', strtotime($user_info['date_of_birth']))) : 'N/A';
                                ?> years
                            </div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label">Weight</div>
                            <div class="stat-value"><?php echo $user_info['weight_kg'] ?? 'N/A'; ?> kg</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label">Height</div>
                            <div class="stat-value"><?php echo $user_info['height_cm'] ?? 'N/A'; ?> cm</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label">BMI</div>
                            <div class="stat-value">
                                <?php 
                                if ($user_info['weight_kg'] && $user_info['height_cm']) {
                                    $bmi = $user_info['weight_kg'] / (($user_info['height_cm']/100) * ($user_info['height_cm']/100));
                                    echo round($bmi, 1);
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($ai_recommendations)): ?>
                <div class="recommendations-card">
                    <h4><i class="fas fa-star"></i> AI Recommendations</h4>
                    
                    <h5 style="color: var(--text-light); margin: 1rem 0 0.5rem;">Diet:</h5>
                    <ul class="recommendation-list">
                        <?php foreach (array_slice($ai_recommendations['diet'], 0, 3) as $item): ?>
                            <li><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <h5 style="color: var(--text-light); margin: 1rem 0 0.5rem;">Workout:</h5>
                    <ul class="recommendation-list">
                        <?php foreach (array_slice($ai_recommendations['workout'], 0, 3) as $item): ?>
                            <li><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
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

        // AI Chat Functionality
        const chatMessages = document.getElementById('chatMessages');
        const messageInput = document.getElementById('messageInput');
        const typingIndicator = document.getElementById('typingIndicator');

        // Sample AI responses
        const aiResponses = {
            'diet': 'Based on your health profile, I recommend a balanced diet with 40% carbohydrates, 30% protein, and 30% healthy fats. Focus on whole foods, plenty of vegetables, and adequate hydration. Consider your medical conditions and allergies when planning meals.',
            'workout': 'For your fitness level, I suggest 150 minutes of moderate cardio per week, plus strength training 2-3 times per week. Include flexibility exercises and ensure adequate rest between sessions. Start gradually and increase intensity over time.',
            'bmi': 'Your BMI indicates a healthy weight range. Maintain your current lifestyle with balanced nutrition and regular exercise. Monitor your progress and adjust as needed based on your goals.',
            'goals': 'Based on your profile, realistic health goals could include: maintaining current weight, improving cardiovascular fitness, building muscle strength, or managing specific health conditions. Set SMART goals for best results.',
            'default': 'I can help you with personalized diet and workout recommendations, BMI analysis, goal setting, and health monitoring. What specific aspect of your health would you like to focus on?'
        };

        function sendMessage() {
            const message = messageInput.value.trim();
            if (!message) return;

            // Add user message
            addMessage(message, 'user');
            messageInput.value = '';

            // Show typing indicator
            typingIndicator.style.display = 'block';
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Simulate AI response after delay
            setTimeout(() => {
                typingIndicator.style.display = 'none';
                const response = generateAIResponse(message);
                addMessage(response, 'ai');
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 1500);
        }

        function addMessage(content, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}-message`;
            
            const contentDiv = document.createElement('div');
            contentDiv.className = 'message-content';
            
            if (sender === 'ai') {
                contentDiv.innerHTML = `
                    <div class="message-sender">
                        <i class="fas fa-robot"></i> AI Assistant
                    </div>
                    ${content}
                `;
            } else {
                contentDiv.innerHTML = `
                    <div class="message-sender">
                        <i class="fas fa-user"></i> You
                    </div>
                    ${content}
                `;
            }
            
            messageDiv.appendChild(contentDiv);
            chatMessages.appendChild(messageDiv);
        }

        function generateAIResponse(message) {
            const lowerMessage = message.toLowerCase();
            
            if (lowerMessage.includes('diet') || lowerMessage.includes('food') || lowerMessage.includes('nutrition')) {
                return aiResponses.diet;
            } else if (lowerMessage.includes('workout') || lowerMessage.includes('exercise') || lowerMessage.includes('fitness')) {
                return aiResponses.workout;
            } else if (lowerMessage.includes('bmi') || lowerMessage.includes('weight')) {
                return aiResponses.bmi;
            } else if (lowerMessage.includes('goal') || lowerMessage.includes('target')) {
                return aiResponses.goals;
            } else {
                return aiResponses.default;
            }
        }

        function askQuestion(type) {
            let question = '';
            switch(type) {
                case 'diet':
                    question = 'What diet recommendations do you have for me?';
                    break;
                case 'workout':
                    question = 'What workout plan would be best for my health?';
                    break;
                case 'bmi':
                    question = 'Can you analyze my BMI and health status?';
                    break;
                case 'goals':
                    question = 'What health goals should I set?';
                    break;
            }
            
            messageInput.value = question;
            sendMessage();
        }

        // Enter key to send message
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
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