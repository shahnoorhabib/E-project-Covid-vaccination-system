# 🏥 HospitalPanel — Healthcare Management System

# 🏥 HospitalPanel — Healthcare Management System

A complete **PHP + MySQL** hospital administration panel with a pink/white/blue theme.

## 🔐 What changed: hospital login & self-service flow

This panel now requires **each hospital to log in** to manage its own data. Concretely:

- **Public visitors** (no login) can browse `hospitals.php`, `view_hospital.php`, `doctors.php`, `view_doctor.php`, `vaccines.php`, `covid.php`, `services.php` — all **read-only**.
- **`register.php`** now also creates a **password** for the hospital and logs it in immediately afterward.
- **`login.php` / `logout.php`** — a hospital signs in with the email + password set at registration.
- **`my_profile.php`** is a hospital's own detail/profile page once logged in: view & update its own info, manage its own doctors and vaccines, and see/respond to patient appointments. Visiting `view_hospital.php?id=<your own id>` while logged in redirects here automatically.
- **`edit_hospital.php`** always edits the *logged-in* hospital — it ignores any `?id=` in the URL, so one hospital can never edit another's record.
- **`add_doctor.php` / `edit_doctor.php` / `delete_doctor.php`** and **`add_vaccine.php` / `edit_vaccine.php` / `delete_vaccine.php`** are all scoped to the logged-in hospital's own `hospital_id`. Doctors/vaccines belonging to other hospitals can't be touched, even by guessing IDs in the URL.
- **`appointments.php`** lists patient appointments for the logged-in hospital and lets it **Accept** or **Reject** each pending request.
- **`dashboard.php`** is now a hospital-scoped dashboard (stats only for your own hospital), and requires login.

### Shared-database safety

This project connects to the same `vaccinationsystem` database used by other panels. To add login + appointments without breaking anything else:

- `includes/config.php` runs a small, **non-destructive** auto-migration on every page load:
  - Adds a `password` column to `hospitals` **only if it's missing**.
  - Creates an `appointments` table **only if one doesn't already exist**.
- `includes/auth.php` reads whatever columns the `appointments` table actually has (in case another panel already created it with different column names) and adapts the appointment pages to match, instead of assuming a fixed schema.

No existing tables, columns, or rows are ever dropped or renamed.

---

## 📋 Pages Included

| File | Access | Description |
|---|---|---|
| `index.php` | Public | Home / landing page, login-aware CTAs |
| `hospitals.php` | Public | Browse all hospitals, search & filter (read-only) |
| `view_hospital.php` | Public | Hospital detail (read-only); redirects owner to `my_profile.php` |
| `doctors.php` / `view_doctor.php` | Public | Browse doctors (read-only) |
| `vaccines.php` / `covid.php` | Public | Vaccine inventory (read-only) |
| `services.php` | Public | Hospital services by category |
| `register.php` | Public | Register a hospital + create its login |
| `login.php` / `logout.php` | Public | Hospital sign in / sign out |
| `my_profile.php` | **Hospital login required** | Your own hospital's profile, staff, vaccines, services |
| `edit_hospital.php` | **Hospital login required** | Edit your own hospital's details (+ optional password change) |
| `delete_hospital.php` | **Hospital login required** | Delete your own hospital account |
| `add_doctor.php` / `edit_doctor.php` / `delete_doctor.php` | **Hospital login required** | Manage your own doctors |
| `add_vaccine.php` / `edit_vaccine.php` / `delete_vaccine.php` | **Hospital login required** | Manage your own vaccines |
| `appointments.php` | **Hospital login required** | Accept / reject patient appointment requests |
| `dashboard.php` | **Hospital login required** | Your hospital's own stats dashboard |
| `about.php` / `contact.php` / `404.php` | Public | Informational pages |

---

## 🚀 Setup Instructions

### 1. Requirements
- PHP 7.4+ or PHP 8.x
- MySQL 5.7+ or MariaDB
- A web server: **XAMPP**, **WAMP**, **LARAGON**, or **MAMP**

### 2. Database

