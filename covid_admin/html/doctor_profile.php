<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT d.*, h.name AS hospital_name
        FROM doctors d
        LEFT JOIN hospitals h ON d.hospital_id = h.id
        WHERE d.id = $id
        LIMIT 1";

$result = mysqli_query($conn, $sql);

if(!$result || mysqli_num_rows($result) == 0){
    die("Doctor not found");
}

$doctor = mysqli_fetch_assoc($result);

$pageTitle = $doctor['name'];
include 'header.php';
?>

<div class="admin-shell">
<?php include 'sidebar.php'; ?>

<div class="admin-main">
<?php include 'navbar.php'; ?>

<main class="dashboard-content">
<div class="container-fluid px-3 px-lg-4 py-4">

    <div class="mb-4">
        <a href="doctors.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card border-0 shadow-lg overflow-hidden">
        
        <div class="card-header text-white text-center py-5"
             style="background:linear-gradient(135deg,var(--pink),var(--blue));">

            <?php if(!empty($doctor['photo'])): ?>
                <img src="../uploads/doctors/<?= htmlspecialchars($doctor['photo']) ?>"
                     class="rounded-circle border border-4 border-white shadow"
                     width="140"
                     height="140"
                     style="object-fit:cover;">
            <?php else: ?>
                <div class="rounded-circle bg-white text-primary mx-auto d-flex align-items-center justify-content-center"
                     style="width:140px;height:140px;font-size:50px;font-weight:bold;">
                    <?= strtoupper(substr($doctor['name'],0,1)) ?>
                </div>
            <?php endif; ?>

            <h2 class="mt-3 mb-1">
                <?= htmlspecialchars($doctor['name']) ?>
            </h2>

            <p class="mb-0 fs-5">
                <?= htmlspecialchars($doctor['specialization']) ?>
            </p>
        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-light">
                        <div class="card-body">

                            <h5 class="mb-4">
                                <i class="bi bi-person-circle"></i>
                                Personal Information
                            </h5>

                            <p><strong>Gender:</strong><br>
                                <?= htmlspecialchars($doctor['gender']) ?>
                            </p>

                            <p><strong>Phone:</strong><br>
                                <?= htmlspecialchars($doctor['phone']) ?>
                            </p>

                            <p><strong>Email:</strong><br>
                                <?= htmlspecialchars($doctor['email']) ?>
                            </p>

                            <p><strong>Status:</strong><br>
                                <span class="badge bg-success">
                                    <?= htmlspecialchars($doctor['status']) ?>
                                </span>
                            </p>

                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-light">
                        <div class="card-body">

                            <h5 class="mb-4">
                                <i class="bi bi-mortarboard"></i>
                                Professional Details
                            </h5>

                            <p><strong>Specialization:</strong><br>
                                <?= htmlspecialchars($doctor['specialization']) ?>
                            </p>

                            <p><strong>Qualification:</strong><br>
                                <?= htmlspecialchars($doctor['qualification']) ?>
                            </p>

                            <p><strong>Experience:</strong><br>
                                <?= (int)$doctor['experience_years'] ?> Years
                            </p>

                            <p><strong>Joining Date:</strong><br>
                                <?= date('d M Y', strtotime($doctor['joining_date'])) ?>
                            </p>

                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-light">
                        <div class="card-body">

                            <h5 class="mb-4">
                                <i class="bi bi-hospital"></i>
                                Hospital Details
                            </h5>

                            <p>
                                <strong>Assigned Hospital:</strong><br>
                                <?= htmlspecialchars($doctor['hospital_name']) ?>
                            </p>

                            <div class="text-center mt-4">
                                <i class="bi bi-hospital-fill"
                                   style="font-size:60px;color:var(--blue);"></i>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <div class="card border-0 bg-light mt-4">
                <div class="card-body">

                    <h5>
                        <i class="bi bi-file-earmark-medical"></i>
                        Doctor Bio
                    </h5>

                    <hr>

                    <p class="mb-0">
                        <?= !empty($doctor['bio'])
                            ? nl2br(htmlspecialchars($doctor['bio']))
                            : 'No biography available.' ?>
                    </p>

                </div>
            </div>

        </div>

    </div>

</div>
</main>

<?php include 'footer.php'; ?>