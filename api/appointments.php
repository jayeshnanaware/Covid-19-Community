<?php
/**
 * API Endpoint: Vaccine / Health Service Appointments
 * COVID-19 Information Portal
 * GET  -> Returns authenticated user's appointments
 * POST -> Books a new appointment (requires auth + CSRF + regex validation)
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/validators.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'];

// ---- GET: User's appointments ----
if ($method === 'GET') {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Authentication required.']);
        exit;
    }

    $currentUser = current_user();

    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT id, registration_type, dose_number, preferred_date, center_name,
                    id_proof_type, id_proof_number, status, remarks, created_at
             FROM registrations
             WHERE user_id = :uid
             ORDER BY preferred_date DESC"
        );
        $stmt->execute([':uid' => $currentUser['id']]);
        $rows = $stmt->fetchAll();

        $safe = array_map(function($r) {
            return [
                'id'                => (int)$r['id'],
                'registration_type' => e($r['registration_type']),
                'dose_number'       => (int)$r['dose_number'],
                'preferred_date'    => $r['preferred_date'],
                'center_name'       => e($r['center_name']),
                'id_proof_type'     => e($r['id_proof_type']),
                'id_proof_number'   => e($r['id_proof_number']),
                'status'            => e($r['status']),
                'remarks'           => e($r['remarks'] ?? ''),
                'created_at'        => $r['created_at']
            ];
        }, $rows);

        echo json_encode(['success' => true, 'data' => $safe, 'count' => count($safe)]);
    } catch (Exception $ex) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to load appointments.']);
    }
    exit;
}

// ---- POST: Book new appointment ----
if ($method === 'POST') {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'You must be logged in to book an appointment.']);
        exit;
    }

    // Accept JSON or form data
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (str_contains($contentType, 'application/json')) {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
    } else {
        $input = $_POST;
    }

    // CSRF verification
    $csrfToken = $input['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Security token invalid. Refresh and try again.']);
        exit;
    }

    $currentUser = current_user();
    $errors = [];

    // Sanitize all inputs
    $regType    = sanitize_input($input['registration_type'] ?? '');
    $doseNum    = (int)($input['dose_number'] ?? 1);
    $prefDate   = sanitize_input($input['preferred_date'] ?? '');
    $center     = sanitize_input($input['center_name'] ?? '');
    $idType     = sanitize_input($input['id_proof_type'] ?? 'aadhaar');
    $idNum      = strtoupper(sanitize_input($input['id_proof_number'] ?? ''));
    $remarks    = sanitize_input($input['remarks'] ?? '');

    // Validation
    $allowedTypes = ['vaccination_dose_1', 'vaccination_dose_2', 'booster_precaution', 'rtpcr_test'];
    if (!in_array($regType, $allowedTypes, true)) {
        $errors['registration_type'] = 'Invalid appointment type selected.';
    }

    if (empty($prefDate)) {
        $errors['preferred_date'] = 'Appointment date is required.';
    } elseif ($prefDate < date('Y-m-d')) {
        $errors['preferred_date'] = 'Appointment date cannot be in the past.';
    }

    if (empty($center)) {
        $errors['center_name'] = 'Please select a health center.';
    }

    // Validate ID Proof with regex
    [$validId, $idErr] = Validator::validateIdProof($idType, $idNum);
    if (!$validId) {
        $errors['id_proof_number'] = $idErr;
    }

    if (!empty($errors)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Validation failed.', 'errors' => $errors]);
        exit;
    }

    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO registrations (user_id, registration_type, dose_number, preferred_date,
             center_name, id_proof_type, id_proof_number, status, remarks, created_at)
             VALUES (:uid, :type, :dose, :pdate, :center, :idtype, :idnum, 'confirmed', :remarks, NOW())"
        );
        $stmt->execute([
            ':uid'    => $currentUser['id'],
            ':type'   => $regType,
            ':dose'   => $doseNum,
            ':pdate'  => $prefDate,
            ':center' => $center,
            ':idtype' => $idType,
            ':idnum'  => $idNum,
            ':remarks' => $remarks
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Appointment confirmed successfully!',
            'id'      => (int)$pdo->lastInsertId()
        ]);
    } catch (Exception $ex) {
        error_log('[Appointment Error] ' . $ex->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
