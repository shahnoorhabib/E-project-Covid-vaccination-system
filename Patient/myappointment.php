<?php
require_once 'includes/config.php';
$pageTitle = 'My Appointments';

// Use the logged-in patient if available, otherwise fall back to the
// first seeded patient so the page still demos correctly out of the box.
$patient_id = currentPatientId() ?? 1;

$query = $conn->query("
    SELECT a.*, v.name AS vaccine_name, c.name AS centre_name
    FROM appointments a
    LEFT JOIN vaccines v ON v.id = a.vaccine_id
    LEFT JOIN centres  c ON c.id = a.centre_id
    WHERE a.patient_id = $patient_id
    ORDER BY a.appt_date DESC
");

include 'header.php';
?>

<div class="hero-v1 mini"><div class="container position-relative" style="z-index:2;"><div class="row"><div class="col-lg-8"><span class="subheading">Your Bookings</span><h1 class="heading">My Appointments</h1></div></div></div></div>

<div class="site-section" style="background:#fff;padding:60px 0;">
  <div class="container">

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>Vaccine</th>
                <th>Centre</th>
                <th>Dose</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($query && $query->num_rows > 0): while ($row = $query->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['vaccine_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['centre_name'] ?? '—') ?></td>
                <td><?= (int)$row['dose_number'] ?></td>
                <td><?= htmlspecialchars($row['appt_date']) ?></td>
                <td><?= htmlspecialchars($row['appt_time'] ?? '—') ?></td>
                <td><span class="badge bg-<?= $row['status']==='Completed'?'success':($row['status']==='Cancelled'?'danger':'info') ?>"><?= htmlspecialchars($row['status']) ?></span></td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No appointments found. <a href="book-appointment.php">Book one now</a>.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
