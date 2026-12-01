# KapitBayan – Community Feedback and Suggestion Portal

A PHP 8+ / MySQL / Bootstrap 5 community engagement application for local XAMPP demonstration.

## Demo accounts
- **Administrator:** `admin@kapitbayan.local` / `Admin@KB2026!`
- **Community member:** `member@kapitbayan.local` / `Member@KB2026!`

Run `install.php` once after importing the database to create these accounts with PHP `password_hash()` hashes and seed starter categories, announcements, and events. **Delete `install.php` after successful installation.** Change demo passwords before any real deployment.

## XAMPP installation
1. Copy the `KAPITBAYAN_FINAL_PROJECT` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/kapitbayan_database.sql`. The SQL creates `kapitbayan_db` and all required tables.
5. Check `config/database.php`. Default XAMPP settings are host `127.0.0.1`, user `root`, blank password, database `kapitbayan_db`.
6. Visit `http://localhost/KAPITBAYAN_FINAL_PROJECT/install.php` once to create demo accounts and initial content.
7. Delete `install.php` from the project folder.
8. Open `http://localhost/KAPITBAYAN_FINAL_PROJECT/`.

## Requirements
- PHP 8.1+ with PDO MySQL, Fileinfo, and GD enabled
- MySQL/MariaDB
- Apache with PHP
- Internet connection for Bootstrap, Google Fonts, and Chart.js CDN assets

## Included modules
- Public landing page, announcements, events, about, and contact
- Member registration/login, feedback submissions, reference tracking, notifications, event registration, profile/password changes
- Admin dashboard, live database counts/charts, submission review/status/responses, member activation, categories, announcements, events, CSV reports
- SQL schema with foreign keys and indexes

## Security notes
Passwords are stored with `password_hash()` and verified with `password_verify()`. PDO prepared statements are used for database writes and lookups. Session IDs are regenerated at login, sessions are HttpOnly/SameSite, role checks protect dashboards, state-changing forms use CSRF tokens, output is escaped, and uploads are limited to JPG/PNG/WEBP verified by MIME and image decoding.

For a production deployment, also add HTTPS, login rate limiting, email verification/password reset, robust audit retention, server-side backup/restore, content moderation workflow, and a least-privilege DB account. Do not expose demo credentials publicly.

## Project notes
This is a locally runnable academic prototype, not a certified government service. The public contact page directs residents to authenticated feedback rather than collecting untracked contact messages. The application uses CDN-hosted frontend libraries, so the first page load requires internet access. Analytics are derived from actual database records; empty charts are expected on a fresh install until reports are submitted.
