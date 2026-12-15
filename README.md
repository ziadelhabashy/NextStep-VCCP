# NextStep: Virtual Career Counseling Platform

**Team 38** · Software Engineering course

NextStep helps students find a career direction: they take a RIASEC career assessment, see their interest code and matching fields, and book online sessions with approved career counselors.

## Project status: Phase 2 (PHP + MySQL)

- **Phase 1** (finished): the front end in plain HTML, CSS and JavaScript. Its pages are now `.php` files with the same names (still static HTML until each owner adds the PHP), and the five counselor pages are one `counselor.php?id=` page.
- **Phase 2** (in progress): every page becomes a PHP 8 page that reads and writes a MySQL database, running on XAMPP.

**Task tracker:** see [TASKS.md](TASKS.md) for every member's tasks, test cases and documents. Tick your own boxes as you finish them.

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
| laila@nextstep.test, mostafa@nextstep.test, nada@nextstep.test, ahmed@nextstep.test | Student (wrote the demo reviews) | Active |

The counselor ratings (Nour 4.9, Omar 4.6, Salma 4.8, Karim 4.3, Mariam 4.7) are calculated from 23 demo reviews written by the four extra students, so they stay correct when a review is added or removed.

## Folder structure

| Path | What is in it |
| --- | --- |
| `config/db.php` | Database connection (PDO), Cairo time zone, error handling |
| `includes/functions.php` | Session, timeout, escaping, CSRF, roles, flash messages |
| `database/schema.sql`, `database/seed.sql` | Database tables and demo data |
| `assets/css`, `assets/js`, `assets/img`, `assets/fonts` | Style sheet, shared JavaScript, images, fonts |
| `uploads/cvs/` | Uploaded CVs (not in Git) |
| `includes/header.php`, `includes/footer.php` | The top and bottom of every page: menu by role, flash messages, footer. Every page uses them |
| `logs/` | `php-error.log` and `emails.log` (not in Git) |
| `tools/` | `backup.php`, `backup.bat` and `schedule-backup.bat` (weekly database backup, see `docs/backup.md`) |
| `backups/` | Backup files (not in Git) |
| `docs/` | `messages.md` (text of every message), `backup.md` (backup, restore, load test), `security.md` (access matrix, security check), `performance.md` (assessment speed test) |
| `docs/final/` | The joined documents: template, requirement against test case table, SRS, SDD, Testing document and final report outlines |

The `config/`, `includes/`, `database/`, `logs/` and `tools/` folders have an `.htaccess` file so the browser cannot open them.

## Pages and owners

Only edit the files you own. If you need a change in someone else's file, ask them.

| Owner | Pages and files |
| --- | --- |
| Ziad El-Habashy | `register.php`, `login.php`, `logout.php`, `forgot-password.php`, `reset-password.php`, `change-password.php`, `config/db.php`, `includes/functions.php`, `database/`, `assets/js/main.js` |
| Yassin Elnaggar | `student-dashboard.php`, `assessment.php`, `results.php`, `free-test.php`, `cv.php`, `includes/assessment.php`, `uploads/cvs/` |
| Khaled Mohamed | `counselor-dashboard.php`, `counselor.php` (one page for every counselor: `counselor.php?id=`), `book.php`, `booking-action.php`, `notes-save.php` |
| Youssef Wael | `counselors.php`, `explore-counselors.php`, `bookings.php`, `booking-cancel.php`, `join.php`, `messages.php`, `counselor-messages.php`, `review.php`, `includes/counselors.php`, `includes/bookings.php`, `includes/reviews.php` |
| Marwan Farag | `index.php`, `resources.php`, `counselor-resources.php`, `admin-dashboard.php`, `admin-action.php`, `includes/header.php`, `includes/footer.php`, `includes/resources.php`, `assets/css/style.css`, `tools/`, `docs/` |

## Rules for all code

- Every database query uses prepared statements.
- Every printed value goes through `e()`.
- Every form has `csrf_field()`, and every action file calls `verify_csrf()`.

## Using the database in your pages

### Start of every page

```php
<?php
require_once __DIR__ . '/includes/functions.php';   // connects to the database, starts the session
$user = require_role('student');                    // leave out on guest pages; allow several: require_role('student', 'counselor')
```

After this line `$pdo` (or `db()`) is the database connection and `$user` is the logged-in user
(`$user['id']`, `$user['full_name']`, `$user['email']`, `$user['role']`).
On a guest page use `$user = current_user();` (it is `null` for a guest).

### Reading data

Always use `prepare()` with `?` and pass the values to `execute()`. Never put a variable inside the SQL text.

```php
// Many rows
$stmt = $pdo->prepare('SELECT id, title, category FROM resources WHERE category = ? ORDER BY published_at DESC');
$stmt->execute([$category]);
$rows = $stmt->fetchAll();                 // [] when nothing is found

foreach ($rows as $r) {
    echo '<li>' . e($r['title']) . '</li>';  // always e() when printing
}

// One row
$stmt = $pdo->prepare('SELECT * FROM student_profiles WHERE user_id = ?');
$stmt->execute([$user['id']]);
$profile = $stmt->fetch();                 // false when not found

// One number
$stmt = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0');
$stmt->execute([$user['id']]);
$unread = (int) $stmt->fetchColumn();
```

For a search with `LIKE`, put the `%` in the value, not in the SQL: `$stmt->execute(['%' . $q . '%']);`

