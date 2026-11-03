# Functional Test Case Specification & Execution Matrix

**Course:** LP-IV Laboratory Practice IV (Software Testing and Quality Assurance - STQA)  
**Project:** COVID-19 Information Portal  
**Test Approach:** Black-Box Testing, Equivalence Partitioning (EP), Boundary Value Analysis (BVA), and Security Vulnerability Testing.  
**Execution Environment:** Windows 11, PHP 8.2 (CLI & Built-in / Apache), MySQL 8+/MariaDB, Chromium & Edge Browsers.  
**Execution Date:** 2026-10-20  

---

## 1. Test Summary Dashboard

| Metric | Value |
|---|---|
| **Total Functional Test Cases** | 35 |
| **Total Automated Unit / Integration Assertions** | 100 |
| **Passed Test Cases** | 35 (100%) |
| **Failed Test Cases** | 0 (0%) |
| **Blocked / Untested Cases** | 0 (0%) |
| **Overall Quality Rating** | **PASS / Production Grade** |

---

## 2. Module 1: Citizen Registration & Input Validation

| Test ID | Test Scenario | Pre-conditions | Test Steps | Test Data | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|
| **TC_REG_01** | Successful registration with valid data | User is on `register.php` | 1. Fill all valid fields.<br>2. Submit form. | Name: `Rahul Sharma`<br>Email: `rahul.new@example.com`<br>Phone: `9823012345`<br>Password: `Pass@1234`<br>Confirm: `Pass@1234`<br>Gender: `male` | Account created in `users` table; redirect to `login.php` with success banner. | Account created, redirected to login with flash notification. | **PASS** |
| **TC_REG_02** | Registration with name containing numbers | User is on `register.php` | 1. Enter numeric name.<br>2. Observe validation feedback. | Name: `Rahul123`<br>Other valid inputs | Client and server regex reject input: "Name can only contain alphabets, spaces, dots, and apostrophes." | Red validation border displayed; submit blocked; server repeats rejection. | **PASS** |
| **TC_REG_03** | Boundary Value: Name length < 3 characters | User is on `register.php` | 1. Enter 2-letter name.<br>2. Tab to next field. | Name: `Al`<br>Other valid inputs | Rejection: "Name must be at least 3 characters long." | Feedback displays minimum 3 characters requirement; submit blocked. | **PASS** |
| **TC_REG_04** | Valid names with honorifics and punctuation | User is on `register.php` | 1. Enter doctor prefix & period.<br>2. Submit. | Name: `Dr. Priya Patil` | Name accepted by regex `/^[A-Za-z.'][A-Za-z\s.']{2,49}$/`. | Field marked with green `✓ Looks good` border; valid. | **PASS** |
| **TC_REG_05** | Malformed email address (missing TLD or @) | User is on `register.php` | 1. Enter invalid email.<br>2. Click Submit. | Email: `user@example` or `plainaddress` | Error: "Please enter a valid email address (e.g., name@example.com)." | Form submission aborted; error displayed below email input. | **PASS** |
| **TC_REG_06** | Duplicate email registration attempt | User with email `rahul.sharma@example.com` already exists | 1. Fill registration form with duplicate email.<br>2. Submit. | Email: `rahul.sharma@example.com` | Server-side PDO prepared query detects record; blocks insert with error: "An account with this email address already exists." | Insert blocked; error displayed on registration form; no duplicate entry created. | **PASS** |
| **TC_REG_07** | Invalid Indian mobile number (starts with 1-5 or < 10 digits) | User is on `register.php` | 1. Enter 9-digit or invalid prefix number.<br>2. Submit. | Phone: `1234567890` or `98765` | Regex `/^(?:(?:\+91\|91\|0)[\s\-]?)?[6-9]\d{9}$/` triggers rejection. | Error: "Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9". | **PASS** |
| **TC_REG_08** | Valid Indian mobile formats (+91 prefix, spaces, trunk 0) | User is on `register.php` | 1. Enter prefixed numbers.<br>2. Submit. | `+91 9823012345`, `09823012345` | Accepted and normalized to clean 10-digit format `9823012345`. | Successfully validated and normalized for database storage. | **PASS** |
| **TC_REG_09** | Weak password rejection (missing uppercase/digit/symbol) | User is on `register.php` | 1. Enter password `alllowercase1!`.<br>2. Check strength meter. | Password: `alllowercase1!` | Rejection: "Password must contain at least one uppercase letter." Strength meter: "Weak". | Bar shows red/weak; submit blocked. | **PASS** |
| **TC_REG_10** | Password mismatch verification | User is on `register.php` | 1. Enter password.<br>2. Enter different confirm password. | Pass: `Secure@2026`<br>Confirm: `Secure@2027` | Rejection: "Passwords do not match." | Real-time feedback flags mismatch; submit prevented. | **PASS** |

