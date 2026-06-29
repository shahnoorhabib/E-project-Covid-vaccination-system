<?php
// Legacy entry point. Routes to the correct dashboard for the
// logged-in user's role (admin / hospital staff / patient).
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

switch ($_SESSION['role'] ?? '') {
    case 'admin':
        header("Location: covid_admin/html/index.php");
        break;
    case 'hospital':
    case 'doctor':
    case 'nurse':
    case 'receptionist':
        header("Location: hospital_panel/index.php");
        break;
    default:
        header("Location: Patient/index.php");
}
exit();
