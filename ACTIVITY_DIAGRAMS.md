# My HealthCare - Activity Diagrams

## 1. User Registration and Login Process

```
┌─────────────┐
│   START     │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Navigate to │
│   Website   │
└──────┬──────┘
       │
       ▼
┌─────────────┐     Yes    ┌─────────────┐
│   Has an    │───────────▶│   Login     │
│   Account?  │            │   Page      │
└──────┬──────┘            └──────┬──────┘
       │ No                       │
       │                          ▼
       │                   ┌─────────────┐
       │                   │ Enter Email │
       │                   │ & Password  │
       │                   └──────┬──────┘
       │                          │
       ▼                          ▼
┌─────────────┐           ┌─────────────┐
│   Sign Up   │           │  Validate   │
│   Page      │           │ Credentials │
└──────┬──────┘           └──────┬──────┘
       │                         │
       ▼                         ▼
┌─────────────┐           ┌─────────────┐     Yes    ┌─────────────┐
│Enter Details│           │  Valid?     │───────────▶│  Create     │
│(Username,   │           └──────┬──────┘           │  Session    │
│Email, Pass) │                  │ No               └──────┬──────┘
└──────┬──────┘                  │                         │
       │                         ▼                         │
       │                  ┌─────────────┐                  │
       │                  │Show Error   │                  │
       │                  │Message      │                  │
       │                  └──────┬──────┘                  │
       │                         │                         │
       │                         ▼                         │
       │                  ┌─────────────┐                  │
       │                  │   Return    │──────────────────┘
       │                  │   to Login  │
       ▼                  └─────────────┘
┌─────────────┐
│  Validate   │
│  Input Data │
└──────┬──────┘
       │
       ▼
┌─────────────┐     Yes    ┌─────────────┐
│   Valid?    │───────────▶│Create Account│
└──────┬──────┘            └──────┬──────┘
       │ No                       │
       │                          ▼
       │                   ┌─────────────┐
       │                   │Auto Login   │
       │                   └──────┬──────┘
       │                          │
       ▼                          │
┌─────────────┐                   │
│Show Validation│                  │
│Errors       │                   │
└──────┬──────┘                   │
       │                          │
       └──────────────────────────┘
                    │
                    ▼
             ┌─────────────┐
             │  Redirect to│
             │  Dashboard  │
             └──────┬──────┘
                    │
                    ▼
             ┌─────────────┐
             │    END      │
             └─────────────┘
```

---

## 2. Add Medical Condition Process

```
┌─────────────┐
│   START     │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Navigate to │
│Medical Hx   │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Click "Add  │
│ Condition"  │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Display Form│
│(Condition   │
│Name, Date,  │
│Severity)    │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Fill in     │
│ Condition   │
│ Details     │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│  Optional:  │
│Add Treatment│
│& Notes      │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│  Submit     │
│  Form       │
└──────┬──────┘
       │
       ▼
┌─────────────┐     Yes    ┌─────────────┐
│  Validate   │───────────▶│ Save to     │
│  Input      │            │ Database    │
└──────┬──────┘            └──────┬──────┘
       │ No                       │
       │                          ▼
       │                   ┌─────────────┐
       │                   │ Generate    │
       │                   │Treatment Plan│
       │                   └──────┬──────┘
       │                          │
       │                          ▼
       │                   ┌─────────────┐
       │                   │ Update      │
       │                   │ Conditions  │
       │                   │ List        │
       │                   └──────┬──────┘
       │                          │
       ▼                          │
┌─────────────┐                   │
│ Show Errors │                   │
│& Request    │                   │
│ Correction  │                   │
└──────┬──────┘                   │
       │                          │
       └──────────────────────────┘
                    │
                    ▼
             ┌─────────────┐
             │  Display    │
             │  Success    │
             │  Message    │
             └──────┬──────┘
                    │
                    ▼
             ┌─────────────┐
             │    END      │
             └─────────────┘
```

---

## 3. Set Health Goal Process