### Changing data (action files)

An action file is a file that changes data. It never prints a page. Always in this order:
check the role, check the CSRF token, check the input, check the record belongs to the user,
change the data, set a flash message, redirect.

```php
<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_role('student');
verify_csrf();

$field = trim($_POST['field_of_study'] ?? '');
if (mb_strlen($field) > 100) {
    flash('error', 'Field of study can be at most 100 characters');
    redirect('student-dashboard.php');
}

$stmt = $pdo->prepare('UPDATE student_profiles SET field_of_study = ? WHERE user_id = ?');
$stmt->execute([$field, $user['id']]);

flash('success', 'Profile saved');
redirect('student-dashboard.php');
```

- New id after an `INSERT`: `$id = (int) $pdo->lastInsertId();`
- Rows changed by an `UPDATE` or `DELETE`: `$stmt->rowCount()` (0 means nothing matched).
- Flash types: `success`, `error`, `warning`.

### Several changes that must all succeed together

```php
$pdo->beginTransaction();
try {
    // ... several prepare() / execute() calls ...
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    flash('error', 'This time was just taken, please choose another');
    redirect('counselors.php');
}
```

### Forms

```php
<form method="post" action="profile-save.php">
  <?= csrf_field() ?>
  <input type="text" name="field_of_study" value="<?= e($profile['field_of_study'] ?? '') ?>">
  <button class="btn btn-primary">Save profile</button>
</form>
```

### Dates and errors

- All dates are Cairo time, in PHP and in MySQL. `NOW()` in SQL and `date('Y-m-d H:i:s')` in PHP give the same time.
  To show a date: `format_datetime($row['start_time'])` gives `Mon 14 Dec, 6:00 PM`.
- If something goes wrong the page shows "Something went wrong" and the real error is written to
  **`logs/php-error.log`**. Look there first.
- To start again with clean demo data, import `schema.sql` and then `seed.sql` again.
- Need a new table or column? Ask Ziad. Only Ziad changes `schema.sql` and `seed.sql`.

## Working with GitHub Desktop

Each member works on their own branch and only edits the files they own.
`main` always holds the working version that everyone builds on.

### First time: get the project

1. Open GitHub Desktop and choose **File > Clone repository**.
2. Pick the NextStep repository and set the local path, for example `C:\Users\<you>\Documents\GitHub\NextStep-VCCP`.
3. Press **Clone**.
4. Let XAMPP see the folder without copying it. In PowerShell (change `<you>`):
   ```powershell
   New-Item -ItemType Junction -Path "C:\xampp\htdocs\NextStep-VCCP" -Target "C:\Users\<you>\Documents\GitHub\NextStep-VCCP"
   ```
   If `C:\xampp\htdocs\NextStep-VCCP` already exists, move or delete that old copy first.
5. Import the database (see "Run it on your laptop" above) and open <http://localhost/NextStep-VCCP/>.

### Start your work: create your branch

1. In the top bar, set **Current branch** to `main`.
2. Press **Fetch origin**, then **Pull origin**, so you start from the newest `main`.
3. Choose **Branch > New branch**. Name it `yourname/what-you-do`, for example
   `yassin/assessment`, `khaled/booking`, `youssef/messages`, `marwan/header`, `ziad/login`.
4. Press **Create branch**, then **Publish branch**.

### Save and upload your work (commit and push)

1. Make your changes in your editor and test them in the browser.
2. In GitHub Desktop, look at the **Changes** tab. Untick any file you did not mean to change.
3. Write a short **Summary** (for example `Add assessment scoring`) and, if needed, a **Description**.
4. Press **Commit to yourname/...**. Check the button shows **your** branch, not `main`.
5. Press **Push origin**.

Commit small pieces often (every finished task), not everything at the end.

### Get the team's newest work (pull)

Do this every day before you start, and before you open a pull request:

1. Press **Fetch origin**, switch to `main`, press **Pull origin**.
2. Switch back to your branch and choose **Branch > Update from main**.
3. If GitHub Desktop reports a conflict, open the file, keep the right lines, remove the
   `<<<<<<<`, `=======` and `>>>>>>>` markers, save, then commit. Ask the file's owner if you are not sure.
4. Press **Push origin**.

If someone changed `database/schema.sql` or `seed.sql`, import both files again.

### Put your work on main (pull request)

1. When a task works, press **Push origin**, then **Branch > Create pull request**. GitHub opens in the browser.
2. Write what you changed and how to test it, and choose one teammate as the reviewer.
3. The reviewer pulls your branch, tests it, and approves it or asks for changes.
4. After approval press **Merge pull request** on GitHub.
5. Everyone then pulls `main` (see above).

### Protection of `main`

`main` only changes through a pull request with one approval. The repository owner sets this once on
GitHub: **Settings > Rules > Rulesets > New ruleset > New branch ruleset**, name `protect main`,
Enforcement **Active**, Target branches **Add target > Include default branch**, tick
**Restrict deletions**, **Require a pull request before merging** (Required approvals: 1) and
**Block force pushes**, then **Create**. (On a private repository this needs GitHub Pro, which is free
with the GitHub Student Developer Pack. Without it, the rule above is a team agreement.)

### Rules

- Never commit `logs/`, `uploads/`, `backups/` or `config/google.php` (the `.gitignore` already stops this).
- Never commit your MySQL password.
- Only edit files you own. If you need a change in someone else's file, ask them.
