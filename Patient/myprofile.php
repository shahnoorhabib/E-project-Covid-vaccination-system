<?php
require_once 'includes/config.php';
$pageTitle = 'My Profile';

$patient_id = currentPatientId() ?? 1;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $first_name = clean($conn, $_POST['first_name'] ?? '');
    $last_name  = clean($conn, $_POST['last_name'] ?? '');
    $email      = clean($conn, $_POST['email'] ?? '');
    $phone      = clean($conn, $_POST['phone'] ?? '');
    $gender     = clean($conn, $_POST['gender'] ?? 'Male');
    $address    = clean($conn, $_POST['address'] ?? '');
    $city       = clean($conn, $_POST['city'] ?? '');

    $stmt = $conn->prepare("UPDATE patients SET first_name=?, last_name=?, email=?, phone=?, gender=?, address=?, city=? WHERE id=?");
    $stmt->bind_param('sssssssi', $first_name, $last_name, $email, $phone, $gender, $address, $city, $patient_id);
    if ($stmt->execute()) {
        $message = 'success|Profile updated successfully!';
    } else {
        $message = 'error|Update failed: ' . $conn->error;
    }
}

$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->bind_param('i', $patient_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

include 'header.php';
?>

<div class="hero-v1 mini"><div class="container position-relative" style="z-index:2;"><div class="row"><div class="col-lg-8"><span class="subheading">Account</span><h1 class="heading">My Profile</h1></div></div></div></div>

<div class="site-section" style="background:#fff;padding:60px 0;">
  <div class="container">

    <?php if ($message): [$t, $m] = explode('|', $message, 2); ?>
        <div class="alert alert-<?= $t === 'success' ? 'success' : 'danger' ?>"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>

    <?php if (!$row): ?>
        <div class="alert alert-warning">Profile not found.</div>
    <?php else: ?>
    <div class="card shadow-sm" style="border-radius:16px;">
        <div class="card-header" style="background:var(--pink);color:#fff;border-radius:16px 16px 0 0;">
            <h4 class="mb-0">My Profile</h4>
        </div>

        <div class="card-body p-4">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($row['first_name']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($row['last_name']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone'] ?? '') ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="Male" <?= $row['gender']==='Male'?'selected':'' ?>>Male</option>
                            <option value="Female" <?= $row['gender']==='Female'?'selected':'' ?>>Female</option>
                            <option value="Other" <?= $row['gender']==='Other'?'selected':'' ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($row['city'] ?? '') ?>">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($row['address'] ?? '') ?></textarea>
                    </div>
<div class="col-12 text-center mt-3">
    <button type="submit" name="update" class="btn btn-primary px-5 me-2">
        <i class="fas fa-save"></i> Update Profile
    </button>

    <a href="logout.php" class="btn btn-danger px-5"
       onclick="return confirm('Are you sure you want to logout?');">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
