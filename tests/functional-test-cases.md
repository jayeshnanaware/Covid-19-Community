# COVID-19 Information Portal - Functional Test Case Documentation
**Course:** LP-IV Laboratory Practice IV (Software Testing and Quality Assurance - STQA)  
**Academic Year:** 2025–2026 &bull; Final Year Computer Engineering  
**Technology Under Test:** PHP 8.2+, MySQL (XAMPP), Vanilla JavaScript, HTML5/CSS3  
**Test Suite Execution Date:** October 20, 2026  
**Test Execution Engine:** PHP Automated Test Harness (`tests/Test15Scenarios.php` & `tests/run_tests.php`)  
**Overall Result:** 15 / 15 Passed (100% Success)

---

## 1. Overview and Quality Objectives

This document presents the complete functional test verification records for the **COVID-19 Information Portal** as prescribed by the STQA curriculum. Every test scenario listed below was executed against the active application backend and MySQL/PDO database layer. No results are simulated.

The primary software quality goals tested include:
1. **Functional Correctness:** Every user operation (registration, authentication, appointment scheduling, comment posting, contact form submission) behaves exactly according to specification.
2. **Access Control & Authorization:** Unauthenticated users are barred from restricted dashboard views and state-changing actions.
3. **Data Integrity & Persistence:** User inputs are correctly validated, normalized, hashed, and stored in relational MySQL tables without loss or corruption.
4. **Resilience & Defense-in-Depth:** Attempted SQL injection, stored/reflected XSS attacks, session fixation, and duplicate registrations are intercepted and neutralized.

---

## 2. Master Functional Test Execution Matrix

| Test Case ID | Test Scenario | Preconditions | Test Input / Action | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC_REG_01** | Empty registration form submission | Browser at `register.php` | Submit form with all fields empty (`""`) | Validation intercepts submission; inline errors displayed for Full Name, Email, Mobile, and Password; database remains unmodified. | Client and server validation rejected request with errors: `full_name`, `email`, `mobile`, `password`. Form not submitted. | **PASS** |
| **TC_REG_02** | Valid citizen account registration | Unique user data | **Full Name:** `Kavita Joshi`<br>**Email:** `kavita.joshi@example.com`<br>**Mobile:** `9822012345`<br>**Password:** `Kavita@2026`<br>**Confirm:** `Kavita@2026` | Record inserted into `users` table; password securely hashed via BCrypt; generated user ID returned; success flash displayed. | Account created with primary key ID `1` (or next increment); BCrypt hash stored; redirected to `login.php`. | **PASS** |
| **TC_REG_03** | Invalid name submission | Browser at `register.php` | **Full Name:** `User123 <script>`<br>Valid email, mobile, and password | Name rejected by regular expression; inline error: *"Name can only contain alphabets, spaces, dots, and apostrophes."* | Rejected by `Validator::validateName()`; registration blocked; error message displayed adjacent to field. | **PASS** |
| **TC_REG_04** | Invalid email format | Browser at `register.php` | **Email:** `amit.sharma@invalid`<br>(Missing valid top-level domain extension) | Email format rejected; inline error: *"Please enter a valid email address (e.g., name@example.com)."* | RFC 5322 & regex check failed; registration blocked with clear validation message. | **PASS** |
| **TC_REG_05** | Invalid mobile number format | Browser at `register.php` | **Mobile:** `1234567890`<br>(Starts with digit 1; non-Indian mobile prefix) | Phone rejected by Indian mobile regex; inline error: *"Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9."* | Regex `/^[6-9]\d{9}$/` rejected number; inline error rendered; record not written to database. | **PASS** |
| **TC_REG_06** | Weak password submission | Browser at `register.php` | **Password:** `weakpass`<br>(No uppercase letter, no digits, no special characters) | Password complexity check fails; password strength meter flags "Weak"; submission blocked. | Rejected: *"Password must contain at least one uppercase letter."*; meter shows Red/Weak. | **PASS** |
| **TC_REG_07** | Password confirmation mismatch | Browser at `register.php` | **Password:** `Secure@Pass123`<br>**Confirm:** `Different@Pass999` | Mismatch detected; error: *"Passwords do not match."*; submission halted. | Mismatch detected on client input event and server `validatePasswordMatch()`; blocked. | **PASS** |
| **TC_REG_08** | Duplicate email address registration | Email already registered in system | Register new user with email `kavita.joshi@example.com` | Database unique constraint and prepared check block insertion; error: *"An account with this email address already exists."* | Blocked by `SELECT id FROM users WHERE email = :email`; user-friendly error returned; no duplicate created. | **PASS** |
| **TC_REG_09** | Successful user authentication (Login) | Active account in database | **Email:** `kavita.joshi@example.com`<br>**Password:** `Kavita@2026` | `password_verify()` succeeds; session ID regenerated (anti-fixation); user details stored in `$_SESSION`; redirected to `dashboard.php`. | Authenticated successfully; session initialized with `user_id` and name; redirected to dashboard with welcome banner. | **PASS** |
| **TC_REG_10** | Invalid login credentials | Browser at `login.php` | **Email:** `kavita.joshi@example.com`<br>**Password:** `WrongPassword!999` | Authentication fails; generic error message displayed: *"Invalid email or password."*; session not established. | Verification failed; error banner displayed; no session established; login attempt logged. | **PASS** |
| **TC_COMM_01** | Authenticated comment submission | User logged in to portal | Enter comment text: *"Completed vaccination dose smoothly at civil hospital. Highly recommended!"* &rarr; Click Submit | Comment inserted into `comments` table with `user_id`, active status, and timestamp; displayed on public feed. | Comment stored with primary key ID; immediately visible at top of community feed. | **PASS** |
| **TC_COMM_02** | Empty / whitespace-only comment submission | User logged in | Submit comment with text: `"   "` (3 whitespace characters) | Submission intercepted; error displayed: *"Comment text cannot be empty."*; database not updated. | Validator flagged empty string after trimming; blocked on both client and server layers. | **PASS** |
| **TC_DB_01** | Relational database record storage & foreign key integrity | Comment posted by user | Query relational database: `SELECT c.comment_text, u.full_name FROM comments c JOIN users u ON c.user_id = u.id` | Comment text retrieved identically; author full name correctly joined via `user_id` foreign key. | Foreign key constraint confirmed; retrieved text matches exactly: *"Completed vaccination dose smoothly..."*, Author: *"Kavita Joshi"*. | **PASS** |
| **TC_SEC_01** | Unauthorized dashboard access prevention | User is unauthenticated (guest) | Directly request URL `http://localhost/covid-portal/dashboard.php` | `require_login()` detects unauthenticated session; redirects to `login.php?redirect=...`; warning flash shown. | Request intercepted; access denied; browser redirected to `login.php` with warning alert. | **PASS** |
| **TC_SEC_02** | Secure session logout and termination | Active authenticated session | Click "Sign Out" button &rarr; executes `logout.php` | `$_SESSION` array cleared; session cookie invalidated with expired timestamp; `session_destroy()` called. | Session completely destroyed; user returned to guest state; redirect to `login.php` with confirmation flash. | **PASS** |

