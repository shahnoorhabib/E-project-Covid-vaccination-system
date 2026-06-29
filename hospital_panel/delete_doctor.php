<?php
require_once 'includes/auth.php';
require_hospital_login();

$myHospitalId = current_hospital_id();
$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$d   = $conn->query("SELECT d.*, h.id AS hid FROM doctors d JOIN hospitals h ON d.hospital_id=h.id WHERE d.id=$id")->fetch_assoc();
if (!$d) { setFlash('error','Doctor not found.'); redirect('my_profile.php'); }
if ((int)$d['hid'] !== $myHospitalId) {
    setFlash('error', 'You can only remove doctors at your own hospital.');
    redirect('my_profile.php');
}
$pageTitle = 'Remove Doctor';

if (isset($_POST['confirm_delete'])) {
    $conn->query("DELETE FROM doctors WHERE id=$id AND hospital_id=$myHospitalId");
    setFlash('success','Doctor <strong>'.htmlspecialchars($d['name']).'</strong> removed successfully.');
    redirect('my_profile.php');
}

include 'includes/header.php';
?>
<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-person-dash me-3"></i>Remove Doctor</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="my_profile.php">My Profile</a></li>
            <li class="breadcrumb-item active">Remove</li>
        </ol></nav>
    </div>
</div>
<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow" style="border-top:5px solid #c62828;">
                <div class="card-body text-center p-5">
                    <div style="font-size:4rem;margin-bottom:16px;">⚠️</div>
                    <h4 style="color:#c62828;font-weight:700;">Remove Doctor?</h4>
                    <p class="text-muted">You are about to permanently remove:</p>
                    <div style="background:#ffeaea;border-radius:12px;padding:16px;margin:20px 0;">
                        <strong style="font-size:1.1rem;"><?=htmlspecialchars($d['name'])?></strong><br>
                        <small class="text-muted"><?=htmlspecialchars($d['specialization'])?></small>
                    </div>
                    <p class="text-muted" style="font-size:0.88rem;"><strong>This action cannot be undone.</strong></p>
                    <form method="POST" class="d-flex gap-3 justify-content-center mt-4">
                        <a href="view_doctor.php?id=<?=$id?>" class="btn btn-outline-secondary px-4"><i class="bi bi-arrow-left me-2"></i>Cancel</a>
                        <button type="submit" name="confirm_delete" class="btn px-4" style="background:#c62828;color:#fff;border-radius:8px;font-weight:600;"><i class="bi bi-trash me-2"></i>Yes, Remove</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
