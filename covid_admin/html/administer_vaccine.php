<?php
session_start();

$vaccine = $_GET['vaccine'] ?? '';

$pageTitle = 'Administer Vaccine';
include 'header.php';
?>

<div class="admin-shell">
<?php include 'sidebar.php'; ?>

<div class="admin-main">
<?php include 'navbar.php'; ?>

<main class="dashboard-content">
<div class="container-fluid px-3 px-lg-4 py-4">

<div class="page-heading">
    <div class="page-heading-copy">
        <span class="page-icon">💉</span>
        <div>
            <p class="eyebrow mb-1">Vaccination Process</p>
            <h1 class="h3 mb-1">Administer Vaccine</h1>
            <p class="text-muted mb-0">
                Record a vaccine administered to a patient.
            </p>
        </div>
    </div>
</div>

<div class="panel">

<form method="POST">

<div class="row g-3">

<div class="col-md-6">
    <label class="form-label">Patient Name *</label>
    <input type="text"
           class="form-control"
           placeholder="Enter patient name"
           required>
</div>

<div class="col-md-6">
    <label class="form-label">CNIC *</label>
    <input type="text"
           class="form-control"
           placeholder="42101-1234567-1"
           required>
</div>

<div class="col-md-6">
    <label class="form-label">Vaccine *</label>
    <input type="text"
           class="form-control"
           value="<?= htmlspecialchars($vaccine) ?>"
           readonly>
</div>

<div class="col-md-6">
    <label class="form-label">Dose Number *</label>
    <select class="form-select" required>
        <option value="">Select</option>
        <option>1st Dose</option>
        <option>2nd Dose</option>
        <option>Booster Dose</option>
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Vaccination Center *</label>
    <select class="form-select" required>
        <option>Aga Khan Hospital — Karachi</option>
        <option>Shaukat Khanum — Lahore</option>
        <option>Indus Hospital — Karachi</option>
        <option>Services Hospital — Lahore</option>
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Doctor *</label>
    <select class="form-select" required>
        <option>Dr. Ahmed Khan</option>
        <option>Dr. Sarah Ali</option>
        <option>Dr. Hassan Raza</option>
        <option>Dr. Ayesha Malik</option>
    </select>
</div>

<div class="col-md-6">
    <label class="form-label">Vaccination Date *</label>
    <input type="date"
           class="form-control"
           value="<?= date('Y-m-d') ?>"
           required>
</div>

<div class="col-md-6">
    <label class="form-label">Batch Number</label>
    <input type="text"
           class="form-control"
           placeholder="Batch ID">
</div>

<div class="col-12">
    <label class="form-label">Notes</label>
    <textarea class="form-control"
              rows="4"
              placeholder="Additional remarks"></textarea>
</div>

</div>

<hr>

<div class="d-flex justify-content-end gap-2">
    <a href="vaccines.php"
       class="btn btn-outline-secondary">
        Cancel
    </a>

    <button type="submit"
            class="btn btn-primary">
        <i class="bi bi-check-circle me-1"></i>
        Administer Vaccine
    </button>
</div>

</form>

</div>

</div>
</main>

<?php include 'footer.php'; ?>