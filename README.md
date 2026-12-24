# Menkorer Construction Enterprise Website

Bilingual (**English / አማርኛ**) corporate website and content management system built with **PHP**, **MySQL/MariaDB**, **Bootstrap 5**, and **Leaflet**.

## Features

- **Public Portal**:
  - Hero slider, live statistics counters, core services, featured projects, client testimonials, partners, vision/mission/values, and leadership team modals.
  - Project portfolio with status/category filters, photo galleries, lightbox preview, and interactive GPS maps (Leaflet + OpenStreetMap).
  - Photo gallery with category filtering and masonry layout.
  - Tenders & Career opportunities with detail modals and document downloads.
  - Contact form with CSRF protection and office location map.
- **Admin Dashboard (`/admin`)**:
  - Manage site settings (logo, bilingual profile, social links, map coordinates), hero slides, quick stats, services, projects, team members, partners, certificates, tenders, job openings, testimonials, contact inbox, and media library.
  - Password management and full site reset utility.

## Setup

1. **Create Configuration**:
   Copy `includes/config.example.php` to `includes/config.php` and set your MySQL database credentials (or configure `MK_DB_HOST`, `MK_DB_USER`, `MK_DB_PASS`, `MK_DB_NAME` environment variables).

2. **Import Database**:
   - Import `database.sql` into your MySQL/MariaDB database.
   - Optionally import `insert_defaults.sql` for sample projects, tenders, jobs, partners, and testimonials.

3. **Permissions**:
   Ensure `uploads/` is writable by the web server.

4. **Admin Access**:
   Visit `/admin/` and log in, then change the default admin password immediately from **Change Password**.

## Directory Structure

```text
├── admin/          # Admin panel & CRUD modules
├── asset/          # CSS and JS assets
├── includes/       # Config template, DB connection, shared helpers, header/footer
├── uploads/        # Uploaded media (ignored by Git except .htaccess)
├── database.sql    # Core database schema & base seed data
└── insert_defaults.sql
```
