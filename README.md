# GrantMatch – Intelligent Scholarship Discovery & Eligibility Portal

Stack: PHP 8 (no framework) · MySQL · PDO · Bootstrap 5 · Vanilla JS · MVC-ish structure. XAMPP-ready.

## Setup (XAMPP)
1. Copy the `GrantMatch/` folder to `htdocs/`.
2. Start Apache + MySQL in XAMPP.
3. Open phpMyAdmin → create database `grantmatch` → Import `database/grantmatch.sql`.
4. Edit `config/database.php` if your MySQL user/pass differ (default: `root` / empty).
5. Visit `http://localhost/GrantMatch/`.

## Default credentials
- Admin: `admin@grantmatch.local` / `admin123`
- Demo Student: `student@grantmatch.local` / `admin123`

## Structure
```
config/           PDO connection
includes/         Shared functions, layout partials (header/sidebar/footer)
controllers/      scholarships, scholarship_view, bookmark, export
views/student/    dashboard, profile, eligibility, bookmarks
views/admin/      dashboard, scholarships, rules, students, bookmarks
assets/           css/ js/ images/
database/         grantmatch.sql (schema + seed data from dataset_combined.xlsx)
```

## Eligibility engine
`compute_eligibility($profile)` in `includes/functions.php` joins each active scholarship with its `eligibility_rules` row, checks 10 attributes (education, gender, community, religion, percentage bucket, income bucket, sports, disability, ex-service, country), and returns per-scholarship score + reasons. Numeric inputs (percentage, income) are bucketed to match the dataset's categorical rule format.

## Features
- Student registration/login, profile builder, personalized eligibility results (with a score meter + reasons/fails), bookmarks.
- Admin dashboard (Chart.js), CRUD on scholarships + eligibility rules, student & bookmark viewers, CSV export.
- CSRF tokens on all forms and destructive links, PDO prepared statements, password hashing (bcrypt), role-guarded views.
- Blue/white LinkedIn-style theme, dark-mode toggle, responsive layout, deadline countdowns.
