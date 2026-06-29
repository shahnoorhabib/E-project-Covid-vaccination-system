<?php
require_once 'includes/auth.php';
require_hospital_login();

$id = current_hospital_id();
$h  = $conn->query("SELECT * FROM hospitals WHERE id=$id")->fetch_assoc();
$pageTitle = 'My Patients';

$search = isset($_GET['search']) ? clean($conn, $_GET['search']) : '';

// Build search condition
$searchCond = '';
if ($search) {
    $searchCond = " AND (first_name LIKE '%$search%'
                     OR last_name  LIKE '%$search%'
                     OR cnic       LIKE '%$search%'
                     OR phone      LIKE '%$search%')";
}

// Show patients that belong to this hospital in ANY of three ways:
//   1. Directly assigned (hospital panel added them)
//   2. Booked an appointment with one of this hospital's vaccines
//   3. Have a vaccination record with one of this hospital's vaccines
$patients = $conn->query("
    SELECT DISTINCT p.*
    FROM patients p
    WHERE (
        p.hospital_id = $id
        OR p.id IN (
            SELECT a.patient_id
            FROM appointments a
            JOIN vaccines v ON v.id = a.vaccine_id
            WHERE v.hospital_id = $id
              AND a.patient_id IS NOT NULL
        )
        OR p.id IN (
            SELECT va.patient_id
            FROM vaccinations va
            JOIN vaccines v ON v.id = va.vaccine_id
            WHERE v.hospital_id = $id
        )
    )
    $searchCond
    ORDER BY p.registered_at DESC
");

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-people me-3"></i>My Patients</h1>
        <p>Patients registered with <?=htmlspecialchars($h['name'])?></p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="my_profile.php">My Profile</a></li>
                <li class="breadcrumb-item active">Patients</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <?php getFlash(); ?>

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <form method="GET" class="d-flex gap-2">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Name, CNIC, phone..." value="<?=htmlspecialchars($search)?>">
            </div>
            <button type="submit" class="btn btn-pink"><i class="bi bi-funnel me-1"></i>Search</button>
            <?php if ($search): ?><a href="patients.php" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a><?php endif; ?>
        </form>
        <a href="add_patient.php" class="btn btn-blue"><i class="bi bi-person-plus me-2"></i>Add Patient</a>
    </div>

    <?php if ($patients->num_rows == 0): ?>
    <div class="text-center py-5">
        <div style="font-size:4rem;">🧑‍🤝‍🧑</div>
        <h4 class="mt-3">No patients found</h4>
        <p class="text-muted">Patients you register will show up here.</p>
    </div>
    <?php else: ?>
    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>CNIC</th>
                            <th>Gender</th>
                            <th>Contact</th>
                            <th>City</th>
                            <th>Blood Group</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = $patients->fetch_assoc()): ?>
                        <tr>
                            <td style="font-weight:600;font-size:0.88rem;"><?=htmlspecialchars($p['first_name'].' '.$p['last_name'])?></td>
                            <td style="font-size:0.83rem;"><?=htmlspecialchars($p['cnic'])?></td>
                            <td style="font-size:0.83rem;"><?=htmlspecialchars($p['gender'])?></td>
                            <td style="font-size:0.82rem;">
                                <?php if ($p['phone']): ?><div><i class="bi bi-telephone me-1 text-pink"></i><?=htmlspecialchars($p['phone'])?></div><?php endif; ?>
                                <?php if ($p['email']): ?><div><i class="bi bi-envelope me-1 text-pink"></i><?=htmlspecialchars($p['email'])?></div><?php endif; ?>
                            </td>
                            <td style="font-size:0.83rem;"><?=htmlspecialchars($p['city'] ?? '-')?></td>
                            <td style="font-size:0.83rem;"><?=htmlspecialchars($p['blood_group'] ?? '-')?></td>
                            <td style="font-size:0.8rem;"><?=$p['registered_at'] ? date('d M Y', strtotime($p['registered_at'])) : '-'?></td>
                            <td>
                                <a href="edit_patient.php?id=<?=$p['id']?>" class="btn btn-sm btn-outline-pink me-1" style="padding:3px 8px;"><i class="bi bi-pencil"></i></a>
                                <a href="delete_patient.php?id=<?=$p['id']?>" class="btn btn-sm" style="background:#ffeaea;color:#c62828;border-radius:6px;padding:3px 8px;"><i class="bi bi-trash"></i></a>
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
