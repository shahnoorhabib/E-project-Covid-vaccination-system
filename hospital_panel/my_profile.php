<?php
require_once 'includes/auth.php';
require_hospital_login();

$id = current_hospital_id();
$h  = $conn->query("SELECT * FROM hospitals WHERE id=$id")->fetch_assoc();
if (!$h) { setFlash('error', 'Hospital not found.'); redirect('logout.php'); }

$pageTitle = $h['name'] . ' — My Profile';
$doctors   = $conn->query("SELECT * FROM doctors WHERE hospital_id=$id ORDER BY name ASC");
$vaccines  = $conn->query("SELECT * FROM vaccines WHERE hospital_id=$id ORDER BY vaccine_name ASC");
$services  = $conn->query("SELECT * FROM services WHERE hospital_id=$id ORDER BY category ASC");

// Pending appointment count for the quick stat / nav badge
$apptHospitalCol = true; // appointments are linkable via vaccine_id in this schema
$apptCount = count_hospital_appointments($conn, $id, 'Pending');

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-hospital me-3"></i><?=htmlspecialchars($h['name'])?></h1>
        <p><?=htmlspecialchars($h['city'])?>, <?=htmlspecialchars($h['country'])?> &nbsp;·&nbsp; <?=$h['type']?> &nbsp;·&nbsp; <span class="badge" style="background:rgba(255,255,255,0.2);">My Hospital Profile</span></p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">My Profile</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <?php getFlash(); ?>

    <!-- ACTION BUTTONS -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <a href="edit_hospital.php" class="btn btn-pink">
            <i class="bi bi-pencil-square me-2"></i>Edit My Hospital Details
        </a>
        <a href="appointments.php" class="btn btn-blue">
            <i class="bi bi-calendar-check me-2"></i>Patient Appointments
            <?php if ($apptCount > 0): ?><span class="badge bg-light text-dark ms-1"><?=$apptCount?></span><?php endif; ?>
        </a>
        <a href="patients.php" class="btn btn-outline-pink">
            <i class="bi bi-people me-2"></i>My Patients
        </a>
        <a href="add_doctor.php" class="btn btn-outline-pink">
            <i class="bi bi-person-plus me-2"></i>Add Doctor
        </a>
        <a href="add_vaccine.php" class="btn btn-outline-pink">
            <i class="bi bi-shield-plus me-2"></i>Add Vaccine
        </a>
    </div>

    <div class="row g-4">

        <!-- LEFT COLUMN -->
        <div class="col-lg-4">

            <!-- Hospital Card -->
            <div class="card shadow mb-4">
                <div style="height:8px;background:linear-gradient(to right,#e91e8c,#1565c0);border-radius:16px 16px 0 0;"></div>
                <div class="card-body text-center pt-4">
                    <div style="width:80px;height:80px;background:linear-gradient(135deg,#fce4f3,#e3f0ff);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:2.5rem;margin:0 auto 16px;border:3px solid #fff;box-shadow:0 4px 16px rgba(0,0,0,0.1);">🏥</div>
                    <h4 style="font-weight:700;font-size:1.05rem;"><?=htmlspecialchars($h['name'])?></h4>
                    <span class="pill <?=$h['type']=='Government'?'pill-govt':'pill-private'?> me-2"><?=$h['type']?></span>
                    <span class="pill <?=$h['status']=='Active'?'pill-active':'pill-inactive'?>"><?=$h['status']?></span>
                </div>
                <div class="card-body pt-0">
                    <div style="font-size:0.85rem;line-height:2.2;">
                        <div class="d-flex gap-2"><i class="bi bi-geo-alt-fill text-pink mt-1"></i><span><?=htmlspecialchars($h['address'])?>, <?=htmlspecialchars($h['city'])?>, <?=htmlspecialchars($h['country'])?></span></div>
                        <div class="d-flex gap-2"><i class="bi bi-telephone-fill text-pink"></i><a href="tel:<?=$h['phone']?>" style="color:inherit;text-decoration:none;"><?=htmlspecialchars($h['phone'])?></a></div>
                        <div class="d-flex gap-2"><i class="bi bi-envelope-fill text-pink"></i><a href="mailto:<?=$h['email']?>" style="color:inherit;text-decoration:none;"><?=htmlspecialchars($h['email'])?></a></div>
                        <?php if($h['website']): ?>
                        <div class="d-flex gap-2"><i class="bi bi-globe text-pink"></i><a href="http://<?=$h['website']?>" target="_blank" class="text-pink"><?=htmlspecialchars($h['website'])?></a></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <a href="edit_hospital.php" class="btn btn-outline-pink btn-sm w-100"><i class="bi bi-pencil me-1"></i>Update These Details</a>
                </div>
            </div>

            <!-- Stats -->
            <div class="row g-3 mb-4">
                <?php
                $vc = $conn->query("SELECT COUNT(*) FROM vaccines WHERE hospital_id=$id")->fetch_row()[0];
                $pc = $conn->query("SELECT COUNT(*) FROM patients WHERE hospital_id=$id")->fetch_row()[0];
                $stats = [
                    ['🛏️',$h['beds'],'Total Beds','#e91e8c'],
                    ['👨‍⚕️',$doctors->num_rows,'Doctors','#1565c0'],
                    ['💉',$vc,'Vaccines','#6a1b9a'],
                    ['🧑‍🤝‍🧑',$pc,'Patients','#e65100'],
                    ['📅',$apptCount,'Pending Appts','#00695c'],
                ];
                foreach ($stats as $s): ?>
                <div class="col-6">
                    <div class="card shadow-sm text-center p-3">
                        <div style="font-size:1.6rem;"><?=$s[0]?></div>
                        <div style="font-size:1.3rem;font-weight:800;color:<?=$s[3]?>;"><?=$s[1]?></div>
                        <div style="font-size:0.72rem;color:#888;"><?=$s[2]?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Description -->
            <?php if($h['description']): ?>
            <div class="card shadow-sm">
                <div class="card-header blue"><i class="bi bi-info-circle me-2"></i>About</div>
                <div class="card-body" style="font-size:0.88rem;line-height:1.8;color:#555;">
                    <?=nl2br(htmlspecialchars($h['description']))?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-lg-8">

            <!-- APPOINTMENTS PREVIEW -->
            <div class="card shadow mb-4" style="border-top:4px solid #00695c;">
                <div class="card-header" style="background:linear-gradient(135deg,#00695c,#004d40);color:#fff;display:flex;justify-content:space-between;align-items:center;">
                    <span><i class="bi bi-calendar-check me-2"></i>Patient Appointments</span>
                    <a href="appointments.php" class="btn btn-sm" style="background:rgba(255,255,255,0.2);color:#fff;border-radius:6px;font-size:0.78rem;">
                        Manage <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    <?php if (!$apptHospitalCol): ?>
                        <p class="text-muted mb-0" style="font-size:0.88rem;">No appointments table is available yet.</p>
                    <?php elseif ($apptCount == 0): ?>
                        <p class="text-muted mb-0" style="font-size:0.88rem;"><i class="bi bi-check-circle text-success me-1"></i>No pending appointment requests right now.</p>
                    <?php else: ?>
                        <p class="mb-0" style="font-size:0.9rem;">You have <strong><?=$apptCount?></strong> pending appointment request<?=$apptCount!=1?'s':''?> waiting for your response.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PATIENTS PREVIEW -->
            <div class="card shadow mb-4" style="border-top:4px solid #e65100;">
                <div class="card-header" style="background:linear-gradient(135deg,#e65100,#bf360c);color:#fff;display:flex;justify-content:space-between;align-items:center;">
                    <span><i class="bi bi-people me-2"></i>My Patients</span>
                    <a href="patients.php" class="btn btn-sm" style="background:rgba(255,255,255,0.2);color:#fff;border-radius:6px;font-size:0.78rem;">
                        Manage <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="font-size:0.9rem;">You have <strong><?=$pc?></strong> patient<?=$pc!=1?'s':''?> registered with your hospital.</p>
                </div>
            </div>

            <!-- DOCTORS -->
            <div class="card shadow mb-4">
                <div class="card-header pink d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-badge me-2"></i>My Medical Staff (<?=$doctors->num_rows?>)</span>
                    <a href="add_doctor.php" class="btn btn-sm" style="background:rgba(255,255,255,0.2);color:#fff;border-radius:6px;font-size:0.78rem;">
                        <i class="bi bi-plus-circle me-1"></i>Add
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if($doctors->num_rows == 0): ?>
                    <div class="text-center py-4 text-muted"><i class="bi bi-person-x fs-3 d-block mb-2"></i>No doctors added yet</div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr><th>Doctor</th><th>Specialization</th><th>Experience</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $colors2=['#e91e8c','#1565c0','#6a1b9a','#00695c','#e65100'];
                                $di=0;
                                while($d=$doctors->fetch_assoc()):
                                    $dc=$colors2[$di%5];$di++;
                                    $init=substr(implode('',array_map(fn($w)=>strtoupper($w[0]),explode(' ',$d['name']))),0,2);
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-circle" style="background:<?=$dc?>;width:36px;height:36px;font-size:0.85rem;"><?=$init?></div>
                                            <div>
                                                <div style="font-weight:600;font-size:0.88rem;"><?=htmlspecialchars($d['name'])?></div>
                                                <div style="font-size:0.75rem;color:#888;"><?=htmlspecialchars($d['qualification'])?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="font-size:0.85rem;"><?=htmlspecialchars($d['specialization'])?></td>
                                    <td style="font-size:0.85rem;"><?=$d['experience_years']?> yrs</td>
                                    <td><span class="pill <?=$d['status']=='Active'?'pill-active':($d['status']=='On Leave'?'pill-leave':'pill-inactive')?>"><?=$d['status']?></span></td>
                                    <td>
                                        <a href="view_doctor.php?id=<?=$d['id']?>" class="btn btn-sm btn-blue me-1" style="padding:3px 8px;"><i class="bi bi-eye"></i></a>
                                        <a href="edit_doctor.php?id=<?=$d['id']?>" class="btn btn-sm btn-outline-pink me-1" style="padding:3px 8px;"><i class="bi bi-pencil"></i></a>
                                        <a href="delete_doctor.php?id=<?=$d['id']?>" class="btn btn-sm btn-confirm-delete" style="background:#ffeaea;color:#c62828;border-radius:6px;padding:3px 8px;"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- VACCINES -->
            <div class="card shadow mb-4">
                <div class="card-header blue d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-shield-plus me-2"></i>My Vaccines & Immunizations</span>
                    <a href="add_vaccine.php" class="btn btn-sm" style="background:rgba(255,255,255,0.2);color:#fff;border-radius:6px;font-size:0.78rem;">
                        <i class="bi bi-plus-circle me-1"></i>Add
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if($vaccines->num_rows == 0): ?>
                    <div class="text-center py-4 text-muted"><i class="bi bi-shield-x fs-3 d-block mb-2"></i>No vaccines added yet</div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr><th>Vaccine</th><th>Disease</th><th>Stock</th><th>Price</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php while($v=$vaccines->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight:600;font-size:0.88rem;"><?=htmlspecialchars($v['vaccine_name'])?></div>
                                        <div style="font-size:0.75rem;color:#888;"><?=htmlspecialchars($v['manufacturer'])?></div>
                                    </td>
                                    <td style="font-size:0.83rem;"><?=htmlspecialchars($v['disease_target'])?></td>
                                    <td style="font-size:0.85rem;font-weight:600;"><?=number_format($v['available_stock'])?></td>
                                    <td style="font-size:0.85rem;"><?=$v['price_per_dose']==0?'<span style="color:#1a7a4a;font-weight:700;">FREE</span>':'PKR '.number_format($v['price_per_dose'])?></td>
                                    <td><span class="pill <?=$v['status']=='Available'?'pill-available':($v['status']=='Out of Stock'?'pill-out':'pill-leave')?>"><?=$v['status']?></span></td>
                                    <td>
                                        <a href="edit_vaccine.php?id=<?=$v['id']?>" class="btn btn-sm btn-outline-pink" style="padding:3px 8px;"><i class="bi bi-pencil"></i></a>
                                        <a href="delete_vaccine.php?id=<?=$v['id']?>" class="btn btn-sm btn-confirm-delete ms-1" style="background:#ffeaea;color:#c62828;border-radius:6px;padding:3px 8px;"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- SERVICES -->
            <?php if($services->num_rows > 0): ?>
            <div class="card shadow">
                <div class="card-header" style="background:linear-gradient(135deg,#6a1b9a,#9c27b0);color:#fff;">
                    <i class="bi bi-grid me-2"></i>Services Offered
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php while($s=$services->fetch_assoc()): ?>
                        <div class="col-md-6">
                            <div style="background:#f9f9ff;border-radius:12px;padding:14px;border-left:4px solid #9c27b0;">
                                <div style="font-weight:700;font-size:0.88rem;"><?=htmlspecialchars($s['service_name'])?></div>
                                <div style="font-size:0.75rem;color:#9c27b0;font-weight:600;"><?=htmlspecialchars($s['category'])?></div>
                                <?php if($s['description']): ?>
                                <div style="font-size:0.78rem;color:#666;margin-top:4px;"><?=htmlspecialchars($s['description'])?></div>
                                <?php endif; ?>
                                <div style="font-size:0.78rem;color:#555;margin-top:6px;">
                                    <i class="bi bi-clock me-1"></i><?=htmlspecialchars($s['availability'])?>
                                    <?php if($s['price']): ?> &nbsp;·&nbsp; <strong>PKR <?=number_format($s['price'])?></strong><?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
