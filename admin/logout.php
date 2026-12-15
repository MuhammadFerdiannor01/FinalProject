<?php
require_once '../includes/fungsi.php';

mulai_session();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $_SESSION = [];
    session_destroy();
}
header('Location: login.php');
exit;
