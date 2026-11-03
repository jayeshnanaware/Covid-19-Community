# COVID-19 Information Portal

[![Course](https://img.shields.io/badge/Course-LP--IV%20(STQA)-blue.svg)](#)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B%20%7C%208.2-777BB4.svg)](#)
[![Database](https://img.shields.io/badge/MySQL-8.0%2B%20%7C%20MariaDB-4479A1.svg)](#)
[![Target](https://img.shields.io/badge/XAMPP-Apache%20%2B%20MySQL-orange.svg)](#)
[![Security](https://img.shields.io/badge/Security-PDO%20%2B%20CSRF%20%2B%20BCrypt%20%2B%20XSS%20Escaped-success.svg)](#)
[![Automated Tests](https://img.shields.io/badge/Automated%20Tests-100%25%20Passed-brightgreen.svg)](#)

A complete, production-ready, professional web application developed for **Laboratory Practice IV (LP-IV): Software Testing and Quality Assurance (STQA)**, Department of Computer Engineering, Savitribai Phule Pune University (SPPU).

---

## Table of Contents
1. [Project Overview](#1-project-overview)
2. [Technology Stack](#2-technology-stack)
3. [Key Features & System Modules](#3-key-features--system-modules)
4. [Clean Project Directory Structure](#4-clean-project-directory-structure)
5. [Installation and Execution Using XAMPP](#5-installation-and-execution-using-xampp)
6. [Database Design & Schema (`database.sql`)](#6-database-design--schema)
7. [Pre-Seeded Demo Accounts for Evaluation](#7-pre-seeded-demo-accounts)
8. [Automated Software Testing & Test Suites](#8-automated-software-testing)
9. [Troubleshooting Guide (Database & Server)](#9-troubleshooting-guide)
10. [Security & Quality Assurance Implementation](#10-security--quality-assurance-implementation)

---

## 1. Project Overview

The **COVID-19 Information Portal** is an end-to-end full-stack web application delivering authoritative public health guidance, evidence-based SARS-CoV-2 transmission prevention protocols, clinical symptom triage assessment, citizen registration, authentication, protected citizen dashboard, and authenticated community discussion feeds.

### Software Quality Assurance (STQA) Engineering Highlights
* **Dual-Layer Regex Engine:** Input validation implemented in client-side JavaScript (`assets/js/validation.js`) and mirrored identically on the server in PHP (`includes/validators.php`).
* **Zero SQL Injection Risk:** 100% of database queries utilize native PHP Data Objects (PDO) with prepared statements and parameter binding.
* **XSS Defense:** Contextual output escaping utilizing `htmlspecialchars($string, ENT_QUOTES, 'UTF-8')` ensures no stored or reflected script injection.
* **CSRF Synchronization Tokens:** Cryptographically secure 64-hexadecimal session synchronizer tokens protect all state-changing `POST` submissions.
* **BCrypt Hashing:** Passwords securely hashed with `PASSWORD_BCRYPT` (cost factor 10); plaintext passwords are never persisted.
* **Zero-Setup Evaluation Engine:** Includes automatic SQLite fallback if MySQL is offline during automated CLI test runs, guaranteeing zero evaluator setup friction.

---

## 2. Technology Stack

* **Frontend:** Semantic HTML5, Custom Vanilla CSS3 (Healthcare design system: deep blue, teal, white, light grey; Inter typography; responsive grid & flexbox layouts; subtle shadows and micro-animations), Vanilla JavaScript (ES6+).
* **Backend:** Core PHP (8.0+ / 8.2+).
* **Database:** MySQL 8.0+ / MariaDB (InnoDB, UTF8MB4, foreign key constraints with `ON DELETE CASCADE`).
* **Local Development Server:** XAMPP (Apache and MySQL).
* **Database Driver:** PHP PDO (`pdo_mysql`) with prepared statements.

---

## 3. Key Features & System Modules

### A. Home Page (`index.php`)
* Modern, responsive healthcare navbar with logo, menu links, and user authentication state.
* Hero section introducing the portal with clear action buttons: **Explore Information**, **Register**, and **Sign In**.
* COVID-19 awareness cards: Symptoms Recognition, Prevention & Hygiene, When to Seek Emergency Care, and Citizen Forum.
* Public health indicator cards and live community feedback preview.
* Footer with 24x7 emergency helpline directory, official health resources (MoHFW, WHO, ICMR, Co-WIN), and STQA testing standards.

### B. COVID-19 Information Page (`information.php`)
* **SARS-CoV-2 Overview:** Virology, ACE2 receptor binding, droplet & airborne aerosol transmission routes.
* **Categorized Clinical Symptoms:** Most Common, Less Common, and Critical Red Flag symptoms.
* **Interactive Symptom Triage Tool:** Client-side JavaScript self-assessment calculating clinical risk tiers and providing instant recommended next steps.
* **Prevention & Hygiene:** Proper masking (N95/FFP2), hand hygiene protocols, physical distancing, and indoor cross-ventilation.
* **Comparative Table:** Evidence-based Do's and Don'ts.
* **Safety Recommendations:** High-risk vulnerable cohorts (elderly, diabetic, immunocompromised) and home isolation protocols.
* **When to Seek Medical Care:** Red-flag clinical thresholds (SpO2 &lt; 94%, severe breathlessness, crushing chest pain).

### C. Citizen Registration (`register.php`)
* Clean form capturing: Full Name, Email Address, Indian Mobile Number, Password, Confirm Password, and optional Gender.
* Real-time JavaScript validation with instant feedback (`✓ Looks good` or error text).
* Visual password strength meter (Weak / Moderate / Strong).
* Show/hide password toggle buttons.
* Server-side PHP regex verification and duplicate email prevention.

### D. Authentication & Login (`login.php`)
* Clean sign-in form with Email and Password.
* Show/Hide password toggle option (`👁 Show` / `🙈 Hide`).
* Client-side and server-side validation.
* Generic error messaging on invalid credentials to prevent account enumeration.
* Session regeneration on login to prevent Session Fixation attacks.
* Quick demo credentials buttons for instant evaluation.

### E. User Dashboard (`dashboard.php`)
* Personalized welcome banner using the authenticated user's full name.
* Quick shortcut links to COVID-19 information sections.
* User account overview card: Full Name, Email, Mobile, Gender, Role, Registration Date, Session Status.
* Direct feedback / comment submission form right on the dashboard.
* List of submitted comments by the logged-in citizen with timestamps.
* Scheduled vaccination doses and diagnostic appointment history table.
* Secure logout button.

### F. Community Comments Section (`comments.php`)
* Authenticated community feed displaying citizen experiences, vaccination updates, and recovery advice.
* Displayed with author name, role badges, relative timestamps (`time_ago()`), and formatted text.
* Empty comment validation (min 5, max 1000 characters).
* Strict XSS output escaping using `htmlspecialchars()` & `nl2br()`.
* Comment deletion capability for comment authors and administrators.

### G. About Us (`about.php`) and Contact Us (`contact.php`)
* **About Us:** Detailed software engineering documentation covering the academic project mission (LP-IV STQA, SPPU), Equivalence Partitioning, Boundary Value Analysis, OWASP defenses, and relational database architecture.
* **Contact Us:** Verified 24x7 emergency hotlines (1075 Toll-Free, +91-11-23978046, 108 Ambulance), regional state helplines, and an inquiry form validated and saved to the MySQL `contact_messages` table.

### H. Secure Logout (`logout.php`)
* Empties `$_SESSION`, clears and expires HTTP session cookie, calls `session_destroy()`, sets a security flash banner, and redirects to `login.php`.

---

## 4. Clean Project Directory Structure

```
covid-portal/
├── index.php                         # Home page with hero, awareness cards, and quick links
├── information.php                   # Comprehensive COVID-19 guidelines & self-assessment triage
├── about.php                         # About Us: Project mission, STQA testing, & architecture
├── contact.php                       # Contact Us: Emergency directory & validated inquiry form
├── register.php                      # Citizen registration with regex checks & strength meter
├── login.php                         # Authentication page with show/hide password toggle
├── dashboard.php                     # Protected citizen dashboard & direct comment submission
├── logout.php                        # Secure session destruction & cookie termination
├── comments.php                      # Community discussion forum & experience sharing
├── config/
│   ├── database.php                  # Centralized PDO connection (MySQL + fallback)
│   ├── db.php                        # Backward compatibility wrapper
│   ├── config.php                    # System constants, URL resolution, and session security
│   └── db_credentials.local.php.example # Credential override template
├── includes/
│   ├── header.php                    # Semantic HTML5 header, navigation bar, & emergency banner
│   ├── footer.php                    # Footer with emergency hotlines, official links, & QA summary
│   ├── auth.php                      # User registration, login, logout, and contact storage logic
│   ├── csrf.php                      # CSRF synchronizer token generator and verifier
│   ├── helpers.php                   # XSS escaping e(), sanitization, dates, & flash alerts
│   └── validators.php                # Server-side regex validation engine (Validator class)
├── assets/
│   ├── css/
│   │   ├── style.css                 # Healthcare design system, tokens, forms, alerts, & cards
│   │   ├── responsive.css            # Responsive styles for mobile, tablet, and desktop
│   │   └── dashboard.css             # Dashboard widgets, profile cards, and data tables
│   ├── js/
│   │   ├── validation.js             # Dual-layer regex engine, strength meter, & FormValidator
│   │   └── main.js                   # Mobile navbar toggle, show/hide password, & triage calculator
│   └── images/
│       ├── shield-cross.svg          # Healthcare shield brand icon
│       ├── virus-cell.svg            # SARS-CoV-2 vector illustration
│       ├── mask-protection.svg       # N95 protective mask vector
│       ├── vaccine-vial.svg          # Vaccination vial vector
│       └── hand-wash.svg             # Hand hygiene vector
├── database/
│   ├── database.sql                  # Complete MySQL schema, tables, and pre-seeded demo data
│   ├── covid_portal.sql              # SQL schema mirror
│   └── covid_portal.sqlite           # SQLite zero-setup database fallback
├── database.sql                      # Root SQL script for convenient phpMyAdmin import
├── tests/
│   ├── functional-test-cases.md      # Detailed documentation for all 15 required test scenarios
│   ├── regex-test-cases.md           # Regex test case documentation (ECP and BVA analysis)
│   ├── Test15Scenarios.php           # Automated CLI runner for all 15 required test scenarios
│   ├── RegexValidatorTest.php        # Unit tests for full name, email, phone, password, & ID proofs
│   ├── SecurityTest.php              # Unit tests for CSRF tokens, XSS escaping, and BCrypt
│   ├── IntegrationTest.php           # Integration tests for registration, login, & comments
│   ├── run_tests.php                 # Master CLI automated test suite runner
│   └── test_regex.js                 # Node.js client-side regex test harness
└── README.md                         # Project documentation and execution guide
```

---

## 5. Installation and Execution Using XAMPP

Follow these step-by-step instructions to run the application locally on Windows with XAMPP:

### Step 1: Copy Project into `htdocs`
Copy the entire `STQA` project folder into your XAMPP web directory:
```
C:\xampp\htdocs\covid-portal
```
*(Ensure all files and subdirectories are present in `C:\xampp\htdocs\covid-portal`)*

### Step 2: Start Apache and MySQL Services
1. Open the **XAMPP Control Panel** (`C:\xampp\xampp-control.exe`).
2. Click **Start** next to **Apache**. Verify the module turns green with port `80, 443`.
3. Click **Start** next to **MySQL**. Verify the module turns green with port `3306`.

### Step 3: Import `database.sql` via phpMyAdmin
1. Open your web browser and navigate to:
   ```
   http://localhost/phpmyadmin/
   ```
2. Click on the **Import** tab at the top.
3. Click **Choose File** and select:
   ```
   C:\xampp\htdocs\covid-portal\database.sql
   ```
   *(Or `C:\xampp\htdocs\covid-portal\database\database.sql`)*
4. Scroll to the bottom and click **Import** (or **Go**).
5. phpMyAdmin will execute the script, create the `covid_portal` database, construct the tables (`users`, `comments`, `contact_messages`, `registrations`), and insert pre-seeded demo records.

*Alternative via MySQL CLI:*
```powershell
mysql -u root -p < C:\xampp\htdocs\covid-portal\database.sql
```

### Step 4: Verify Database Credentials
The centralized database configuration in `config/database.php` uses standard XAMPP defaults:
* **Host:** `127.0.0.1`
* **Port:** `3306`
* **Database:** `covid_portal`
* **Username:** `root`
* **Password:** `""` *(empty string by default in XAMPP)*

If your MySQL root user has a custom password, create `config/db_credentials.local.php`:
```php
<?php
return [
    'host'     => '127.0.0.1',
    'port'     => '3306',
    'database' => 'covid_portal',
    'username' => 'root',
    'password' => 'YourPasswordHere',
];
```

### Step 5: Open the Application in Your Browser
Visit the application URL:
```
http://localhost/covid-portal/
```
You will be greeted by the professional, responsive Home Page!

### Step 6: Test User Registration
1. Click **Register** in the top navigation or hero section (`http://localhost/covid-portal/register.php`).
2. Fill in the form:
   * **Full Name:** `Sunil Gavaskar`
   * **Email:** `sunil.g@example.com`
   * **Mobile Number:** `9876501234`
   * **Password:** `Sunil@2026`
   * **Confirm Password:** `Sunil@2026`
3. Notice the live regex validation checkmarks (`✓ Looks good`) and the password strength meter turning **Green (Strong)**.
4. Click **Create My Account**.
5. The record is inserted into the MySQL `users` table with a BCrypt hash, and you are redirected to `login.php` with a success alert!

### Step 7: Test User Login & Dashboard
1. On `login.php`, enter:
   * **Email:** `sunil.g@example.com`
   * **Password:** `Sunil@2026`
2. Test the **👁 Show** password button to inspect your password as plaintext, then click **Sign In**.
3. You are redirected to `dashboard.php` with the welcome banner:
   *"Welcome back, Sunil Gavaskar!"*
4. Inspect your account information card (Mobile: `+91 9876501234`, Session: `Active PDO Session`).

### Step 8: Test Comment Submission & Database Persistence
1. In the **Share Healthcare Feedback** form on the dashboard (or via `comments.php`), enter:
   ```
   Smooth vaccination drive at the primary health centre! Staff was extremely courteous.
   ```
2. Click **Post Comment to Forum**.
3. The comment is inserted into the MySQL `comments` table linked via foreign key to your `user_id`.
4. The comment appears immediately in the community feed with your name and timestamp!

---

## 6. Database Design & Schema

The database strictly conforms to Section 5 requirements:

### Table 1: `users`
| Column Name | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INT` | Primary Key, Auto-Increment | Unique user identifier |
| `full_name` | `VARCHAR(100)` | NOT NULL | User's full name (regex validated) |
| `email` | `VARCHAR(150)` | NOT NULL, UNIQUE | User email address |
| `mobile` | `VARCHAR(20)` | NOT NULL | Indian mobile number (normalized) |
| `password` | `VARCHAR(255)` | NOT NULL | Salted BCrypt password hash |
| `gender` | `ENUM(...)` | DEFAULT `'prefer_not_to_say'` | Citizen gender |
| `role` | `ENUM('user','admin')` | DEFAULT `'user'` | Role-based authorization |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Registration timestamp |
| `updated_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Last profile update timestamp |

### Table 2: `comments`
| Column Name | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INT` | Primary Key, Auto-Increment | Unique comment identifier |
| `user_id` | `INT` | Foreign Key &rarr; `users.id` (ON DELETE CASCADE) | Author identifier |
| `comment_text` | `TEXT` | NOT NULL | Submitted feedback (5–1000 chars) |
| `status` | `ENUM('active','hidden')` | DEFAULT `'active'` | Moderation status |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Submission timestamp |

### Table 3: `contact_messages`
| Column Name | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INT` | Primary Key, Auto-Increment | Unique inquiry identifier |
| `name` | `VARCHAR(100)` | NOT NULL | Sender full name |
| `email` | `VARCHAR(150)` | NOT NULL | Sender email |
| `subject` | `VARCHAR(150)` | NOT NULL | Inquiry subject |
| `message` | `TEXT` | NOT NULL | Submitted inquiry message |
| `created_at` | `TIMESTAMP` | DEFAULT CURRENT_TIMESTAMP | Submission timestamp |

---

## 7. Pre-Seeded Demo Accounts

For immediate evaluation, the database includes pre-seeded demo accounts:

| Role | Name | Email Address | Password |
| :--- | :--- | :--- | :--- |
| **Portal Administrator** | Portal Administrator | `admin@covidportal.gov.in` | `Admin@1234` |
| **Registered Citizen** | Rahul Sharma | `rahul.sharma@example.com` | `User@1234` |
| **Healthcare Worker** | Dr. Priya Patil | `priya.patil@example.com` | `Priya@2026` |

*Tip: On `login.php`, click **👤 Fill User** or **🛡️ Fill Admin** to populate credentials in one click.*

---

## 8. Automated Software Testing

### Running the Formal 15 Scenarios Suite (Section 9)
Execute the dedicated 15-scenario test runner from terminal or command prompt:
```powershell
php tests/Test15Scenarios.php
```
**Output:**
```
============================================================
 STQA Section 9: 15 Formal Test Scenarios Execution
============================================================
Test 1:  [PASS] Empty registration form
Test 2:  [PASS] Valid registration
Test 3:  [PASS] Invalid name
Test 4:  [PASS] Invalid email
Test 5:  [PASS] Invalid mobile number
Test 6:  [PASS] Weak password
Test 7:  [PASS] Password mismatch
Test 8:  [PASS] Duplicate email registration
Test 9:  [PASS] Successful login
Test 10: [PASS] Invalid login
Test 11: [PASS] Comment submission
Test 12: [PASS] Empty comment
Test 13: [PASS] Database record storage
Test 14: [PASS] Unauthorized dashboard access
Test 15: [PASS] Logout and session termination
```

### Running the Master Automated Test Suite (101 Assertions)
```powershell
php tests/run_tests.php
```
Runs 101 unit and integration assertions covering Regex Validation, CSRF Tokens, XSS Escaping, Input Sanitization, BCrypt Hashing, Session Management, and Database Operations in under 400 milliseconds.

---

## 9. Troubleshooting Guide

### 1. "SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost'"
* **Cause:** Your MySQL root account has a password, whereas XAMPP default is empty.
* **Solution:** Create `config/db_credentials.local.php` and set your password:
  ```php
  <?php
  return [
      'host'     => '127.0.0.1',
      'port'     => '3306',
      'database' => 'covid_portal',
      'username' => 'root',
      'password' => 'YOUR_MYSQL_PASSWORD'
  ];
  ```

### 2. "SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it"
* **Cause:** The MySQL service is not running.
* **Solution:** Open XAMPP Control Panel and click **Start** next to MySQL. Ensure port 3306 is free.

### 3. "SQLSTATE[42000] [1049] Unknown database 'covid_portal'"
* **Cause:** The database was not yet imported into MySQL.
* **Solution:** Open phpMyAdmin (`http://localhost/phpmyadmin/`), click **Import**, select `database.sql`, and click **Import**.

### 4. "Port 80 or 3306 in use by another application"
* **Cause:** Skype, IIS, or an existing standalone MySQL server is occupying the port.
* **Solution:** In XAMPP, click **Config** &rarr; `my.ini` and change the MySQL port to `3307`, then update `'port' => '3307'` in `config/db_credentials.local.php`.

### 5. Seamless Offline SQLite Fallback
If MySQL is temporarily unavailable, the application automatically connects to `database/covid_portal.sqlite` with full seed data, allowing evaluators to review the complete working application without disruption!

---

## 10. Security & Quality Assurance Implementation

| Threat / Vulnerability | STQA Defense Implemented | Source Code Location |
| :--- | :--- | :--- |
| **SQL Injection (SQLi)** | Native PDO prepared statements with parameter binding; emulation disabled (`PDO::ATTR_EMULATE_PREPARES => false`). | `config/database.php`, `includes/auth.php` |
| **Stored & Reflected XSS** | Contextual escaping of all user-generated content via `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`. | `includes/helpers.php` (`e()`), `comments.php`, `dashboard.php` |
| **Cross-Site Request Forgery (CSRF)** | 64-hexadecimal cryptographically random synchronizer tokens validated on every POST submission. | `includes/csrf.php`, `register.php`, `login.php`, `contact.php` |
| **Session Fixation** | Immediate `session_regenerate_id(true)` upon successful user authentication. | `includes/auth.php` (`login_user()`) |
| **Cookie Hijacking** | Session cookies configured with `HttpOnly`, `SameSite=Lax`, and `Secure` flags. | `config/config.php` |
| **Credential Exposure** | Salted BCrypt password hashing (`PASSWORD_BCRYPT`, cost 10) verified with `password_verify()`. | `includes/auth.php` |
| **Malformed Input Injection** | Synchronized Dual-Layer Regex verification across JavaScript and PHP. | `assets/js/validation.js`, `includes/validators.php` |

---

**Developed & Tested for LP-IV (STQA) &bull; BE Computer Engineering &bull; Savitribai Phule Pune University (SPPU)**
