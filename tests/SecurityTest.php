<?php
/**
 * Automated Unit Test Suite: Security Controls & Sanitization
 * COVID-19 Information Portal
 * LP-IV: Software Testing and Quality Assurance (STQA)
 */

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

class SecurityTest {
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
        echo "\n=== Running Security & Sanitization Unit Tests ===\n";

        $this->testCsrfProtection();
        $this->testXssEscaping();
        $this->testInputSanitization();
        $this->testPasswordSecurity();

        return [
            'assertions' => $this->assertions,
            'passed'     => $this->passed,
            'failed'     => $this->failed,
            'failures'   => $this->failures
        ];
    }

    private function testCsrfProtection(): void {
        echo "\n--- 1. Testing CSRF Token Mechanics ---\n";

        $token1 = generate_csrf_token();
        $this->assert(strlen($token1) === 64, "CSRF token length is 64 hex characters (32 bytes entropy)", "Length was: " . strlen($token1));
        $this->assert(ctype_xdigit($token1), "CSRF token is valid hexadecimal format");

        // Verification of valid token
        $this->assert(verify_csrf_token($token1), "verify_csrf_token() returns true for genuine token");

        // Rejection of tampered / fake token
        $tampered = substr($token1, 0, 60) . '0000';
        $this->assert(!verify_csrf_token($tampered), "verify_csrf_token() rejects tampered token");

        // Rejection of empty / null token
        $this->assert(!verify_csrf_token(''), "verify_csrf_token() rejects empty string");
        $this->assert(!verify_csrf_token(null), "verify_csrf_token() rejects null token");
    }

    private function testXssEscaping(): void {
        echo "\n--- 2. Testing XSS Output Escaping ---\n";

        $maliciousPayloads = [
            "<script>alert('XSS')</script>" => "&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;",
            '<img src=x onerror=alert(1)>'  => '&lt;img src=x onerror=alert(1)&gt;',
            '"><script>prompt(1)</script>'  => '&quot;&gt;&lt;script&gt;prompt(1)&lt;/script&gt;'
        ];

        foreach ($maliciousPayloads as $input => $expected) {
            $escaped = e($input);
            $this->assert($escaped === $expected, "e() escapes payload: '{$input}'", "Expected '{$expected}', got '{$escaped}'");
            $this->assert(strpos($escaped, '<') === false, "Output contains zero raw '<' tags");
        }
    }

    private function testInputSanitization(): void {
        echo "\n--- 3. Testing Input Sanitization ---\n";

        $inputWithNull = "Rahul" . chr(0) . "Sharma";
        $sanitized = sanitize_input($inputWithNull);
        $this->assert(strpos($sanitized, chr(0)) === false, "sanitize_input() strips null bytes");
        $this->assert($sanitized === "RahulSharma", "Null byte removed correctly");

        $whitespacePadded = "   dr.priya@hospital.org   ";
        $sanitizedTrim = sanitize_input($whitespacePadded);
        $this->assert($sanitizedTrim === "dr.priya@hospital.org", "sanitize_input() trims leading and trailing whitespace");
    }

    private function testPasswordSecurity(): void {
        echo "\n--- 4. Testing Password Hashing & Verification ---\n";

        $plain = 'Admin@Secure2026';
        $hash = password_hash($plain, PASSWORD_BCRYPT, ['cost' => 10]);

        $this->assert(str_starts_with($hash, '$2y$10$'), "Bcrypt prefix and cost factor '$2y$10$' confirmed");
        $this->assert(password_verify($plain, $hash), "password_verify() succeeds for correct password");
        $this->assert(!password_verify('WrongPassword@123', $hash), "password_verify() fails for incorrect password");
    }
}
