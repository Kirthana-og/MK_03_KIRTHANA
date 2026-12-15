<?php
use function Dfp40443\esc;
use function Dfp40443\ensure_authenticated;

require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';
ensure_authenticated();

$previousVisit = (string) filter_input(INPUT_COOKIE, 'last_visit');
$currentTimestamp = date('d/m/Y H:i');

setcookie('last_visit', $currentTimestamp, [
    'expires'  => time() + (30 * 86400),
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$displayName = (string) ($_SESSION['name'] ?? 'Pengguna');
$visitText = $previousVisit !== '' ? esc($previousVisit) : 'lawatan pertama';

$pageTitle = 'Papan Pemuka';
require __DIR__ . '/header.php';
?>
<h1 class="h3">Selamat datang, <?= esc($displayName) ?></h1>
<p>Lawatan terakhir: <?= $visitText ?></p>
<a href="logout.php" class="btn btn-outline-danger">Log Keluar</a>
<?php require __DIR__ . '/footer.php'; ?>