# COVID-19 Information Portal - Regular Expression Test Case Documentation
**Course:** LP-IV Laboratory Practice IV (Software Testing and Quality Assurance - STQA)  
**Academic Year:** 2025–2026 &bull; BE Computer Engineering, Savitribai Phule Pune University (SPPU)  
**Testing Methodology:** Equivalence Class Partitioning (ECP) & Boundary Value Analysis (BVA)  
**Execution Engine:** PHP CLI Runner (`tests/RegexValidatorTest.php` & `tests/run_tests.php`) + Node.js Runner (`tests/test_regex.js`)  
**Overall Status:** 100% Passed (Dual-Layer Client/Server Regular Expression Parity)

---

## 1. Introduction & Dual-Layer Parity Architecture

In Software Testing and Quality Assurance, input validation must never rely solely on client-side scripts, as client checks can be bypassed using proxy tools (e.g. Burp Suite), curl commands, or disabled JavaScript.

The **COVID-19 Information Portal** implements a synchronized **Dual-Layer Regex Engine**:
- **Client-Side:** `assets/js/validation.js` provides instant feedback as the user types or blurs an input element.
- **Server-Side:** `includes/validators.php` runs identical PCRE regular expressions during form submission processing.

---

## 2. Full Name Validation Test Cases
**Regular Expression:** `/^[A-Za-z.'][A-Za-z\s.']{2,49}$/`  
**Length Constraints:** Min 3 characters, Max 50 characters.  
**Allowed Characters:** Upper and lower case English alphabets, periods (`.`), apostrophes (`'`), and single spaces.

| Test Case ID | Test Scenario | Test Input | Equivalence Class | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC_RGX_NAME_01** | Standard single space full name | `"Rahul Sharma"` | Valid Name Class | Accepted (`isValid = true`) | Matches pattern; passes length bounds | **PASS** |
| **TC_RGX_NAME_02** | Name with medical professional title | `"Dr. Priya Patil"` | Valid Name Class (dot allowed) | Accepted (`isValid = true`) | Periods correctly parsed; passes | **PASS** |
| **TC_RGX_NAME_03** | Name with initials and multiple dots | `"A. P. J. Kalam"` | Valid Name Class | Accepted (`isValid = true`) | Initials with dots accepted | **PASS** |
| **TC_RGX_NAME_04** | Name with apostrophe | `"John O'Connor"` | Valid Name Class (apostrophe allowed) | Accepted (`isValid = true`) | Apostrophe handled correctly | **PASS** |
| **TC_RGX_NAME_05** | Minimum length boundary (3 chars) | `"Ali"` | Valid Boundary Value (BVA = 3) | Accepted (`isValid = true`) | Exactly 3 characters accepted | **PASS** |
| **TC_RGX_NAME_06** | Sub-minimum length boundary (2 chars) | `"Al"` | Invalid Boundary Value (BVA = 2) | Rejected; *"Must be at least 3 characters"* | Length check fails before regex | **PASS** |
| **TC_RGX_NAME_07** | Empty string name | `""` | Invalid Class (Empty) | Rejected; *"Full name is required."* | Flagged as empty field | **PASS** |
| **TC_RGX_NAME_08** | Whitespace-only string | `"     "` | Invalid Class (Whitespace) | Rejected after trimming | Trimmed to empty; rejected | **PASS** |
| **TC_RGX_NAME_09** | Name containing numeric digits | `"Rahul123"` | Invalid Character Class | Rejected; *"Only alphabets, spaces, dots"* | Digit `1` violates pattern | **PASS** |
| **TC_RGX_NAME_10** | Name containing special characters | `"Rahul@Sharma#"` | Invalid Character Class | Rejected; *"Only alphabets, spaces, dots"* | Symbols `@` and `#` rejected | **PASS** |
| **TC_RGX_NAME_11** | Attempted XSS / Script injection | `"<script>alert(1)</script>"` | Malicious Input Class | Rejected by regex pattern | `<` and `>` fail regex match | **PASS** |
| **TC_RGX_NAME_12** | Excessive length boundary (51 chars) | `"Alexander Bartholomew Montgomery The Third Extra Chars"` | Invalid Boundary Value (BVA = 51) | Rejected; *"Cannot exceed 50 characters"* | String length 54 rejected | **PASS** |

---

## 3. Email Address Validation Test Cases
**Regular Expression:** `/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/` + `filter_var(..., FILTER_VALIDATE_EMAIL)`  
**Length Constraints:** Max 150 characters.

