<?php
// ============================================================
// DATABASE CONFIGURATION — VacciPortal
// Connects to the SAME unified database used by every panel.
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vaccinationsystem');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('<div style="margin:30px;background:#ffeaea;border:2px solid #e91e8c;border-radius:12px;padding:20px;font-family:sans-serif;"><h3 style="color:#e91e8c;">Database Error</h3><p>'.$conn->connect_error.'</p></div>');
}
$conn->set_charset('utf8mb4');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function clean($c, $v) {
    return htmlspecialchars(strip_tags(mysqli_real_escape_string($c, trim($v))));
}
function redirect($u) {
    header("Location: $u");
    exit();
}
function setFlash($t, $m) {
    $_SESSION['flash'] = [$t, $m];
}
function getFlash() {
    if (!isset($_SESSION['flash'])) return '';
    [$t, $m] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $col = $t === 'success' ? 'background:#e6f9f0;color:#1a7a4a;border-left:4px solid #1a7a4a'
         : ($t === 'error' ? 'background:#ffeaea;color:#c62828;border-left:4px solid #c62828'
         : 'background:#e3f0ff;color:#0d47a1;border-left:4px solid #0d47a1');
    return "<div style='$col;border-radius:10px;padding:12px 18px;margin-bottom:20px;font-size:.9rem;font-weight:600;'>$m</div>";
}

/**
 * Returns the logged-in patient's id from session, or null.
 * Centralizes "who is the current patient" logic so pages stop
 * hardcoding $patient_id = 1.
 */
function currentPatientId() {
    return $_SESSION['patient_id'] ?? null;
}
?>
