# My HealthCare - Data Flow Diagrams (DFD)

## Level 0 DFD (Context Diagram)

```
┌──────────────┐
│              │
│    Patient   │
│     User     │
│              │
└──────┬───────┘
       │
       │  Input: User credentials, health data, queries
       │  Output: Dashboard, recommendations, reports
       ▼
┌─────────────────────────────────────────────────────────┐
│                                                         │
│           MY HEALTHCARE SYSTEM                          │
│                                                         │
│  ┌─────────────────────────────────────────────────┐   │
│  │  Core Processes:                                │   │
│  │  • User Authentication                          │   │
│  │  • Health Data Management                       │   │
│  │  • Goal Tracking                                │   │
│  │  • AI Recommendation Engine                     │   │
│  │  • Reminder System                              │   │
│  └─────────────────────────────────────────────────┘   │
│                                                         │
│  ┌─────────────────────────────────────────────────┐   │
│  │  Data Stores:                                   │   │
│  │  • User Database                                │   │
│  │  • Health Records                               │   │
│  │  • Goals & Reminders                            │   │
│  │  • Medical History                              │   │
│  └─────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
       │
       │  Input: Confirmation, notifications
       │  Output: Stored user data, health records
       ▼
┌──────────────┐
│              │
│   Database   │
│   Storage    │
│              │
└──────────────┘
```

---

## Level 1 DFD (Major Processes)

```
┌──────────┐
│  Patient │
│   User   │
└────┬─────┘
     │
     │ 1.0 Registration & Login
     ▼
┌────────────────────────────────────────────────────────────────┐
│                                                                │
│  ┌──────────┐      ┌──────────┐      ┌──────────┐             │
│  │  1.1     │      │  1.2     │      │  1.3     │             │
│  │ Register │─────▶│ Validate │─────▶│  Create  │             │
│  │  User    │      │  Credentials│    │ Session  │             │
│  └──────────┘      └──────────┘      └──────────┘             │
│       │                   │                   │                │
│       │                   ▼                   ▼                │
│       │            ┌──────────┐        ┌──────────┐           │
│       │            │  Users   │        │Dashboard │           │
│       │            │Database  │        │ Display  │           │
│       │            └──────────┘        └──────────┘           │
│       │                                                        │
│  ┌──────────┐                                                  │
│  │  2.1     │◀────────────────────────────────────────         │
│  │  Manage  │                                                  │
│  │ Profile  │                                                  │
│  └──────────┘                                                  │
│       │                                                        │
│       ▼                                                        │
│  ┌──────────┐      ┌──────────┐      ┌──────────┐             │
│  │  3.1     │      │  3.2     │      │  3.3     │             │
│  │  Add     │─────▶│  Store   │─────▶│ Update   │             │
│  │HealthData│      │  Record  │      │Progress  │             │
│  └──────────┘      └──────────┘      └──────────┘             │
│       │                   │                   │                │
│       ▼                   ▼                   ▼                │
│  ┌──────────┐      ┌──────────┐      ┌──────────┐             │
│  │ Medical  │      │  Goals   │      │Reminders │             │
│  │ Records  │      │ Database │      │ Database │             │
│  └──────────┘      └──────────┘      └──────────┘             │
│                                                                │
│  ┌──────────┐      ┌──────────┐      ┌──────────┐             │
│  │  4.1     │      │  4.2     │      │  4.3     │             │
│  │ Analyze  │─────▶│ Generate │─────▶│ Display  │             │
│  │ Profile  │      │  Plan    │      │Recommend.│             │
│  └──────────┘      └──────────┘      └──────────┘             │
│       │                   │                   │                │
│       ▼                   ▼                   ▼                │
│  ┌──────────┐      ┌──────────┐      ┌──────────┐             │
│  │  Health  │      │   Diet   │      │ Workout  │             │
│  │ Analysis │      │   Plan   │      │   Plan   │             │
│  └──────────┘      └──────────┘      └──────────┘             │
│                                                                │
└────────────────────────────────────────────────────────────────┘
     │              │              │              │
     ▼              ▼              ▼              ▼
┌─────────┐   ┌─────────┐   ┌─────────┐   ┌─────────┐
│  Users  │   │ Health  │   │  Goals  │   │   AI    │
│   DB    │   │  Records│   │   DB    │   │Recommend│
└─────────┘   └─────────┘   └─────────┘   └─────────┘
```

---

## Level 2 DFD (Detailed Processes)

### 2.1 Process: Health Data Management

```
     ┌──────────┐
     │  User    │
     └────┬─────┘
          │
          │ Enter health information
          ▼
     ┌─────────────────┐
     │  3.1.1          │
     │  Input Health   │──────────────┐
     │  Data           │              │
     └─────────────────┘              │
                                      ▼
     ┌──────────┐              ┌─────────────┐
     │ Medical  │─────────────▶│  3.1.2      │
     │ History  │  Conditions  │  Validate   │
     └──────────┘              │  Data       │
                               └──────┬──────┘
                                      │
                                      ▼
                               ┌─────────────┐
                               │  3.1.3      │
                               │  Store in   │
                               │  Database   │
                               └──────┬──────┘
                                      │
                    ┌─────────────────┼─────────────────┐
                    │                 │                 │
                    ▼                 ▼                 ▼
             ┌────────────┐   ┌────────────┐   ┌────────────┐
             │  Medical   │   │ Allergies  │   │Medications │
             │ Conditions │   │  Database  │   │  Database  │
             └────────────┘   └────────────┘   └────────────┘
```