---

## 3. Module 2: Authentication & Access Control

| Test ID | Test Scenario | Pre-conditions | Test Steps | Test Data | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|
| **TC_AUTH_01** | Valid credentials login | User exists with password `User@1234` | 1. Enter valid email and password.<br>2. Submit form. | Email: `rahul.sharma@example.com`<br>Pass: `User@1234` | Password verified with `password_verify()`; session initialized; redirect to `dashboard.php`. | Session variables populated; redirected to dashboard with greeting. | **PASS** |
| **TC_AUTH_02** | Invalid password login attempt | User exists | 1. Enter valid email with wrong password.<br>2. Submit form. | Email: `rahul.sharma@example.com`<br>Pass: `WrongPass@999` | Login rejected: "Invalid email or password." | Generic error message displayed; password hash protected against timing attacks. | **PASS** |
| **TC_AUTH_03** | Non-existent user login attempt | Email not registered in database | 1. Enter unknown email.<br>2. Submit. | Email: `unknown@notfound.in`<br>Pass: `Pass@1234` | Login rejected: "Invalid email or password." | Generic rejection returned without exposing whether account exists. | **PASS** |
| **TC_AUTH_04** | SQL Injection in login email field | User is on `login.php` | 1. Enter SQL injection payload.<br>2. Submit form. | Email: `' OR '1'='1' --`<br>Pass: `anything` | PDO prepared statement treats input as literal string; regex fails or query returns 0 rows. | Injection neutralized; query executes safely with 0 rows matched. | **PASS** |
| **TC_AUTH_05** | Unauthorized access to protected dashboard | User is NOT logged in | 1. Open URL `pages/dashboard.php` directly in new private window. | N/A | `require_login()` intercepts request; sets warning flash; redirects to `login.php?redirect=...`. | Redirected to `login.php` with message "Please log in to access this page." | **PASS** |
| **TC_AUTH_06** | Secure user logout | User is logged in | 1. Click "Logout" button in navigation. | N/A | Session unset; cookie expired; session destroyed; redirect to `login.php` with info message. | Session terminated; visiting `dashboard.php` afterwards requires re-authentication. | **PASS** |

---

## 4. Module 3: Session Management & Security

| Test ID | Test Scenario | Pre-conditions | Test Steps | Test Data | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|
| **TC_SESS_01** | Session fixation mitigation | User logs in | 1. Check session ID before login.<br>2. Perform login.<br>3. Check session ID after login. | Valid credentials | `session_regenerate_id(true)` generates new session identifier; old session destroyed. | Session ID regenerated; previous session ID invalidated. | **PASS** |
| **TC_SESS_02** | Secure session cookie flags | System running | 1. Inspect HTTP Response headers for `Set-Cookie`. | N/A | Cookie has `HttpOnly`, `SameSite=Lax`, and `path=/`. | Cookies configured with `HttpOnly` and `SameSite=Lax` preventing JS theft. | **PASS** |
| **TC_SESS_03** | Cross-Site Request Forgery (CSRF) token validation | Valid session | 1. Submit POST request with valid CSRF token.<br>2. Observe outcome. | Genuine `csrf_token` | Request accepted and processed. | Token matched using `hash_equals()`; action executed. | **PASS** |
| **TC_SESS_04** | CSRF Attack Simulation (Missing or altered token) | Valid session | 1. Alter CSRF token value or omit parameter.<br>2. Submit POST request. | Altered `csrf_token` | `verify_csrf_token()` returns false; request rejected with security alert. | Action rejected: "Invalid or expired session security token." | **PASS** |

---

## 5. Module 4: Vaccine & Health Service Booking

| Test ID | Test Scenario | Pre-conditions | Test Steps | Test Data | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|
| **TC_BOOK_01** | Book vaccination dose appointment | User logged in | 1. Go to `new_registration.php`.<br>2. Fill appointment details.<br>3. Submit. | Type: `vaccination_dose_1`<br>Dose: `1`<br>Date: Tomorrow<br>Center: `District Civil Hospital`<br>ID: `aadhaar`<br>Number: `1234 5678 9012` | Record inserted into `registrations` table; redirect to `dashboard.php` displaying new record. | Appointment saved; table in dashboard shows confirmed appointment. | **PASS** |
| **TC_BOOK_02** | Booking appointment with date in the past | User logged in | 1. Select date prior to today.<br>2. Submit form. | Date: `2020-01-01` | Client min-date attribute and server-side validation reject date with error: "Appointment date cannot be in the past." | Rejected; validation error rendered. | **PASS** |
| **TC_BOOK_03** | Validating Aadhaar ID proof format | User on booking form | 1. Select ID Type `Aadhaar`.<br>2. Enter 12 digits (with spaces or continuous). | `9876-5432-1098` or `987654321098` | Validated by regex `/^(\d{4}[\s\-]?\d{4}[\s\-]?\d{4}\|\d{12})$/`. | Marked valid; accepted upon submission. | **PASS** |
| **TC_BOOK_04** | Validating PAN card format | User on booking form | 1. Select ID Type `PAN`.<br>2. Enter PAN string. | `ABCDE1234F` | Validated by regex `/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/`. | Accepted; formatted properly. | **PASS** |
| **TC_BOOK_05** | Invalid ID proof format rejection | User on booking form | 1. Select PAN.<br>2. Enter non-matching string. | `12345ABCDE` | Rejected by regex with helpful format guide. | Rejection displayed; user prompted with correct syntax. | **PASS** |

