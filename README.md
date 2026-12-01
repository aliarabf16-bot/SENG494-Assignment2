# Laravel Course Catalog — SENG 494 Assignment 2

A small Laravel 12 application for browsing ten sample courses and viewing their instructors. The data is fictional.

## Setup
Requirements: PHP 8.2 or later with Laravel-required extensions including PDO SQLite, Composer, and Git.

```sh
composer install
php -r "if (!file_exists('.env')) copy('.env.example', '.env');"
php artisan key:generate
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```
Use `DB_CONNECTION=sqlite` in `.env` (remove any `DB_DATABASE` override to use the default file). Open http://127.0.0.1:8000/courses. No Node build is needed.

## Routes and database
- GET /courses: list of courses.
- GET /courses/{id}: details with instructor; missing IDs return 404.
- Instructor hasMany Course; Course belongsTo Instructor. The courses table has an instructor foreign key.

## Request lifecycle (draft — review and rewrite in your own words)
A browser sends a request to Laravel through public/index.php. Laravel boots the application, runs middleware and matches the URL to a route. The route invokes CourseController, which uses Eloquent to retrieve courses and their instructors. Blade renders the chosen view into HTML, and Laravel returns the response to the browser.

## AI-use disclosure
OpenAI ChatGPT was used to interpret the assignment and generate the initial routes, controller, models, migrations, seeder, Blade templates, CSS, tests, setup script and README draft. The student should review the code, run the tests and revise the lifecycle explanation before submission. Update this statement to reflect actual review and any further changes.

## Verification
Run `php artisan test` and `php artisan route:list --path=courses`. Confirm the course list, details and missing ID behavior. Do not commit `.env`, vendor, or local SQLite data.
