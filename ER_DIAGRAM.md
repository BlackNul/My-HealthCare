# My HealthCare - ER Diagram (Entity Relationship Diagram)

## Database Schema Overview

```
┌─────────────────┐
│     USERS       │
├─────────────────┤
│ PK user_id      │◄──────┐
│    username     │       │
│    email        │       │
│    password_hash│       │
│    created_at   │       │
│    updated_at   │       │
└─────────────────┘       │
                          │ 1:N
                          │
        ┌─────────────────┼─────────────────┬──────────────────┐
        │                 │                 │                  │
        ▼                 ▼                 ▼                  ▼
┌──────────────────┐ ┌────────────────┐ ┌──────────────┐ ┌──────────────┐
│ PERSONAL_INFO    │ │  HEALTH_RECORDS│ │ MEDICAL_     │ │  ALLERGIES   │
├──────────────────┤ ├────────────────┤ │ CONDITIONS   │ ├──────────────┤
│ PK info_id       │ │ PK record_id   │ ├──────────────┤ │ PK allergy_id│
│ FK user_id       │ │ FK user_id     │ │ PK condition_│ │ FK user_id   │
│    full_name     │ │    record_type │ │    id        │ │    allergy_  │
│    date_of_birth │ │    title       │ │    condition_│ │    name      │
│    gender        │ │    description │ │    name      │ │    severity  │
│    blood_group   │ │    date        │ │    diagnosis_│ │    reaction  │
│    height_cm     │ │    doctor_name │ │    date      │ │    notes     │
│    weight_kg     │ │    notes       │ │    severity  │ │    created_at│
│    activity_level│ │    created_at  │ │    treatment │ └──────────────┘
│    created_at    │ └────────────────┘ │    notes     │
│    updated_at    │                    │    created_at│ ┌──────────────┐
└──────────────────┘                    └──────────────┘ │ MEDICATIONS  │
                                                         ├──────────────┤
┌─────────────────┐                                      │ PK med_id    │
│     GOALS       │                                      │ FK user_id   │
├─────────────────┤                                      │    medication│
│ PK goal_id      │ ┌─────────────────┐                  │    _name     │
│ FK user_id      │ │   REMINDERS     │                  │    dosage    │
│    goal_name    │ ├─────────────────┤                  │    frequency │
│    category     │ │ PK reminder_id  │                  │    start_date│
│    target_value │ │ FK user_id      │                  │    end_date  │
│    unit         │ │    title        │                  │    notes     │
│    frequency    │ │    description  │                  │    created_at│
│    deadline     │ │    reminder_type│                  └──────────────┘
│    current_     │ │    remind_at    │
│    progress     │ │    is_recurring │ ┌──────────────┐
│    status       │ │    recurrence_  │ │ APPOINTMENTS │
│    created_at   │ │    pattern      │ ├──────────────┤
│    updated_at   │ │    is_completed │ │ PK appt_id   │
└─────────────────┘ │    created_at   │ │ FK user_id   │
                    └─────────────────┘ │    doctor_   │
                                        │    name      │
┌─────────────────┐                     │    appointment_
│ BLOOD_BANK      │                     │    date      │
├─────────────────┤                     │    appointment_
│ PK record_id    │                     │    time      │
│ FK user_id      │                     │    appointment_
│    full_name    │                     │    type      │
│    blood_group  │                     │    notes     │
│    phone        │                     │    created_at│
│    email        │                     └──────────────┘
│    city         │
│    last_donation│                     ┌──────────────┐
│    availability │                     │VACCINATIONS  │
│    created_at   │                     ├──────────────┤
└─────────────────┘                     │ PK vac_id    │
                                        │ FK user_id   │
┌─────────────────┐                     │    vaccine_  │
│ACTIVITY_LOGS    │                     │    name      │
├─────────────────┤                     │    vaccination_
│ PK log_id       │                     │    date      │
│ FK user_id      │                     │    dose_number
│    activity_type│                     │    location  │
│    duration_    │                     │    notes     │
│    minutes      │                     │    created_at│
│    calories_    │                     └──────────────┘
│    burned       │
│    activity_date│                     ┌──────────────┐
│    notes        │                     │USER_SETTINGS │
│    created_at   │                     ├──────────────┤
└─────────────────┘                     │ PK setting_id│
                                        │ FK user_id   │
┌─────────────────┐                     │    theme     │
│SMARTWATCH_      │                     │    notifications
│  DEVICES        │                     │    language  │
├─────────────────┤                     │    privacy_  │
│ PK device_id    │                     │    settings  │
│ FK user_id      │                     │    created_at│
│    device_name  │                     │    updated_at│
│    model        │                     └──────────────┘
│    status       │
│    battery_     │
│    percentage   │
│    last_synced  │
│    created_at   │
└─────────────────┘
        │
        │ 1:N
        ▼
┌─────────────────┐
│SMARTWATCH_      │
│  ACTIVITY       │
├─────────────────┤
│ PK activity_id  │
│ FK device_id    │
│    activity_type│
│    duration_    │
│    minutes      │
│    distance_km  │
│    calories_    │
│    burned       │
│    activity_    │
│    timestamp    │
└─────────────────┘

┌─────────────────┐
│SMARTWATCH_      │
│  HEART_RATE     │
├─────────────────┤
│ PK rate_id      │
│ FK device_id    │
│    bpm          │
│    measurement_ │
│    timestamp    │
└─────────────────┘

┌─────────────────┐
│SMARTWATCH_      │
│  SLEEP          │
├─────────────────┤
│ PK sleep_id     │
│ FK device_id    │
│    sleep_stage  │
│    duration_    │
│    minutes      │
│    sleep_       │
│    timestamp    │
└─────────────────┘

┌─────────────────┐
│SMARTWATCH_      │
│  STEPS          │
├─────────────────┤
│ PK steps_id     │
│ FK device_id    │
│    step_count   │
│    measurement_ │
│    timestamp    │
└─────────────────┘

┌─────────────────┐
│SMARTWATCH_      │
│  CALORIES       │
├─────────────────┤
│ PK cal_id       │
│ FK device_id    │
│    calories_    │
│    burned       │
│    measurement_ │
│    timestamp    │
└─────────────────┘
```

