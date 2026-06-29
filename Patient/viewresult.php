<?php
require_once 'includes/config.php';
$pageTitle = 'Vaccination History';

// NOTE: earlier versions of this page queried a non-existent
// `covid_results` table. There is no COVID test-result data anywhere
// in this system, so this page now shows the patient's real
// vaccination dose history instead, which is what the app actually
// tracks.
$patient_id = currentPatientId() ?? 1;

$stmt = $conn->prepare("
    SELECT vac.*, v.name AS vaccine_name, c.name AS centre_name
    FROM vaccinations vac
    LEFT JOIN vaccines v ON v.id = vac.vaccine_id
    LEFT JOIN centres  c ON c.id = vac.centre_id
    WHERE vac.patient_id = ?
    ORDER BY vac.date_given DESC
");
$stmt->bind_param('i', $patient_id);
$stmt->execute();
$query = $stmt->get_result();

include 'header.php';
?>

<div class="hero-v1 mini"><div class="container position-relative" style="z-index:2;"><div class="row"><div class="col-lg-8"><span class="subheading">Records</span><h1 class="heading">Vaccination History</h1></div></div></div></div>

<div class="site-section" style="background:#fff;padding:60px 0;">
  <div class="container">

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Date Given</th>
                <th>Vaccine</th>
                <th>Dose #</th>
                <th>Centre</th>
                <th>Certificate No.</th>
                <th>Next Dose Due</th>
            </tr>
        </thead>

        <tbody>
        <?php if ($query && $query->num_rows > 0): while ($row = $query->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['date_given']) ?></td>
                <td><?= htmlspecialchars($row['vaccine_name'] ?? '—') ?></td>
                <td><?= (int)$row['dose_number'] ?></td>
                <td><?= htmlspecialchars($row['centre_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['certificate_no'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['next_dose_date'] ?? '—') ?></td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No vaccination records found yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
