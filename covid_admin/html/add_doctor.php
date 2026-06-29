<?php
/**
 * Handles the "Add Doctor" form submission from doctors.php.
 * Inserts a new row into the doctors table and (optionally)
 * stores an uploaded photo under /uploads/doctors/.
 */

require 'db.php'; // provides $conn (mysqli)

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: doctors.php');
    exit;
}

// --- Collect + sanitize form fields ---
$hospital_id      = isset($_POST['hospital_id']) ? (int)$_POST['hospital_id'] : 0;
$name             = trim($_POST['name'] ?? '');
$email            = trim($_POST['email'] ?? '');
$phone            = trim($_POST['phone'] ?? '');
$specialization   = trim($_POST['specialization'] ?? '');
$qualification    = trim($_POST['qualification'] ?? '');
$experience_years = isset($_POST['experience_years']) ? (int)$_POST['experience_years'] : 0;
$gender           = $_POST['gender'] ?? 'Male';
$status           = $_POST['status'] ?? 'Active';
$joining_date     = trim($_POST['joining_date'] ?? '');
$bio              = trim($_POST['bio'] ?? '');

// Basic required-field validation (mirrors the * fields in the modal)
$errors = [];
if ($hospital_id <= 0)            $errors[] = 'Hospital is required.';
if ($name === '')                 $errors[] = 'Full name is required.';
if ($email === '')                $errors[] = 'Email is required.';
if ($phone === '')                $errors[] = 'Phone is required.';
if ($specialization === '')       $errors[] = 'Specialization is required.';
if (!in_array($gender, ['Male', 'Female', 'Other'], true))            $errors[] = 'Invalid gender.';
if (!in_array($status, ['Active', 'Inactive', 'On Leave'], true))     $errors[] = 'Invalid status.';

// joining_date is optional in the schema; only validate format if provided
if ($joining_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $joining_date)) {
    $errors[] = 'Joining date must be a valid date.';
}

if (!empty($errors)) {
    $_SESSION['doctor_form_errors'] = $errors;
    header('Location: doctors.php');
    exit;
}

// --- Handle photo upload (optional) ---
$photoFileName = null;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/uploads/doctors/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $origName   = $_FILES['photo']['name'];
    $ext        = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    if (in_array($ext, $allowedExt, true)) {
        // Basic MIME check to avoid disguised file types
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $_FILES['photo']['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($mimeType, $allowedMimes, true)) {
            $photoFileName = 'doc_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destination   = $uploadDir . $photoFileName;
            move_uploaded_file($_FILES['photo']['tmp_name'], $destination);
        }
    }
    // Silently skip the photo if the type is invalid; doctor is still saved.
}

// --- Insert into the doctors table ---
$sql = "INSERT INTO doctors
            (hospital_id, name, email, phone, specialization, qualification,
             experience_years, gender, status, joining_date, photo, bio)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    $_SESSION['doctor_form_errors'] = ['Database error: ' . mysqli_error($conn)];
    header('Location: doctors.php');
    exit;
}

// joining_date is nullable in the schema
$joiningDateParam = $joining_date !== '' ? $joining_date : null;

mysqli_stmt_bind_param(
    $stmt,
    'isssssisssss',
    $hospital_id,
    $name,
    $email,
    $phone,
    $specialization,
    $qualification,
    $experience_years,
    $gender,
    $status,
    $joiningDateParam,
    $photoFileName,
    $bio
);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['doctor_form_success'] = 'Doctor added successfully.';
} else {
    // email has a UNIQUE key — surface a friendly message on duplicate
    if (mysqli_errno($conn) === 1062) {
        $_SESSION['doctor_form_errors'] = ['A doctor with this email already exists.'];
    } else {
        $_SESSION['doctor_form_errors'] = ['Failed to add doctor: ' . mysqli_stmt_error($stmt)];
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header('Location: doctors.php');
exit;