### 2.2 Process: Goal Setting and Tracking

```
     ┌──────────┐
     │  User    │
     └────┬─────┘
          │
          │ Set new goal
          ▼
     ┌─────────────────┐
     │  2.1.1          │
     │  Create Goal    │
     └────────┬────────┘
              │
              ▼
     ┌─────────────────┐
     │  2.1.2          │
     │  Categorize     │
     │  (Fitness,      │
     │   Nutrition)    │
     └────────┬────────┘
              │
              ▼
     ┌─────────────────┐
     │  2.1.3          │
     │  Set Target &   │
     │  Timeline       │
     └────────┬────────┘
              │
              ▼
     ┌─────────────────┐
     │  2.1.4          │
     │  Save to Goals  │
     │  Database       │
     └────────┬────────┘
              │
              ▼
     ┌─────────────────┐
     │  2.1.5          │
     │  Track Progress │◀─────┐
     └────────┬────────┘      │
              │               │ Update progress
              ▼               │
     ┌─────────────────┐      │
     │  2.1.6          │──────┘
     │  Calculate %    │
     │  Complete       │
     └────────┬────────┘
              │
              ▼
     ┌─────────────────┐
     │  2.1.7          │
     │  Update Status  │
     │  (Achieved/     │
     │   In Progress)  │
     └─────────────────┘
```

### 2.3 Process: AI Recommendation Generation

```
     ┌──────────┐
     │  User    │
     └────┬─────┘
          │
          │ Request recommendation
          ▼
     ┌─────────────────┐
     │  4.1.1          │
     │  Retrieve User  │
     │  Profile        │
     └────────┬────────┘
              │
              ├──────────────────┬──────────────────┐
              │                  │                  │
              ▼                  ▼                  ▼
     ┌─────────────┐    ┌─────────────┐    ┌─────────────┐
     │  Medical    │    │   Goals &   │    │  Allergies  │
     │  Conditions │    │  Progress   │    │  & Dietary  │
     │  Database   │    │  Database   │    │ Restrictions│
     └──────┬──────┘    └──────┬──────┘    └──────┬──────┘
            │                  │                  │
            └──────────────────┼──────────────────┘
                               │
                               ▼
                      ┌─────────────────┐
                      │  4.1.2          │
                      │  Analyze Data   │
                      │  (AI Engine)    │
                      └────────┬────────┘
                               │
                               ├──────────────┬──────────────┐
                               │              │              │
                               ▼              ▼              ▼
                      ┌─────────────┐ ┌─────────────┐ ┌─────────────┐
                      │  Generate   │ │  Generate   │ │  Generate   │
                      │  Diet Plan  │ │ Workout     │ │  Health     │
                      │             │ │  Plan       │ │  Tips       │
                      └──────┬──────┘ └──────┬──────┘ └──────┬──────┘
                             │               │               │
                             └───────────────┼───────────────┘
                                             │
                                             ▼
                                    ┌─────────────────┐
                                    │  4.1.3          │
                                    │  Display to     │
                                    │  User           │
                                    └─────────────────┘
```

### 2.4 Process: Reminder Management

```
     ┌──────────┐
     │  User    │
     └────┬─────┘
          │
          │ Create reminder
          ▼
     ┌─────────────────┐
     │  5.1.1          │
     │  Input Reminder │
     │  Details        │
     └────────┬────────┘
              │
              ▼
     ┌─────────────────┐
     │  5.1.2          │
     │  Set Type       │
     │  (Medication,   │
     │   Appointment)  │
     └────────┬────────┘
              │
              ▼
     ┌─────────────────┐
     │  5.1.3          │
     │  Configure      │
     │  Schedule       │
     └────────┬────────┘
              │
              ├──────────────┐
              │              │
              ▼              ▼
     ┌─────────────┐ ┌─────────────┐
     │ One-time    │ │ Recurring   │
     │ Reminder    │ │ Pattern     │
     └──────┬──────┘ └──────┬──────┘
            │               │
            └───────┬───────┘
                    │
                    ▼
           ┌─────────────────┐
           │  5.1.4          │
           │  Save to        │
           │  Reminders DB   │
           └────────┬────────┘
                    │
                    ▼
           ┌─────────────────┐
           │  5.1.5          │
           │  Monitor Time   │
           │  & Trigger      │
           └────────┬────────┘
                    │
                    ▼
           ┌─────────────────┐
           │  5.1.6          │
           │  Send           │
           │  Notification   │
           └─────────────────┘
```

---

## Data Flow Descriptions

### External Entities:
1. **Patient/User**: Primary user interacting with the system
2. **Database Storage**: Persistent storage for all data
3. **Smartwatch Device** (optional): Provides activity data

### Data Stores:
1. **Users Database**: User accounts and authentication
2. **Health Records**: Medical history, conditions, allergies
3. **Goals Database**: User wellness goals and progress
4. **Reminders Database**: Scheduled reminders and alerts
5. **Medications Database**: Prescription information
6. **Activity Logs**: Exercise and fitness tracking data

### Data Flows:
- **Input Flows**: User credentials, health data entry, goal settings, search queries
- **Output Flows**: Dashboard displays, recommendations, notifications, reports
- **Storage Flows**: Data persistence, updates, retrievals
- **Control Flows**: Validation results, error messages, success confirmations

---

## Notes:
- All data flows are bidirectional where appropriate
- Process numbers indicate hierarchy (e.g., 3.1.1 is sub-process of 3.1)
- Dashed lines in original diagrams would show control flows
- All processes validate input before storage
- Real-time processing for reminders and notifications
