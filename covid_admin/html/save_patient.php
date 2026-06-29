<?php
/**
 * save_patient.php
 * Handles POST from add-patient.php (AJAX fetch).
 * Inserts patient + optional vaccination record into the database.
 */

require 'db.php'; // provides $conn

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// --- Collect & sanitize ---
$first_name   = trim($_POST['first_name']   ?? '');
$last_name    = trim($_POST['last_name']    ?? '');
$cnic         = trim($_POST['cnic']         ?? '');
$dob          = trim($_POST['dob']          ?? '');
$gender       = trim($_POST['gender']       ?? '');
$phone        = trim($_POST['phone']        ?? '');
$email        = trim($_POST['email']        ?? '');
$city         = trim($_POST['city']         ?? '');
$blood_group  = trim($_POST['blood_group']  ?? '');
$address      = trim($_POST['address']      ?? '');
$conditions   = trim($_POST['conditions']   ?? '');

// Vaccination (optional)
$vaccine_type        = trim($_POST['vaccine_type']        ?? '');
$dose_number         = trim($_POST['dose_number']         ?? '');
$dose_date           = trim($_POST['dose_date']           ?? '');
$vaccination_center  = trim($_POST['vaccination_center']  ?? '');
$doctor              = trim($_POST['doctor']              ?? '');

// --- Basic validation ---
$errors = [];
if ($first_name === '')  $errors[] = 'First name is required.';
if ($cnic === '')        $errors[] = 'CNIC is required.';
if ($dob === '')         $errors[] = 'Date of birth is required.';
if ($gender === '')      $errors[] = 'Gender is required.';
if ($phone === '')       $errors[] = 'Phone number is required.';
if ($city === '')        $errors[] = 'City is required.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// --- Insert patient ---
$sql = "INSERT INTO patients
            (first_name, last_name, cnic, dob, gender, phone, email,
             city, blood_group, address, conditions)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'DB error: ' . mysqli_error($conn)]);
    exit;
}

mysqli_stmt_bind_param(
    $stmt, 'sssssssssss',
    $first_name, $last_name, $cnic, $dob, $gender,
    $phone, $email, $city, $blood_group, $address, $conditions
);

if (!mysqli_stmt_execute($stmt)) {
    // Duplicate CNIC?
    if (mysqli_errno($conn) === 1062) {
        echo json_encode(['success' => false, 'message' => 'A patient with this CNIC already exists.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save patient: ' . mysqli_stmt_error($stmt)]);
    }
    mysqli_stmt_close($stmt);
    exit;
}

$patient_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// --- Insert vaccination record if vaccine info was provided ---
if ($vaccine_type !== '' && $dose_number !== '') {
    $dose_date_val = $dose_date !== '' ? $dose_date : null;

    $vsql = "INSERT INTO vaccinations
                 (patient_id, vaccine_type, dose_number, dose_date, vaccination_center, doctor)
             VALUES (?, ?, ?, ?, ?, ?)";
    $vstmt = mysqli_prepare($conn, $vsql);
    if ($vstmt) {
        mysqli_stmt_bind_param(
            $vstmt, 'isssss',
            $patient_id, $vaccine_type, $dose_number,
            $dose_date_val, $vaccination_center, $doctor
        );
        mysqli_stmt_execute($vstmt);
        mysqli_stmt_close($vstmt);
    }
}

mysqli_close($conn);

echo json_encode([
    'success' => true,
    'message' => 'Patient registered successfully!',
    'patient_id' => $patient_id
]);
