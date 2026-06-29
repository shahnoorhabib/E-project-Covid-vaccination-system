<?php
// ============================================================
// index.php — Hospital Panel entry point
// This panel is for a single logged-in hospital to manage its own
// details, doctors, vaccines, patients and appointments only — so
// there is no public "browse everything" landing page here anymore.
// ============================================================
require_once 'includes/auth.php';

if (is_hospital_logged_in()) {
    redirect('dashboard.php');
} else {
    redirect('login.php');
}
