## Quick orientation — what this repo is

- Laravel 9 app (PHP 8+), scaffolded with Breeze (Tailwind + Vite).
- Main domains: Students, Subjects, Grades, Attendances. MVC lives under `app/` and views under `resources/views/`.

## Big picture & important files

- Routing: [routes/web.php](routes/web.php) registers auth and dashboard routes; many views assume named resource routes `students.*`.
- Layout: [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php) uses a left sidebar and the `$header` / `$slot` conventions — follow them for new pages.
- Dashboard: [app/Http/Controllers/DashboardController.php](app/Http/Controllers/DashboardController.php) must provide `totalStudents`, `totalSubjects`, `totalGrades`, `totalAttendances`, `recentGrades`, and `genderData` used by `resources/views/dashboard.blade.php`.
- Students: CRUD lives in [app/Http/Controllers/StudentController.php](app/Http/Controllers/StudentController.php) with views under [resources/views/students](resources/views/students). The index requires a `LengthAwarePaginator` (`$students`).

## Project-specific conventions & gotchas

- Route names: UI and sidebar expect `students.*` and `dashboard` route names. Prefer `Route::resource('students', StudentController::class);` when adding routes.
- Controller ↔ View contract: controllers typically pass variables via `compact(...)`. Missing keys cause Blade runtime errors (check `storage/logs/laravel.log`).
- Models: `app/Models/Student.php` uses `protected $guarded = ['id'];` so controllers commonly call `Student::create($request->all())` — validate inputs before mass-assignment.
- Data shapes: dashboard expects `genderData` as an associative array/collection (label => count); student index expects a paginator.

## Common developer workflows (Windows)

- Install PHP deps: `composer install`
- Install node deps & start frontend: `npm install` then `npm run dev` (or `npm run build`)
- Migrate DB: `php artisan migrate` (use `php artisan db:seed` if seeds are present)
- Run app: `php artisan serve`
- Inspect routes: `php artisan route:list | findstr students`

## Quick examples agents commonly need

- Add students resource routes (edit [routes/web.php](routes/web.php)):

```php
use App\\Http\\Controllers\\StudentController;
Route::resource('students', StudentController::class);
```

- Ensure dashboard view variables (edit [app/Http/Controllers/DashboardController.php](app/Http/Controllers/DashboardController.php)):

```php
return view('dashboard', compact('totalStudents','totalSubjects','totalGrades','totalAttendances','recentGrades','genderData'));
```

## Debugging tips

- Blade undefined variable: check `storage/logs/laravel.log` and confirm controller passes required keys.
- Missing route: use `php artisan route:list` and confirm names used in Blade match registered routes.
- Blade compile errors: check `storage/framework/views/` for compiled templates that point at the original Blade file/line.

## Files to inspect first

- [routes/web.php](routes/web.php)
- [app/Http/Controllers/DashboardController.php](app/Http/Controllers/DashboardController.php)
- [app/Http/Controllers/StudentController.php](app/Http/Controllers/StudentController.php)
- [app/Models/Student.php](app/Models/Student.php)
- [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php)
- [resources/views/students](resources/views/students)

If you want, I can prepare a patch that replaces the original `.github/copilot-instructions.md` with this version or merge further; tell me which and I'll apply it.