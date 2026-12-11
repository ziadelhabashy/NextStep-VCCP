# NextStep: Virtual Career Counseling Platform

**Team 38** · Software Engineering course

NextStep helps students find a career direction: they take a RIASEC career assessment, see their interest code and matching fields, and book online sessions with approved career counselors.

## Project status: Phase 2 (PHP + MySQL)

- **Phase 1** (finished): the front end in plain HTML, CSS and JavaScript. The `.html` pages are still in the repository while they are converted.
- **Phase 2** (in progress): every page becomes a PHP 8 page that reads and writes a MySQL database, running on XAMPP.

## Run it on your laptop (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8 or newer).
2. Copy (or clone) this folder into `C:\xampp\htdocs\`, so you have `C:\xampp\htdocs\NextStep-VCCP\`.
3. Open the XAMPP Control Panel and press **Start** for **Apache** and **MySQL**.
4. Open <http://localhost/phpmyadmin/>, choose the **Import** tab and import, in this order:
   1. `database/schema.sql` (creates the `nextstep` database and its tables; it deletes an older `nextstep` database first)
   2. `database/seed.sql` (adds the demo accounts, questions, career fields, resources and slots)
5. Open <http://localhost/NextStep-VCCP/>.

The site connects as MySQL user `root` with no password (the XAMPP default). If your MySQL has a password, change `DB_PASS` in `config/db.php` on your laptop only and do not commit it.

To import from the command line instead of phpMyAdmin:

```
C:\xampp\mysql\bin\mysql -u root < database\schema.sql
C:\xampp\mysql\bin\mysql -u root < database\seed.sql
```

Run the import again whenever you want a clean database. The availability slots are created relative to the day you import, so they are always in the future.

## Demo accounts (password for all: `password123`)

| Email | Role | Status |
| --- | --- | --- |
| yassin@nextstep.test | Student | Active |
| khaled@nextstep.test | Student | Active |
| nour@nextstep.test | Counselor (Dr. Nour Hassan) | Active |
| omar@nextstep.test | Counselor (Omar Fathy) | Active |
| salma@nextstep.test | Counselor (Salma Mostafa) | Active |
| karim@nextstep.test | Counselor (Karim Adel) | Active |
| mariam@nextstep.test | Counselor (Mariam Refaat) | Active |
| hana@nextstep.test | Counselor (Hana Samir) | Pending approval |
| tarek@nextstep.test | Counselor (Tarek Ibrahim) | Pending approval |
| admin@nextstep.test | Admin | Active |

## Folder structure

| Path | What is in it |
| --- | --- |
| `config/db.php` | Database connection (PDO), Cairo time zone, error handling |
| `includes/functions.php` | Session, timeout, escaping, CSRF, roles, flash messages |
| `database/schema.sql`, `database/seed.sql` | Database tables and demo data |
| `assets/css`, `assets/js`, `assets/img`, `assets/fonts` | Style sheet, shared JavaScript, images, fonts |
| `uploads/cvs/` | Uploaded CVs (not in Git) |
| `logs/` | `php-error.log` and `emails.log` (not in Git) |

The `config/`, `includes/`, `database/` and `logs/` folders have an `.htaccess` file so the browser cannot open them.

## Rules for all code

- Every database query uses prepared statements.
- Every printed value goes through `e()`.
- Every form has `csrf_field()`, and every action file calls `verify_csrf()`.
