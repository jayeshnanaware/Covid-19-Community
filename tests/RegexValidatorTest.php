<?php
/**
 * Automated Unit Test Suite: Regular Expression Validators
 * COVID-19 Information Portal
 * LP-IV: Software Testing and Quality Assurance (STQA)
 */

require_once __DIR__ . '/../includes/validators.php';

class RegexValidatorTest {
    private int $assertions = 0;
    private int $passed = 0;
    private int $failed = 0;
    private array $failures = [];

    private function assert(bool $condition, string $testName, string $details = ''): void {
        $this->assertions++;
        if ($condition) {
            $this->passed++;
            echo "  [PASS] {$testName}\n";
        } else {
            $this->failed++;
            $this->failures[] = "{$testName}: {$details}";
            echo "  [FAIL] {$testName} - {$details}\n";
        }
    }

    public function run(): array {
        echo "\n=== Running Regular Expression Unit Tests ===\n";

        $this->testFullNameValidation();
        $this->testEmailValidation();
        $this->testIndianMobileValidation();
        $this->testPasswordValidation();
        $this->testIdProofValidation();
        $this->testCommentValidation();

        return [
            'assertions' => $this->assertions,
            'passed'     => $this->passed,
            'failed'     => $this->failed,
            'failures'   => $this->failures
        ];
    }

    private function testFullNameValidation(): void {
        echo "\n--- 1. Testing Full Name Regex ---\n";

        // Valid Cases
        $validNames = [
            'Rahul Sharma',
            'Dr. Priya Patil',
            'A. P. J. Kalam',
            "John O'Connor",
            'Amit Roy'
        ];
        foreach ($validNames as $name) {
            [$valid, $err] = Validator::validateName($name);
            $this->assert($valid, "Valid Name: '{$name}'", $err);
        }

        // Invalid Cases
        $invalidNames = [
            ''               => 'Empty name rejected',
            '   '            => 'Whitespace-only name rejected',
            'Ab'             => 'Too short (< 3 chars) rejected',
            'John123'        => 'Containing numbers rejected',
            'Rahul@Sharma'   => 'Containing special symbols rejected',
            'Robert <script>' => 'HTML/Script injection rejected',
            str_repeat('A', 51) => 'Exceeding 50 characters rejected'
        ];
        foreach ($invalidNames as $name => $desc) {
            [$valid, $err] = Validator::validateName($name);
            $this->assert(!$valid, "Invalid Name: {$desc}", "Expected rejection but passed");
        }
    }

    private function testEmailValidation(): void {
        echo "\n--- 2. Testing Email Address Regex ---\n";

        // Valid Cases
        $validEmails = [
            'rahul.sharma@example.com',
            'doctor_123@hospital.org.in',
            'user.name+tag@sub.domain.co',
            'contact@covidportal.gov.in'
        ];
        foreach ($validEmails as $email) {
            [$valid, $err] = Validator::validateEmail($email);
            $this->assert($valid, "Valid Email: '{$email}'", $err);
        }

        // Invalid Cases
        $invalidEmails = [
            ''                  => 'Empty email rejected',
            'plainaddress'      => 'Missing @ and domain rejected',
            '@missinguser.com'  => 'Missing local part rejected',
            'user@.com'         => 'Missing domain name rejected',
            'user@domain'       => 'Missing TLD rejected',
            'user@domain.c'     => 'Single character TLD rejected',
            'user name@site.com' => 'Email with spaces rejected',
            'user@@site.com'    => 'Double @ rejected'
        ];
        foreach ($invalidEmails as $email => $desc) {
            [$valid, $err] = Validator::validateEmail($email);
            $this->assert(!$valid, "Invalid Email: {$desc} ('{$email}')", "Expected rejection");
        }
    }

    private function testIndianMobileValidation(): void {
        echo "\n--- 3. Testing Indian Mobile Regex ---\n";

        // Valid Cases (Starts with 6, 7, 8, 9 with optional +91/91/0 prefix)
        $validPhones = [
            '9876543210'      => '10-digit starting with 9',
            '8765432109'      => '10-digit starting with 8',
            '7654321098'      => '10-digit starting with 7',
            '6543210987'      => '10-digit starting with 6',
            '+91 9876543210'  => '+91 with space prefix',
            '+91-9876543210'  => '+91 with hyphen prefix',
            '919876543210'    => '91 prefix without plus',
            '09876543210'     => '0 trunk prefix'
        ];
        foreach ($validPhones as $phone => $desc) {
            [$valid, $err] = Validator::validatePhone($phone);
            $this->assert($valid, "Valid Phone: {$desc} ('{$phone}')", $err);
        }

        // Normalization Test
        $normalized = Validator::normalizePhone('+91 9876543210');
        $this->assert($normalized === '9876543210', "Normalization of '+91 9876543210' to 10 digits", "Got: {$normalized}");

        // Invalid Cases
        $invalidPhones = [
            ''               => 'Empty phone number rejected',
            '1234567890'     => 'Starting with 1 (invalid India mobile) rejected',
            '5876543210'     => 'Starting with 5 rejected',
            '987654321'      => '9 digits (too short) rejected',
            '987654321012'   => '12 digits without prefix rejected',
            '98765abcd0'     => 'Letters in mobile number rejected',
            '+1 9876543210'  => 'Non-Indian country code (+1) rejected'
        ];
        foreach ($invalidPhones as $phone => $desc) {
            [$valid, $err] = Validator::validatePhone($phone);
            $this->assert(!$valid, "Invalid Phone: {$desc} ('{$phone}')", "Expected rejection");
        }
    }

