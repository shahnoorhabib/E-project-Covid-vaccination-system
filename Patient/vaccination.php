<?php
require_once 'includes/config.php';
$pageTitle = 'Book Vaccination';

$success = "";
$error = "";

if (isset($_POST['book_appointment'])) {
    $first_name = clean($conn, $_POST['first_name'] ?? '');
    $last_name  = clean($conn, $_POST['last_name'] ?? '');
    $dob        = clean($conn, $_POST['dob'] ?? '');
    $cnic       = clean($conn, $_POST['cnic'] ?? '');
    $phone      = clean($conn, $_POST['phone'] ?? '');
    $email      = clean($conn, $_POST['email'] ?? '');
    $vaccine_id = (int)($_POST['vaccine_id'] ?? 0);
    $dose       = (int)($_POST['dose'] ?? 1);
    $appointment_date = clean($conn, $_POST['appointment_date'] ?? '');
    $centre_id  = (int)($_POST['centre_id'] ?? 0);
    $medical_conditions = clean($conn, $_POST['medical_conditions'] ?? '');

    if (!$first_name || !$last_name || !$cnic || !$phone || !$vaccine_id || !$appointment_date) {
        $error = "Please fill in all required fields.";
    } else {
        // Find an existing patient by CNIC, or create one, so the
        // appointment is always linked to a real patient record.
        $stmt = $conn->prepare("SELECT id FROM patients WHERE cnic = ?");
        $stmt->bind_param('s', $cnic);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();

        if ($existing) {
            $patient_id = $existing['id'];
        } else {
            $safeDob = $dob ?: '2000-01-01';
            $ins = $conn->prepare("INSERT INTO patients (first_name,last_name,cnic,dob,phone,email,conditions) VALUES (?,?,?,?,?,?,?)");
            $ins->bind_param('sssssss', $first_name, $last_name, $cnic, $safeDob, $phone, $email, $medical_conditions);
            $ins->execute();
            $patient_id = $ins->insert_id;
        }

        $full_name = $first_name . ' ' . $last_name;
        $stmt = $conn->prepare("INSERT INTO appointments (patient_id, full_name, cnic, phone, email, vaccine_id, centre_id, dose_number, appt_date, status, notes) VALUES (?,?,?,?,?,?,?,?,?, 'Pending', ?)");
        $stmt->bind_param('issssiiiss', $patient_id, $full_name, $cnic, $phone, $email, $vaccine_id, $centre_id, $dose, $appointment_date, $medical_conditions);

        if ($stmt->execute()) {
            $success = "Your appointment has been submitted successfully. The centre will contact you soon.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

// Pull real vaccine + centre options from the database instead of
// hardcoded arrays, so this page always reflects live stock/status.
$vaccineList = $conn->query("SELECT id, name, type, doses_required, efficacy FROM vaccines WHERE status != 'Out of Stock' ORDER BY name");
$centreList  = $conn->query("SELECT id, name, city FROM centres WHERE status = 'Active' ORDER BY city, name");

include 'header.php';
?>

    <!-- HERO -->
    <div class="hero-v1" style="min-height:45vh;">
      <div class="container">
        <div class="row align-items-center justify-content-center text-center">
          <div class="col-lg-7">
            <span class="d-block subheading">COVID-19 Vaccination</span>
            <h1 class="heading mb-3">Book Your Vaccination</h1>
            <p>Schedule your dose at any of our certified vaccination centres. It's fast, free, and life-saving.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- VACCINE TYPES (live from database) -->
    <div class="site-section" style="background:#fff;">
      <div class="container">
        <div class="row mb-5">
          <div class="col-lg-7 mx-auto text-center">
            <span class="subheading">Available Vaccines</span>
            <h2 class="section-heading section-heading-line">Approved COVID-19 Vaccines</h2>
          </div>
        </div>
        <div class="row">
          <?php
          $colors = ['pink','blue','green','orange'];
          $i = 0;
          while ($v = $vaccineList->fetch_assoc()):
            $color = $colors[$i % count($colors)];
            $i++;
          ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="stat-card <?= $color ?>" style="text-align:left;padding:28px;">
              <h4 style="font-weight:900;color:var(--text-dark);margin-bottom:6px;"><?= htmlspecialchars($v['name']) ?></h4>
              <p style="color:var(--text-muted);font-size:.82rem;margin-bottom:12px;">Type: <?= htmlspecialchars($v['type'] ?? '—') ?></p>
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span style="font-size:.82rem;font-weight:700;">💉 <?= (int)$v['doses_required'] ?> Dose<?= $v['doses_required'] > 1 ? 's' : '' ?></span>
                <?php if ($v['efficacy']): ?>
                <span style="font-size:.82rem;font-weight:700;color:var(--pink-primary);">⭐ <?= $v['efficacy'] ?>% Efficacy</span>
                <?php endif; ?>
              </div>
              <a href="#book-form" class="btn btn-primary btn-sm" style="width:100%;padding:10px;">Book This Vaccine</a>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>

<div class="site-section bg-primary-light" id="book-form">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="appt-card">

                    <div class="text-center mb-5">
                        <span class="subheading">Schedule Now</span>
                        <h2 class="section-heading section-heading-line">
                            Book Your Appointment
                        </h2>
                    </div>

                    <?php if ($success != "") { ?>
                        <div class="alert alert-success">
                            <?php echo $success; ?>
                        </div>
                    <?php } ?>

                    <?php if ($error != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php } ?>

                    <form action="" method="post">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>First Name</label>
                                <input type="text"
                                       name="first_name"
                                       class="form-control"
                                       placeholder="Enter your first name"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Last Name</label>
                                <input type="text"
                                       name="last_name"
                                       class="form-control"
                                       placeholder="Enter your last name"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Date of Birth</label>
                                <input type="date"
                                       name="dob"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>CNIC / ID Number</label>
                                <input type="text"
                                       name="cnic"
                                       class="form-control"
                                       placeholder="00000-0000000-0"
                                       pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone Number</label>
                                <input type="tel"
                                       name="phone"
                                       class="form-control"
                                       placeholder="+92 300 0000000"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email Address</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="you@email.com">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Preferred Vaccine</label>
                                <select name="vaccine_id"
                                        class="form-control"
                                        required>
                                    <option value="">Select Vaccine</option>
                                    <?php
                                    $vaccineList->data_seek(0);
                                    while ($v = $vaccineList->fetch_assoc()): ?>
                                    <option value="<?= (int)$v['id'] ?>"><?= htmlspecialchars($v['name']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Dose Number</label>
                                <select name="dose"
                                        class="form-control"
                                        required>
                                    <option value="">Select Dose</option>
                                    <option value="1">1st Dose</option>
                                    <option value="2">2nd Dose</option>
                                    <option value="3">Booster Dose</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Preferred Date</label>
                                <input type="date"
                                       name="appointment_date"
                                       class="form-control"

                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Vaccination Centre</label>
                                <select name="centre_id"
                                        class="form-control"
                                        required>
                                    <option value="">Select Centre</option>
                                    <?php while ($c = $centreList->fetch_assoc()): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?> — <?= htmlspecialchars($c['city']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label>Medical Conditions (if any)</label>
                                <textarea name="medical_conditions"
                                          class="form-control"
                                          rows="3"
                                          placeholder="List any allergies or pre-existing conditions..."></textarea>
                            </div>

                            <div class="col-12 text-center mt-2">
                                <button type="submit"
                                        name="book_appointment"
                                        class="btn btn-primary px-5 py-3"
                                        style="font-size:1rem;">
                                    💉 Confirm Appointment
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>
</div>

    <!-- VACCINATION TIMELINE -->
    <div class="site-section" style="background:#fff;">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 mb-5 mb-lg-0">
            <span class="subheading">The Process</span>
            <h2 class="section-heading mb-4">Your Vaccination Journey</h2>
            <div class="vac-timeline">
              <div class="vac-step done">
                <h6>Step 1 — Register Online</h6>
                <small>Create your patient account and fill in personal details</small>
              </div>
              <div class="vac-step done">
                <h6>Step 2 — Book Appointment</h6>
                <small>Choose your preferred vaccine, date, and centre</small>
              </div>
              <div class="vac-step upcoming">
                <h6>Step 3 — Receive 1st Dose</h6>
                <small>Attend your scheduled appointment with valid ID</small>
              </div>
              <div class="vac-step">
                <h6>Step 4 — Observation Period</h6>
                <small>Wait 15–30 minutes post-injection for monitoring</small>
              </div>
              <div class="vac-step">
                <h6>Step 5 — 2nd Dose (if required)</h6>
                <small>Return after 3–12 weeks depending on vaccine type</small>
              </div>
              <div class="vac-step">
                <h6>Step 6 — Digital Certificate</h6>
                <small>Receive your official vaccination certificate via SMS/email</small>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="appt-card">
              <h5 class="text-pink font-weight-bold mb-4">📊 Vaccination Coverage</h5>
              <?php
              $coverage = [
                ['label'=>'Age 60+',   'pct'=>92], ['label'=>'Age 45–59', 'pct'=>85],
                ['label'=>'Age 30–44', 'pct'=>78], ['label'=>'Age 18–29', 'pct'=>65],
                ['label'=>'Age 12–17', 'pct'=>54], ['label'=>'Age 5–11',  'pct'=>38],
              ];
              foreach($coverage as $c): ?>
              <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <small class="font-weight-bold"><?= $c['label'] ?></small>
                  <small class="text-pink font-weight-bold"><?= $c['pct'] ?>%</small>
                </div>
                <div class="progress-vac"><div class="bar" style="width:<?= $c['pct'] ?>%"></div></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

<?php include 'footer.php' ?>
