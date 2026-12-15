<?php
use function Dfp40443\end_session;

require_once __DIR__ . '/session_guard.php';

end_session();
header('Location: login.php');
exit;