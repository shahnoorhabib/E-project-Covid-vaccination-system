<?php
// ============================================================
// includes/auth.php
// Hospital login/session helpers.
// Each hospital account = one row in `hospitals` (email+password).
// A logged-in hospital can only see/edit ITS OWN record, doctors,
// vaccines, services, and appointments — never another hospital's.
// ============================================================
require_once __DIR__ . '/config.php';

// Is a hospital currently logged in?
function is_hospital_logged_in() {
    return isset($_SESSION['hospital_id']) && (int)$_SESSION['hospital_id'] > 0;
}

// The logged-in hospital's id (0 if none)
function current_hospital_id() {
    return is_hospital_logged_in() ? (int)$_SESSION['hospital_id'] : 0;
}

// Force login before continuing. Call at the top of any protected page.
function require_hospital_login() {
    if (!is_hospital_logged_in()) {
        setFlash('error', 'Please log in to your hospital account to continue.');
        redirect('login.php');
    }
}

// Fetch the logged-in hospital's own row, or null.
function current_hospital($conn) {
    $id = current_hospital_id();
    if (!$id) return null;
    $stmt = $conn->prepare("SELECT * FROM hospitals WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row;
}

// ------------------------------------------------------------
// Appointments table can come from another panel with different
// column names. We detect what's actually there once per request
// and map to the names our pages use, so we never assume a schema
// that might not exist.
// ------------------------------------------------------------
function get_appointment_columns($conn) {
    static $map = null;
    if ($map !== null) return $map;

    $cols = [];
    $res = $conn->query("SHOW COLUMNS FROM appointments");
    while ($res && $row = $res->fetch_assoc()) {
        $cols[] = $row['Field'];
    }

    // Preferred name => list of acceptable alternates seen across panels
    $candidates = [
        'id'                => ['id'],
        'hospital_id'       => ['hospital_id', 'hospitalid', 'hosp_id'],
        'doctor_id'         => ['doctor_id', 'doctorid'],
        'patient_name'      => ['patient_name', 'name', 'patient', 'full_name'],
        'patient_email'     => ['patient_email', 'email'],
        'patient_phone'     => ['patient_phone', 'phone', 'contact'],
        'appointment_date'  => ['appointment_date', 'date', 'appt_date', 'preferred_date'],
        'appointment_time'  => ['appointment_time', 'time', 'appt_time', 'preferred_time'],
        'reason'            => ['reason', 'notes', 'message', 'purpose'],
        'status'            => ['status'],
        'created_at'        => ['created_at', 'created', 'booked_at'],
    ];

    $map = [];
    foreach ($candidates as $key => $alts) {
        foreach ($alts as $alt) {
            if (in_array($alt, $cols, true)) { $map[$key] = $alt; break; }
        }
    }
    $map['_all_columns'] = $cols;
    return $map;
}

// Does the appointments table have a usable column for $key?
function appt_col($conn, $key) {
    $map = get_appointment_columns($conn);
    return $map[$key] ?? null;
}

// ------------------------------------------------------------
// Appointments in this database don't carry a direct hospital_id —
// a patient books a *vaccine*, and that vaccine belongs to a hospital
// (vaccines.hospital_id). So "appointments for my hospital" really
// means "appointments whose vaccine_id points to one of my vaccines".
// This helper returns a SQL condition that works either way: if a
// direct hospital_id column ever exists on appointments (e.g. a
// different install of this project) it's used directly; otherwise we
// fall back to the vaccine-based link, which matches this project's
// actual schema.
// ------------------------------------------------------------
function appt_hospital_condition($conn, $hospitalId, $alias = '') {
    $hospitalId = (int)$hospitalId;
    $prefix = $alias ? "$alias." : '';
    if (column_exists($conn, 'appointments', 'hospital_id')) {
        return "{$prefix}hospital_id = $hospitalId";
    }
    return "{$prefix}vaccine_id IN (SELECT id FROM vaccines WHERE hospital_id = $hospitalId)";
}

// Count of this hospital's appointments, optionally filtered by status.
function count_hospital_appointments($conn, $hospitalId, $status = null) {
    $where = appt_hospital_condition($conn, $hospitalId);
    $statusCol = appt_col($conn, 'status');
    if ($status && $statusCol) {
        $where .= " AND $statusCol = '" . $conn->real_escape_string($status) . "'";
    }
    $res = $conn->query("SELECT COUNT(*) FROM appointments WHERE $where");
    return $res ? (int)$res->fetch_row()[0] : 0;
}
