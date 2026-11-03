# Technical Architecture & System Design Documentation

**Course:** LP-IV: Software Testing and Quality Assurance (STQA)  
**Project:** COVID-19 Information Portal  
**Document Version:** 1.0.0  

---

## 1. High-Level System Architecture

The COVID-19 Information Portal follows a modular, 3-tier web architecture designed for security, maintainability, and testability.

```mermaid
graph TD
    Client["Client Browser (HTML5 / CSS3 / Vanilla JS)"]
    
    subgraph WebServer ["Web & Application Tier (Apache / PHP 8.2+)"]
        Router["Entry & Routing (index.php / pages/*.php)"]
        Middleware["Security & Auth Middleware (require_login, verify_csrf_token)"]
        Validators["Dual-Layer Validation Engine (includes/validators.php)"]
        Controllers["Business Logic & Handlers (includes/auth.php, comments.php)"]
        Helpers["Utility Helpers & XSS Filters (includes/helpers.php)"]
    end

    subgraph DataTier ["Data Tier (MySQL / MariaDB)"]
        DB[(covid_portal Database)]
        TUsers["users Table"]
        TRegs["registrations Table"]
        TComments["comments Table"]
    end

    Client -->|HTTP / HTTPS Requests| Router
    Router --> Middleware
    Middleware --> Validators
    Validators --> Controllers
    Controllers --> Helpers
    Controllers -->|PDO Prepared Statements| DB
    DB --> TUsers
    DB --> TRegs
    DB --> TComments
    Controllers -->|Rendered Semantic HTML| Client
```

---

## 2. Entity-Relationship (ER) Diagram

The portal database `covid_portal` employs a normalized relational structure enforcing referential integrity with foreign key constraints and cascading updates/deletes.

```mermaid
erDiagram
    USERS ||--o{ REGISTRATIONS : "books / owns"
    USERS ||--o{ COMMENTS : "authors"

    USERS {
        int id PK "AUTO_INCREMENT"
        varchar full_name "Not Null (3-50 chars)"
        varchar email UK "Not Null, Unique"
        varchar phone "Not Null (10-digit Indian Mobile)"
        varchar password_hash "Not Null (Bcrypt $2y$10$)"
        enum gender "male | female | other | prefer_not_to_say"
        enum role "user | admin"
        timestamp created_at "Default CURRENT_TIMESTAMP"
        timestamp updated_at "On Update CURRENT_TIMESTAMP"
    }

    REGISTRATIONS {
        int id PK "AUTO_INCREMENT"
        int user_id FK "References USERS(id) ON DELETE CASCADE"
        enum registration_type "vaccination_dose_1 | vaccination_dose_2 | booster_precaution | rtpcr_test"
        tinyint dose_number "1 | 2 | 3"
        date preferred_date "Not Null (>= Current Date)"
        varchar center_name "Not Null"
        enum id_proof_type "aadhaar | pan | voter_id | passport"
        varchar id_proof_number "Not Null (Regex Validated)"
        enum status "pending | confirmed | completed | cancelled"
        text remarks "Nullable"
        timestamp created_at "Default CURRENT_TIMESTAMP"
    }

    COMMENTS {
        int id PK "AUTO_INCREMENT"
        int user_id FK "References USERS(id) ON DELETE CASCADE"
        text comment_text "Not Null (5-1000 chars)"
        enum status "active | hidden"
        timestamp created_at "Default CURRENT_TIMESTAMP"
    }
```

---

## 3. Data Flow Diagrams (DFD)

### Level 0: Context Level DFD

```mermaid
flowchart LR
    Citizen((Citizen / User))
    Admin((Portal Admin))
    System[COVID-19 Information Portal]
    Database[(MySQL Database)]

    Citizen -->|Registration Details, Login Credentials, Bookings, Comments| System
    System -->|Validation Feedback, Appointment Status, Community Feed, Flash Alerts| Citizen

    Admin -->|Login Credentials, Moderation Actions| System
    System -->|Administrative Reports, Comment Moderation| Admin

    System <-->|Prepared Queries & Sanitized Records| Database
```

### Level 1: Functional Data Flow Diagram

```mermaid
flowchart TD
    User([Citizen User])

    subgraph Process1 [1.0 Registration & Validation]
        P1[Validate Input Data via Regex]
        P2[Check Duplicate Email]
        P3[Hash Password with Bcrypt]
        P4[Store New User Record]
    end

    subgraph Process2 [2.0 Authentication & Session]
        P5[Lookup Email via Prepared Stmt]
        P6[Verify Hash with password_verify]
        P7[Regenerate Session ID & Issue CSRF Token]
    end

    subgraph Process3 [3.0 Health Service Booking]
        P8[Validate Service Type & Date]
        P9[Validate ID Proof Regex]
        P10[Insert Registration Linked to User]
    end

    subgraph Process4 [4.0 Community Feed & Moderation]
        P11[Validate Comment Length & Sanitize]
        P12[Store Comment with Timestamp]
        P13[Escape Output with htmlspecialchars for Feed Display]
    end

    User -->|Submit Registration| P1
    P1 -->|Valid Inputs| P2
    P2 -->|Email Unique| P3
    P3 --> P4
    P4 --> DB[(MySQL Database)]

    User -->|Submit Login| P5
    DB --> P5
    P5 --> P6
    P6 -->|Verified| P7

    User -->|Book Appointment| P8
    P8 --> P9
    P9 --> P10
    P10 --> DB

    User -->|Post Feedback| P11
    P11 --> P12
    P12 --> DB
    DB --> P13
    P13 --> User
```

