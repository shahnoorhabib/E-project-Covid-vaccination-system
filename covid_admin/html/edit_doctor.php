<?php
/**
 * Handles the "Edit Doctor" form submission from doctors.php.
 * Updates an existing row in the doctors table. A new photo
 * upload is required on every edit (existing photo is replaced).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php'; // provides $conn (mysqli)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: doctors.php');
    exit;
}

// --- Collect + sanitize form fields ---
$id               = isset($_POST['id']) ? (int)$_POST['id'] : 0;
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

// --- Validation ---
$errors = [];
if ($id <= 0)                      $errors[] = 'Invalid doctor record.';
if ($hospital_id <= 0)             $errors[] = 'Hospital is required.';
if ($name === '')                  $errors[] = 'Full name is required.';
if ($email === '')                 $errors[] = 'Email is required.';
if ($phone === '')                 $errors[] = 'Phone is required.';
if ($specialization === '')        $errors[] = 'Specialization is required.';
if (!in_array($gender, ['Male', 'Female', 'Other'], true))         $errors[] = 'Invalid gender.';
if (!in_array($status, ['Active', 'Inactive', 'On Leave'], true))  $errors[] = 'Invalid status.';
if ($joining_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $joining_date)) {
    $errors[] = 'Joining date must be a valid date.';
}

// Photo is required on every edit, per product decision
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'A photo is required when editing a doctor.';
} elseif ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'Photo upload failed. Please try again.';
}

if (!empty($errors)) {
    $_SESSION['doctor_form_errors'] = $errors;
    header('Location: doctors.php');
    exit;
}

// --- Handle photo upload (required, replaces existing) ---
$photoFileName = null;
$uploadDir = __DIR__ . '/uploads/doctors/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$allowedExt   = ['jpg', 'jpeg', 'png', 'webp'];
$allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

$origName = $_FILES['photo']['name'];
$ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExt, true)) {
    $_SESSION['doctor_form_errors'] = ['Photo must be a JPG, PNG, or WEBP file.'];
    header('Location: doctors.php');
    exit;
}

$finfo    = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $_FILES['photo']['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedMimes, true)) {
    $_SESSION['doctor_form_errors'] = ['Photo file type is not valid.'];
    header('Location: doctors.php');
    exit;
}

// Look up the old photo so we can delete it after a successful update
$oldPhoto = null;
$lookup = mysqli_prepare($conn, "SELECT photo FROM doctors WHERE id = ?");
mysqli_stmt_bind_param($lookup, 'i', $id);
mysqli_stmt_execute($lookup);
mysqli_stmt_bind_result($lookup, $oldPhoto);
mysqli_stmt_fetch($lookup);
mysqli_stmt_close($lookup);

$photoFileName = 'doc_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$destination   = $uploadDir . $photoFileName;
move_uploaded_file($_FILES['photo']['tmp_name'], $destination);

// --- Update the doctors table ---
$sql = "UPDATE doctors SET
            hospital_id = ?, name = ?, email = ?, phone = ?, specialization = ?,
            qualification = ?, experience_years = ?, gender = ?, status = ?,
            joining_date = ?, photo = ?, bio = ?
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    $_SESSION['doctor_form_errors'] = ['Database error: ' . mysqli_error($conn)];
    header('Location: doctors.php');
    exit;
}

$joiningDateParam = $joining_date !== '' ? $joining_date : null;

mysqli_stmt_bind_param(
    $stmt,
    'isssssisssssi',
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
    $bio,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    // Delete the old photo file now that the new one is saved and linked
    if ($oldPhoto && file_exists($uploadDir . $oldPhoto)) {
        unlink($uploadDir . $oldPhoto);
    }
    $_SESSION['doctor_form_success'] = 'Doctor updated successfully.';
} else {
    // Roll back the just-uploaded file since the update failed
    if (file_exists($destination)) {
        unlink($destination);
    }
    if (mysqli_errno($conn) === 1062) {
        $_SESSION['doctor_form_errors'] = ['Another doctor with this email already exists.'];
    } else {
        $_SESSION['doctor_form_errors'] = ['Failed to update doctor: ' . mysqli_stmt_error($stmt)];
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header('Location: doctors.php');
exit;
