<?php
/**
 * Legacy-style connector kept for pages that do `include 'db.php'`.
 * Points at the same unified database as includes/config.php.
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
