# SimplyPlanned

SimplyPlanned is a web app for planning solo and group work. It keeps your projects, tasks, deadlines and reports in one place. It is built with Laravel 12.

## Features

- **Accounts and profiles:** register, log in and edit your profile, including a profile picture.
- **Projects:** create solo or group projects with priority, status, deadline and file attachments.
- **Teams:** add project members as Team Leader or Team Member.
- **Tasks:** create tasks with priorities, due dates, subtasks, assignees and attachments.
- **Time tracking:** pause and resume timers on projects and tasks.
- **Comments:** threaded discussions on projects and tasks, up to five levels of replies.
- **Dashboard and calendar:** see progress, recent activity and upcoming deadlines.
- **Reports:** review completed work, export lists as CSV and download single items as PDF.

## Tech stack

| Layer | Used |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade templates |
| Database | MySQL (default) or SQLite |
| PDF export | barryvdh/laravel-dompdf |

## Getting started

### Requirements

- PHP 8.2 or newer
- Composer
- MySQL, or SQLite for a quick local setup

### Installation

1. Clone the repository and install the dependencies.

   ```bash
   git clone https://github.com/IrtizaTasnimah/SimplyPlanned.git
   cd SimplyPlanned
   composer install
   ```

2. Create your environment file and application key.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Configure the database in `.env`. For MySQL, create an empty database first.

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=simplyplanned
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   For SQLite, set `DB_CONNECTION=sqlite`, remove the other `DB_` lines and create the file `database/database.sqlite`.

4. Fix the comments migration. In `database/migrations/2025_08_24_140934_create_comments_table.php`, delete this line, because `morphs()` already creates the same index:

   ```php
   $table->index(['commentable_type', 'commentable_id']);
   ```

5. Run the migrations, link storage and start the server.

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```

6. Open http://localhost:8000.

The seeder creates a test user, `test@example.com`, with the password `password`. Use it for local development only.

## Project structure

```
app/Http/Controllers/   Dashboard, project, task, comment, calendar and report logic
app/Models/             User, Project, Task, Comment, ProjectMember, ProjectFile
database/migrations/    Database schema
resources/views/        Blade pages and components
routes/web.php          All web and AJAX routes
tests/                  PHPUnit tests
```

## Tests

```bash
php artisan test
```

The tests in `SubtaskReopenPreventionTest` currently fail. The other example tests pass.

## Known limitations

- Password reset is incomplete: the "forgot password" page is missing and no email is sent.
- `routes/web.php` still contains test and debug routes, some without login protection. Remove them before deploying the app anywhere public.
