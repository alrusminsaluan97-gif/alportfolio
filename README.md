# Portfolio Management System (PHP + MySQL)

Production-ready starter architecture for a portfolio website with:

- Admin authentication (login/logout, forgot/reset placeholders)
- Project management (create/edit/delete scaffolding)
- Viewer pages (home, portfolio, about, contact)
- Comments, reactions, and feedback endpoints
- Security defaults: PDO prepared statements, CSRF tokens, output escaping, secure sessions, upload validation helper

## Tech Stack

- PHP 8.1+
- MySQL 8+
- HTML/CSS/JavaScript

## Recommended Hosting

Use PHP-capable hosting (Apache/Nginx, cPanel, Render, Railway, VPS).  
Vercel is fine for static frontend, but PHP backend must run elsewhere.

## Project Structure

- `app/` core application code (controllers, models, views, helpers)
- `config/` environment and database config
- `public/` web root assets
- `routes/` route definitions
- `database/` schema and seed SQL
- `storage/uploads/` user upload destination

## Setup

1. Create a MySQL database.
2. Import SQL files in order:
   - `database/schema.sql`
   - `database/seed.sql`
3. Copy and edit `config/app.php` and `config/database.php` for your environment.
4. Set your web server document root to this project root (or `public/` if preferred).
5. Ensure `storage/uploads/` is writable by PHP.
6. Open `/index.php` in browser.

## Security Checklist

- [x] Password hashing via `password_hash()`
- [x] Password verification via `password_verify()`
- [x] Prepared statements (PDO)
- [x] CSRF token generation/validation
- [x] Output escaping helper `e()`
- [x] Basic upload extension + MIME validation helper
- [x] Session-based admin auth guard

## Notes

- Forgot/reset password flow is scaffolded and ready to wire with email provider.
- This starter is intentionally lightweight and framework-free for shared hosting compatibility.
