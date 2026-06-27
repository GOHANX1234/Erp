# EduCore

A modern School & College ERP system with a stunning liquid glass UI, built in pure PHP 8.2 — fully cPanel / shared hosting compatible.

## Stack

- **Backend**: PHP 8.2 (built-in dev server, Apache/Nginx on production)
- **Database**: MySQL / MariaDB (optional — runs in demo mode without it)
- **Frontend**: Vanilla JS + GSAP (CDN) + Chart.js (CDN)
- **CSS**: Custom liquid glass / glassmorphism design system — fully mobile responsive
- **No build step required** — works straight from upload

## Running locally

```
php -S 0.0.0.0:5000
```

Then open http://localhost:5000

## Demo Login

- **Email**: `admin@educore.app`
- **Password**: `admin123`
- Or click **"Launch Demo"** on the login page — no account needed

## Modules

| Module | Path |
|--------|------|
| Dashboard | `/dashboard.php` |
| Academics & Courses | `/modules/academics.php` |
| Admissions | `/modules/admissions.php` |
| Faculty & Staff | `/modules/faculty.php` |
| Fees & Finance | `/modules/fees.php` |
| Library & Assets | `/modules/library.php` |
| Reports | `/modules/reports.php` |
| Settings | `/modules/settings.php` |

## Deploying to cPanel / Shared Hosting

1. Upload all files to `public_html/` (or a subdirectory)
2. Create a MySQL database in cPanel
3. Import `install/setup.sql` via phpMyAdmin
4. Edit `config/database.php` with your DB credentials
5. Visit your domain — done!

## Project Structure

```
/
├── index.php              # Login page
├── dashboard.php          # Main dashboard
├── logout.php
├── .htaccess              # Apache config, security, caching
├── config/
│   ├── database.php       # DB connection (PDO)
│   ├── session.php        # Session helpers
│   ├── app.php            # URL helpers, formatting
│   └── data.php           # DataProvider (DB queries + demo fallbacks)
├── includes/
│   ├── header.php         # HTML head
│   ├── sidebar.php        # Navigation
│   ├── topbar.php         # Top bar
│   ├── footer.php         # Scripts close
│   └── icons.php          # SVG icon library
├── modules/
│   ├── academics.php      # Courses & assignments
│   ├── admissions.php     # Student applications pipeline
│   ├── faculty.php        # Staff management
│   ├── fees.php           # Fee collection & finance
│   ├── library.php        # Library & institutional assets
│   ├── reports.php        # Analytics & reports
│   └── settings.php       # System settings
├── assets/
│   ├── css/app.css        # Full design system (mobile-first responsive)
│   └── js/app.js          # Animations, particles, toast, modals
└── install/
    └── setup.sql          # Database schema + seed data
```

## User preferences

- PHP-first stack, no React/Vue/build tools
- cPanel / shared hosting compatible
- Liquid glass / glassmorphism visual style
- Heavy animations: GSAP entrance, particles, aurora background
- School / College ERP context (EduCore branding)
- Fully mobile responsive — all pages optimized for mobile
