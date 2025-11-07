Professional PHP Quiz Project with Admin CRUD

Setup steps:
1. Copy the project folder into your webserver root (e.g., /xampp/htdocs/ or /var/www/html/).
2. Import 'sql/quiz_schema.sql' into MySQL to create database and sample data.
   - You can use phpMyAdmin or the MySQL CLI:
     mysql -u root -p < sql/quiz_schema.sql
3. Update database credentials in includes/config.php (DB_USER, DB_PASS).
4. Open in browser: http://localhost/professional_quiz_with_admin/public/
5. Create an admin account:
   - Visit: http://localhost/professional_quiz_with_admin/public/admin/setup_admin.php
   - Create username and password. After creating admin, delete setup_admin.php for security.
6. Admin login: http://.../public/admin/admin_login.php
   Admin dashboard allows adding/editing/deleting questions and managing content.

Notes:
- This project uses PHP sessions and PDO. Ensure PDO MySQL extension is enabled.
- For production, run over HTTPS and protect admin setup script.