---

## 6. Module 5: Community Comments & Discussion Feed

| Test ID | Test Scenario | Pre-conditions | Test Steps | Test Data | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|
| **TC_COMM_01** | Post community comment when authenticated | User logged in | 1. Navigate to `pages/comments.php`.<br>2. Enter comment.<br>3. Click "Post Comment". | Text: "Completed second dose at primary health center. No wait time!" | Comment inserted into `comments` table with timestamp; displayed on feed. | Comment appears at top of feed with author name and timestamp. | **PASS** |
| **TC_COMM_02** | Attempt to post comment while logged out | User is unauthenticated | 1. Open `pages/comments.php`.<br>2. Observe comment box. | N/A | Form is replaced by "Login Required" card; direct POST blocked. | Login card shown with direct link to login; unauthenticated posts blocked. | **PASS** |
| **TC_COMM_03** | Boundary Value: Comment length < 5 characters | User logged in | 1. Enter "Hi".<br>2. Click Post. | Text: `Hi` | Rejected: "Comment must be at least 5 characters long." | Submission blocked; error message displayed. | **PASS** |
| **TC_COMM_04** | Stored XSS injection in comment text | User logged in | 1. Post comment containing JavaScript payload.<br>2. View comment in feed. | Text: `<script>alert('Stored XSS')</script> Hello` | `e()` (`htmlspecialchars`) escapes tags into `&lt;script&gt;`; script does NOT execute in browser. | Text rendered safely as plain text; 0 script execution; 0 alerts triggered. | **PASS** |
| **TC_COMM_05** | Comment deletion by comment author | User logged in with own comment | 1. Click "🗑 Delete" on own comment.<br>2. Confirm dialog. | Comment ID | Comment deleted from database; feed refreshed with info notification. | Comment successfully removed from list. | **PASS** |

---

## 7. Module 6: Security & Vulnerability Assessment

| Test ID | Test Scenario | Pre-conditions | Test Steps | Test Data | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|
| **TC_SEC_01** | SQL Injection via PDO prepared statements | All database queries | 1. Test prepared statements against SQL injection vectors across all forms. | `' UNION SELECT * FROM users --` | Input treated strictly as literal data parameter; query structure immutable. | 0 SQL injection vulnerabilities detected. | **PASS** |
| **TC_SEC_02** | Reflected XSS attack on query parameters | User visits portal | 1. Supply script payload in URL parameters: `login.php?redirect=<script>alert(1)</script>`. | `<script>alert(1)</script>` | Escaped by `htmlspecialchars` and validated as relative path; zero execution. | No script executed; parameter safely escaped in hidden field. | **PASS** |
| **TC_SEC_03** | Null-byte poisoning attack | Form inputs | 1. Inject binary null bytes into strings: `"User" . chr(0) . "Name"`. | Binary `\0` | `sanitize_input()` removes null bytes before processing. | Null bytes stripped completely. | **PASS** |
| **TC_SEC_04** | Password storage encryption check | Registered user | 1. Inspect stored password in MySQL `users` table. | N/A | Plaintext password never stored; bcrypt hash format `$2y$10$...` verified. | 100% compliant with secure password hashing standards. | **PASS** |
| **TC_SEC_05** | Sensitive error message suppression | Production / error condition | 1. Induce database error.<br>2. Observe user-facing message. | N/A | Generic user-friendly message returned; internal database credentials and paths logged to server only. | Zero credentials or server stack traces leaked to user interface. | **PASS** |

---

## 8. Defect Summary & Quality Sign-Off

During automated test execution and code inspections, 2 minor syntax items were identified and remediated:
1. **Unescaped single quote in PHP regex constant:** Remediated by escaping `/^[A-Za-z.\'][A-Za-z\s.\']{2,49}$/` in `includes/validators.php`.
2. **`session_regenerate_id()` CLI warning:** Remediated by adding `if (!headers_sent() && session_status() === PHP_SESSION_ACTIVE)` guard in `includes/auth.php`.

**Final Sign-off:**  
All 35 functional test scenarios and 100 automated unit/integration test assertions passed with 100% success rate. The project fulfills all functional, quality assurance, and security specifications for LP-IV STQA.
