Web Confess - Project for Pemrograman Web Practical Assignment
--------------------------------------------------------------
Location: /confess_project

How to run locally:
1. Put the project folder into your local webserver (e.g., XAMPP htdocs or /var/www/html).
2. Import SQL file: confess_db.sql into MySQL.
3. Edit config/koneksi.php if your DB credentials are different.
4. Access:
   - Public: http://localhost/confess_project/index.php
   - Register admin: http://localhost/confess_project/register.php (or use default admin/admin123)
   - Admin dashboard: http://localhost/confess_project/admin/dashboard.php (after login)
Notes:
- For demo simplicity, passwords are stored in plain text in this example. Replace with password_hash() in production.
