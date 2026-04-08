# My HealthCare - Data Dictionary

## Database Overview
**Database Name:** my_healthcare  
**DBMS:** MySQL / SQLite (dual support)  
**Version:** 1.0  
**Last Updated:** 2026-01-26

---

## Table: users

**Description:** Core user authentication and account management table

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| user_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique identifier for each user |
| username | VARCHAR(50) / TEXT | UNIQUE | NO | - | User's chosen username |
| email | VARCHAR(100) / TEXT | UNIQUE, INDEX | NO | - | User's email address (used for login) |
| password_hash | VARCHAR(255) / TEXT | NOT NULL | NO | - | Bcrypt hashed password |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Account creation timestamp |
| updated_at | TIMESTAMP / DATETIME | NOT NULL | YES | CURRENT_TIMESTAMP ON UPDATE | Last profile update timestamp |

**Indexes:**
- PRIMARY KEY (user_id)
- UNIQUE KEY (username)
- UNIQUE KEY (email)

**Relationships:**
- Parent table for all other tables
- One-to-Many relationships with all child tables

**Sample Data:**
```
user_id | username    | email                  | password_hash                    | created_at          | updated_at
--------|-------------|------------------------|----------------------------------|---------------------|--------------------
1       | john_doe    | john@example.com       | $2y$10$abc123...                | 2026-01-15 10:30:00 | 2026-01-20 14:22:00
2       | jane_smith  | jane@example.com       | $2y$10$def456...                | 2026-01-16 09:15:00 | 2026-01-21 11:45:00
```

---

## Table: personal_info

**Description:** Stores user's personal and physical information for health tracking

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| info_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique record identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| full_name | VARCHAR(100) / TEXT | NOT NULL | NO | - | User's full legal name |
| date_of_birth | DATE | NOT NULL | NO | - | User's birth date (for age calculation) |
| gender | ENUM('male','female','other') / TEXT | NOT NULL | NO | - | User's gender identity |
| blood_group | ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') / TEXT | NULL | YES | NULL | Blood type for medical emergencies |
| height_cm | INT / INTEGER | NULL | YES | NULL | Height in centimeters |
| weight_kg | DECIMAL(5,2) / REAL | NULL | YES | NULL | Weight in kilograms |
| activity_level | ENUM('sedentary','light','moderate','active','very_active') / TEXT | NULL | YES | NULL | Daily activity level |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Record creation timestamp |
| updated_at | TIMESTAMP / DATETIME | NOT NULL | YES | CURRENT_TIMESTAMP ON UPDATE | Last update timestamp |

**Indexes:**
- PRIMARY KEY (info_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)

**Constraints:**
- CHECK (height_cm > 50 AND height_cm < 300)
- CHECK (weight_kg > 1 AND weight_kg < 500)

**Sample Data:**
```
info_id | user_id | full_name     | date_of_birth | gender | blood_group | height_cm | weight_kg | activity_level | created_at
--------|---------|---------------|---------------|--------|-------------|-----------|-----------|----------------|---------------------
1       | 1       | John Doe      | 1990-05-15    | male   | O+          | 175       | 75.5      | moderate       | 2026-01-15 10:35:00
2       | 2       | Jane Smith    | 1992-08-22    | female | A+          | 165       | 62.0      | active         | 2026-01-16 09:20:00
```

---

## Table: goals

**Description:** Tracks user's health and wellness goals with progress monitoring

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| goal_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique goal identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| goal_name | VARCHAR(150) / TEXT | NOT NULL | NO | - | Descriptive name of the goal |
| category | ENUM('fitness','nutrition','sleep','mental-health','medical','weight','hydration','medication') / TEXT | NOT NULL | NO | - | Goal classification |
| target_value | DECIMAL(10,2) / REAL | NOT NULL | NO | - | Target numeric value to achieve |
| unit | VARCHAR(50) / TEXT | NOT NULL | NO | - | Measurement unit (steps, kg, liters, etc.) |
| frequency | ENUM('daily','weekly','monthly','once') / TEXT | NOT NULL | NO | - | How often the goal repeats |
| deadline | DATE | NULL | YES | NULL | Target completion date |
| current_progress | DECIMAL(10,2) / REAL | NOT NULL | YES | 0 | Current progress toward target |
| status | ENUM('active','achieved','paused','abandoned') / TEXT | NOT NULL | YES | 'active' | Current goal status |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Goal creation timestamp |
| updated_at | TIMESTAMP / DATETIME | NOT NULL | YES | CURRENT_TIMESTAMP ON UPDATE | Last update timestamp |

