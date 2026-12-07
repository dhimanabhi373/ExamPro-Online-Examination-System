# Online Examination System (PHP + MySQL)

A professional BCA-level web application with Admin and Student roles, secure login, exam management, timed MCQ tests, automatic marking, and result history.

## Requirements
- PHP 8.0+ (8.1+ recommended)
- MySQL 5.7+ / MariaDB
- Apache (XAMPP/WAMP/LAMP)
- Browser

## XAMPP setup
1. Install and start **Apache** and **MySQL** in XAMPP.
2. Extract this folder into `C:\xampp\htdocs\online-examination-system`.
3. Open `http://localhost/phpmyadmin` and create a database named `online_exam`.
4. Open `config/config.php` and check database settings (default XAMPP settings: user `root`, blank password).
5. Visit `http://localhost/online-examination-system/install.php` once. It creates tables and a first admin account.
6. Sign in at `http://localhost/online-examination-system/login.php`.
   - Admin: `admin@example.com`
   - Password: `Admin@123`
7. **Immediately change the admin password** from the Admin dashboard's Change Password link.
8. Delete `install.php` after successful installation.

## First use
- Sign in as admin and add subjects/exams/questions.
- Register a student using the Register page.
- Sign in as student, open an available exam, answer MCQs, and submit.
- Results are calculated on the server and shown in the student's Results page.

## Security notes
- Passwords use PHP `password_hash()` / `password_verify()`.
- Database access uses PDO prepared statements.
- Forms use CSRF tokens; output is escaped.
- Exam answers are not sent to the browser before submission.
- Server-side timing and scoring are enforced.
- This is an educational starter project. Before public deployment, enable HTTPS, configure secure cookies, rate limiting, backups, email verification, audit logging, and a production database account with limited privileges.

## Main folders
- `admin/` — admin dashboard, exam/question management
- `student/` — student dashboard, exam attempt and results
- `config/` — database and common functions
- `assets/` — CSS and JavaScript
- `database/schema.sql` — database schema (also installed by install.php)

## Troubleshooting
- **Database connection failed:** check MySQL is running and credentials in `config/config.php`.
- **404 Not Found:** ensure the folder is inside `htdocs` and URL folder name matches.
- **Blank page:** check PHP version and Apache PHP error log; temporarily enable `display_errors` only on local development.
- **Cannot install:** create the `online_exam` database first and grant the configured MySQL user access.
