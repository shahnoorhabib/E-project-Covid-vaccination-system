<?php // includes/footer.php ?>

<!-- ── FOOTER ── -->
<footer style="background: linear-gradient(135deg, #1a1a2e, #2d1b3d, #0d47a1); color: rgba(255,255,255,0.8); margin-top: 60px; padding-top: 60px;">
    <div class="container">
        <div class="row g-4">

            <!-- Brand Column -->
            <div class="col-lg-4">
                <h4 style="font-family:'Playfair Display',serif; color:#fff; font-size:1.5rem;">
                 <div class="logo">
                    <img  class="rounded-circle" src="assets/images/logo.png" alt="" width="82px" onerror="this.style.display='none'">
                 </div>
                </h4>
                <p style="font-size:0.88rem; line-height:1.8; margin-top:12px;">
                    A comprehensive Healthcare Management System for hospitals across Pakistan. Manage hospitals, doctors, vaccine inventory, and more — all from one place.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" style="width:38px;height:38px;background:rgba(255,255,255,0.12);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;text-decoration:none;transition:all 0.3s;"
                       onmouseover="this.style.background='#e91e8c'" onmouseout="this.style.background='rgba(255,255,255,0.12)'">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" style="width:38px;height:38px;background:rgba(255,255,255,0.12);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;text-decoration:none;transition:all 0.3s;"
                       onmouseover="this.style.background='#e91e8c'" onmouseout="this.style.background='rgba(255,255,255,0.12)'">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a href="#" style="width:38px;height:38px;background:rgba(255,255,255,0.12);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;text-decoration:none;transition:all 0.3s;"
                       onmouseover="this.style.background='#e91e8c'" onmouseout="this.style.background='rgba(255,255,255,0.12)'">
                        <i class="bi bi-linkedin"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-4">
                <h6 style="color:#fff; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:18px; font-size:0.8rem;">Quick Links</h6>
                <ul style="list-style:none; padding:0; margin:0;">
                    <?php
                    if (is_hospital_logged_in()) {
                        $links = [
                            ['dashboard.php','Dashboard'],
                            ['my_profile.php','My Profile'],
                            ['patients.php','Patients'],
                            ['appointments.php','Appointments'],
                        ];
                    } else {
                        $links = [
                            ['register.php','Register Hospital'],
                            ['login.php','Hospital Login'],
                        ];
                    }
                    foreach ($links as $l): ?>
                    <li style="margin-bottom:10px;">
                        <a href="<?= $l[0] ?>" style="color:rgba(255,255,255,0.7);text-decoration:none;font-size:0.87rem;transition:color 0.2s;"
                           onmouseover="this.style.color='#e91e8c'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">
                            <i class="bi bi-chevron-right me-1" style="font-size:0.7rem;"></i> <?= $l[1] ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- About -->
            <div class="col-lg-3 col-md-4">
                <h6 style="color:#fff; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:18px; font-size:0.8rem;">About This Panel</h6>
                <p style="font-size:0.85rem;color:rgba(255,255,255,0.7);line-height:1.8;">
                    A private dashboard for your hospital to manage its own doctors, vaccine inventory, patients and appointment requests.
                </p>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-4">
                <h6 style="color:#fff; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:18px; font-size:0.8rem;">Contact Info</h6>
                <div style="font-size:0.87rem; line-height:2;">
                    <div><i class="bi bi-geo-alt-fill me-2" style="color:#e91e8c;"></i> Karachi, Sindh, Pakistan</div>
                    <div><i class="bi bi-telephone-fill me-2" style="color:#e91e8c;"></i> +92-21-3000-0000</div>
                    <div><i class="bi bi-envelope-fill me-2" style="color:#e91e8c;"></i> admin@hospitalpanel.pk</div>
                    <div><i class="bi bi-clock-fill me-2" style="color:#e91e8c;"></i> Mon–Sat 8am–8pm</div>
                </div>
                <div style="margin-top:16px; padding:14px; background:rgba(233,30,140,0.18); border-radius:10px; font-size:0.82rem; border-left:3px solid #e91e8c;">
                    <i class="bi bi-shield-check me-1" style="color:#e91e8c;"></i>
                    <strong style="color:#fff;">Emergency Line:</strong><br>
                    <span style="font-size:1.3rem;font-weight:800;color:#fff;">1122</span>
                </div>
            </div>
        </div>

        <hr style="border-color:rgba(255,255,255,0.12); margin:40px 0 20px;">

        <div class="row align-items-center pb-4">
            <div class="col-md-6 text-center text-md-start" style="font-size:0.83rem;">
                © <?= date('Y') ?> HospitalPanel. All rights reserved. Built for Healthcare Management.
            </div>
            <div class="col-md-6 text-center text-md-end" style="font-size:0.83rem;">
                <a href="my_profile.php" style="color:rgba(255,255,255,0.6);text-decoration:none;margin:0 8px;" onmouseover="this.style.color='#e91e8c'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">My Profile</a>
                <a href="patients.php" style="color:rgba(255,255,255,0.6);text-decoration:none;margin:0 8px;" onmouseover="this.style.color='#e91e8c'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">Patients</a>
                <a href="appointments.php" style="color:rgba(255,255,255,0.6);text-decoration:none;margin:0 8px;" onmouseover="this.style.color='#e91e8c'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">Appointments</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Global JS helpers -->
<script>
// Auto-dismiss alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        if (el.classList.contains('alert-dismissible')) {
            let a = new bootstrap.Alert(el);
            a.close();
        }
    });
}, 4000);

// Confirm delete
document.querySelectorAll('.btn-confirm-delete').forEach(btn => {
    btn.addEventListener('click', function(e) {
        if (!confirm('Are you sure you want to delete this record? This action cannot be undone.')) {
            e.preventDefault();
        }
    });
});

// Bootstrap form validation
(function() {
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
</body>
</html>
