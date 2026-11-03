<?php
/**
 * API Endpoint: Citizen Registration
 * COVID-19 Information Portal
 * Method: POST (JSON body or form data)
 * Returns: JSON { success, message, user_id?, errors? }
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/validators.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed. Use POST.']);
    exit;
}

// Accept JSON body or regular form POST
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (str_contains($contentType, 'application/json')) {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
} else {
    $input = $_POST;
}

// Verify CSRF token
$csrfToken = $input['csrf_token'] ?? '';
if (!verify_csrf_token($csrfToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security token invalid or expired. Refresh and try again.']);
    exit;
}

// Delegate to auth registration handler (handles server-side regex + DB insert)
$result = register_user($input);

if ($result['success']) {
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful! You can now log in with your credentials.',
        'user_id' => $result['user_id']
    ]);
} else {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Registration failed. Please correct the highlighted fields.',
        'errors'  => $result['errors']
    ]);
}
