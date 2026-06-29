<?php
require_once 'includes/auth.php';
require_hospital_login();

$id = current_hospital_id();
$h  = $conn->query("SELECT * FROM hospitals WHERE id=$id")->fetch_assoc();
$pageTitle = 'My Dashboard';

// Stats — all scoped to this hospital only
$totalDoctors  = $conn->query("SELECT COUNT(*) FROM doctors WHERE hospital_id=$id")->fetch_row()[0];
$activeDoctors = $conn->query("SELECT COUNT(*) FROM doctors WHERE hospital_id=$id AND status='Active'")->fetch_row()[0];
$totalVaccines = $conn->query("SELECT COUNT(*) FROM vaccines WHERE hospital_id=$id")->fetch_row()[0];
$availVaccines = $conn->query("SELECT COUNT(*) FROM vaccines WHERE hospital_id=$id AND status='Available'")->fetch_row()[0];
$totalStock    = $conn->query("SELECT COALESCE(SUM(available_stock),0) FROM vaccines WHERE hospital_id=$id")->fetch_row()[0];
$covidVaccines = $conn->query("SELECT COUNT(*) FROM vaccines WHERE hospital_id=$id AND disease_target LIKE '%COVID%'")->fetch_row()[0];

// Appointments (linked to this hospital through its vaccines)
$apptTotal   = count_hospital_appointments($conn, $id);
$apptPending = count_hospital_appointments($conn, $id, 'Pending');
$apptHospitalCol = true; // appointments are always linkable via vaccine_id in this schema

// Gender breakdown for this hospital's doctors
$maleCount   = $conn->query("SELECT COUNT(*) FROM doctors WHERE hospital_id=$id AND gender='Male'")->fetch_row()[0];
$femaleCount = $conn->query("SELECT COUNT(*) FROM doctors WHERE hospital_id=$id AND gender='Female'")->fetch_row()[0];
$otherCount  = $conn->query("SELECT COUNT(*) FROM doctors WHERE hospital_id=$id AND gender NOT IN ('Male','Female')")->fetch_row()[0];

// Recent records — this hospital only
$recentDoc = $conn->query("SELECT * FROM doctors WHERE hospital_id=$id ORDER BY id DESC LIMIT 5");
$recentVac = $conn->query("SELECT * FROM vaccines WHERE hospital_id=$id ORDER BY id DESC LIMIT 5");

include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-grid me-3"></i>My Dashboard</h1>
        <p>Overview and key statistics for <?=htmlspecialchars($h['name'])?></p>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol></nav>
    </div>
</div>

