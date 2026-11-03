<?php
/**
 * Authentication & Session Management
 * COVID-19 Information Portal
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/validators.php';

/**
 * Register a new user
 *
 * @param array $data
 * @return array ['success' => bool, 'errors' => array, 'user_id' => int|null]
 */
function register_user(array $data): array {
    $errors = [];

    // Extract and sanitize inputs (supports both 'mobile' and 'phone')
    $fullName = sanitize_input($data['full_name'] ?? '');
    $email    = strtolower(sanitize_input($data['email'] ?? ''));
    $mobile   = sanitize_input($data['mobile'] ?? $data['phone'] ?? '');
    $password = $data['password'] ?? '';
    $confirm  = $data['confirm_password'] ?? '';
    $gender   = sanitize_input($data['gender'] ?? 'prefer_not_to_say');

    // 1. Validate Full Name
    [$validName, $nameErr] = Validator::validateName($fullName);
    if (!$validName) {
        $errors['full_name'] = $nameErr;
    }

    // 2. Validate Email
    [$validEmail, $emailErr] = Validator::validateEmail($email);
    if (!$validEmail) {
        $errors['email'] = $emailErr;
    }

    // 3. Validate Mobile Number (India)
    [$validPhone, $phoneErr] = Validator::validatePhone($mobile);
    if (!$validPhone) {
        $errors['mobile'] = $phoneErr;
        $errors['phone']  = $phoneErr; // Alias for test compatibility
    }

    // 4. Validate Password Complexity
    [$validPass, $passErr] = Validator::validatePassword($password);
    if (!$validPass) {
        $errors['password'] = $passErr;
    }

    // 5. Validate Password Match
    [$validMatch, $matchErr] = Validator::validatePasswordMatch($password, $confirm);
    if (!$validMatch) {
        $errors['confirm_password'] = $matchErr;
    }

    // 6. Validate Gender
    [$validGender, $genderErr] = Validator::validateGender($gender);
    if (!$validGender) {
        $errors['gender'] = $genderErr;
    }

    // If initial validation failed, return immediately
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors, 'user_id' => null];
    }

    try {
        $pdo = Database::getConnection();

        // Check for duplicate email (prepared statement)
        $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmtCheck->execute([':email' => $email]);
        if ($stmtCheck->fetch()) {
            return [
                'success' => false,
                'errors'  => ['email' => 'An account with this email address already exists.'],
                'user_id' => null
            ];
        }

        // Normalize phone number for clean storage
        $cleanPhone = Validator::normalizePhone($mobile);

        // Secure password hashing using BCrypt (cost factor 10)
        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);

        // Discover existing columns in users table for cross-driver compatibility
        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $userCols = [];
        try {
            if ($driver === 'sqlite') {
                $colsStmt = $pdo->query("PRAGMA table_info(users)");
                $userCols = array_column($colsStmt->fetchAll(), 'name');
            } else {
                $colsStmt = $pdo->query("SHOW COLUMNS FROM users");
                $userCols = array_column($colsStmt->fetchAll(), 'Field');
            }
        } catch (Exception $e) {
            $userCols = ['full_name', 'email', 'phone', 'password_hash'];
        }

        $fields = ['full_name', 'email'];
        $params = [
            ':full_name' => $fullName,
            ':email'     => $email
        ];

        // Insert mobile / phone depending on available columns
        if (in_array('mobile', $userCols, true)) {
            $fields[] = 'mobile';
            $params[':mobile'] = $cleanPhone;
        }
        if (in_array('phone', $userCols, true)) {
            $fields[] = 'phone';
            $params[':phone'] = $cleanPhone;
        }

        // Insert password / password_hash depending on available columns
        if (in_array('password', $userCols, true)) {
            $fields[] = 'password';
            $params[':password'] = $passwordHash;
        }
        if (in_array('password_hash', $userCols, true)) {
            $fields[] = 'password_hash';
            $params[':password_hash'] = $passwordHash;
        }

        if (in_array('gender', $userCols, true)) {
            $fields[] = 'gender';
            $params[':gender'] = $gender ?: 'prefer_not_to_say';
        }

        if (in_array('role', $userCols, true)) {
            $fields[] = 'role';
            $params[':role'] = 'user';
        }

        $fieldsSql = implode(', ', $fields);
        $placeholdersSql = implode(', ', array_keys($params));

        $sql = "INSERT INTO users ({$fieldsSql}, created_at) VALUES ({$placeholdersSql}, NOW())";
        $stmtInsert = $pdo->prepare($sql);
        $stmtInsert->execute($params);

        $newUserId = (int)$pdo->lastInsertId();

        return [
            'success' => true,
            'errors'  => [],
            'user_id' => $newUserId
        ];

    } catch (PDOException $e) {
        error_log("[Registration Error] " . $e->getMessage());
        return [
            'success' => false,
            'errors'  => ['system' => 'Database error during registration. Please try again later.'],
            'user_id' => null
        ];
    }
}

