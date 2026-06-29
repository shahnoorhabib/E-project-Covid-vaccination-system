<?php
require_once 'includes/auth.php';
require_hospital_login();

$id = current_hospital_id();
$h  = $conn->query("SELECT * FROM hospitals WHERE id=$id")->fetch_assoc();
$pageTitle = 'Patient Appointments';

// This database links an appointment to a hospital through the vaccine
// that was booked (vaccines.hospital_id), not a direct column on
// appointments — appt_hospital_condition() handles either case.
$hidCondition = appt_hospital_condition($conn, $id, 'a');

// Handle accept / reject action. The `status` column is a strict ENUM
// ('Pending','Scheduled','Completed','Cancelled','No-Show'), so we must
// use one of those exact values — not arbitrary strings.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $apptId    = (int)($_POST['appt_id'] ?? 0);
    $action    = $_POST['action'] ?? '';
    $newStatus = $action === 'accept' ? 'Scheduled' : ($action === 'reject' ? 'Cancelled' : null);

    if ($apptId && $newStatus) {
        // Make sure this appointment actually belongs to the logged-in hospital
        $check = $conn->query("SELECT a.id FROM appointments a WHERE a.id=$apptId AND $hidCondition");
        if ($check && $check->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=?");
            $stmt->bind_param('si', $newStatus, $apptId);
            $stmt->execute();
            $stmt->close();
            setFlash('success', 'Appointment ' . ($newStatus === 'Scheduled' ? 'accepted' : 'rejected') . '.');
        } else {
            setFlash('error', 'Appointment not found or does not belong to your hospital.');
        }
        redirect('appointments.php');
    }
}

// Filter
$filterStatus = $_GET['status'] ?? '';
$where = "WHERE $hidCondition";
if ($filterStatus) {
    $where .= " AND a.status='" . $conn->real_escape_string($filterStatus) . "'";
}

$appointments = $conn->query("
    SELECT a.*,
           v.vaccine_name,
           COALESCE(CONCAT(p.first_name,' ',p.last_name), a.full_name) AS display_name,
           COALESCE(p.email, a.email) AS display_email,
           COALESCE(p.phone, a.phone) AS display_phone
    FROM appointments a
    LEFT JOIN vaccines v ON v.id = a.vaccine_id
    LEFT JOIN patients p ON p.id = a.patient_id
    $where
    ORDER BY a.created_at DESC
");

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-calendar-check me-3"></i>Patient Appointments</h1>
        <p>Review and respond to appointment requests for <?=htmlspecialchars($h['name'])?></p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="my_profile.php">My Profile</a></li>
                <li class="breadcrumb-item active">Appointments</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <?php getFlash(); ?>

    <!-- FILTER -->
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex gap-2 flex-wrap align-items-end">
            <form method="GET" class="d-flex gap-2 flex-wrap">
                <select name="status" class="form-select" onchange="this.form.submit()" style="max-width:220px;">
                    <option value="">All Statuses</option>
                    <?php foreach (['Pending','Scheduled','Completed','Cancelled','No-Show'] as $s): ?>
                    <option value="<?=$s?>" <?=$filterStatus==$s?'selected':''?>><?=$s?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            <a href="appointments.php" class="btn btn-outline-secondary btn-sm">Clear Filter</a>
        </div>
    </div>

    <?php if (!$appointments || $appointments->num_rows == 0): ?>
    <div class="text-center py-5">
        <div style="font-size:4rem;">📅</div>
        <h4 class="mt-3">No appointment requests<?=$filterStatus?' with this status':''?></h4>
        <p class="text-muted">Patient appointment requests for your hospital will show up here.</p>
    </div>
    <?php else: ?>
    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Contact</th>
                            <th>Vaccine</th>
                            <th>Requested Date/Time</th>
                            <th>Notes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($a = $appointments->fetch_assoc()):
                            $status = $a['status'];
                            $pillClass = match($status) {
                                'Scheduled', 'Completed' => 'pill-active',
                                'Cancelled', 'No-Show'   => 'pill-inactive',
                                default                  => 'pill-leave',
                            };
                        ?>
                        <tr>
                            <td>
                                <div style="font-weight:600;font-size:0.88rem;"><?=htmlspecialchars($a['display_name'] ?: 'N/A')?></div>
                                <?php if ($a['cnic']): ?><div style="font-size:0.75rem;color:#888;"><?=htmlspecialchars($a['cnic'])?></div><?php endif; ?>
                            </td>
                            <td style="font-size:0.82rem;">
                                <?php if ($a['display_email']): ?><div><i class="bi bi-envelope me-1 text-pink"></i><?=htmlspecialchars($a['display_email'])?></div><?php endif; ?>
                                <?php if ($a['display_phone']): ?><div><i class="bi bi-telephone me-1 text-pink"></i><?=htmlspecialchars($a['display_phone'])?></div><?php endif; ?>
                            </td>
                            <td style="font-size:0.85rem;"><?=htmlspecialchars($a['vaccine_name'] ?: '—')?><?php if($a['dose_number']): ?> <span class="text-muted">(Dose <?=$a['dose_number']?>)</span><?php endif; ?></td>
                            <td style="font-size:0.85rem;">
                                <?php if ($a['appt_date']): ?><?=date('d M Y', strtotime($a['appt_date']))?><?php endif; ?>
                                <?php if ($a['appt_time']): ?> &nbsp;<?=date('h:i A', strtotime($a['appt_time']))?><?php endif; ?>
                            </td>
                            <td style="font-size:0.83rem;max-width:200px;"><?=htmlspecialchars($a['notes'] ?? '')?></td>
                            <td><span class="pill <?=$pillClass?>"><?=htmlspecialchars($status)?></span></td>
                            <td>
                                <?php if ($status === 'Pending'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="appt_id" value="<?=$a['id']?>">
                                    <button type="submit" name="action" value="accept" class="btn btn-sm btn-blue me-1" style="padding:3px 10px;"><i class="bi bi-check-lg"></i> Accept</button>
                                    <button type="submit" name="action" value="reject" class="btn btn-sm" style="background:#ffeaea;color:#c62828;border-radius:6px;padding:3px 10px;"><i class="bi bi-x-lg"></i> Reject</button>
                                </form>
                                <?php else: ?>
                                <span class="text-muted" style="font-size:0.78rem;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
