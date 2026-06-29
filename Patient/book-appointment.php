<?php
$pageTitle='Book Appointment';
include 'includes/config.php';
include 'header.php';

// Defensive: ensure a session is active for CSRF token storage,
// in case includes/config.php doesn't already call session_start().
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$vaccines = $conn->query("SELECT * FROM vaccines WHERE status!='Out of Stock' ORDER BY name");
$centers  = $conn->query("SELECT * FROM centers WHERE status='Active' ORDER BY city, name");
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- CSRF check ---
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    }

    $d = [
        'full_name'   => trim($_POST['full_name'] ?? ''),
        'cnic'        => trim($_POST['cnic'] ?? ''),
        'phone'       => trim($_POST['phone'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'city'        => trim($_POST['city'] ?? ''),
        'vaccine_id'  => (int)($_POST['vaccine_id'] ?? 0),
        'center_id'   => (int)($_POST['center_id'] ?? 0),
        'dose_number' => (int)($_POST['dose_number'] ?? 1),
        'appt_date'   => trim($_POST['appt_date'] ?? ''),
        'appt_time'   => trim($_POST['appt_time'] ?? '') ?: '09:00',
        'notes'       => trim($_POST['notes'] ?? ''),
    ];

    // --- Validation ---
    if (empty($d['full_name'])) {
        $errors[] = 'Full name is required.';
    }

    if (empty($d['cnic'])) {
        $errors[] = 'CNIC is required.';
    } elseif (!preg_match('/^\d{5}-\d{7}-\d{1}$/', $d['cnic'])) {
        $errors[] = 'CNIC must be in the format XXXXX-XXXXXXX-X.';
    }

    if (empty($d['phone'])) {
        $errors[] = 'Phone number is required.';
    } elseif (!preg_match('/^\+?\d[\d\-\s]{8,14}$/', $d['phone'])) {
        $errors[] = 'Please enter a valid phone number.';
    }

    if (!empty($d['email']) && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($d['city'])) {
        $errors[] = 'City is required.';
    }

    if (!$d['vaccine_id']) {
        $errors[] = 'Please select a vaccine.';
    }

    if (!$d['center_id']) {
        $errors[] = 'Please select a vaccination center.';
    }

    if (!in_array($d['dose_number'], [1, 2, 3], true)) {
        $errors[] = 'Invalid dose selection.';
    }

    if (empty($d['appt_date'])) {
        $errors[] = 'Appointment date is required.';
    } elseif ($d['appt_date'] < date('Y-m-d')) {
        $errors[] = 'Appointment date cannot be in the past.';
    }

    // --- Duplicate booking check ---
    if (empty($errors)) {
        $dupStmt = $conn->prepare(
            "SELECT id FROM appointments WHERE cnic = ? AND vaccine_id = ? AND dose_number = ? AND status != 'Cancelled'"
        );
        $dupStmt->bind_param('sii', $d['cnic'], $d['vaccine_id'], $d['dose_number']);
        $dupStmt->execute();
        $dupStmt->store_result();
        if ($dupStmt->num_rows > 0) {
            $errors[] = 'An appointment for this CNIC, vaccine, and dose already exists.';
        }
        $dupStmt->close();
    }

    // --- Insert (parameterized) ---
    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO appointments
                (full_name, cnic, phone, email, city, vaccine_id, centre_id, dose_number, appt_date, appt_time, notes, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')"
        );
        // Order: full_name(s) cnic(s) phone(s) email(s) city(s) vaccine_id(i) centre_id(i) dose_number(i) appt_date(s) appt_time(s) notes(s)
        $stmt->bind_param(
            'sssssiiisss',
            $d['full_name'], $d['cnic'], $d['phone'], $d['email'], $d['city'],
            $d['vaccine_id'], $d['center_id'], $d['dose_number'],
            $d['appt_date'], $d['appt_time'], $d['notes']
        );
        if ($stmt->execute()) {
            $success = true;
            unset($_SESSION['csrf_token']); // rotate token after successful submit
        } else {
            $errors[] = 'Booking failed. Please try again or call our helpline.';
            error_log('Appointment insert failed: ' . $stmt->error);
        }
        $stmt->close();
    }
}
?>
<div class="hero-v1 mini"><div class="container position-relative" style="z-index:2;"><div class="row"><div class="col-lg-8"><span class="subheading">Online Booking</span><h1 class="heading">Book Your COVID-19<br>Vaccination</h1><p>Fill in your details below to schedule your vaccination appointment at a center near you.</p></div></div></div></div>

