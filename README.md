# Web-based Barangay Utility Application
Core PHP + MySQL (PDO). Simple MVC-style layout, no framework.

## How to run (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\abapooo`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin -> **Import** -> choose `sql/barangay_db.sql`.
4. Open http://localhost/abapooo/
5. If your MySQL has a password, change it in `core/dbConfig.php`.

Sample logins: `admin / Brgy@Admin2026` (System Admin), `staff / Brgy#Staff2026` (Barangay Staff).
Residents register themselves on the Register page.

## Folder structure
| Path | What it is |
|---|---|
| `core/dbConfig.php` | Database connection + session start |
| `core/models.php` | All database functions (the "Model") + small helpers |
| `core/handleForms.php` | Receives every form POST (the "Controller"), saves data, redirects |
| `core/layout.php` | Shared menu and footer (the "View" parts) |
| `sql/barangay_db.sql` | Tables from the ERD + sample data |
| `uploads/` | Reserved for uploaded files |
| `*.php` in the root | Pages (the "Views"), one per screen |
| `style.css` | All styling |

## Pages by role
- **Visitor:** `index.php`, `programs.php`, `announcements.php`, `login.php`, `register.php`
- **Resident:** `dashboard.php`, `programs.php` (Apply), `my_applications.php`, `concerns.php`, `profile.php`
- **Barangay Staff:** `dashboard.php`, `residents.php`, `manage_programs.php`, `review_applications.php`, `manage_announcements.php`, `manage_concerns.php`, `reports.php`
- **System Admin:** `dashboard.php`, `users.php`, `logs.php`

## How client side and server side talk (example: applying to a scholarship)
1. `programs.php` shows the **Apply** form (hidden fields `action=apply`, `program_id`).
2. The browser POSTs it to `core/handleForms.php`.
3. `handleForms.php` (`case 'apply'`) checks the role, the deadline and duplicates.
4. It calls `createApplication()` in `core/models.php`, which runs a prepared INSERT.
5. It redirects to `my_applications.php`, which calls `getApplications()` and shows the status.
6. Staff open `review_applications.php`, press Approve/Reject -> `case 'review_application'` -> `reviewApplication()`.

## Security notes
Prepared statements (PDO), `password_hash()` / `password_verify()`, `htmlspecialchars()` on all output (`e()`),
role checks on every page (`requireRole`) and every action (`need`).