```
┌─────────────┐
│   START     │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Navigate to │
│Goals Section│
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Click "Add  │
│  Goal"      │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Select Goal │
│ Category    │
│(Fitness,    │
│Nutrition,   │
│Sleep, etc.) │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Enter Goal  │
│ Name &      │
│ Description │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Set Target  │
│ Value & Unit│
│(e.g., 10000 │
│ steps/day)  │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│  Optional:  │
│ Set Deadline│
└──────┬──────┘
       │
       ▼
┌─────────────┐
│   Submit    │
│    Goal     │
└──────┬──────┘
       │
       ▼
┌─────────────┐     Yes    ┌─────────────┐
│  Validate   │───────────▶│ Save Goal to│
│  Data       │            │ Database    │
└──────┬──────┘            └──────┬──────┘
       │ No                       │
       │                          ▼
       │                   ┌─────────────┐
       │                   │ Initialize  │
       │                   │ Progress to │
       │                   │ 0%          │
       │                   └──────┬──────┘
       │                          │
       │                          ▼
       │                   ┌─────────────┐
       │                   │ Display in  │
       │                   │ Goals List  │
       │                   └──────┬──────┘
       │                          │
       ▼                          │
┌─────────────┐                   │
│ Show Error  │◀──────────────────┘
│ Messages    │
└──────┬──────┘
       │
       └──────────────────────────┐
                    │
                    ▼
             ┌─────────────┐
             │  Show Goal  │
             │  with       │
             │  Progress   │
             │  Tracker    │
             └──────┬──────┘
                    │
                    ▼
             ┌─────────────┐
             │    END      │
             └─────────────┘
```

---

## 4. AI Recommendation Generation Process

```
┌─────────────┐
│   START     │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ User Requests│
│ Diet/Workout│
│ Plan        │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Retrieve    │
│ User Profile│
│ from Database│
└──────┬──────┘
       │
       ├─────────────────┬─────────────────┐
       │                 │                 │
       ▼                 ▼                 ▼
┌─────────────┐  ┌─────────────┐  ┌─────────────┐
│  Fetch      │  │  Fetch      │  │  Fetch      │
│  Medical    │  │  Goals &    │  │  Allergies  │
│  Conditions │  │  Progress   │  │  & Dietary  │
│             │  │             │  │ Restrictions│
└──────┬──────┘  └──────┬──────┘  └──────┬──────┘
       │                │                │
       └────────────────┼────────────────┘
                        │
                        ▼
               ┌─────────────────┐
               │ Calculate BMI   │
               │ (Height/Weight) │
               └──────┬──────────┘
                      │
                      ▼
               ┌─────────────────┐
               │ Analyze Health  │
               │ Profile         │
               └──────┬──────────┘
                      │
                      ▼
               ┌─────────────────┐     ┌─────────────┐
               │  Check for      │Yes─▶│ Apply       │
               │  Allergies?     │     │ Restrictions│
               └──────┬──────────┘     └──────┬──────┘
                      │ No                    │
                      └───────────────────────┘
                                   │
                                   ▼
                          ┌─────────────────┐
                          │ Check Medical   │
                          │ Conditions      │
                          └──────┬──────────┘
                                 │
                                 ▼
                          ┌─────────────────┐     ┌─────────────┐
                          │ Consider Goals  │Yes─▶│ Customize   │
                          │ & Progress?     │     │ Plan        │
                          └──────┬──────────┘     └──────┬──────┘
                                 │ No                    │
                                 └───────────────────────┘
                                              │
                                              ▼
                                     ┌─────────────────┐
                                     │ Generate        │
                                     │ Personalized    │
                                     │ Plan            │
                                     └──────┬──────────┘
                                            │
                                            ├──────────────┬──────────────┐
                                            │              │              │
                                            ▼              ▼              ▼
                                   ┌─────────────┐ ┌─────────────┐ ┌─────────────┐
                                   │ Diet        │ │ Workout     │ │ Health Tips │
                                   │ Recommendations│ Exercise   │ │ & Advice    │
                                   │             │ │ Plan        │ │             │
                                   └─────────────┘ └─────────────┘ └─────────────┘
                                            │              │              │
                                            └──────────────┼──────────────┘
                                                           │
                                                           ▼
                                                  ┌─────────────────┐
                                                  │ Display to User │
                                                  │ with Detailed   │
                                                  │ Recommendations │
                                                  └──────┬──────────┘
                                                         │
                                                         ▼
                                                  ┌─────────────┐
                                                  │    END      │
                                                  └─────────────┘
```

---

## 5. Reminder System Process