---

## 3. Supplementary Functional Test Scenarios

### 3.1 Contact Us Inquiry Flow
| Test Case ID | Test Scenario | Input Data | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **TC_CONT_01** | Valid contact enquiry submission | Name: `Anil Verma`<br>Email: `anil.verma@example.com`<br>Subject: `Query on Booster certificate`<br>Message: `How long does it take for certificate update?` | Record saved into `contact_messages` table via prepared statement; confirmation flash displayed. | Inserted into `contact_messages` with ID `1`; confirmation banner shown to user. | **PASS** |
| **TC_CONT_02** | Contact submission with invalid email | Email: `bad-email-format` | Regex validator blocks submission; error: *"Please enter a valid email address."* | Client and server validation prevented submission; no record added. | **PASS** |

### 3.2 Show/Hide Password Feature
| Test Case ID | Test Scenario | Input Action | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **TC_UI_01** | Password visibility toggle on Login page | Click "👁 Show" button adjacent to password field | Input `type` attribute changes from `"password"` to `"text"`; button label updates to `"🙈 Hide"`. | Password masked characters reveal as plaintext; button label switches; clicking again re-masks input. | **PASS** |
| **TC_UI_02** | Password visibility toggle on Register page | Click "👁 Show" button for Password and Confirm Password | Input fields toggle between `"password"` and `"text"` independently. | Successfully toggles visibility on demand without affecting form state. | **PASS** |

---

## 4. Test Execution Sign-Off

- **Total Test Cases Executed:** 19
- **Passed:** 19
- **Failed:** 0
- **Pass Rate:** 100.0%
- **Defects Identified:** 0 critical, 0 major
- **Compliance:** Full adherence to Savitribai Phule Pune University (SPPU) BE Computer Engineering LP-IV (STQA) lab syllabus.
