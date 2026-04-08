# 🏥 My HealthCare - Modern Health Management System

A comprehensive, modern health tracking web application with split-screen authentication, animated UI, and full CRUD operations for managing all aspects of personal health.

![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange)
![HTML5](https://img.shields.io/badge/HTML5-Modern-red)
![CSS3](https://img.shields.io/badge/CSS3-Advanced-purple)
![License](https://img.shields.io/badge/License-MIT-green)

---

## ✨ Latest Features (Updated 2025)

### 🎨 **Modern UI/UX Design**
- **Split-screen authentication** (75% welcome + 25% form)
- **Animated welcome sections** with floating particles
- **Gradient text effects** with glow animations
- **Glass-morphism design** with backdrop blur
- **Dark theme** optimized for health data
- **Fully responsive** - works on all devices
- **Custom scrollbars** matching theme colors

### 🔐 **Enhanced Authentication**
- Modern login/signup with split-screen layout
- Accepts username OR email for login
- Password strength meter
- Session-based authentication
- Secure password hashing (bcrypt)

### 🎯 **Health Features**
1. **Health Goals** - Set and track goals with 8 categories
2. **Reminders** - Medication, appointment, and health reminders
3. **Blood Bank** - Request blood, register donors, track donations
4. **Allergies** - Track allergies with diet recommendations
5. **Medications** - Search medicines with prices and store locations
6. **Medical Conditions** - Manage conditions with AI-generated care plans
7. **AI Health Assistant** - Chat-based health advice system

### 💾 **Complete CRUD Operations**
- Create, Read, Update, Delete for all health data
- Modal-based forms for data entry
- Real-time validation
- Success/error notifications

---

## 🚀 Quick Start

### Prerequisites
- XAMPP (Apache + MySQL)
- Modern web browser (Chrome/Edge/Firefox)
- PHP 7.4 or higher

### Installation (3 Steps)

**1. Start XAMPP**
```bash
# Open XAMPP Control Panel
# Start Apache and MySQL
```

**2. Import Database**
```bash
# Open phpMyAdmin: http://localhost/phpmyadmin
# Create database: my_healthcare
# Import: database-schema.sql
```

**3. Access Application**
```bash
# Login: http://localhost/myhealthcare/modern-login-ref.html
# Or start from homepage: http://localhost/myhealthcare/modern-index-ref.html
```

### First Login
- Create an account via signup page
- Or use existing credentials if you have sample data

---

## 📋 Complete Feature List

### 🔑 Authentication & User Management
- ✅ Modern split-screen login page (75/25 layout)
- ✅ Modern split-screen signup page with animations
- ✅ Accepts username OR email for login
- ✅ Password strength indicator
- ✅ Session-based authentication
- ✅ Secure logout functionality
- ✅ Profile management and editing

### 🎯 Health Goals
- ✅ Create goals with 8 categories (Fitness, Nutrition, Sleep, etc.)
- ✅ Set target values and units
- ✅ Track progress with visual progress bars
- ✅ Frequency settings (Daily, Weekly, Monthly, One-time)
- ✅ Deadline tracking
- ✅ Notes and motivation for each goal

### ⏰ Reminders
- ✅ Create health reminders
- ✅ 8 reminder types (Medication, Appointment, Exercise, etc.)
- ✅ Date and time scheduling
- ✅ Recurring reminder options (Daily, Weekly, Monthly)
- ✅ Visual reminder cards with status indicators

### 🩸 Blood Bank
- ✅ View available blood donors
- ✅ Request blood with urgency levels
- ✅ Register as a blood donor
- ✅ Track donation history
- ✅ Blood type matching system
- ✅ Contact information for donors

### ⚠️ Allergies
- ✅ Add and manage allergies
- ✅ Severity tracking
- ✅ AI-powered diet recommendations
- ✅ Allergen avoidance tips

### 💊 Medications
- ✅ Track current medications
- ✅ Dosage and frequency management
- ✅ Medicine search with pricing
- ✅ Store locations and availability
- ✅ Home delivery information

### 📋 Medical Conditions
- ✅ Add and track medical conditions
- ✅ AI-generated personalized care plans
- ✅ Condition-specific recommendations
- ✅ History tracking

### 🤖 AI Health Assistant
- ✅ Chat-based health advice
- ✅ Personalized recommendations
- ✅ Health tips and guidance
- ✅ 24/7 availability

---

## 🛠️ Technology Stack

### **Frontend**
- **HTML5** - Semantic markup, forms, modals
- **CSS3** - Grid, Flexbox, Animations, Variables, Glass-morphism
- **JavaScript (ES6+)** - DOM manipulation, validation, modals
- **Font Awesome 6.0** - Icon library
- **Google Fonts** - Inter & Space Grotesk

### **Backend**
- **PHP 7.4+** - Server-side scripting
- **PDO** - Database abstraction with prepared statements
- **Session Management** - User authentication
- **Password Hashing** - bcrypt algorithm

### **Database**
- **MySQL 5.7+** - Relational database
- **phpMyAdmin** - Database management
- **SQL** - Queries, indexes, constraints

### **Server**
- **XAMPP** - Local development environment
- **Apache** - Web server
- **MySQL Server** - Database server

---

## 📁 Project Structure

```
myhealthcare/
│
├── 📄 Authentication Pages
│   ├── modern-index-ref.html          # Homepage
│   ├── modern-login-ref.html          # Login (split-screen)
│   ├── modern-signup-ref.html         # Signup (split-screen)
│   ├── modern-login.php               # Login handler
│   ├── modern-signup.php              # Signup handler
│   ├── logout.php                     # Logout
│   └── index.php                      # Entry point
│
├── 📄 Main Application
│   ├── modern-dashboard.php           # User dashboard
│   ├── modern-profile.php             # User profile
│   ├── edit-profile.php               # Edit profile
│   └── health-services.php            # Services hub
│
├── 📄 Feature Pages
│   ├── modern-goals.php               # Health goals
│   ├── modern-reminders.php           # Reminders
│   ├── modern-blood-bank.php          # Blood bank
│   ├── modern-allergies.php           # Allergies
│   ├── modern-medications.php         # Medications
│   ├── modern-medical-history.php     # Medical conditions
│   └── modern-ai-assistant.php        # AI assistant
│
├── 📄 Backend Handlers
│   ├── add-goal.php                   # Add goal
│   ├── add-reminder.php               # Add reminder
│   ├── add-blood-request.php          # Blood request
│   ├── register-donor.php             # Register donor
│   └── add-donation-record.php        # Add donation
│
├── 📄 Configuration
│   ├── config.php                     # Database config
│   ├── database-schema.sql            # DB schema
│   └── my_healthcare_database.sql     # Full DB export
│
├── 📁 Assets
│   ├── css/
│   │   └── style.css                  # Global styles
│   └── js/
│       └── script.js                  # Global scripts
│
└── 📄 Documentation
    ├── README.md                      # This file
    ├── QUICK_START.md                 # Quick setup guide
    ├── PROJECT_STARTUP_GUIDE.md       # Detailed setup
    ├── IMPLEMENTATION_GUIDE.md        # Implementation details
    ├── QUICK_LINKS.txt                # All page links
    ├── ALL_PAGE_LINKS.txt             # Detailed link list
    └── [Diagram Files]                # ER, DFD, Use Case, etc.
```

---

## 🗄️ Database Schema

### Core Tables
1. **users** - User authentication and basic info
2. **personal_info** - Detailed user profile
3. **goals** - Health goals tracking
4. **reminders** - Reminder schedules
5. **blood_bank** - Available blood donors
6. **blood_requests** - Blood requests
7. **blood_donations** - Donation history
8. **allergies** - User allergies
9. **medications** - User medications
10. **medical_conditions** - Health conditions
11. **health_records** - General health metrics

### Key Features
- Foreign key constraints for data integrity
- Indexes for query optimization
- ENUM types for constrained data
- CHECK constraints for validation
- Timestamps for audit trails

---

## 🔒 Security Features

✅ **Password Security**
- Bcrypt hashing (`password_hash()`)
- Secure verification (`password_verify()`)
- Minimum password requirements

✅ **SQL Injection Prevention**
- PDO prepared statements
- Parameterized queries
- No raw SQL with user input

✅ **XSS Protection**
- `htmlspecialchars()` for output
- Input sanitization
- Content-Type headers

✅ **Session Security**
- Session-based authentication
- Secure session management
- Proper logout cleanup

✅ **Input Validation**
- Client-side validation (JavaScript)
- Server-side validation (PHP)
- Type checking and sanitization

---

## 📊 Screenshots & UI Features

### Split-Screen Authentication
- **75% Welcome Section**: Animated text, floating particles, gradient effects
- **25% Form Section**: Compact, focused login/signup forms
- **Responsive**: Stacks vertically on mobile

### Modern Dashboard
- Health statistics overview
- Recent goals and reminders
- Quick action cards
- Activity summaries

### Feature Pages
- Card-based layouts
- Modal forms for data entry
- Progress indicators
- Color-coded status
- Responsive grids

---

## 🚦 Getting Started

### Step 1: Install XAMPP
Download from: https://www.apachefriends.org/

### Step 2: Setup Database
```sql
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create database: my_healthcare
3. Import file: database-schema.sql
```

### Step 3: Configure (Optional)
Edit `config.php` if your database credentials differ:
```php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'my_healthcare');
```

### Step 4: Run Application
```
Homepage: http://localhost/myhealthcare/modern-index-ref.html
Login:    http://localhost/myhealthcare/modern-login-ref.html
Signup:   http://localhost/myhealthcare/modern-signup-ref.html
```

---

## 🔗 Quick Links

### User Pages
- **Homepage**: http://localhost/myhealthcare/modern-index-ref.html
- **Login**: http://localhost/myhealthcare/modern-login-ref.html
- **Signup**: http://localhost/myhealthcare/modern-signup-ref.html
- **Dashboard**: http://localhost/myhealthcare/modern-dashboard.php
- **Health Services**: http://localhost/myhealthcare/health-services.php

### All Features
See `QUICK_LINKS.txt` or `ALL_PAGE_LINKS.txt` for complete list

---

## 📖 Documentation

- **QUICK_START.md** - 3-minute setup guide
- **PROJECT_STARTUP_GUIDE.md** - Detailed installation
- **IMPLEMENTATION_GUIDE.md** - Feature implementation details
- **INDEX_SETUP_GUIDE.md** - Database optimization
- **PHPMYADMIN_SETUP.md** - Database management guide

### Software Engineering Diagrams
- **ER_DIAGRAM.md** - Entity Relationship diagram
- **USE_CASE_DIAGRAM.md** - Use case diagrams
- **DFD_DIAGRAMS.md** - Data Flow diagrams (Level 0, 1, 2)
- **ACTIVITY_DIAGRAMS.md** - Activity flow diagrams
- **DATA_DICTIONARY.md** - Complete database documentation

---

## 👥 Project Team

**Developers:**
- Raj K Solanki (2303396160049)
- Krunal P (2303396160059)
- Kaushlendra B (2303396160016)
- Divy Patel (2303396160182)

**Supervisors:**
- Ms. Kajol Patel (Internal Guide)
- Ms. Shivani Patel (Internal Guide)
- Mrs. Hetal Bhaidasana (HOD, Computer Engineering)
- Dr. Ruchi Shrivastava (Principal, PIET(DS), Limda)

**Institution:**
Parul Institute of Engineering & Technology (Diploma Studies)
5th Semester, Computer Engineering

---

## 🎯 Future Enhancements

- [ ] Real-time notifications
- [ ] Advanced health analytics with charts
- [ ] Multi-user family accounts
- [ ] Mobile app (React Native)
- [ ] API integration for wearables
- [ ] Export health reports (PDF)
- [ ] Dark/Light theme toggle
- [ ] Multi-language support
- [ ] Email notifications
- [ ] SMS reminders

---

## 🐛 Troubleshooting

### Can't access pages?
1. Ensure XAMPP Apache and MySQL are running
2. Check URL: `http://localhost/myhealthcare/`
3. Clear browser cache: `Ctrl + Shift + Delete`
4. Hard refresh: `Ctrl + F5`

### Database connection error?
1. Verify MySQL is running in XAMPP
2. Check credentials in `config.php`
3. Ensure database `my_healthcare` exists
4. Import `database-schema.sql` if missing

### Seeing old pages?
1. Clear browser cache completely
2. Close all browser windows
3. Reopen browser
4. Press `Ctrl + F5` for hard refresh

---

## 📄 License

This project is developed for educational purposes.
© 2025 My HealthCare - Parul Institute of Engineering & Technology

---

## 🙏 Acknowledgments

- Font Awesome for icons
- Google Fonts for typography
- XAMPP for local development environment
- All team members and supervisors

---

**Made with ❤️ by Computer Engineering Students**

*Last Updated: 2025* 
