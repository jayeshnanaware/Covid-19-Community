<?php
/**
 * API Endpoint: Get Current Session & User Info
 * COVID-19 Information Portal
 * Returns: JSON { success, user }
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('X-Content-Type-Options: nosniff');

$user = current_user();

if ($user) {
    echo json_encode([
        'success' => true,
        'user' => [
            'id'     => $user['id'],
            'name'   => $user['name'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'gender' => $user['gender'],
            'phone'  => $user['phone']
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'user' => null]);
}
