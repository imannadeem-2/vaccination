VAXCARE — PHP + MYSQLI VACCINATION MANAGEMENT SYSTEM
====================================================

STACK
- PHP 8.1+ with MySQLi (no PDO)
- MySQL / MariaDB
- HTML, CSS and lightweight JavaScript
- No React, Node.js, Composer or build step

INSTALLATION (XAMPP)
1. Extract the vaccination-management-system folder into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin
4. Import database/vaccination_db.sql.
5. Confirm config.php uses DB_NAME vaccination_db, DB_USER root and DB_PASS '' (default XAMPP).
6. Visit http://localhost/vaccination-management-system/seed.php once.
7. Admin access: admin@vaxcare.local / Admin@12345
8. Sign in using the "Admin / Staff sign in" link on the home page.
9. Change the temporary admin password after first sign-in, then delete seed.php.
10. Open http://localhost/vaccination-management-system/

ROLES
Parent: manage children, find hospitals with available vaccines, request appointments, track due dates and view vaccination records.
Hospital: update vaccine availability, review appointments and record vaccination outcomes.
Admin: one dashboard for requests, bookings, hospitals, vaccines, schedules, children and reports.

DATABASE
The supplied schema is retained: users, hospitals, children, vaccines, hospital_vaccines, bookings, vaccination_records and vaccine_schedule.

IMPORTANT
- All database access is through MySQLi. The includes/db.php file provides a small helper layer for the existing page code.
- Passwords use password_hash/password_verify; forms use CSRF tokens; output is escaped.
- Seed vaccine milestones are demonstration data only. Verify the official national immunization schedule before real-world clinical use.
- For production, configure HTTPS, database credentials, backups and role permissions. Remove seed.php after setup.
