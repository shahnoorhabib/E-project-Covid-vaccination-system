<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-dark bg-primary">
<div class="container">

<span class="navbar-brand">
COVID Vaccination Portal
</span>

<a href="logout.php"
class="btn btn-light">
Logout
</a>

</div>
</nav>

<div class="container mt-5">

<div class="card p-5 shadow">

<h2>
Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?>
</h2>

<p>
You have successfully logged into the COVID Vaccination System.
Your role: <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>
</p>

<a href="Patient/index.php" class="btn btn-primary me-2">Go to Patient Portal</a>
<?php if (in_array($_SESSION['role'], ['hospital','doctor','nurse','receptionist'])): ?>
<a href="hospital_panel/index.php" class="btn btn-secondary me-2">Go to Hospital Panel</a>
<?php endif; ?>
<?php if ($_SESSION['role'] === 'admin'): ?>
<a href="covid_admin/html/index.php" class="btn btn-dark">Go to Admin Dashboard</a>
<?php endif; ?>

</div>

</div>

</body>
</html>
