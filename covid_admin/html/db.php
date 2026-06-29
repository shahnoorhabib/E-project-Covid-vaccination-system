<?php
/**
 * VaxSystem — Unified Database Connection
 * Used directly by root-level pages. All three panels
 * (covid_admin, hospital_panel, VacciPortal) connect to this
 * SAME single database: vaxsystem.
 */

$host     = "localhost";
$user     = "root";
$password = "";
$database = "vaccinationsystem";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