/**
 * Login user and initialize secure session
 *
 * @param string $email
 * @param string $password
 * @return array ['success' => bool, 'message' => string, 'user' => array|null]
 */
function login_user(string $email, string $password): array {
    $email = strtolower(sanitize_input($email));
    $password = (string)$password;

    if (empty($email) || empty($password)) {
        return [
            'success' => false,
            'message' => 'Please enter both email address and password.',
            'user'    => null
        ];
    }

    // Quick regex format check
    [$validEmail] = Validator::validateEmail($email);
    if (!$validEmail) {
        return [
            'success' => false,
            'message' => 'Invalid email address format.',
            'user'    => null
        ];
    }

    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = :email LIMIT 1"
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.',
                'user'    => null
            ];
        }

        // Verify password against stored bcrypt hash (supports both 'password' and 'password_hash')
        $storedHash = $user['password'] ?? $user['password_hash'] ?? '';
        if (!password_verify($password, $storedHash)) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.',
                'user'    => null
            ];
        }

        // Regenerate session ID to prevent Session Fixation attack
        if (!headers_sent() && session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        // Store user in session
        $userPhone = $user['mobile'] ?? $user['phone'] ?? '';
        $_SESSION['user_id']        = (int)$user['id'];
        $_SESSION['user_name']      = $user['full_name'];
        $_SESSION['user_email']     = $user['email'];
        $_SESSION['user_mobile']    = $userPhone;
        $_SESSION['user_phone']     = $userPhone;
        $_SESSION['user_role']      = $user['role'] ?? 'user';
        $_SESSION['user_gender']    = $user['gender'] ?? 'prefer_not_to_say';
        $_SESSION['user_created_at']= $user['created_at'] ?? date('Y-m-d H:i:s');
        $_SESSION['logged_in_time'] = time();

        return [
            'success' => true,
            'message' => 'Login successful. Welcome back, ' . $user['full_name'] . '!',
            'user'    => $user
        ];

    } catch (PDOException $e) {
        error_log("[Login Error] " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Database error during login. Please try again later.',
            'user'    => null
        ];
    }
}

/**
 * Check if current user is logged in
 *
 * @return bool
 */
function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

/**
 * Retrieve current logged in user details
 *
 * @return array|null
 */
function current_user(): ?array {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id'         => $_SESSION['user_id'],
        'name'       => $_SESSION['user_name'] ?? 'User',
        'email'      => $_SESSION['user_email'] ?? '',
        'mobile'     => $_SESSION['user_mobile'] ?? $_SESSION['user_phone'] ?? '',
        'phone'      => $_SESSION['user_phone'] ?? $_SESSION['user_mobile'] ?? '',
        'role'       => $_SESSION['user_role'] ?? 'user',
        'gender'     => $_SESSION['user_gender'] ?? 'prefer_not_to_say',
        'created_at' => $_SESSION['user_created_at'] ?? ''
    ];
}

/**
 * Require login to access protected pages
 *
 * @param string|null $returnUrl
 */
function require_login(?string $returnUrl = null): void {
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in to access this page.');
        $target = base_url('login.html');
        if ($returnUrl) {
            $target .= '?redirect=' . urlencode($returnUrl);
        }
        redirect($target);
    }
}

/**
 * Destroy current session and log out
 */
function logout_user(): void {
    // Unset all session variables
    $_SESSION = [];

    // Delete session cookie safely if headers haven't been sent yet
    if (!headers_sent() && ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    // Destroy session if active
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

/**
 * Save contact us message into contact_messages table
 *
 * @param array $data
 * @return array ['success' => bool, 'errors' => array, 'id' => int|null]
 */
function save_contact_message(array $data): array {
    $errors = [];
    $name    = sanitize_input($data['name'] ?? '');
    $email   = strtolower(sanitize_input($data['email'] ?? ''));
    $subject = sanitize_input($data['subject'] ?? '');
    $message = sanitize_input($data['message'] ?? '');

    [$validName, $nameErr] = Validator::validateName($name);
    if (!$validName) $errors['name'] = $nameErr;

    [$validEmail, $emailErr] = Validator::validateEmail($email);
    if (!$validEmail) $errors['email'] = $emailErr;

    [$validSubject, $subjErr] = Validator::validateSubject($subject);
    if (!$validSubject) $errors['subject'] = $subjErr;

    [$validMsg, $msgErr] = Validator::validateMessage($message);
    if (!$validMsg) $errors['message'] = $msgErr;

    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors, 'id' => null];
    }

    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO contact_messages (name, email, subject, message, created_at)
             VALUES (:name, :email, :subject, :message, NOW())"
        );
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':subject' => $subject,
            ':message' => $message
        ]);

        return [
            'success' => true,
            'errors'  => [],
            'id'      => (int)$pdo->lastInsertId()
        ];
    } catch (PDOException $e) {
        error_log("[Contact Message Error] " . $e->getMessage());
        return [
            'success' => false,
            'errors'  => ['system' => 'Failed to record your inquiry. Please try again later.'],
            'id'      => null
        ];
    }
}
