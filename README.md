# VaxSystem — Unified Vaccination Management Platform

This project runs on **one single MySQL database: `vaccinationsystem`**,
shared by all three panels:

| Panel | Folder | Purpose |
|---|---|---|
| Admin Dashboard | `covid_admin/` | Staff/admin UI |
| Hospital Panel | `hospital_panel/` | Manage hospitals, doctors, services, vaccine stock |
| Patient Portal | `Patient/` | Public-facing booking, profile, vaccination history |

## 1. Import the database

A single SQL file sets up everything — tables, relationships, and
sample/demo data:

```
database/vaxsystem.sql
```

**Using phpMyAdmin:**
1. Open phpMyAdmin → click **Import**.
2. Choose `database/vaxsystem.sql`.
3. Click **Go**. This creates the `vaccinationsystem` database automatically.

**Using the command line:**
```bash
mysql -u root -p < database/vaxsystem.sql
```

No need to create the database first — the script does
`CREATE DATABASE IF NOT EXISTS vaccinationsystem` for you. The script
can also be safely re-imported if you need to reset/refresh the demo
data — it disables foreign key checks during import so re-running it
won't throw constraint errors.

## 2. Set your database credentials

All panels read their connection settings from one of these
files — update the username/password to match your local MySQL setup
(default XAMPP/WAMP credentials are already filled in: user `root`,
empty password):

- `db.php` (root level)
- `hospital_panel/includes/config.php`
- `Patient/includes/config.php`
- `Patient/db.php`

All four already point at the same database name: `vaccinationsystem`.

## 3. Demo logins

**Admin account:**
- **Email:** `admin@vaxsystem.pk`
- **Password:** `password123`
- Log in at root `login.php`, routes to `covid_admin/html/index.php`.

**Demo patient account:**
- **Email:** `fatima.zahra@email.com`
- **Password:** `password123`
- Log in at root `login.php`, routes to `Patient/index.php`. Or
  register a new patient account via `signup.php`.

**Hospital panel logins** — each of the 5 seeded hospitals has its
own password-protected account at `hospital_panel/login.php`:

| Hospital | Email | Password |
|---|---|---|
| Aga Khan University Hospital | `info@aku.edu` | `AKU@2026` |
| Shaukat Khanum Memorial Cancer Hospital | `info@shaukatkhanum.org.pk` | `Shaukat@2026` |
| Indus Hospital | `info@indushospital.org.pk` | `Indus@2026` |
| Services Hospital Lahore | `services@shl.gop.pk` | `Services@2026` |
| Liaquat National Hospital | `contact@lnh.edu.pk` | `Liaquat@2026` |

A logged-in hospital can only see and manage its own doctors,
vaccines, patients, and appointments — never another hospital's data.

## 4. Sample data included

Every hospital comes seeded with its own:
- **Doctors** (4–5 each, 20 total)
- **Vaccines** in stock (5–6 each, 27 total)
- **Services** offered (3–4 each, 16 total)
- **Patients** registered to that hospital (3–6 each, 22 total)
- **Appointments** and **vaccination records** tied to its patients
  and vaccines (10 appointments, 20 administered-dose records, 8
  issued certificates)

## 5. What changed in this consolidation

Previously this project had **four separate, conflicting databases**:
`vaccination_db`, `vacciportal`, `hospital_panel`, and a stray
`hospital_system` — each with its own copy of overlapping tables
(multiple incompatible `appointments`/`users`/`vaccines` designs).

Everything has been merged into one schema (`database/vaxsystem.sql`):

- **`users`** — single login table for every role (admin, hospital,
  doctor, nurse, receptionist, patient).
- **`hospitals`** — now includes a `password` column (bcrypt-hashed)
  so each hospital can log in to its own panel.
- **`doctors`**, **`services`** — from the hospital panel, unchanged
  in structure.
- **`vaccines`** — merged hospital-stock design with the
  patient-portal's catalog fields (`name`/`vaccine_name` are kept in
  sync automatically by a database trigger, so either panel can write
  to either column).
- **`centres`** (+ a `centers` view for the American-spelling pages
  that already existed in the codebase) — vaccination locations.
- **`patients`** — now includes a `hospital_id` column linking each
  patient to the hospital that registered them.
- **`appointments`**, **`vaccinations`**, **`certificates`** — one
  consistent design replacing four previously incompatible
  appointment table layouts.
- **`contact_messages`**, **`alerts`** — supporting tables for the
  contact form and admin notifications.

### Bugs fixed in this pass

- **Database name mismatch**: the SQL script created an empty,
  unused `vaxsystem` database while every PHP file actually connects
  to `vaccinationsystem`. The script now creates and uses
  `vaccinationsystem` directly, matching all the PHP config files.
- **Missing hospital passwords**: the `hospitals` table had no
  `password` column at all, so `hospital_panel/login.php` could never
  authenticate anyone. Added the column plus a real bcrypt password
  for all 5 hospitals.
- **Broken patient portal links**: root `index.php` and `login.php`
  linked to a non-existent `VacciPortal/`/`patient/` folder (wrong
  name and wrong case). Both now correctly point to `Patient/`.
- **Dead root `dashboard.php`**: previously included a non-existent
  `Hospital/index.php`. Replaced with a working role-based redirect.
- **Wrong column name** in `Patient/centers.php`: referenced
  `daily_capacity`, which doesn't exist on the `centres` table
  (the real column is `capacity`) — this caused a PHP warning and
  always displayed "0 doses" on every vaccination center card.
- **Non-reentrant SQL import**: re-running the import over an
  existing database failed with foreign key errors. The script now
  disables/re-enables foreign key checks around the import so it can
  be re-run safely.
- Removed a stale, outdated duplicate copy of the admin panel
  (`covid_admin/covid_admin/`) and two empty unused stub files
  (root `header.php`/`footer.php`) left over from earlier edits.

Every PHP file across all three panels was syntax-checked, every
`include`/`require` path was verified to resolve, and every page in
every panel was smoke-tested against a live database (including
actually logging in as each hospital and submitting a real
appointment booking) — all with zero PHP errors or warnings.

## 6. Folder structure

```
Website/
├── database/
│   └── vaxsystem.sql        ← Import this single file
├── db.php                   ← Root-level DB connector
├── login.php / signup.php / logout.php / index.php / dashboard.php
├── covid_admin/              (admin dashboard)
├── hospital_panel/
│   └── includes/config.php  ← DB connector
└── Patient/
    ├── db.php                ← Legacy-style DB connector
    └── includes/config.php  ← Main DB connector
```