```
┌─────────────┐
│   START     │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ User Creates│
│ Reminder    │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Enter Title │
│ & Type      │
│(Medication, │
│Appointment) │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Set Date &  │
│ Time        │
└──────┬──────┘
       │
       ▼
┌─────────────┐     Yes    ┌─────────────┐
│ Recurring?  │───────────▶│Set Pattern  │
└──────┬──────┘            │(Daily,Weekly│
       │ No                │Monthly)     │
       │                   └──────┬──────┘
       │                          │
       └──────────────────────────┘
                    │
                    ▼
             ┌─────────────┐
             │ Save to     │
             │ Reminders DB│
             └──────┬──────┘
                    │
                    ▼
             ┌─────────────┐
             │ Monitor     │
             │ System Time │
             └──────┬──────┘
                    │
                    ▼
             ┌─────────────┐
             │ Reminder    │
             │ Time Reached│
             └──────┬──────┘
                    │
                    ▼
             ┌─────────────┐
             │ Trigger     │
             │ Notification│
             └──────┬──────┘
                    │
                    ├──────────────┬──────────────┐
                    │              │              │
                    ▼              ▼              ▼
             ┌─────────────┐ ┌─────────────┐ ┌─────────────┐
             │  Browser    │ │  Email      │ │  SMS Alert  │
             │  Push       │ │  Reminder   │ │ (if enabled)│
             │  Notification│ │             │ │             │
             └──────┬──────┘ └──────┬──────┘ └──────┬──────┘
                    │               │               │
                    └───────────────┼───────────────┘
                                    │
                                    ▼
                             ┌─────────────┐
                             │ User Marks  │
                             │ as Complete │
                             └──────┬──────┘
                                    │
                                    ▼
                             ┌─────────────┐     Yes    ┌─────────────┐
                             │ Recurring?  │───────────▶│ Schedule    │
                             └──────┬──────┘            │ Next Occur. │
                                    │ No                └──────┬──────┘
                                    │                          │
                                    ▼                          │
                             ┌─────────────┐                   │
                             │ Mark as     │◀──────────────────┘
                             │ Completed   │
                             └──────┬──────┘
                                    │
                                    ▼
                             ┌─────────────┐
                             │    END      │
                             └─────────────┘
```

---

## 6. Blood Bank Matching Process

```
┌─────────────┐
│   START     │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Navigate to │
│Blood Bank  │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Get Current │
│ User's Blood│
│ Group       │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Search Donors│
│with Same    │
│Blood Type   │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Filter by   │
│ Location    │
│ (Optional)  │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Display     │
│ Matching    │
│ Donors List │
└──────┬──────┘
       │
       ▼
┌─────────────┐     Yes    ┌─────────────┐
│ Want to be  │───────────▶│ Fill Donor  │
│ a Donor?    │            │ Registration│
└──────┬──────┘            └──────┬──────┘
       │ No                       │
       │                          ▼
       │                   ┌─────────────┐
       │                   │ Add to Blood│
       │                   │ Bank Database│
       │                   └──────┬──────┘
       │                          │
       ▼                          │
┌─────────────┐                   │
│ Contact     │◀──────────────────┘
│ Selected    │
│ Donor       │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Arrange     │
│ Donation    │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│    END      │
└─────────────┘
```

---

## Decision Points Summary

### Key Decisions in System:

1. **Authentication Flow**
   - Has account? → Login vs Signup
   - Valid credentials? → Proceed or Show error

2. **Data Validation**
   - Input valid? → Save or Show errors
   - Required fields filled? → Continue or Request completion

3. **AI Recommendations**
   - Has allergies? → Apply restrictions
   - Has medical conditions? → Customize plan
   - Has goals? → Align recommendations

4. **Reminders**
   - Recurring? → Schedule next occurrence
   - Time reached? → Send notification

5. **Goal Tracking**
   - Progress updated? → Recalculate percentage
   - Goal achieved? → Update status

---

## Swimlane Activity Diagram Example

```
┌─────────────────────────────────────────────────────────────────┐
│                         USER                                    │
│                                                                 │
│  Start ──▶ Enter Data ──▶ Submit Form                          │
│                              ▲                                  │
│                              │                                  │
│  View Results ◀── Display ◀──┴── Success Message               │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
         │                    │                     │
         ▼                    ▼                     ▼
┌─────────────────────────────────────────────────────────────────┐
│                      FRONTEND                                   │
│                                                                 │
│  Show Form ──▶ Validate ──▶ Send to Backend                    │
│                   ▲                                             │
│                   │                                             │
│  Render UI ◀── Receive Response ◀── Process Request            │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
         │                    │                     │
         ▼                    ▼                     ▼
┌─────────────────────────────────────────────────────────────────┐
│                      BACKEND                                    │
│                                                                 │
│  Receive Data ──▶ Process ──▶ Query Database                   │
│                      ▲                                          │
│                      │                                          │
│  Send Response ◀── Format Data ◀── Execute Logic               │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
         │                    │                     │
         ▼                    ▼                     ▼
┌─────────────────────────────────────────────────────────────────┐
│                      DATABASE                                   │
│                                                                 │
│  Connect ──▶ Execute Query ──▶ Store/Retrieve Data             │
│                                                      │          │
│                                                      ▼          │
│                                              Return Results     │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## Notes:
- All activity diagrams include error handling paths
- Decision diamonds are represented as rectangular boxes with conditions
- Parallel activities shown with multiple branches
- All processes end with proper termination states
- User feedback is provided at each major step
