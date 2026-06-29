<?php
require_once 'includes/auth.php';
require_hospital_login();

$myHospitalId = current_hospital_id();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$d  = $conn->query("SELECT * FROM doctors WHERE id=$id")->fetch_assoc();
if (!$d) { setFlash('error','Doctor not found.'); redirect('my_profile.php'); }
if ((int)$d['hospital_id'] !== $myHospitalId) {
    setFlash('error', 'You can only view doctors at your own hospital.');
    redirect('my_profile.php');
}
$pageTitle = $d['name'];
$myHospital = $conn->query("SELECT id,name FROM hospitals WHERE id=$myHospitalId")->fetch_assoc();
$colors=['#e91e8c','#1565c0','#6a1b9a','#00695c','#e65100'];
$dc=$colors[$id%5];
$init=substr(implode('',array_map(fn($w)=>strtoupper($w[0]),explode(' ',$d['name']))),0,2);
include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-person-badge me-3"></i><?=htmlspecialchars($d['name'])?></h1>
        <p><?=htmlspecialchars($d['specialization'])?> &nbsp;·&nbsp; <?=htmlspecialchars($myHospital['name'])?></p>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="my_profile.php">My Profile</a></li>
            <li class="breadcrumb-item active"><?=htmlspecialchars($d['name'])?></li>
        </ol></nav>
    </div>
</div>

<div class="container pb-5">
    <?php getFlash(); ?>
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <a href="edit_doctor.php?id=<?=$id?>" class="btn btn-pink"><i class="bi bi-pencil me-2"></i>Edit Doctor</a>
        <a href="delete_doctor.php?id=<?=$id?>" class="btn btn-outline-secondary" style="color:#c62828;border-color:#c62828;"><i class="bi bi-trash me-2"></i>Remove Doctor</a>
        <a href="my_profile.php" class="btn btn-outline-secondary ms-auto"><i class="bi bi-arrow-left me-2"></i>Back to My Profile</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow text-center">
                <div style="height:8px;background:linear-gradient(to right,<?=$dc?>,#1565c0);border-radius:16px 16px 0 0;"></div>
                <div class="card-body pt-4 pb-4">
                    <div class="avatar-circle mx-auto mb-3" style="background:linear-gradient(135deg,<?=$dc?>,<?=$dc?>aa);width:80px;height:80px;font-size:1.8rem;"><?=$init?></div>
                    <h4 style="font-weight:700;font-size:1.1rem;"><?=htmlspecialchars($d['name'])?></h4>
                    <div style="color:<?=$dc?>;font-weight:600;font-size:0.88rem;margin-bottom:8px;"><?=htmlspecialchars($d['specialization'])?></div>
                    <span class="pill <?=$d['status']=='Active'?'pill-active':($d['status']=='On Leave'?'pill-leave':'pill-inactive')?>"><?=$d['status']?></span>
                </div>
            </div>

            <div class="card shadow mt-4">
                <div class="card-header pink"><i class="bi bi-info-circle me-2"></i>Contact & Info</div>
                <div class="card-body" style="font-size:0.85rem;line-height:2.4;">
                    <div><i class="bi bi-hospital me-2 text-pink"></i><?=htmlspecialchars($myHospital['name'])?></div>
                    <div><i class="bi bi-envelope-fill me-2 text-pink"></i><a href="mailto:<?=$d['email']?>" style="color:inherit;text-decoration:none;"><?=htmlspecialchars($d['email'])?></a></div>
                    <div><i class="bi bi-telephone-fill me-2 text-pink"></i><a href="tel:<?=$d['phone']?>" style="color:inherit;text-decoration:none;"><?=htmlspecialchars($d['phone'])?></a></div>
                    <div><i class="bi bi-gender-ambiguous me-2 text-pink"></i><?=$d['gender']?></div>
                    <?php if($d['joining_date']): ?>
                    <div><i class="bi bi-calendar-check me-2 text-pink"></i>Joined: <?=date('d M Y',strtotime($d['joining_date']))?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row g-4 mb-4">
                <?php
                $stats=[
                    ['🎓',$d['experience_years'].' Yrs','Experience','#e91e8c'],
                    ['📋',htmlspecialchars($d['qualification']),'Qualification','#1565c0'],
                    ['🏥',htmlspecialchars($d['specialization']),'Specialization','#6a1b9a'],
                    ['📅',$d['joining_date']?date('Y',strtotime($d['joining_date'])):'-','Joined','#00695c'],
                ];
                foreach($stats as $s): ?>
                <div class="col-md-6">
                    <div class="card shadow-sm text-center p-3">
                        <div style="font-size:1.6rem;"><?=$s[0]?></div>
                        <div style="font-size:1rem;font-weight:700;color:<?=$s[3]?>;margin:4px 0 2px;"><?=$s[1]?></div>
                        <div style="font-size:0.72rem;color:#888;"><?=$s[2]?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if($d['bio']): ?>
            <div class="card shadow mb-4">
                <div class="card-header blue"><i class="bi bi-file-person me-2"></i>Professional Bio</div>
                <div class="card-body" style="font-size:0.9rem;line-height:1.9;color:#555;"><?=nl2br(htmlspecialchars($d['bio']))?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
