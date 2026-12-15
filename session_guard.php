<?php
namespace Dfp40443;

const TIMEOUT = 900; // 15-minute idle timeout
date_default_timezone_set('Asia/Kuala_Lumpur');

// Configure cookie flags before starting session
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

/**
 * Clear session data and remove session cookie.
 */
function end_session(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,
            'path'     => $params['path'] ?: '/',
            'domain'   => $params['domain'] ?? '',
            'secure'   => (bool) $params['secure'],
            'httponly' => (bool) $params['httponly'],
            'samesite' => $params['samesite'] ?: 'Lax',
        ]);
    }

    session_destroy();
}

/**
 * Guard protected pages against guests and expired sessions.
 */
function ensure_authenticated(): void
{
    $isLoggedIn = ($_SESSION['is_authenticated'] ?? false) === true;
    if (!$isLoggedIn) {
        header('Location: login.php?error=login');
        exit;
    }

    $lastSeen = $_SESSION['last_seen'] ?? 0;
    if ((time() - $lastSeen) > TIMEOUT) {
        end_session();
        header('Location: login.php?error=timeout');
        exit;
    }

    $_SESSION['last_seen'] = time();
}