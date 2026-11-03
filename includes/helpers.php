<?php
/**
 * Global Helper Functions
 * COVID-19 Information Portal
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Escape HTML output to prevent Cross-Site Scripting (XSS)
 *
 * @param mixed $value
 * @return string
 */
function e($value): string {
    if ($value === null) {
        return '';
    }
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Sanitize generic input string
 *
 * @param mixed $input
 * @return string
 */
function sanitize_input($input): string {
    if ($input === null) {
        return '';
    }
    // Remove null bytes and trim outer whitespace
    $clean = str_replace(chr(0), '', (string)$input);
    return trim($clean);
}

/**
 * Set a flash notification message in session
 *
 * @param string $type success|danger|warning|info
 * @param string $message
 */
function set_flash(string $type, string $message): void {
    $_SESSION['flash_message'] = [
        'type'    => $type,
        'message' => $message
    ];
}

/**
 * Check if a flash message is currently set
 *
 * @return bool
 */
function has_flash(): bool {
    return !empty($_SESSION['flash_message']);
}

/**
 * Retrieve and clear current flash notification
 *
 * @return array|null
 */
function get_flash(): ?array {
    if (has_flash()) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

/**
 * Render flash message as modern alert banner
 *
 * @return string
 */
function render_flash(): string {
    $flash = get_flash();
    if (!$flash) {
        return '';
    }

    $type = e($flash['type']);
    $msg = e($flash['message']);
    $icon = match($flash['type']) {
        'success' => '✓',
        'danger'  => '⚠',
        'warning' => '!',
        default   => 'ℹ'
    };

    return <<<HTML
    <div class="alert alert-{$type}" role="alert" id="systemAlert">
        <span class="alert-icon">{$icon}</span>
        <div class="alert-content">{$msg}</div>
        <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Close">&times;</button>
    </div>
HTML;
}

/**
 * Safe redirect to a URL
 *
 * @param string $url
 */
function redirect(string $url): void {
    header("Location: {$url}");
    exit();
}

/**
 * Format timestamp into human-readable format
 *
 * @param string $timestamp
 * @return string
 */
function format_date(string $timestamp): string {
    $time = strtotime($timestamp);
    if (!$time) {
        return 'N/A';
    }
    return date('M d, Y \a\t h:i A', $time);
}

/**
 * Relative time ago (e.g., '10 minutes ago')
 *
 * @param string $timestamp
 * @return string
 */
function time_ago(string $timestamp): string {
    $time = strtotime($timestamp);
    if (!$time) {
        return 'Recently';
    }
    $diff = time() - $time;
    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hr' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M d, Y', $time);
    }
}