    private function testPasswordValidation(): void {
        echo "\n--- 4. Testing Password Complexity Regex ---\n";

        // Valid Strong Passwords
        $validPasswords = [
            'Admin@1234',
            'Priya#2026',
            'Secure$Pass99',
            'Covid!Shield2026'
        ];
        foreach ($validPasswords as $pwd) {
            [$valid, $err] = Validator::validatePassword($pwd);
            $this->assert($valid, "Valid Strong Password: '{$pwd}'", $err);
        }

        // Invalid Weak Passwords
        $invalidPasswords = [
            ''             => 'Empty password rejected',
            'Short1!'      => 'Less than 8 chars rejected',
            'alllowercase1!' => 'Missing uppercase letter rejected',
            'ALLUPPERCASE1!' => 'Missing lowercase letter rejected',
            'NoNumbersHere!' => 'Missing numeric digit rejected',
            'NoSpecialChar1' => 'Missing special symbol rejected',
            str_repeat('A1!a', 20) => 'Exceeding 64 characters rejected'
        ];
        foreach ($invalidPasswords as $pwd => $desc) {
            [$valid, $err] = Validator::validatePassword($pwd);
            $this->assert(!$valid, "Invalid Password: {$desc}", "Expected rejection");
        }

        // Match test
        [$match1] = Validator::validatePasswordMatch('Pass@123', 'Pass@123');
        [$match2] = Validator::validatePasswordMatch('Pass@123', 'Pass@1234');
        $this->assert($match1, "Password matching confirmation passes");
        $this->assert(!$match2, "Password mismatch is detected and rejected");
    }

    private function testIdProofValidation(): void {
        echo "\n--- 5. Testing ID Proof Regex ---\n";

        // Aadhaar
        [$vAadhaar1] = Validator::validateIdProof('aadhaar', '1234 5678 9012');
        [$vAadhaar2] = Validator::validateIdProof('aadhaar', '123456789012');
        [$iAadhaar]  = Validator::validateIdProof('aadhaar', '12345');
        $this->assert($vAadhaar1, "Valid 12-digit Aadhaar with spaces passes");
        $this->assert($vAadhaar2, "Valid 12-digit Aadhaar continuous passes");
        $this->assert(!$iAadhaar, "Invalid short Aadhaar rejected");

        // PAN
        [$vPan] = Validator::validateIdProof('pan', 'ABCDE1234F');
        [$iPan] = Validator::validateIdProof('pan', '12345ABCDE');
        $this->assert($vPan, "Valid PAN (5 letters, 4 digits, 1 letter) passes");
        $this->assert(!$iPan, "Invalid PAN structure rejected");

        // Voter ID
        [$vVoter] = Validator::validateIdProof('voter_id', 'ABC1234567');
        [$iVoter] = Validator::validateIdProof('voter_id', '1234567ABC');
        $this->assert($vVoter, "Valid Voter ID (3 letters, 7 digits) passes");
        $this->assert(!$iVoter, "Invalid Voter ID rejected");

        // Passport
        [$vPass] = Validator::validateIdProof('passport', 'A1234567');
        [$iPass] = Validator::validateIdProof('passport', '1234567A');
        $this->assert($vPass, "Valid Indian Passport (1 letter, 7 digits) passes");
        $this->assert(!$iPass, "Invalid Passport rejected");
    }

    private function testCommentValidation(): void {
        echo "\n--- 6. Testing Comment Text Validation ---\n";

        [$vCom] = Validator::validateComment('Took my second dose yesterday, experiencing mild soreness only.');
        [$iCom1] = Validator::validateComment('Hi'); // < 5 chars
        [$iCom2] = Validator::validateComment('   '); // whitespace only
        $this->assert($vCom, "Valid comment passes");
        $this->assert(!$iCom1, "Comment under 5 chars rejected");
        $this->assert(!$iCom2, "Whitespace-only comment rejected");
    }
}