**Indexes:**
- PRIMARY KEY (goal_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)
- INDEX (status)

**Sample Data:**
```
goal_id | user_id | goal_name              | category    | target_value | unit      | frequency | deadline   | current_progress | status  | created_at
--------|---------|------------------------|-------------|--------------|-----------|-----------|------------|------------------|---------|---------------------
1       | 1       | Walk 10000 steps daily | fitness     | 10000        | steps     | daily     | NULL       | 7500             | active  | 2026-01-15 11:00:00
2       | 1       | Lose 5kg               | weight      | 70           | kg        | monthly   | 2026-03-01 | 73.5             | active  | 2026-01-15 11:05:00
3       | 2       | Drink 8 glasses water  | hydration   | 8            | glasses   | daily     | NULL       | 8                | achieved| 2026-01-16 09:30:00
```

---

## Table: reminders

**Description:** Manages medication, appointment, and health-related reminders

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| reminder_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique reminder identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| title | VARCHAR(150) / TEXT | NOT NULL | NO | - | Brief reminder title |
| description | TEXT / TEXT | NULL | YES | NULL | Detailed description or notes |
| reminder_type | ENUM('medication','appointment','exercise','meal','water','general') / TEXT | NOT NULL | NO | - | Type of reminder |
| remind_at | DATETIME / DATETIME | NOT NULL | NO | - | Scheduled date and time |
| is_recurring | BOOLEAN / INTEGER | NOT NULL | YES | 0 | Whether reminder repeats |
| recurrence_pattern | ENUM('daily','weekly','monthly','weekdays') / TEXT | NULL | YES | NULL | Recurrence frequency |
| is_completed | BOOLEAN / INTEGER | NOT NULL | YES | 0 | Completion status |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Reminder creation timestamp |

**Indexes:**
- PRIMARY KEY (reminder_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)
- INDEX (remind_at)
- INDEX (is_completed)

**Sample Data:**
```
reminder_id | user_id | title              | description           | reminder_type | remind_at           | is_recurring | recurrence_pattern | is_completed | created_at
------------|---------|--------------------|----------------------|---------------|---------------------|--------------|-------------------|--------------|---------------------
1           | 1       | Take Aspirin       | After breakfast      | medication    | 2026-01-26 08:00:00 | 1            | daily             | 0            | 2026-01-15 11:10:00
2           | 1       | Doctor Appointment | Dr. Smith checkup    | appointment   | 2026-01-30 14:30:00 | 0            | NULL              | 0            | 2026-01-15 11:12:00
3           | 2       | Morning Workout    | Gym session          | exercise      | 2026-01-26 07:00:00 | 1            | weekdays          | 1            | 2026-01-16 09:35:00
```

---

## Table: medical_conditions

**Description:** Records diagnosed medical conditions and ongoing health issues

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| condition_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique condition identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| condition_name | VARCHAR(150) / TEXT | NOT NULL | NO | - | Medical condition name |
| diagnosis_date | DATE / DATE | NOT NULL | NO | - | Date when condition was diagnosed |
| severity | ENUM('mild','moderate','severe','critical') / TEXT | NOT NULL | YES | 'moderate' | Severity level |
| treatment | TEXT / TEXT | NULL | YES | NULL | Current treatment plan |
| notes | TEXT / TEXT | NULL | YES | NULL | Additional notes or observations |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Record creation timestamp |

**Indexes:**
- PRIMARY KEY (condition_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)
- INDEX (severity)

**Sample Data:**
```
condition_id | user_id | condition_name | diagnosis_date | severity  | treatment                | notes                  | created_at
-------------|---------|----------------|----------------|-----------|--------------------------|------------------------|---------------------
1            | 1       | Hypertension   | 2025-06-15     | moderate  | Medication + Low salt diet | Monitor BP weekly     | 2026-01-15 11:15:00
2            | 2       | Asthma         | 2020-03-10     | mild      | Inhaler as needed        | Avoid triggers        | 2026-01-16 09:40:00
```

---

## Table: allergies

**Description:** Tracks allergic reactions and dietary restrictions

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| allergy_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique allergy identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| allergy_name | VARCHAR(150) / TEXT | NOT NULL | NO | - | Allergen name (food, drug, environmental) |
| severity | ENUM('mild','moderate','severe','life-threatening') / TEXT | NOT NULL | YES | 'moderate' | Reaction severity |
| reaction | TEXT / TEXT | NULL | YES | NULL | Description of allergic reaction |
| notes | TEXT / TEXT | NULL | YES | NULL | Additional information |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Record creation timestamp |