<div class="site-section" style="background:#fff;padding:60px 0;">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mb-5 mb-lg-0">
        <?php if($success): ?>
        <div style="background:linear-gradient(135deg,var(--pink-soft),var(--blue-soft));border-radius:20px;padding:48px;text-align:center;border:2px solid var(--pink-light);">
          <div style="font-size:4rem;margin-bottom:12px;">✅</div>
          <h3 style="font-weight:900;color:var(--pink);">Appointment Booked Successfully!</h3>
          <p class="text-muted">Your vaccination appointment has been submitted. You will receive a confirmation shortly.</p>
          <div class="mt-3 d-flex gap-2 justify-content-center flex-wrap">
            <a href="patients.php" class="btn btn-primary">View Patient Records</a>
            <a href="book-appointment.php" class="btn btn-outline-pink">Book Another</a>
          </div>
        </div>
        <?php else: ?>
        <?php if(!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e): ?><li><?=htmlspecialchars($e)?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <div style="background:#fff;border-radius:20px;border:1.5px solid var(--border);padding:36px;box-shadow:0 4px 24px rgba(233,30,140,.08);">
          <h3 style="font-weight:900;margin-bottom:24px;"><span style="color:var(--pink);">💉</span> Appointment Form</h3>
          <form method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION['csrf_token'])?>">
            <h6 style="color:var(--pink);font-weight:800;text-transform:uppercase;letter-spacing:.8px;font-size:.72rem;margin-bottom:14px;">Personal Information</h6>
            <div class="row">
              <div class="col-md-6 mb-3"><label>Full Name <span class="req">*</span></label><input type="text" name="full_name" class="form-control" placeholder="e.g. Fatima Zahra" value="<?=htmlspecialchars($_POST['full_name']??'')?>" required><div class="invalid-feedback">Required.</div></div>
              <div class="col-md-6 mb-3"><label>CNIC <span class="req">*</span></label><input type="text" name="cnic" class="form-control" placeholder="XXXXX-XXXXXXX-X" pattern="\d{5}-\d{7}-\d{1}" value="<?=htmlspecialchars($_POST['cnic']??'')?>" required><div class="invalid-feedback">Format: XXXXX-XXXXXXX-X</div></div>
              <div class="col-md-6 mb-3"><label>Phone <span class="req">*</span></label><input type="tel" name="phone" class="form-control" placeholder="+92-3XX-XXXXXXX" value="<?=htmlspecialchars($_POST['phone']??'')?>" required><div class="invalid-feedback">Required.</div></div>
              <div class="col-md-6 mb-3"><label>Email</label><input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?=htmlspecialchars($_POST['email']??'')?>"></div>
              <div class="col-md-6 mb-3"><label>City <span class="req">*</span></label>
                <select name="city" class="form-select" required>
                  <option value="">Select City</option>
                  <?php foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Faisalabad','Quetta','Peshawar','Multan','Other'] as $c): ?><option value="<?=$c?>" <?=(($_POST['city']??'')===$c?'selected':'')?>><?=$c?></option><?php endforeach; ?>
                </select><div class="invalid-feedback">Required.</div>
              </div>
            </div>
            <hr style="border-color:var(--border);margin:20px 0;">
            <h6 style="color:var(--blue);font-weight:800;text-transform:uppercase;letter-spacing:.8px;font-size:.72rem;margin-bottom:14px;">Vaccination Details</h6>
            <div class="row">
              <div class="col-md-6 mb-3"><label>Vaccine <span class="req">*</span></label>
                <select name="vaccine_id" class="form-select" required>
                  <option value="">Select Vaccine</option>
                  <?php $vaccines->data_seek(0); while($v=$vaccines->fetch_assoc()): ?><option value="<?=$v['id']?>" <?=(($_POST['vaccine_id']??'')==$v['id']?'selected':'')?>><?=htmlspecialchars($v['name'])?></option><?php endwhile; ?>
                </select><div class="invalid-feedback">Required.</div>
              </div>
              <div class="col-md-3 mb-3"><label>Dose No. <span class="req">*</span></label>
                <?php $doseSel = (int)($_POST['dose_number'] ?? 1); ?>
                <select name="dose_number" class="form-select" required>
                  <option value="1" <?=($doseSel===1?'selected':'')?>>1st Dose</option>
                  <option value="2" <?=($doseSel===2?'selected':'')?>>2nd Dose</option>
                  <option value="3" <?=($doseSel===3?'selected':'')?>>Booster</option>
                </select>
              </div>
              <div class="col-md-6 mb-3"><label>Vaccination Center <span class="req">*</span></label>
                <select name="center_id" class="form-select" required>
                  <option value="">Select Center</option>
                  <?php $centers->data_seek(0); while($c=$centers->fetch_assoc()): ?><option value="<?=$c['id']?>" <?=(($_POST['center_id']??'')==$c['id']?'selected':'')?>>[<?=htmlspecialchars($c['city'])?>] <?=htmlspecialchars($c['name'])?></option><?php endwhile; ?>
                </select><div class="invalid-feedback">Required.</div>
              </div>
              <div class="col-md-3 mb-3"><label>Date <span class="req">*</span></label><input type="date" name="appt_date" class="form-control" min="<?=date('Y-m-d')?>" value="<?=htmlspecialchars($_POST['appt_date']??'')?>" required><div class="invalid-feedback">Required.</div></div>
              <div class="col-md-3 mb-3"><label>Preferred Time</label><input type="time" name="appt_time" class="form-control" value="<?=htmlspecialchars($_POST['appt_time']??'09:00')?>"></div>
              <div class="col-12 mb-3"><label>Notes / Medical Conditions</label><textarea name="notes" class="form-control" rows="3" placeholder="Any allergies, prior vaccine reactions, medical conditions..."><?=htmlspecialchars($_POST['notes']??'')?></textarea></div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">💉 Book Appointment</button>
          </form>
        </div>
        <?php endif; ?>
      </div>
      <!-- Sidebar -->
      <div class="col-lg-4">
        <div style="background:linear-gradient(135deg,var(--pink-soft),var(--blue-soft));border-radius:14px;padding:24px;margin-bottom:24px;border:1.5px solid var(--pink-light);">
          <h5 style="font-weight:800;margin-bottom:16px;color:var(--pink);">📋 What to Bring</h5>
          <?php foreach(['Original CNIC / B-Form','Previous vaccination card (if any)','Arrive 15 minutes early','Wear short-sleeved clothing for easy access'] as $i=>$t): ?>
          <div class="d-flex gap-2 mb-2"><span style="width:22px;height:22px;background:var(--pink);color:#fff;border-radius:50%;display:grid;place-items:center;font-size:.7rem;font-weight:800;flex-shrink:0;"><?=$i+1?></span><span style="font-size:.87rem;"><?=$t?></span></div>
          <?php endforeach; ?>
        </div>
        <div style="background:#fff;border-radius:14px;padding:24px;border:1.5px solid var(--border);margin-bottom:24px;">
          <h5 style="font-weight:800;margin-bottom:16px;color:var(--blue);">💊 Available Vaccines</h5>
          <?php $vq=$conn->query("SELECT name,status FROM vaccines ORDER BY id"); while($v=$vq->fetch_assoc()): ?>
          <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--border);font-size:.85rem;">
            <span style="font-weight:600;"><?=htmlspecialchars($v['name'])?></span>
            <span class="badge-vacc <?=$v['status']==='Available'?'done':($v['status']==='Low Stock'?'pending':'overdue')?>"><?=htmlspecialchars($v['status'])?></span>
          </div>
          <?php endwhile; ?>
        </div>
        <div style="background:linear-gradient(135deg,var(--pink),var(--blue));border-radius:14px;padding:24px;color:#fff;text-align:center;">
          <div style="font-size:2rem;margin-bottom:8px;">📞</div>
          <h5 style="font-weight:800;margin-bottom:4px;">Need Help?</h5>
          <p style="opacity:.9;font-size:.85rem;margin-bottom:12px;">Call our 24/7 vaccination helpline for assistance.</p>
          <a href="tel:1166" style="font-size:1.5rem;font-weight:900;color:#fff;text-decoration:none;">1166</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>