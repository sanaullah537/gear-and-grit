# Gear & Grit Bicycle Repair — Full Stack Website

A responsive business website with a working admin panel, built with **PHP + MySQL** (no framework) so it runs directly on XAMPP/WAMP/MAMP or any standard PHP+MySQL localhost setup.

## Tech Stack
- PHP (PDO for all database access, prepared statements throughout)
- MySQL / MariaDB
- Vanilla HTML/CSS/JS (no build step, no dependencies)

## Features
- **Public site:** Home, About, Services, Contact (with a working, database-backed contact form)
- **Admin panel:** secure login (bcrypt password hashing, session-based auth), dashboard with stats
- **Full CRUD:** Add / Edit / Delete for Services, Add / Delete for Gallery photos
- **Image upload:** validated (type + size) file uploads for services and gallery, stored in `/uploads`
- **Database:** 5 related tables — `admin_users`, `categories`, `services`, `gallery`, `contact_messages` — linked with foreign keys
- **Fully responsive:** mobile nav, fluid grids, tested down to ~360px width

## Setup Instructions (XAMPP example)

1. Copy the `gear-and-grit` folder into your `htdocs` directory (e.g. `C:\xampp\htdocs\gear-and-grit`).
2. Start Apache and MySQL in the XAMPP control panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create nothing manually — just import `database.sql` (it creates the `gear_and_grit` database and all tables for you).
4. If your MySQL root user has a password, update `config/db.php` with your credentials.
5. Visit `http://localhost/gear-and-grit/setup_admin.php` **once** in your browser. This creates the default admin login:
   - Username: `admin`
   - Password: `admin123`
6. **Delete `setup_admin.php`** after running it (it's a one-time setup script and shouldn't stay on a live server).
7. Visit `http://localhost/gear-and-grit/index.php` to see the live site.
8. Visit `http://localhost/gear-and-grit/admin/login.php` to log into the admin panel.

## Folder Structure
```
gear-and-grit/
├── index.php, about.php, services.php, contact.php   ← public pages
├── config/db.php                                       ← database connection
├── includes/                                           ← shared header/footer
├── css/style.css, js/script.js
├── uploads/                                             ← uploaded images land here
├── database.sql                                         ← import this into MySQL
├── setup_admin.php                                      ← run once, then delete
└── admin/
    ├── login.php, logout.php, dashboard.php, messages.php
    ├── services/ (list.php, add.php, edit.php, delete.php)
    ├── gallery/  (list.php, add.php, delete.php)
    └── includes/ (auth.php, admin_header.php, admin_footer.php)
```

## Notes for Your Project Report
- **Business Problem:** local bike shop had no online presence or way for customers to see services/pricing or reach out without calling.
- **Proposed Solution:** this site — responsive marketing site + easy-to-use admin panel so shop staff (non-developers) can update services, prices, and photos themselves.
- **Security measures included:** prepared statements (SQL injection protection), `password_hash`/`password_verify` for admin login, session-based access control on every admin page, file-type and file-size validation on uploads, `.htaccess` blocking script execution inside `/uploads`.
- Feel free to swap in your own real local business name, colors, and content — everything is centralized in `css/style.css` and the page files.
