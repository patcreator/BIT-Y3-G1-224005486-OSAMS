# ONLINE SCHOOL ALUMNI MANAGEMENT SYSTEM

**Project Owner:** NSHIMIYIMANA PATRICK  
**Registration Number:** 224005486  
**Project Number:** 85  
**Project Type:** Web-Based Alumni Management System  
**Architecture:** Strict Native PHP 8+ MVC (Model–View–Controller)

---

## 1. System Overview

The **Online School Alumni Management System** is a complete, database-driven web application built for managing a school's alumni

It delivers **three distinct experiences and layouts**:

1. **Public Website / Visitor Experience (`public` layout)** - Open landing page frontpage.
2. **Registered User Portal (`portal` layout)** - Shared dashboard for **Alumni** and approved **Staff**, with role-based capabilities and staff module permissions (`manage_alumni`, `manage_events`, `manage_donations`, `view_reports`, `view_activity_logs`).
3. **Administrator Management Portal (`admin` layout)** - CRUD, staff approval/rejection workflows, account role & status management, authorized donation deletion, CSV exports, printable analytics reports, system settings, and database operational diagnostics.

---

## 2. Strict Technology Stack

- **Backend:** Native PHP 8+
- **Database Layer:** PDO (`PDO::ATTR_EMULATE_PREPARES => false`) with MySQL / MariaDB (`InnoDB`, `utf8mb4`)
- **Frontend & Styling:** HTML5, CSS3
- **Client Scripting:** JavaScript
- **Target Local Environment:** XAMPP (Apache + MySQL + phpMyAdmin)

## 4. XAMPP Installation & Setup Instructions

### Step 1 - Start Apache & MySQL in XAMPP
1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache** and **MySQL**.
3. Ensure `mod_rewrite` is enabled in Apache.

### Step 2 - Place the Project in XAMPP
Copy the `online-school-alumni` folder into your XAMPP `htdocs` directory:
```text
C:\xampp\htdocs\online-school-alumni
```

### Step 3 - Import the Database via phpMyAdmin (or MySQL CLI)
1. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
2. Click **Import**, choose `database/schema.sql`, and click **Import** to create the `online_school_alumni` database and all 11 tables with foreign keys.
3. Optional (recommended for immediate testing): Import `database/seed.sql` to  sample records, events, donations, permissions, and verification accounts.

*Alternative CLI command:*
```bash
mysql -u root < database/schema.sql
mysql -u root < database/seed.sql
```

### Step 4 - Configure `.env`
1. Copy `.env.example` to `.env`
2. Verify your MySQL credentials in `.env` (XAMPP defaults are `DB_USERNAME=root` and `DB_PASSWORD=""`).
---

## 5. Initial Secure Administrator Setup & Seeded Accounts

### Fresh Database
If you import only `database/schema.sql` without `seed.sql`:
1. Visit `/login` and click **Run Initial Administrator Setup** (or navigate directly to `/setup-admin`).
2. Enter the `INITIAL_SETUP_KEY` defined in `.env` (default: `OSAMS-SETUP-2026`) along with your Administrator credentials.
3. Once the first Administrator exists, `/setup-admin` automatically locks permanently.

### Seeded Verification Accounts (`database/seed.sql`)

| Role | Username | Email | Password | Notes |
|---|---|---|---|---|
| **Administrator** | `patrick_admin` | `admin@schoolalumni.edu.rw` | `Admin@2026!` | Full access to `/admin/*` |
| **Approved Staff** | `j_uwimana` | `staff@schoolalumni.edu.rw` | `Staff@2026!` | Granted Alumni, Events, Donations, Reports & Logs permissions |
| **Limited Staff** | `c_ingabire` | `cingabire@schoolalumni.edu.rw` | `Staff@2026!` | Granted Events & Reports permissions only |
| **Pending Staff** | `e_mugisha` | `emugisha@schoolalumni.edu.rw` | `Staff@2026!` | Blocked from login until approved by Admin |
| **Active Alumni** | `aline_m` | `aline.mukamana@alumni.rw` | `Alumni@2026!` | Linked to Alumni #1 with personal donations |
| **Active Alumni** | `eric_h` | `eric.habimana@alumni.rw` | `Alumni@2026!` | Linked to Alumni #2 |
| **Suspended Alumni** | `claude_n` | `claude.ndayisaba@alumni.rw` | `Alumni@2026!` | Demonstrates suspended login block |

---

## 6. Security & Integrity Highlights

- **Password Security:** `password_hash()` (bcrypt) & `password_verify()`; plaintext or hashed passwords are never rendered.
- **SQL Injection Prevention:**PDO prepared statements with `ATTR_EMULATE_PREPARES = false`.
- **CSRF Protection:** Synchronizer tokens validated on all state-changing `POST` and AJAX requests.
- **Session Hardening:** `HttpOnly`, `SameSite=Lax`, strict mode, idle timeout, and `session_regenerate_id(true)` on login and password change.
- **Rate Limiting:** Blocks brute-force login attempts per IP/identifier using `login_history`.
- **Financial & Audit Integrity:** `ON DELETE RESTRICT` + application-level checks prevent deleting Alumni or Events with financial donation records; `activity_logs` is strictly append-only.

## 7. DEMO URL
[\[Watch video\](https://youtube.com/videourl) ](https://youtu.be/Gl3X9yI32vo)