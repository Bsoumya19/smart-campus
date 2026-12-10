SMART CAMPUS LOST & FOUND — SETUP (XAMPP)

REQUIREMENTS
- XAMPP with Apache, MySQL and PHP 8+
- A modern browser

INSTALL
1. Extract the SmartCampusLostFound folder into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin/
4. Choose Import, select database.sql from this project, then click Import/Go.
   (The SQL creates the database and all required tables.)
5. Open http://localhost/SmartCampusLostFound/

FIRST ACCOUNT / ADMIN
1. Register a normal account through the website.
2. In phpMyAdmin select smartcampus_lost_found, open the SQL tab and run:
   UPDATE users SET role='admin' WHERE email='YOUR_REGISTERED_EMAIL';
   Replace YOUR_REGISTERED_EMAIL with the exact email used at registration.
3. Log out and log in again. The Admin link will appear.

IMPORTANT
- Default XAMPP database settings are in config.php (root with blank password).
  If your MySQL root account has a password, update $dbpass in config.php.
- Uploaded images are stored in the uploads folder, created automatically.
- Only JPG, PNG and WEBP images up to 3 MB are accepted.
- This is a college mini-project starter. Before public deployment, configure HTTPS,
  email verification, rate limiting, backups and stricter operational security.
- Do not share your database password or real student credentials.
