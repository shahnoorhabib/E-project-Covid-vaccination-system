<?php
// ============================================================
// DATABASE CONFIGURATION — Hospital Panel
// Connects to the SAME unified database used by every panel.
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Change to your MySQL username
define('DB_PASS', '');            // Change to your MySQL password
define('DB_NAME', 'vaccinationsystem');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die('<div style="background:#fff0f0;border:1px solid #e53e3e;padding:20px;margin:20px;border-radius:8px;font-family:sans-serif;">
        <h3 style="color:#e53e3e;">❌ Database Connection Failed</h3>
        <p>' . $conn->connect_error . '</p>
        <p>Please check your database credentials in <strong>includes/config.php</strong></p>
    </div>');
}

$conn->set_charset("utf8mb4");

// ============================================================
// SAFE AUTO-MIGRATION
// This panel now requires hospitals to log in. The "hospitals"
// table is shared with other panels, so we only ADD columns/
// tables that are missing — nothing here ever drops or rewrites
// existing data, so other panels keep working untouched.
// ============================================================
function column_exists($conn, $table, $column) {
    $table  = $conn->real_escape_string($table);
    $column = $conn->real_escape_string($column);
    $res = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $res && $res->num_rows > 0;
}

function table_exists($conn, $table) {
    $table = $conn->real_escape_string($table);
    $res = $conn->query("SHOW TABLES LIKE '$table'");
    return $res && $res->num_rows > 0;
}

function run_safe_migrations($conn) {
    // 1) Hospitals need a password to log in. Add the column if it's missing.
    if (!column_exists($conn, 'hospitals', 'password')) {
        $conn->query("ALTER TABLE hospitals ADD COLUMN password VARCHAR(255) NULL AFTER email");
    }

    // 2) Appointments table — only create it if no panel has already made one.
    //    If it already exists (e.g. from a patient panel), we leave its
    //    structure exactly as-is and adapt our queries to whatever columns
    //    it actually has (see get_appointment_columns() in includes/auth.php).
    if (!table_exists($conn, 'appointments')) {
        $conn->query("
            CREATE TABLE appointments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                hospital_id INT NOT NULL,
                doctor_id INT NULL,
                patient_name VARCHAR(150) NOT NULL,
                patient_email VARCHAR(150) NULL,
                patient_phone VARCHAR(30) NULL,
                appointment_date DATE NULL,
                appointment_time TIME NULL,
                reason VARCHAR(255) NULL,
                status VARCHAR(20) NOT NULL DEFAULT 'Pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX (hospital_id)
            )
        ");
    }

    // 3) Patients can be registered by a specific hospital. The shared
    //    `patients` table predates this panel and has no hospital link,
    //    so we add a nullable column — existing/legacy patients (added by
    //    other panels) simply won't belong to any hospital and won't show
    //    up here, but every panel keeps working exactly as before.
    if (table_exists($conn, 'patients') && !column_exists($conn, 'patients', 'hospital_id')) {
        $conn->query("ALTER TABLE patients ADD COLUMN hospital_id INT NULL AFTER id");
        $conn->query("ALTER TABLE patients ADD INDEX (hospital_id)");
    }
}
run_safe_migrations($conn);

// Helper: sanitize input
function clean($conn, $data) {
    return htmlspecialchars(strip_tags(mysqli_real_escape_string($conn, trim($data))));
}

// Helper: redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper: flash message
function setFlash($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $cls = $f['type'] === 'success' ? 'alert-success' : ($f['type'] === 'error' ? 'alert-danger' : 'alert-info');
        $icon = $f['type'] === 'success' ? '✅' : ($f['type'] === 'error' ? '❌' : 'ℹ️');
        echo "<div class='alert $cls alert-dismissible fade show' role='alert'>
                $icon {$f['msg']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
