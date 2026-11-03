<?php
/**
 * Application Configuration
 * COVID-19 Information Portal
 */

// Prevent direct access if needed, or define system constants
if (!defined('APP_INIT')) {
    define('APP_INIT', true);
}

/**
 * Lightweight .env file parser & loader
 * Reads KEY=VALUE pairs, strips surrounding quotes, and populates putenv(), $_ENV, $_SERVER
 */
if (!function_exists('load_env_file')) {
    function load_env_file(?string $path = null): void {
        $filePath = $path ?? (dirname(__DIR__) . '/.env');
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return;
        }
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || str_starts_with($line, ';')) {
                continue;
            }
            if (str_contains($line, '=')) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                if (
                    (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                    (str_starts_with($value, "'") && str_ends_with($value, "'"))
                ) {
                    $value = substr($value, 1, -1);
                }
                if ($key !== '') {
                    putenv("$key=$value");
                    $_ENV[$key] = $value;
                    $_SERVER[$key] = $value;
                }
            }
        }
    }
}

// Automatically load .env
load_env_file();

// Environment & Debugging (Set to false in production)
define('APP_DEBUG', true);
define('APP_NAME', 'COVID-19 Information Portal');
define('APP_VERSION', '1.0.0');
define('APP_AUTHOR', 'COVID-19 Public Health Portal');

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    // Configure session cookie parameters securely
    $cookieParams = [
        'lifetime' => 0,              // Session expires when browser closes
        'path'     => '/',
        'domain'   => '',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,           // Mitigate XSS cookie theft
        'samesite' => 'Lax'           // Protect against CSRF
    ];
    session_set_cookie_params($cookieParams);
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Base URL helper
function base_url($path = '') {
    // Determine the base URL dynamically based on script path
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Find directory where index.php is located
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    // Normalize if running inside /pages/ or root
    if (substr($scriptDir, -6) === '/pages') {
        $baseDir = dirname($scriptDir);
    } else {
        $baseDir = $scriptDir;
    }
    $baseDir = rtrim($baseDir, '/\\');
    
    $cleanPath = ltrim($path, '/');
    return ($baseDir === '' || $baseDir === '/')
        ? $protocol . $host . '/' . $cleanPath
        : $protocol . $host . $baseDir . '/' . $cleanPath;
}

// Helper to determine active navigation item
function is_active($pageName) {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return ($current === $pageName) ? 'active' : '';
}
