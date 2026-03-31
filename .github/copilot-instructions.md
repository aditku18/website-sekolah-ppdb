## Quick orientation — what this repo is

- Laravel 9 application (PHP 8+) scaffolded with Breeze/Preset front-end (Tailwind + Vite).
- Primary domains: Students, Subjects, Grades, Attendances. Models live under `app/Models`, controllers under `app/Http/Controllers`, and Blade views under `resources/views`.

## Big-picture architecture & important files

- Routes: `routes/web.php` — main web routes and auth; dashboard route is registered here. Many UI views expect resource routes named `students.*` (index, create, store, show, edit, update, destroy) but `routes/web.php` does not include the students resource by default.
- Page layout: `resources/views/layouts/app.blade.php` — left sidebar navigation, `$header` slot (header content) and main `$slot` (page body). Follow the existing header/slot convention when creating pages.
- Dashboard: `app/Http/Controllers/DashboardController.php` -> returns `view('dashboard')` and must provide variables used by the dashboard view (`totalStudents`, `totalSubjects`, `totalGrades`, `totalAttendances`, `recentGrades`, `genderData`).
- Students CRUD: `app/Http/Controllers/StudentController.php` and views under `resources/views/students/*.blade.php`. The index view expects a paginator (`$students`), and other views expect conventional route names: `students.index`, `students.create`, `students.store`, `students.edit`, `students.update`, `students.destroy`.

## Project-specific conventions and gotchas

- Route name convention: views and the sidebar use route name patterns `students.*` and `dashboard`. When adding resources, prefer `Route::resource('students', StudentController::class);` in `routes/web.php` so the Blade `route('students.create')` etc. resolve.
- Controller -> view contract: controllers use compact(...) to pass variables. Missing variables in controller cause Blade errors (e.g. `Undefined variable $totalStudents`). Check `DashboardController::index()` — it should pass all dashboard variables.
- Model convention: `app/Models/Student.php` uses `protected $guarded = ['id'];` — create/update uses mass-assignment with `$request->all()` in controllers; validate inputs in controllers before calling create/update.
- Views expect specific data shapes: the dashboard expects `$genderData` as a collection/associative array (label => count). Student index expects a LengthAwarePaginator.

## Common developer workflows (commands you will use)

- Install PHP deps: `composer install`
- Install node deps and run dev server (Windows PowerShell):
  - `npm install`
  - `npm run dev` (or `npm run build` for production)
- Migrate & seed DB: `php artisan migrate` (and `php artisan db:seed` if seeds exist)
- Run dev server: `php artisan serve` (or use Valet/Docker as preferred)
- Check registered routes (Windows):
  - `php artisan route:list | findstr students`

## Concrete examples (fixes & additions an agent might need to make)

- Add Students resource routes (edit `routes/web.php`):

```php
use App\Http\Controllers\StudentController;
// inside the web routes group (or auth middleware group):
Route::resource('students', StudentController::class);
```

- Ensure DashboardController passes everything dashboard view expects (`app/Http/Controllers/DashboardController.php`):

```php
return view('dashboard', compact('totalStudents','totalSubjects','totalGrades','totalAttendances','recentGrades','genderData'));
```

## Where to look when debugging UI errors

- Blade undefined variable: search `storage/logs/laravel.log` and look for `Undefined variable` errors; then inspect the corresponding controller and ensure all variables used by the view are provided.
- Route missing: run `php artisan route:list` and confirm named routes used in views exist.
- View syntax issues: Blade templates are compiled to `storage/framework/views/` — runtime errors include compiled file paths; use them to find the problematic line in the original Blade file.

## Helpful file references for agents

- `routes/web.php` — routing and auth
- `app/Http/Controllers/DashboardController.php` — where dashboard variables are computed
- `app/Http/Controllers/StudentController.php` — students CRUD
- `app/Models/Student.php` — mass assignment pattern and relations (grades, attendances)
- `resources/views/layouts/app.blade.php` — layout & navigation patterns (use `$header` and `$slot`)
- `resources/views/students/*.blade.php` — index/create/edit/show templates; index expects a paginator

If any of these sections are unclear or you'd like me to include more targeted examples (e.g. a prepared patch to add `Route::resource('students', ...)`), tell me which part and I'll update the file.
