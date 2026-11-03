<?php
/**
 * API Endpoint: Get CSRF Token
 * COVID-19 Information Portal
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/csrf.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('X-Content-Type-Options: nosniff');

echo json_encode(['success' => true, 'token' => get_csrf_token()]);