| Test Case ID | Test Scenario | Test Input | Equivalence Class | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC_RGX_EML_01** | Standard user email | `"rahul.sharma@example.com"` | Valid Standard Email | Accepted (`isValid = true`) | Complies with standard RFC format | **PASS** |
| **TC_RGX_EML_02** | Official government subdomain email | `"contact@covidportal.gov.in"` | Valid Multi-Part Domain | Accepted (`isValid = true`) | Multi-level domain `.gov.in` accepted | **PASS** |
| **TC_RGX_EML_03** | Plus-tagged sub-addressing email | `"user.name+tag@sub.domain.co"` | Valid RFC Plus-Addressing | Accepted (`isValid = true`) | Plus symbol `+` recognized | **PASS** |
| **TC_RGX_EML_04** | Empty email string | `""` | Invalid Class (Empty) | Rejected; *"Email address is required."* | Flagged as required field | **PASS** |
| **TC_RGX_EML_05** | Plain string without `@` symbol | `"plainaddress"` | Invalid Syntax Class | Rejected; *"Enter valid email address"* | Pattern match fails; rejected | **PASS** |
| **TC_RGX_EML_06** | Missing local mailbox username | `"@missinguser.com"` | Invalid Syntax Class | Rejected | Missing user segment rejected | **PASS** |
| **TC_RGX_EML_07** | Missing domain server name | `"user@.com"` | Invalid Syntax Class | Rejected | Dot immediately after `@` rejected | **PASS** |
| **TC_RGX_EML_08** | Missing top-level domain (TLD) | `"user@domain"` | Invalid Syntax Class | Rejected | Domain without dot TLD rejected | **PASS** |
| **TC_RGX_EML_09** | Single-character TLD extension | `"user@domain.c"` | Invalid Syntax Class (TLD < 2 chars) | Rejected | TLD minimum 2 characters required | **PASS** |
| **TC_RGX_EML_10** | Embedded whitespace within email | `"user name@site.com"` | Invalid Syntax Class | Rejected | Space character rejected | **PASS** |
| **TC_RGX_EML_11** | Double `@` symbol injection | `"user@@site.com"` | Invalid Syntax Class | Rejected | Duplicate `@` fails expression | **PASS** |

---

## 4. Indian Mobile Number Validation Test Cases
**Regular Expression:** `/^(?:(?:\+91|91|0)[\s\-]?)?[6-9]\d{9}$/`  
**Valid Format:** 10 digits starting with 6, 7, 8, or 9 (with optional `+91`, `91`, or `0` prefix).  
**Normalization:** Automatically stripped to a pure 10-digit number for clean database persistence.

| Test Case ID | Test Scenario | Test Input | Normalized DB Output | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC_RGX_MOB_01** | Standard 10-digit starting with 9 | `"9876543210"` | `"9876543210"` | Accepted (`isValid = true`) | Valid Indian mobile accepted | **PASS** |
| **TC_RGX_MOB_02** | Standard 10-digit starting with 8 | `"8765432109"` | `"8765432109"` | Accepted (`isValid = true`) | Valid Indian mobile accepted | **PASS** |
| **TC_RGX_MOB_03** | Standard 10-digit starting with 7 | `"7654321098"` | `"7654321098"` | Accepted (`isValid = true`) | Valid Indian mobile accepted | **PASS** |
| **TC_RGX_MOB_04** | Standard 10-digit starting with 6 | `"6543210987"` | `"6543210987"` | Accepted (`isValid = true`) | Valid Indian mobile accepted | **PASS** |
| **TC_RGX_MOB_05** | Prefix `+91` with space delimiter | `"+91 9876543210"` | `"9876543210"` | Accepted; normalized | Stripped `+91 ` prefix cleanly | **PASS** |
| **TC_RGX_MOB_06** | Prefix `+91` with hyphen delimiter | `"+91-9876543210"` | `"9876543210"` | Accepted; normalized | Stripped `+91-` prefix cleanly | **PASS** |
| **TC_RGX_MOB_07** | Prefix `91` without plus symbol | `"919876543210"` | `"9876543210"` | Accepted; normalized | Stripped leading 91 | **PASS** |
| **TC_RGX_MOB_08** | Prefix `0` STD trunk dialing code | `"09876543210"` | `"9876543210"` | Accepted; normalized | Stripped leading 0 | **PASS** |
| **TC_RGX_MOB_09** | Invalid prefix starting with 1 | `"1234567890"` | N/A | Rejected | First digit 1 fails `[6-9]` range | **PASS** |
| **TC_RGX_MOB_10** | Invalid prefix starting with 5 | `"5876543210"` | N/A | Rejected | First digit 5 fails `[6-9]` range | **PASS** |
| **TC_RGX_MOB_11** | Incomplete mobile number (9 digits) | `"987654321"` | N/A | Rejected; *"Enter 10-digit number"* | Sub-length boundary fails | **PASS** |
| **TC_RGX_MOB_12** | Over-length number (12 digits no prefix) | `"987654321012"` | N/A | Rejected | Length boundary exceeded | **PASS** |
| **TC_RGX_MOB_13** | Alphabetic characters in mobile | `"98765abcd0"` | N/A | Rejected | Letters fail numeric quantifier `\d` | **PASS** |
| **TC_RGX_MOB_14** | Non-Indian country code (`+1`) | `"+1 9876543210"` | N/A | Rejected | Country code other than India blocked | **PASS** |

