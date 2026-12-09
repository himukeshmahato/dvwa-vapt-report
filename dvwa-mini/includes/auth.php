<?php
/**
 * Session management, authentication guard, and security level helpers.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.inc.php';

/**
 * Returns the active security level: 'low', 'medium', or 'high'.
 * Defaults to 'low' for beginner VAPT practice.
 */
function dvwa_get_security_level(): string
{
    $allowed = ['low', 'medium', 'high'];
    if (isset($_SESSION['security']) && in_array($_SESSION['security'], $allowed, true)) {
        return $_SESSION['security'];
    }
    $_SESSION['security'] = 'low';
    return 'low';
}

/**
 * Applies HTTP security headers ONLY on 'high' security.
 * On 'low' and 'medium', security headers are intentionally omitted
 * so learners can identify Bug 4 (Missing Security Headers) in Burp Suite.
 */
function dvwa_apply_headers(): void
{
    $level = dvwa_get_security_level();
    if ($level === 'high') {
        header('X-Frame-Options: DENY');
        header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'");
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: no-referrer');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    } else {
        // Explicitly disable legacy XSS auditor on Low/Medium for reflected XSS testing
        header('X-XSS-Protection: 0');
    }
}

/**
 * Computes relative URL prefix back to the app root (e.g., '' or '../../').
 */
function dvwa_base_path(int $depth = 0): string
{
    return str_repeat('../', $depth);
}

/**
 * Redirects unauthenticated users to login.php.
 */
function dvwa_require_login(int $depth = 0): void
{
    if (empty($_SESSION['logged_in']) || empty($_SESSION['username'])) {
        header('Location: ' . dvwa_base_path($depth) . 'login.php');
        exit;
    }
}

/**
 * Safely escapes HTML for UI elements (not used on intentionally vulnerable outputs).
 */
function h(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

dvwa_apply_headers();