**Indexes:**
- PRIMARY KEY (allergy_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)
- INDEX (severity)

**Sample Data:**
```
allergy_id | user_id | allergy_name | severity        | reaction                    | notes              | created_at
-----------|---------|--------------|-----------------|----------------------------|--------------------|---------------------
1          | 1       | Peanuts      | severe          | Anaphylaxis, difficulty breathing | Carry EpiPen    | 2026-01-15 11:20:00
2          | 2       | Penicillin   | life-threatening| Severe rash, swelling      | Alternative antibiotics only | 2026-01-16 09:45:00
```

---

## Table: medications

**Description:** Manages prescription medications and dosage schedules

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| med_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique medication identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| medication_name | VARCHAR(150) / TEXT | NOT NULL | NO | - | Name of medication |
| dosage | VARCHAR(100) / TEXT | NOT NULL | NO | - | Dosage amount (e.g., 500mg) |
| frequency | ENUM('once-daily','twice-daily','three-times-daily','four-times-daily','as-needed','weekly') / TEXT | NOT NULL | YES | 'once-daily' | How often to take |
| start_date | DATE / DATE | NOT NULL | NO | - | When medication regimen began |
| end_date | DATE / DATE | NULL | YES | NULL | Planned end date (if applicable) |
| notes | TEXT / TEXT | NULL | YES | NULL | Special instructions |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Record creation timestamp |

**Indexes:**
- PRIMARY KEY (med_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)

**Sample Data:**
```
med_id | user_id | medication_name | dosage  | frequency        | start_date | end_date   | notes              | created_at
-------|---------|-----------------|---------|------------------|------------|------------|--------------------|---------------------
1      | 1       | Lisinopril      | 10mg    | once-daily       | 2025-06-20 | NULL       | Take in morning    | 2026-01-15 11:25:00
2      | 1       | Metformin       | 500mg   | twice-daily      | 2025-08-01 | NULL       | With meals         | 2026-01-15 11:27:00
```

---

## Table: blood_bank

**Description:** Blood donation records and donor matching system

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| record_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique donation record identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| full_name | VARCHAR(100) / TEXT | NOT NULL | NO | - | Donor's full name |
| blood_group | ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') / TEXT | NOT NULL | NO | - | Blood type |
| phone | VARCHAR(20) / TEXT | NULL | YES | NULL | Contact phone number |
| email | VARCHAR(100) / TEXT | NULL | YES | NULL | Contact email |
| city | VARCHAR(50) / TEXT | NULL | YES | NULL | City/location |
| last_donation | DATE / DATE | NULL | YES | NULL | Date of last blood donation |
| availability | ENUM('available','unavailable') / TEXT | NOT NULL | YES | 'available' | Current donation availability |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Record creation timestamp |