<div class="container pb-5">
    <?php getFlash(); ?>

    <!-- TOP STATS -->
    <div class="row g-4 mb-4">
        <?php
        $cards=[
            ['👨‍⚕️','Doctors',$totalDoctors,'Active: '.$activeDoctors,'linear-gradient(135deg,#1565c0,#0d47a1)','my_profile.php'],
            ['💉','Vaccines',$totalVaccines,'Available: '.$availVaccines,'linear-gradient(135deg,#6a1b9a,#4a148c)','my_profile.php'],
            ['📦','Total Stock',number_format($totalStock),'COVID Vaccines: '.$covidVaccines,'linear-gradient(135deg,#00695c,#004d40)','my_profile.php'],
            ['📅','Appointments',$apptTotal,'Pending: '.$apptPending,'linear-gradient(135deg,#e91e8c,#b5156c)','appointments.php'],
        ];
        foreach($cards as $c): ?>
        <div class="col-6 col-lg-3">
            <a href="<?=$c[5]?>" style="text-decoration:none;">
                <div class="stat-card" style="background:<?=$c[4]?>;">
                    <span class="stat-icon"><?=$c[0]?></span>
                    <div class="stat-num"><?=$c[2]?></div>
                    <div class="stat-label"><?=$c[1]?></div>
                    <div style="color:rgba(255,255,255,0.65);font-size:0.75rem;margin-top:4px;"><?=$c[3]?></div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4 mb-4">

        <!-- QUICK ACTIONS -->
        <div class="col-lg-4">
            <div class="card shadow h-100">
                <div class="card-header pink"><i class="bi bi-lightning-fill me-2"></i>Quick Actions</div>
                <div class="card-body d-flex flex-column gap-3 p-3">
                    <?php
                    $actions=[
                        ['edit_hospital.php','bi-pencil-square','Edit My Hospital Details','#e91e8c'],
                        ['add_doctor.php','bi-person-plus','Add New Doctor','#1565c0'],
                        ['add_vaccine.php','bi-shield-plus','Add New Vaccine','#6a1b9a'],
                        ['appointments.php','bi-calendar-check','Manage Appointments','#00695c'],
                        ['my_profile.php','bi-hospital','View My Profile','#e65100'],
                    ];
                    foreach($actions as $a): ?>
                    <a href="<?=$a[0]?>" style="background:<?=$a[3]?>12;border-radius:12px;padding:12px 16px;text-decoration:none;color:inherit;display:flex;align-items:center;gap:12px;transition:all 0.2s;"
                       onmouseover="this.style.background='<?=$a[3]?>22'" onmouseout="this.style.background='<?=$a[3]?>12'">
                        <i class="bi <?=$a[1]?>" style="color:<?=$a[3]?>;font-size:1.2rem;"></i>
                        <span style="font-weight:600;font-size:0.88rem;"><?=$a[1+1]?></span>
                        <i class="bi bi-chevron-right ms-auto" style="color:<?=$a[3]?>;font-size:0.7rem;"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- DOCTOR GENDER BREAKDOWN -->
        <div class="col-lg-4">
            <div class="card shadow h-100">
                <div class="card-header blue"><i class="bi bi-pie-chart me-2"></i>My Medical Staff</div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                    <canvas id="genderChart" width="220" height="220"></canvas>
                    <div class="mt-3 w-100">
                        <?php
                        $genderData=[
                            ['Male',$maleCount,'#1565c0'],
                            ['Female',$femaleCount,'#e91e8c'],
                            ['Other',$otherCount,'#6a1b9a'],
                        ];
                        foreach($genderData as $gd): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:12px;height:12px;background:<?=$gd[2]?>;border-radius:3px;"></div>
                                <span style="font-size:0.85rem;"><?=$gd[0]?></span>
                            </div>
                            <strong style="color:<?=$gd[2]?>;"><?=$gd[1]?></strong>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- APPOINTMENTS SUMMARY -->
        <div class="col-lg-4">
            <div class="card shadow h-100">
                <div class="card-header" style="background:linear-gradient(135deg,#6a1b9a,#9c27b0);color:#fff;">
                    <i class="bi bi-calendar-check me-2"></i>Appointments
                </div>
                <div class="card-body p-4 text-center">
                    <?php if (!$apptHospitalCol): ?>
                        <p class="text-muted mb-0">No appointments table found.</p>
                    <?php else: ?>
                        <div style="font-size:2.8rem;font-weight:800;color:#6a1b9a;"><?=$apptPending?></div>
                        <div class="text-muted mb-3" style="font-size:0.85rem;">Pending Requests</div>
                        <a href="appointments.php" class="btn btn-outline-pink btn-sm">Review Requests <i class="bi bi-arrow-right ms-1"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- RECENT RECORDS -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header pink d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Recent Doctors</span>
                    <a href="my_profile.php" style="color:rgba(255,255,255,0.8);font-size:0.8rem;text-decoration:none;">View All →</a>
                </div>
                <div class="card-body p-0">
                    <?php if ($recentDoc->num_rows == 0): ?>
                    <div class="text-center py-4 text-muted">No doctors added yet</div>
                    <?php else: ?>
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Doctor</th><th>Specialization</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php
                            $colors=['#e91e8c','#1565c0','#6a1b9a','#00695c','#e65100'];
                            $di=0;
                            while($rd=$recentDoc->fetch_assoc()):
                                $dc=$colors[$di%5];$di++;
                                $init=substr(implode('',array_map(fn($w)=>strtoupper($w[0]),explode(' ',$rd['name']))),0,2);
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-circle" style="background:<?=$dc?>;width:30px;height:30px;font-size:0.7rem;"><?=$init?></div>
                                        <a href="view_doctor.php?id=<?=$rd['id']?>" style="color:inherit;font-weight:600;font-size:0.83rem;text-decoration:none;"><?=htmlspecialchars($rd['name'])?></a>
                                    </div>
                                </td>
                                <td style="font-size:0.78rem;"><?=htmlspecialchars($rd['specialization'])?></td>
                                <td><span class="pill <?=$rd['status']=='Active'?'pill-active':($rd['status']=='On Leave'?'pill-leave':'pill-inactive')?>"><?=$rd['status']?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header blue d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-shield-plus me-2"></i>Recent Vaccines</span>
                    <a href="my_profile.php" style="color:rgba(255,255,255,0.8);font-size:0.8rem;text-decoration:none;">View All →</a>
                </div>
                <div class="card-body p-0">
                    <?php if ($recentVac->num_rows == 0): ?>
                    <div class="text-center py-4 text-muted">No vaccines added yet</div>
                    <?php else: ?>
                    <table class="table table-custom mb-0">
                        <thead><tr><th>Vaccine</th><th>Stock</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php while($rv=$recentVac->fetch_assoc()): ?>
                            <tr>
                                <td style="font-weight:600;font-size:0.85rem;"><?=htmlspecialchars($rv['vaccine_name'])?></td>
                                <td style="font-size:0.83rem;"><?=number_format($rv['available_stock'])?></td>
                                <td><span class="pill <?=$rv['status']=='Available'?'pill-available':($rv['status']=='Out of Stock'?'pill-out':'pill-leave')?>"><?=$rv['status']?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('genderChart'), {
    type: 'doughnut',
    data: {
        labels: ['Male','Female','Other'],
        datasets: [{
            data: [<?=$maleCount?>,<?=$femaleCount?>,<?=$otherCount?>],
            backgroundColor: ['#1565c0','#e91e8c','#6a1b9a'],
            borderWidth: 3,
            borderColor: '#fff',
            hoverOffset: 8
        }]
    },
    options: {
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
