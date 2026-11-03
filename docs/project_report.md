# LP-IV Mini-Project Report: Software Testing & Quality Assurance

**Project Title:** COVID-19 Information Portal  
**Course:** Laboratory Practice IV (LP-IV) - Software Testing and Quality Assurance (STQA)  
**Academic Year:** 2025-2026  
**Department:** Computer Engineering, Savitribai Phule Pune University (SPPU)  
**Tech Stack:** HTML5, CSS3, Vanilla JavaScript, PHP 8+, MySQL (XAMPP), Regular Expressions  

---

## 1. Abstract & Problem Statement

### 1.1 Abstract
During public health crises, the dissemination of timely, verified medical information and the rapid delivery of digital services (such as appointment bookings and symptom triage) are paramount. This project presents an end-to-end, secure, responsive web application titled **COVID-19 Information Portal**. Developed in strict compliance with the **LP-IV Software Testing and Quality Assurance (STQA)** curriculum, the portal showcases rigorous software engineering practices: dual-layer regular expression validation (client-side in JavaScript and repeated server-side in PHP), defense-in-depth security mitigations against OWASP Top 10 vulnerabilities (SQL Injection, Stored & Reflected XSS, CSRF, and Session Fixation), relational MySQL schema design with referential integrity, and comprehensive automated test suites.

### 1.2 Problem Statement
Public health web applications are frequently vulnerable to:
1. **Input validation bypasses:** Unvalidated inputs leading to database corruption, malformed phone records, and email spoofing.
2. **Web application vulnerabilities:** SQL injection in authentication endpoints and stored cross-site scripting (XSS) in public feedback forms.
3. **Inadequate quality assurance:** Lack of automated test suites, absence of formal test case matrices, and untested edge conditions.

This project addresses these challenges by implementing dual-layer regular expression validation, strict prepared statement queries, cryptographic token verification, and automated unit and integration test harnesses with documented test matrices.

---

## 2. Requirements Specification

### 2.1 Functional Requirements (FR)
- **FR1: Public Health Information Dissemination:** Display epidemiological overviews, viral transmission mechanics, variants of concern (VOC) table, and official helpline numbers (1075).
- **FR2: Interactive Clinical Triage:** Multi-criteria symptom assessment tool providing real-time clinical triage guidance (Low Risk, Moderate Risk, Emergency Assistance).
- **FR3: Dual-Layer Regex Citizen Registration:** Capture Full Name, Email, Indian Mobile Number, Password, Confirm Password, and optional Gender, validated identically in JavaScript and PHP.
- **FR4: Secure Authentication & Access Control:** Password hashing with BCrypt (`PASSWORD_BCRYPT`), session initialization, duplicate-email prevention, session fixation prevention, and protected user dashboard.
- **FR5: Health Service & Vaccine Booking:** Authenticated citizens can register for Vaccination Dose 1, Dose 2, Precautionary Booster, or RT-PCR diagnostic tests with regex-validated government ID proof (Aadhaar, PAN, Voter ID, Passport).
- **FR6: Community Feedback Feed:** Authenticated citizens can post recovery experiences and feedback; stored in MySQL and sanitized against stored XSS.

### 2.2 Non-Functional Requirements (NFR)
- **NFR1: Security:** 100% PDO prepared statements; zero raw SQL concatenation; CSRF token validation on all POST requests; secure session cookie flags (`HttpOnly`, `SameSite=Lax`).
- **NFR2: Usability & Responsiveness:** Mobile-first, fully responsive design adhering to modern typography, CSS custom properties, and WCAG accessibility standards.
- **NFR3: Performance:** Page load duration < 1.0s; automated test suite execution < 1.0s.
- **NFR4: Maintainability:** Clean separation of concerns across `config/`, `includes/`, `assets/`, `pages/`, `database/`, `tests/`, and `docs/`.

---

## 3. Regular Expression Engineering & Validation Specification

A core focus of STQA is testing and formal verification of input constraints. The following table details the regular expressions engineered and validated identically in both client JavaScript and server PHP:

