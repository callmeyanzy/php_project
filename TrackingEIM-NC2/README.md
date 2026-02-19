# Student Progress Tracking System — EIM NC II

Run locally with PHP + MySQL (e.g., XAMPP, WAMP, or native PHP + MySQL).

Quick start (XAMPP on Windows):

1. Copy project folder to your Apache document root. For XAMPP the folder is usually:

   C:\\xampp\\htdocs\\TrackingEIM-NC2

2. Start Apache and MySQL via XAMPP Control Panel.

3. Import the database schema: open `phpMyAdmin` or run from MySQL CLI:

```sql
SOURCE sql/eim_progress_db.sql;
```

4. Seed an admin user (temporary): open in browser:

```
http://localhost/TrackingEIM-NC2/scripts/seed_admin.php
```

5. Open the app in Chrome:

```
http://localhost/TrackingEIM-NC2/
```

Default seeded admin credentials (if you used the seed script):

- Email: admin@example.com
- Password: admin123

Security notes:

- Change the default admin password immediately after logging in.
- Remove `scripts/seed_admin.php` after use.
- Update DB credentials in `config/database.php`.

Files added/updated to help run locally:

- `sql/eim_progress_db.sql` — DB schema
- `config/database.php` — PDO connector (edit credentials)
- `scripts/seed_admin.php` — create admin user
- `index.php`, `login.php`, `dashboard.php` — entry pages
- `views/` — Bootstrap-based views

If you want, I can:

- Implement the Admin CRUD pages next
- Add CSRF protection and input validation
- Build export (PDF/Excel) features

Automated setup script
----------------------

I added `scripts/setup_and_run.ps1` — a PowerShell script that will:

- Create/import the database from `sql/eim_progress_db.sql` (requires MySQL CLI)
- Run the `scripts/seed_admin.php` seeder (requires PHP CLI)
- Start PHP's built-in server and open the app in Chrome (or default browser)

Usage example (PowerShell):

```powershell
cd 'C:\Users\Administrator\Desktop\TrackingEIM-NC2\scripts'
.\setup_and_run.ps1 -DbUser root -DbPass "" -Port 8000
```

If you prefer, you can run the smaller helpers instead:
- `start_php_server_and_open.ps1` — starts server and opens browser
- `open_seed_admin.ps1` — opens the seed page in browser


Publishing to GitHub
--------------------

1. Initialize a local git repository (run in PowerShell or Git Bash from the project root):

```bash
git init
git add .
git commit -m "Initial commit: Student Progress Tracking System (EIM NC II)"
```

2. Create a new repository on GitHub (via github.com) and follow the instructions to add the remote, for example:

```bash
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO_NAME.git
git branch -M main
git push -u origin main
```

3. After pushing, verify your repository on GitHub.

Security checklist before publishing to a public server:

- Remove or secure `scripts/seed_admin.php` and `scripts/web_install.php`. Both scripts are disabled by default and require a marker file named `.enable_install` in the project root to run; delete those scripts and `.enable_install` before going public.
- Update `config/database.php` with production credentials and never commit real passwords.
- Change the seeded admin password immediately and delete the seeder script.
- Ensure `.gitignore` excludes sensitive files (already present).


