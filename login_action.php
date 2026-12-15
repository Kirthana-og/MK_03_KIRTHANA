<?php
use function Dfp40443\load_users;

require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: login.php');
    exit;
}

$submittedEmail = (string) filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$submittedPassword = (string) ($_POST['password'] ?? '');

try {
    $accountList = load_users(__DIR__ . '/users.php');
} catch (\RuntimeException $err) {
    error_log($err->getMessage());
    header('Location: login.php?error=system');
    exit;
}

$matchedUser = ($submittedEmail !== '' && isset($accountList[$submittedEmail]))
    ? $accountList[$submittedEmail]
    : null;

if ($matchedUser !== null && password_verify($submittedPassword, $matchedUser['hash'])) {
    session_regenerate_id(true);
    $_SESSION['is_authenticated'] = true;
    $_SESSION['name'] = $matchedUser['name'];
    $_SESSION['last_seen'] = time();

    header('Location: dashboard.php');
    exit;
}

header('Location: login.php?error=invalid');
exit;