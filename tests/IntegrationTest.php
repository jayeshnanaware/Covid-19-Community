<?php
/**
 * Automated Integration Test Suite: End-to-End Database Flow
 * COVID-19 Information Portal
 * LP-IV: Software Testing and Quality Assurance (STQA)
 *
 * Tests Registration, Duplicate Account Prevention, Login,
 * Session Establishment, Appointments, and Comment Storage.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/validators.php';
require_once __DIR__ . '/../includes/auth.php';

class IntegrationTest {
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
        echo "\n=== Running End-to-End Integration Flow Tests ===\n";

        // Setup clean SQLite test harness
        $sqlitePdo = new PDO('sqlite::memory:');
        $sqlitePdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sqlitePdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Register MySQL NOW() compatibility function for SQLite
        $sqlitePdo->sqliteCreateFunction('NOW', function() {
            return date('Y-m-d H:i:s');
        });

        // Create tables matching schema
        $sqlitePdo->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                phone TEXT NOT NULL,
                password_hash TEXT NOT NULL,
                gender TEXT NOT NULL DEFAULT 'prefer_not_to_say',
                role TEXT NOT NULL DEFAULT 'user',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE registrations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                registration_type TEXT NOT NULL,
                dose_number INTEGER NOT NULL DEFAULT 1,
                preferred_date TEXT NOT NULL,
                center_name TEXT NOT NULL,
                id_proof_type TEXT NOT NULL,
                id_proof_number TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'confirmed',
                remarks TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE comments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                comment_text TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'active',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        // Inject SQLite PDO for testing
        Database::setConnection($sqlitePdo);

        $this->testUserRegistrationFlow();
        $this->testDuplicateEmailPrevention();
        $this->testUserAuthenticationFlow();
        $this->testAppointmentBookingFlow();
        $this->testCommentsAndFeedFlow();

        // Reset connection after test
        Database::resetConnection();

        return [
            'assertions' => $this->assertions,
            'passed'     => $this->passed,
            'failed'     => $this->failed,
            'failures'   => $this->failures
        ];
    }

    private function testUserRegistrationFlow(): void {
        echo "\n--- 1. Testing User Registration Flow ---\n";

        $testData = [
            'full_name'        => 'Test Citizen',
            'email'            => 'test.citizen@example.com',
            'phone'            => '9876543210',
            'password'         => 'Test@Pass2026',
            'confirm_password' => 'Test@Pass2026',
            'gender'           => 'female'
        ];

        $regResult = register_user($testData);
        $this->assert($regResult['success'], "register_user() creates citizen account", json_encode($regResult['errors']));
        $this->assert(!empty($regResult['user_id']), "New user receives primary key ID (" . $regResult['user_id'] . ")");
    }

    private function testDuplicateEmailPrevention(): void {
        echo "\n--- 2. Testing Duplicate Account Prevention ---\n";

        $duplicateData = [
            'full_name'        => 'Another Person',
            'email'            => 'test.citizen@example.com', // Duplicate email
            'phone'            => '9811122233',
            'password'         => 'Another@Pass2026',
            'confirm_password' => 'Another@Pass2026',
            'gender'           => 'male'
        ];

        $dupResult = register_user($duplicateData);
        $this->assert(!$dupResult['success'], "Duplicate email registration is blocked");
        $this->assert(isset($dupResult['errors']['email']), "Duplicate email error returned in response payload");
    }

    private function testUserAuthenticationFlow(): void {
        echo "\n--- 3. Testing Authentication & Session Flow ---\n";

        // Invalid Password attempt
        $badLogin = login_user('test.citizen@example.com', 'WrongPassword@123');
        $this->assert(!$badLogin['success'], "Login with incorrect password rejected");
        $this->assert(!is_logged_in(), "User is not logged in after failed attempt");

        // Non-existent email
        $ghostLogin = login_user('ghost.user@example.com', 'Test@Pass2026');
        $this->assert(!$ghostLogin['success'], "Login with non-existent email rejected");

        // Valid Login
        $goodLogin = login_user('test.citizen@example.com', 'Test@Pass2026');
        $this->assert($goodLogin['success'], "Login with valid credentials succeeds");
        $this->assert(is_logged_in(), "is_logged_in() returns true after valid authentication");

        $curr = current_user();
        $this->assert($curr['email'] === 'test.citizen@example.com', "Session contains authenticated user email");
        $this->assert($curr['name'] === 'Test Citizen', "Session contains user full name");
    }

    private function testAppointmentBookingFlow(): void {
        echo "\n--- 4. Testing Appointment Booking Flow ---\n";

        $curr = current_user();
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare(
            "INSERT INTO registrations (user_id, registration_type, dose_number, preferred_date, center_name, id_proof_type, id_proof_number, status, remarks, created_at)
             VALUES (:uid, 'vaccination_dose_1', 1, '2026-03-25', 'District Civil Hospital, Pune', 'aadhaar', '9876-5432-1098', 'confirmed', 'Test appointment', datetime('now'))"
        );
        $stmt->execute([':uid' => $curr['id']]);

        // Retrieve appointment
        $stmtCheck = $pdo->prepare("SELECT * FROM registrations WHERE user_id = :uid");
        $stmtCheck->execute([':uid' => $curr['id']]);
        $row = $stmtCheck->fetch();

        $this->assert(!empty($row), "Appointment saved and retrieved successfully");
        $this->assert($row['center_name'] === 'District Civil Hospital, Pune', "Center name matches booking");
        $this->assert($row['dose_number'] == 1, "Dose number matches booking");
    }

    private function testCommentsAndFeedFlow(): void {
        echo "\n--- 5. Testing Comments & Community Feed Flow ---\n";

        $curr = current_user();
        $pdo = Database::getConnection();

        $commentText = "Received my vaccination on time with minimal wait. Excellent healthcare staff!";
        $stmt = $pdo->prepare(
            "INSERT INTO comments (user_id, comment_text, status, created_at)
             VALUES (:uid, :text, 'active', datetime('now'))"
        );
        $stmt->execute([':uid' => $curr['id'], ':text' => $commentText]);

        // Fetch feed with user join
        $stmtFeed = $pdo->query(
            "SELECT c.id, c.comment_text, u.full_name
             FROM comments c
             JOIN users u ON c.user_id = u.id
             WHERE c.status = 'active'"
        );
        $feed = $stmtFeed->fetchAll();

        $this->assert(count($feed) >= 1, "Community feed returns posted comment");
        $this->assert($feed[0]['comment_text'] === $commentText, "Comment text preserved accurately");
        $this->assert($feed[0]['full_name'] === 'Test Citizen', "Author name joined properly via foreign key");
    }
}