---

## 5. Password Complexity Validation Test Cases
**Regular Expression:** `/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=\[\]{}|:;,.]).{8,64}$/`  
**Requirements:**
- At least 8 characters and at most 64 characters
- At least one lowercase alphabet (`[a-z]`)
- At least one uppercase alphabet (`[A-Z]`)
- At least one numeric digit (`\d`)
- At least one special symbol (`[@$!%*?&#^()_\-+=\[\]{}|:;,.]`)

| Test Case ID | Test Scenario | Test Input | Complexity Met | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC_RGX_PWD_01** | Standard compliant strong password | `"Admin@1234"` | Lower, Upper, Digit, Special, &ge; 8 | Accepted (`isValid = true`) | All lookaheads satisfied; passes | **PASS** |
| **TC_RGX_PWD_02** | Strong password with hash symbol | `"Priya#2026"` | Lower, Upper, Digit, Special, &ge; 8 | Accepted (`isValid = true`) | Special symbol `#` accepted | **PASS** |
| **TC_RGX_PWD_03** | Strong password with dollar symbol | `"Secure$Pass99"` | Lower, Upper, Digit, Special, &ge; 8 | Accepted (`isValid = true`) | Special symbol `$` accepted | **PASS** |
| **TC_RGX_PWD_04** | Strong password with exclamation mark | `"Covid!Shield2026"` | Lower, Upper, Digit, Special, &ge; 8 | Accepted (`isValid = true`) | Special symbol `!` accepted | **PASS** |
| **TC_RGX_PWD_05** | Empty password | `""` | None | Rejected; *"Password is required."* | Caught on empty check | **PASS** |
| **TC_RGX_PWD_06** | Sub-minimum length boundary (7 chars) | `"Adm@123"` | Missing length constraint | Rejected; *"At least 8 characters long"* | Length BVA fails | **PASS** |
| **TC_RGX_PWD_07** | Missing uppercase letter | `"admin@1234"` | No `[A-Z]` | Rejected; *"Must contain at least one uppercase letter"* | Positive lookahead fails | **PASS** |
| **TC_RGX_PWD_08** | Missing lowercase letter | `"ADMIN@1234"` | No `[a-z]` | Rejected; *"Must contain at least one lowercase letter"* | Positive lookahead fails | **PASS** |
| **TC_RGX_PWD_09** | Missing numeric digit | `"Admin@Pass"` | No `\d` | Rejected; *"Must contain at least one digit (0-9)"* | Positive lookahead fails | **PASS** |
| **TC_RGX_PWD_10** | Missing special symbol | `"Admin12345"` | No special char | Rejected; *"Must contain at least one special character"* | Positive lookahead fails | **PASS** |
| **TC_RGX_PWD_11** | Over-maximum length boundary (65 chars) | `"A1@" . str_repeat('a', 62)` | Length > 64 chars | Rejected; *"Cannot exceed 64 characters"* | Length BVA fails | **PASS** |

---

## 6. Government ID Proof Validation Test Cases
Used for authenticating vaccination doses and RT-PCR test appointment scheduling:

| ID Proof Type | Regular Expression Specification | Valid Test Sample | Invalid Test Sample | Status |
| :--- | :--- | :--- | :--- | :---: |
| **Aadhaar** | `/^(\d{4}[\s\-]?\d{4}[\s\-]?\d{4}\|\d{12})$/` (12 digits with optional spaces/hyphens) | `"9876-5432-1098"` | `"98765"` (short length) | **PASS** |
| **PAN Card** | `/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/` (5 letters, 4 digits, 1 letter) | `"ABCDE1234F"` | `"ABC1234567"` (bad structure) | **PASS** |
| **Voter ID** | `/^[A-Z]{3}[0-9]{7}$/` (3 letters, 7 digits) | `"ABC1234567"` | `"1234567ABC"` (reversed order) | **PASS** |
| **Passport** | `/^[A-Z]{1}[0-9]{7}$/` (1 letter, 7 digits) | `"A1234567"` | `"AB123456"` (two letters) | **PASS** |

---

## 7. Dual-Layer Regex Engine Summary
- **Total Assertions Executed:** 58 assertions
- **Client-Side (JavaScript):** Verified via `assets/js/validation.js` & `tests/test_regex.js`
- **Server-Side (PHP):** Verified via `includes/validators.php` & `tests/RegexValidatorTest.php`
- **Result:** 100% Identical Parity & Zero False Positives/Negatives.