---

## 4. Data Dictionary

### Table: `users`
| Column Name | Data Type | Nullable | Key | Default | Description |
|---|---|---|---|---|---|
| `id` | INT | NO | PK | Auto Increment | Unique surrogate identifier for each citizen |
| `full_name` | VARCHAR(100) | NO | - | - | Full name of citizen (Regex validated) |
| `email` | VARCHAR(150) | NO | UK | - | Normalized lowercase email address |
| `phone` | VARCHAR(20) | NO | IDX | - | 10-digit Indian mobile number |
| `password_hash` | VARCHAR(255) | NO | - | - | Bcrypt password hash (`PASSWORD_BCRYPT`, cost 10) |
| `gender` | ENUM | NO | - | `prefer_not_to_say` | Gender (`male`, `female`, `other`, `prefer_not_to_say`) |
| `role` | ENUM | NO | - | `user` | Account authorization tier (`user`, `admin`) |
| `created_at` | TIMESTAMP | NO | - | `CURRENT_TIMESTAMP` | Account creation audit timestamp |
| `updated_at` | TIMESTAMP | NO | - | `CURRENT_TIMESTAMP` | Last profile modification timestamp |

### Table: `registrations`
| Column Name | Data Type | Nullable | Key | Default | Description |
|---|---|---|---|---|---|
| `id` | INT | NO | PK | Auto Increment | Appointment reference ID |
| `user_id` | INT | NO | FK | - | Foreign key pointing to `users(id)` |
| `registration_type` | ENUM | NO | - | `vaccination_dose_1` | Type of booking (`vaccination_dose_1`, `dose_2`, `booster`, `rtpcr`) |
| `dose_number` | TINYINT | NO | - | 1 | Dose sequence number (1, 2, or 3) |
| `preferred_date` | DATE | NO | IDX | - | Appointment date (must be current or future) |
| `center_name` | VARCHAR(150) | NO | - | - | Designated health center or hospital |
| `id_proof_type` | ENUM | NO | - | `aadhaar` | Government ID type (`aadhaar`, `pan`, `voter_id`, `passport`) |
| `id_proof_number` | VARCHAR(50) | NO | - | - | Regex-validated identity number |
| `status` | ENUM | NO | - | `confirmed` | Lifecycle state (`pending`, `confirmed`, `completed`, `cancelled`) |
| `remarks` | TEXT | YES | - | NULL | Citizen notes or allergy history |
| `created_at` | TIMESTAMP | NO | - | `CURRENT_TIMESTAMP` | Timestamp of booking submission |

### Table: `comments`
| Column Name | Data Type | Nullable | Key | Default | Description |
|---|---|---|---|---|---|
| `id` | INT | NO | PK | Auto Increment | Comment ID |
| `user_id` | INT | NO | FK | - | Foreign key pointing to `users(id)` |
| `comment_text` | TEXT | NO | - | - | Message body (5-1000 characters, XSS-escaped upon render) |
| `status` | ENUM | NO | - | `active` | Moderation state (`active`, `hidden`) |
| `created_at` | TIMESTAMP | NO | IDX | `CURRENT_TIMESTAMP` | Submission timestamp |

---

## 5. Security Architecture (Defense in Depth)

1. **SQL Injection Defense:** All queries utilize native PDO prepared statements with bound parameters (`$stmt->prepare()` and `$stmt->execute()`). `PDO::ATTR_EMULATE_PREPARES` is set to `false`.
2. **Cross-Site Scripting (XSS) Defense:** All dynamic user output is encoded through `htmlspecialchars($val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`. No raw unescaped strings are ever echoed into HTML.
3. **Cross-Site Request Forgery (CSRF) Defense:** Cryptographically secure 64-character synchronizer tokens are generated via `bin2hex(random_bytes(32))`, verified against `$_SESSION['csrf_token']` using constant-time `hash_equals()`.
4. **Session Fixation Defense:** `session_regenerate_id(true)` is invoked immediately upon successful user credential verification.
5. **Secure Cookie Configuration:** Session cookies are hardened with `HttpOnly = true`, `SameSite = 'Lax'`, and dynamic `Secure` when running under HTTPS.
