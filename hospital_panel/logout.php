<?php
require_once 'includes/auth.php';

unset($_SESSION['hospital_id']);
unset($_SESSION['hospital_name']);
session_regenerate_id(true);

setFlash('success', 'You have been logged out.');
redirect('login.php');