This panel connects to the **shared** `vaccinationsystem` database (the same one used by other panels in this system). If you're running it standalone, create that database and import whatever base schema you're using for `hospitals`, `doctors`, `vaccines`, and `services` — the auto-migration described above will then add the `password` column and `appointments` table automatically the first time any page runs.

### 3. Configure Database Connection

Open `includes/config.php` and update:

```php
define('DB_HOST', 'localhost');   // Usually 'localhost'
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password (blank for XAMPP default)
define('DB_NAME', 'vaccinationsystem');
```

### 4. Move Files to Web Root

- **XAMPP**: Copy the `hospital_panel` folder to `C:/xampp/htdocs/`
- **WAMP**: Copy to `C:/wamp64/www/`
- **MAMP**: Copy to `/Applications/MAMP/htdocs/`
- **Linux Apache**: Copy to `/var/www/html/`

### 5. Open in Browser

```
http://localhost/hospital_panel/
```

Register a hospital at `register.php` (this creates its login), then sign in at `login.php` to reach `my_profile.php`.

---

## 🎨 Theme Colors

| Color | Hex | Usage |
|-------|-----|-------|
| Pink | `#e91e8c` | Primary actions, headers, accents |
| Pink Dark | `#b5156c` | Hover states, gradients |
| Blue | `#1565c0` | Secondary actions, info, cards |
| Blue Dark | `#0d47a1` | Hover states, gradients |
| White | `#ffffff` | Backgrounds, cards |

---

## ⚙️ Technologies Used

- **PHP 8** — Server-side logic, form handling, CRUD, sessions/auth
- **MySQL** — Relational database
- **Bootstrap 5.3** — Responsive UI framework
- **Bootstrap Icons 1.11** — 1800+ icons
- **Chart.js 4** — Dashboard doughnut chart
- **Google Fonts** — Poppins + Playfair Display
- **CSS Variables** — Consistent theming throughout

---

## ✅ Features

- ✅ Hospital login/registration — each hospital manages only its own data
- ✅ Self-service profile editing with optional password change
- ✅ Accept / reject patient appointments
- ✅ Public, read-only browsing for hospitals/doctors/vaccines
- ✅ Full CRUD for a hospital's own doctors & vaccines
- ✅ Server-side + client-side form validation
- ✅ Search & filter on all listing pages
- ✅ COVID-19 dedicated page with vaccine table
- ✅ Hospital-scoped dashboard with live statistics
- ✅ Responsive design (mobile + desktop)
- ✅ Flash messages (success/error)
- ✅ Confirm-before-delete prompts
- ✅ Safe, non-destructive auto-migration for the shared database

---

## 📁 Folder Structure

```
hospital_panel/
├── includes/
│   ├── config.php       ← DB connection + safe auto-migration + helpers
│   ├── auth.php         ← Login/session helpers + appointment column detection
│   ├── header.php       ← Global header + login-aware navbar
│   └── footer.php       ← Global footer + JS
├── index.php            ← Home page
├── login.php            ← Hospital login
├── logout.php           ← Hospital logout
├── register.php         ← Register hospital + create login
├── my_profile.php       ← Logged-in hospital's own profile page
├── appointments.php     ← Accept/reject patient appointments
├── dashboard.php        ← Hospital-scoped dashboard
├── hospitals.php        ← All hospitals (public, read-only)
├── view_hospital.php    ← Hospital detail (public, read-only)
├── edit_hospital.php    ← Edit your own hospital
├── delete_hospital.php  ← Delete your own hospital account
├── doctors.php          ← All doctors (public, read-only)
├── add_doctor.php       ← Add doctor to your own hospital
├── view_doctor.php      ← Doctor profile (public, read-only)
├── edit_doctor.php      ← Edit your own doctor
├── delete_doctor.php    ← Remove your own doctor
├── vaccines.php         ← Vaccine listing (public, read-only)
├── add_vaccine.php      ← Add vaccine to your own hospital
├── edit_vaccine.php     ← Edit your own vaccine
├── delete_vaccine.php   ← Delete your own vaccine
├── covid.php            ← COVID-19 page
├── services.php         ← Hospital services
├── about.php            ← About page
├── contact.php          ← Contact + FAQ
└── 404.php              ← Error page
```

---

**Built with ❤️ for Pakistan's healthcare system**
