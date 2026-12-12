# Akahalu Multipurpose Website

An independent, modular PHP application using PHP 8.2+, MySQL 8+, Bootstrap 5.3, HTML5, CSS3 and vanilla JavaScript. It is separate from the existing Next.js/FastAPI/Android portfolio ecosystem.

## 1. Requirements

- PHP 8.2 or newer
- MySQL 8.0 or newer
- Composer 2
- Apache with `mod_rewrite` enabled (or PHP's built-in server for local development)

Enable PHP extensions `pdo_mysql` and `mbstring`.

## 2. Installation (WAMP / Windows)

1. Extract this folder into `C:\\wamp64\\www\\akahalu-multipurpose` (adjust your WAMP path if needed).
2. Open phpMyAdmin and create a database named `akahalu_multipurpose` using `utf8mb4`.
3. Import `database/schema.sql`.
4. Copy `.env.example` to `.env` and update database credentials and `APP_URL`.
5. Open PowerShell in the project folder and run:

   ```powershell
   composer install
   ```

6. Visit `http://localhost/akahalu-multipurpose/public/`.

For a cleaner Apache setup, configure the virtual host document root to the project's `public/` directory. Do not expose `.env`, `app/`, `config/`, `database/`, or `storage/` publicly.

## 3. PHP built-in server

After `composer install` and database setup:

```powershell
composer run serve
```

Then open `http://localhost:8000`.

## 4. Initial database

The schema creates the foundational tables for:
- Users and role-based access
- Portfolio projects, skills and experience
- Services and enquiries
- Blog posts, categories and comments
- Products and orders
- Courses and lessons
- Testimonials, contact messages and site settings

The homepage currently uses a curated presentation dataset in `HomeController`. The database is ready for the next implementation phase, when admin-managed content will replace those presentation records.

## 5. Security foundations

- PDO prepared statements
- Environment-based configuration
- Session cookie hardening
- CSRF token helper
- Output escaping helper
- Password hashing helpers
- Public document root separation

Before production, add rate limiting, email verification, password reset, audit logging, upload validation/scanning, payment-provider verification, HTTPS, backups and deployment-specific security headers.

## 6. Project structure

```text
app/
  Controllers/
  Core/
  Helpers/
  Models/
  Services/
config/
database/
  migrations/
  seeders/
public/
  assets/css/
  assets/js/
  assets/images/
  uploads/
resources/views/
  layouts/
  home/
  errors/
routes/
storage/
  cache/
  logs/
tests/
```