| Input Field | Engineered Regular Expression | Formal Rationale & Partition Boundaries |
|---|---|---|
| **Full Name** | `^[A-Za-z.'][A-Za-z\s.']{2,49}$` | Must start with an alphabet, dot, or apostrophe. Length 3-50 chars. Allows honorifics ("Dr. Patil") and names with apostrophes ("O'Connor"). Disallows digits and special symbols. |
| **Email Address** | `^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$` | Standard RFC-compliant web pattern ensuring username, `@` delimiter, valid domain name, and minimum 2-letter Top-Level Domain (TLD). |
| **Indian Mobile** | `^(?:(?:\+91\|91\|0)[\s\-]?)?[6-9]\d{9}$` | Enforces Indian telecom standards: 10 digits starting strictly with 6, 7, 8, or 9. Accepts optional country code `+91`, `91`, or trunk `0`. Normalized on the server to 10 digits. |
| **Password Complexity** | `^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=\[\]{}|:;,.]).{8,64}$` | Positive lookaheads enforcing: min 1 lowercase, min 1 uppercase, min 1 numeric digit, min 1 special symbol. Length bounded between 8 and 64 characters. |
| **Aadhaar Number** | `^(\d{4}[\s\-]?\d{4}[\s\-]?\d{4}\|\d{12})$` | Exactly 12 numeric digits, optionally grouped in blocks of 4 separated by space or hyphen. |
| **PAN Card** | `^[A-Z]{5}[0-9]{4}[A-Z]{1}$` | Standard Income Tax Dept format: 5 uppercase alphabets, 4 digits, 1 uppercase alphabet. |
| **Voter ID Card** | `^[A-Z]{3}[0-9]{7}$` | Election Commission of India format: 3 uppercase letters followed by 7 numeric digits. |
| **Passport Number** | `^[A-Z]{1}[0-9]{7}$` | Republic of India passport standard: 1 uppercase alphabet followed by 7 numeric digits. |

---

## 4. Software Testing & Quality Assurance Methodology

### 4.1 Testing Levels
1. **Unit Testing:** Individual validation functions, regex patterns, input sanitizers, and cryptographic utilities were tested in isolation via `tests/RegexValidatorTest.php` and `tests/SecurityTest.php`.
2. **Integration Testing:** End-to-end database transactions, user registration, duplicate email checks, authentication flow, appointment booking, and foreign-key joined comment retrieval were verified using an in-memory SQLite PDO test harness via `tests/IntegrationTest.php`.
3. **System & Functional Testing:** Black-box functional test scenarios executed and cataloged across UI forms, sessions, and database states in `tests/functional_test_cases.md`.

### 4.2 Black-Box Testing Techniques Applied

#### 4.2.1 Equivalence Class Partitioning (ECP)
Inputs were partitioned into valid and invalid equivalence classes to minimize redundant testing:
- **Mobile Number Partition:**
  - *Valid Class 1:* 10 digits starting with 9 (`9876543210`) -> Valid
  - *Valid Class 2:* 10 digits starting with 7 with `+91` prefix (`+91 7654321098`) -> Valid
  - *Invalid Class 1:* 10 digits starting with 1 (`1234567890`) -> Invalid
  - *Invalid Class 2:* Alphanumeric strings (`98765abcd0`) -> Invalid
  - *Invalid Class 3:* String length < 10 (`987654321`) -> Invalid

#### 4.2.2 Boundary Value Analysis (BVA)
Evaluated edge conditions at boundaries:
- **Name Field (Min: 3, Max: 50):**
  - Length 2 ("Ab") -> Rejected (Just below boundary)
  - Length 3 ("Ali") -> Accepted (On lower boundary)
  - Length 50 (50 characters) -> Accepted (On upper boundary)
  - Length 51 (51 characters) -> Rejected (Just above upper boundary)
- **Password Length (Min: 8, Max: 64):**
  - Length 7 ("Pass1!a") -> Rejected
  - Length 8 ("Pass1!ab") -> Accepted
  - Length 64 -> Accepted
  - Length 65 -> Rejected

---

## 5. Automated Test Execution Results

The automated test runner (`php tests/run_tests.php`) was executed with the following documented results:

```
============================================================
 COVID-19 Information Portal - STQA Automated Test Suite   
 Course: LP-IV (Software Testing & Quality Assurance)      
 Execution Timestamp: 2026-10-20 17:28:20 IST
 PHP Version: 8.2.33 (WINNT)
============================================================

=== Running Regular Expression Unit Tests ===
- Full Name Regex: 12/12 assertions PASSED
- Email Address Regex: 12/12 assertions PASSED
- Indian Mobile Regex: 16/16 assertions PASSED
- Password Complexity Regex: 13/13 assertions PASSED
- ID Proof Regex: 9/9 assertions PASSED
- Comment Validation: 3/3 assertions PASSED

=== Running Security & Sanitization Unit Tests ===
- CSRF Token Mechanics: 6/6 assertions PASSED
- XSS Output Escaping: 6/6 assertions PASSED
- Input Sanitization: 3/3 assertions PASSED
- Password Hashing (Bcrypt): 3/3 assertions PASSED

=== Running End-to-End Integration Flow Tests ===
- User Registration Flow: 2/2 assertions PASSED
- Duplicate Account Prevention: 2/2 assertions PASSED
- Authentication & Session Flow: 7/7 assertions PASSED
- Appointment Booking Flow: 3/3 assertions PASSED
- Comments & Community Feed Flow: 3/3 assertions PASSED

============================================================
                   TEST EXECUTION SUMMARY                   
============================================================
 Total Assertions Checked : 100
 Total Passed Assertions  : 100
 Total Failed Assertions  : 0
 Total Execution Duration : 847.96 ms

 ✓ OVERALL RESULT: ALL AUTOMATED TESTS PASSED (100% SUCCESS)
============================================================
```

In addition, the Node.js client-side regex test runner (`node tests/test_regex.js`) verified 29/29 assertions with 0 failures, ensuring complete behavioral parity between client and server layers.

---

## 6. Traceability Matrix

| Requirement ID | Description | Source Code Implementation | Test Case ID | Test Script | Status |
|---|---|---|---|---|---|
| **REQ-01** | Full Name Regex Validation | `includes/validators.php`, `validation.js` | TC_REG_01 - TC_REG_04 | `RegexValidatorTest.php` | **PASS** |
| **REQ-02** | Email Format Validation | `includes/validators.php`, `validation.js` | TC_REG_05 | `RegexValidatorTest.php` | **PASS** |
| **REQ-03** | Indian Mobile Number Regex | `includes/validators.php`, `validation.js` | TC_REG_07, TC_REG_08 | `RegexValidatorTest.php` | **PASS** |
| **REQ-04** | Password Complexity & Hashing | `includes/validators.php`, `auth.php` | TC_REG_09, TC_REG_10 | `SecurityTest.php` | **PASS** |
| **REQ-05** | Duplicate Email Prevention | `includes/auth.php` (`register_user`) | TC_REG_06 | `IntegrationTest.php` | **PASS** |
| **REQ-06** | Secure Authentication | `includes/auth.php` (`login_user`) | TC_AUTH_01 - TC_AUTH_04 | `IntegrationTest.php` | **PASS** |
| **REQ-07** | Session Fixation Mitigation | `includes/auth.php` (`session_regenerate_id`) | TC_SESS_01 | `SecurityTest.php` | **PASS** |
| **REQ-08** | CSRF Token Generation & Verification | `includes/csrf.php` | TC_SESS_03, TC_SESS_04 | `SecurityTest.php` | **PASS** |
| **REQ-09** | Vaccine / Health Slot Booking | `pages/new_registration.php` | TC_BOOK_01 - TC_BOOK_05 | `IntegrationTest.php` | **PASS** |
| **REQ-10** | Community Comments & XSS Escaping | `pages/comments.php`, `helpers.php` | TC_COMM_01 - TC_COMM_05 | `SecurityTest.php`, `IntegrationTest.php` | **PASS** |

---

## 7. Conclusion

The **COVID-19 Information Portal** mini-project successfully demonstrates an end-to-end web engineering and software quality assurance solution for LP-IV. By coupling robust defense-in-depth principles with automated unit, integration, and functional test suites, the application achieves zero critical defects, verified input sanitation, and comprehensive academic documentation.
