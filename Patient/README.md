# 💉 VacciPortal — COVID-19 Vaccination User Portal
## Pink · White · Blue Theme | PHP + MySQL

---

## 📋 Pages (12 PHP Pages)

| Page | Description |
|------|-------------|
| `index.php` | Home — hero, stats, features, symptoms, steps, news |
| `vaccination.php` | All available vaccines with efficacy bars + FAQ |
| `symptoms.php` | COVID-19 symptoms with severity guide |
| `prevention.php` | Prevention tips — mask, distancing, handwash |
| `centers.php` | Vaccination centers with city filter (DB connected) |
| `patients.php` | Patient registry — search by CNIC/name (DB connected) |
| `patient-detail.php` | Patient profile, dose history, certificate (DB connected) |
| `book-appointment.php` | Full appointment booking form (saves to DB) |
| `contact.php` | Contact form with FAQ (saves to DB) |
| `single.php` | News/blog article detail |
| `header.php` | Reusable header + navbar |
| `footer.php` | Reusable footer + scripts |

---

## 🗄️ Database Tables

| Table | Description |
|-------|-------------|
| `patients` | Patient personal info and CNIC |
| `vaccines` | COVID-19 vaccine details and availability |
| `centers` | Vaccination centers across Pakistan |
| `vaccination_records` | Dose records per patient |
| `appointments` | Online appointment bookings |
| `contact_messages` | Contact form submissions |

---

## 🚀 Setup Instructions

### 1. Requirements
- PHP 7.4+ or PHP 8.x
- MySQL 5.7+ or MariaDB
- XAMPP / WAMP / LARAGON

### 2. Import Database
1. Open **phpMyAdmin** → Import tab
2. Choose `database.sql` → Click **Go**
3. Database `vacciportal` will be created with all tables + seed data

### 3. Configure Connection
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // your MySQL username
define('DB_PASS', '');           // your MySQL password
define('DB_NAME', 'vacciportal');
```

### 4. Move Files
Copy `vacciportal/` folder to:
- **XAMPP**: `C:/xampp/htdocs/`
- **WAMP**: `C:/wamp64/www/`
- **Linux**: `/var/www/html/`

### 5. Open in Browser
```
http://localhost/vacciportal/
```

---

## 🎨 Theme Colors

| Name | Hex | Usage |
|------|-----|-------|
| Pink | `#e91e8c` | Primary buttons, hero, accents |
| Pink Dark | `#b5156c` | Gradients, hover |
| Blue | `#1565c0` | Secondary, info cards |
| Blue Dark | `#0d47a1` | Gradients |
| White | `#ffffff` | Cards, surfaces |

---

## 📦 Pre-loaded Seed Data
- **7 vaccines** — Pfizer, Moderna, AstraZeneca, J&J, Sinopharm, Sputnik V, CanSino
- **8 centers** — Karachi, Lahore, Islamabad, Peshawar
- **10 patients** — with realistic Pakistani CNICs
- **14 vaccination records** — linking patients to doses
- **6 appointments** — in various statuses

**Emergency Helpline: 1166 | 📞 115**
