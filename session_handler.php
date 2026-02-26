<?php
// session_handler.php - Fixed for Vercel serverless environment

// Use native PHP sessions for Vercel
// In serverless, we use cookie-based sessions

if (session_status() === PHP_SESSION_NONE) {
    // Configure session for serverless environment
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
    ini_set('session.use_strict_mode', 1);
    
    session_start();
}

// Simple session helper functions for compatibility
function setSession($key, $value) {
    $_SESSION[$key] = $value;
}

function getSession($key, $default = null) {
    return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
}

function destroySession() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_unset();
        session_destroy();
    }
}
?>