**Indexes:**
- PRIMARY KEY (record_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (blood_group)
- INDEX (availability)
- INDEX (city)

**Sample Data:**
```
record_id | user_id | full_name    | blood_group | phone        | email              | city      | last_donation | availability | created_at
----------|---------|--------------|-------------|--------------|--------------------|-----------|---------------|--------------|---------------------
1         | 1       | John Doe     | O+          | 555-0100     | john@email.com     | New York  | 2025-12-15    | available    | 2026-01-15 11:30:00
2         | 3       | Mike Johnson | O+          | 555-0200     | mike@email.com     | Boston    | 2026-01-10    | available    | 2026-01-18 14:20:00
```

---

## Table: appointments

**Description:** Medical appointment scheduling and tracking

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| appt_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique appointment identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| doctor_name | VARCHAR(100) / TEXT | NOT NULL | NO | - | Healthcare provider's name |
| appointment_date | DATE / DATE | NOT NULL | NO | - | Scheduled appointment date |
| appointment_time | TIME / TIME | NOT NULL | NO | - | Scheduled appointment time |
| appointment_type | VARCHAR(100) / TEXT | NOT NULL | NO | - | Type of appointment (checkup, follow-up, etc.) |
| notes | TEXT / TEXT | NULL | YES | NULL | Additional details |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Record creation timestamp |

**Indexes:**
- PRIMARY KEY (appt_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)
- INDEX (appointment_date)

**Sample Data:**
```
appt_id | user_id | doctor_name    | appointment_date | appointment_time | appointment_type | notes           | created_at
--------|---------|----------------|------------------|------------------|------------------|-----------------|---------------------
1       | 1       | Dr. Sarah Smith| 2026-01-30       | 14:30:00         | General Checkup  | Annual physical | 2026-01-15 11:35:00
```

---

## Table: vaccinations

**Description:** Vaccination history and immunization records

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| vac_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique vaccination identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| vaccine_name | VARCHAR(150) / TEXT | NOT NULL | NO | - | Name of vaccine |
| vaccination_date | DATE / DATE | NOT NULL | NO | - | Date vaccine was administered |
| dose_number | INT / INTEGER | NULL | YES | NULL | Dose number in series (1, 2, 3, booster) |
| location | VARCHAR(150) / TEXT | NULL | YES | NULL | Where vaccine was received |
| notes | TEXT / TEXT | NULL | YES | NULL | Side effects or additional info |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Record creation timestamp |

**Indexes:**
- PRIMARY KEY (vac_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)

**Sample Data:**
```
vac_id | user_id | vaccine_name      | vaccination_date | dose_number | location        | notes          | created_at
-------|---------|-------------------|------------------|-------------|-----------------|----------------|---------------------
1      | 1       | COVID-19 Pfizer   | 2025-03-15       | 1           | City Hospital   | Mild fever     | 2026-01-15 11:40:00
2      | 1       | COVID-19 Pfizer   | 2025-04-05       | 2           | City Hospital   | No side effects| 2026-01-15 11:42:00
```

---

## Table: activity_logs

**Description:** Physical activity and exercise tracking

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| log_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique activity identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX | NO | - | Reference to users.user_id |
| activity_type | VARCHAR(100) / TEXT | NOT NULL | NO | - | Type of activity (running, cycling, swimming, etc.) |
| duration_minutes | INT / INTEGER | NOT NULL | NO | - | Duration in minutes |
| calories_burned | INT / INTEGER | NULL | YES | NULL | Estimated calories burned |
| activity_date | DATETIME / DATETIME | NOT NULL | NO | - | When activity occurred |
| notes | TEXT / TEXT | NULL | YES | NULL | Additional details |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Record creation timestamp |

**Indexes:**
- PRIMARY KEY (log_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- INDEX (user_id)
- INDEX (activity_date)

**Sample Data:**
```
log_id | user_id | activity_type | duration_minutes | calories_burned | activity_date     | notes        | created_at
-------|---------|---------------|------------------|-----------------|-------------------|--------------|---------------------
1      | 1       | Running       | 30               | 320             | 2026-01-25 07:00  | Morning jog  | 2026-01-25 08:00:00
2      | 1       | Cycling       | 45               | 450             | 2026-01-24 17:30  | Evening ride | 2026-01-24 18:30:00
```

---

## Table: user_settings

**Description:** User preferences and application settings

| Column Name | Data Type | Constraints | Null? | Default | Description |
|-------------|-----------|-------------|-------|---------|-------------|
| setting_id | INT / INTEGER | PRIMARY KEY, AUTO_INCREMENT | NO | - | Unique setting identifier |
| user_id | INT / INTEGER | FOREIGN KEY, INDEX, UNIQUE | NO | - | Reference to users.user_id |
| theme | ENUM('light','dark','auto') / TEXT | NOT NULL | YES | 'light' | UI theme preference |
| notifications_enabled | BOOLEAN / INTEGER | NOT NULL | YES | 1 | Whether notifications are enabled |
| language | VARCHAR(10) / TEXT | NOT NULL | YES | 'en' | Preferred language code |
| privacy_settings | JSON / TEXT | NULL | YES | NULL | Privacy preferences (JSON format) |
| created_at | TIMESTAMP / DATETIME | NOT NULL | NO | CURRENT_TIMESTAMP | Settings creation timestamp |
| updated_at | TIMESTAMP / DATETIME | NOT NULL | YES | CURRENT_TIMESTAMP ON UPDATE | Last update timestamp |

**Indexes:**
- PRIMARY KEY (setting_id)
- FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
- UNIQUE KEY (user_id)

**Sample Data:**
```
setting_id | user_id | theme | notifications_enabled | language | privacy_settings                          | created_at          | updated_at
-----------|---------|-------|----------------------|----------|-------------------------------------------|---------------------|---------------------
1          | 1       | dark  | 1                    | en       | {"share_data": false, "analytics": true} | 2026-01-15 10:30:00 | 2026-01-20 14:22:00
```

---

## Business Rules and Constraints

### Authentication Rules:
1. Email must be unique across all users
2. Username must be unique (3-50 characters, alphanumeric + underscore)
3. Password must be at least 8 characters
4. Password must be hashed using bcrypt before storage
5. Users must be logged in to access any health data features

### Data Integrity Rules:
1. All child tables require valid user_id (referential integrity)
2. Cascade delete: When a user is deleted, all associated data is deleted
3. Dates cannot be in the past for appointments (validation required)
4. Weight and height must be positive values
5. BMI calculation requires both height and weight

### Goal Management:
1. Progress cannot exceed target value (for percentage-based goals)
2. Deadline must be after creation date
3. Status automatically updates to 'achieved' when progress >= target
4. Only 'active' goals appear on dashboard

### Reminder System:
1. remind_at must be in the future for new reminders
2. Recurring reminders generate next occurrence after completion
3. Completed reminders remain in database for history
4. Notifications sent 15 minutes before scheduled time

### Medical Data:
1. Allergies marked as 'life-threatening' trigger special AI recommendations
2. Medical conditions with 'severe' or 'critical' severity prompt specialist consultation
3. Medication end_date must be after start_date
4. Blood group compatibility checked for donor matching

### Privacy & Security:
1. All health data encrypted at rest
2. Session tokens expire after 24 hours
3. Failed login attempts limited to 5 per hour
4. Sensitive data (passwords) never logged or displayed

---

## Common Queries

### Get User Dashboard Summary:
```sql
SELECT 
    u.username,
    COUNT(DISTINCT g.goal_id) as total_goals,
    COUNT(DISTINCT g.goal_id WHERE g.status='achieved') as achieved_goals,
    COUNT(DISTINCT r.reminder_id WHERE r.is_completed=0) as pending_reminders,
    COUNT(DISTINCT m.med_id) as active_medications
FROM users u
LEFT JOIN goals g ON u.user_id = g.user_id
LEFT JOIN reminders r ON u.user_id = r.user_id AND r.is_completed = 0
LEFT JOIN medications m ON u.user_id = m.user_id
WHERE u.user_id = ?
GROUP BY u.user_id;
```

### Find Blood Donors by Blood Type:
```sql
SELECT 
    full_name,
    blood_group,
    phone,
    city,
    last_donation,
    availability
FROM blood_bank
WHERE blood_group = ?
AND availability = 'available'
ORDER BY last_donation DESC;
```

### Get AI Recommendation Data:
```sql
SELECT 
    p.full_name,
    p.date_of_birth,
    p.gender,
    p.height_cm,
    p.weight_kg,
    p.activity_level,
    GROUP_CONCAT(DISTINCT mc.condition_name) as conditions,
    GROUP_CONCAT(DISTINCT a.allergy_name) as allergies,
    GROUP_CONCAT(DISTINCT g.goal_name) as goals
FROM users u
LEFT JOIN personal_info p ON u.user_id = p.user_id
LEFT JOIN medical_conditions mc ON u.user_id = mc.user_id
LEFT JOIN allergies a ON u.user_id = a.user_id
LEFT JOIN goals g ON u.user_id = g.user_id AND g.status = 'active'
WHERE u.user_id = ?
GROUP BY u.user_id;
```

---

## Data Migration Notes

### From MySQL to SQLite:
- ENUM types converted to TEXT
- BOOLEAN types stored as INTEGER (0/1)
- TIMESTAMP behaves same as DATETIME in SQLite
- AUTO_INCREMENT becomes AUTOINCREMENT
- ON DELETE CASCADE supported in both systems

### Backward Compatibility:
- All existing PHP code works with both databases
- Configuration file determines which database to use
- No code changes required for switching databases

---

## Glossary

- **BMI**: Body Mass Index (weight/height²)
- **Cascade Delete**: Automatic deletion of child records when parent is deleted
- **Foreign Key**: Reference to primary key in another table
- **Hash**: One-way encryption for passwords
- **Recurring Reminder**: Reminder that repeats on a schedule
- **Session**: Temporary user authentication state
- **Target Value**: Numeric goal to achieve
- **Unit**: Measurement standard for goals (kg, steps, liters, etc.)

---

**Document Version:** 1.0  
**Last Review Date:** 2026-01-26  
**Next Review Date:** 2026-04-26  
**Maintained By:** Development Team