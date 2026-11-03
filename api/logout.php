<?php
/**
 * API Endpoint: Logout / Session Destroy
 * COVID-19 Information Portal
 * Method: POST
 * Returns: JSON { success, message }
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json');

logout_user();

echo json_encode(['success' => true, 'message' => 'Logged out successfully. Have a safe day!']);