## Relationships Summary

### Primary Entities:
1. **USERS** - Central entity (Parent table)
   - Has ONE personal_info record
   - Can have MANY goals
   - Can have MANY reminders
   - Can have MANY health_records
   - Can have MANY medical_conditions
   - Can have MANY allergies
   - Can have MANY medications
   - Can have MANY appointments
   - Can have MANY vaccinations
   - Can have MANY activity_logs
   - Can have MANY smartwatch_devices
   - Can have ONE user_settings record
   - Can have MANY blood_bank records

### Cardinality:
- All relationships are **1:N** (One-to-Many) from USERS to other tables
- All foreign keys reference `users.user_id`
- All child tables have `ON DELETE CASCADE` constraint

### Key Attributes:

#### Users Table
- **Primary Key**: user_id
- **Unique Constraints**: username, email
- **Purpose**: Core authentication and user management

#### Personal Info Table
- **Primary Key**: info_id
- **Foreign Key**: user_id → users.user_id
- **Purpose**: Stores demographic and physical information

#### Goals Table
- **Primary Key**: goal_id
- **Foreign Key**: user_id → users.user_id
- **Purpose**: Tracks user health and wellness objectives

#### Reminders Table
- **Primary Key**: reminder_id
- **Foreign Key**: user_id → users.user_id
- **Purpose**: Manages medication, appointment, and health reminders

#### Medical Conditions Table
- **Primary Key**: condition_id
- **Foreign Key**: user_id → users.user_id
- **Purpose**: Records diagnosed medical conditions

#### Allergies Table
- **Primary Key**: allergy_id
- **Foreign Key**: user_id → users.user_id
- **Purpose**: Tracks allergic reactions and sensitivities

#### Medications Table
- **Primary Key**: med_id
- **Foreign Key**: user_id → users.user_id
- **Purpose**: Manages prescription and medication schedules

#### Blood Bank Table
- **Primary Key**: record_id
- **Foreign Key**: user_id → users.user_id
- **Purpose**: Blood donation records and donor matching

## Notes:
- All timestamps use DATETIME or TIMESTAMP format
- All IDs are auto-incrementing integers
- Soft deletes are not implemented; hard deletes with CASCADE
- Indexes should be created on all foreign key columns for performance
