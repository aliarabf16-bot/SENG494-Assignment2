# Laravel Course Catalog

## SENG 494 - Assignment 2

### Student Information

- **Student Name:** AliMohamed
- **Student ID:** 202202179
- **Course:** SENG 494
- **Assignment:** Assignment 2

## Project Overview

This project is a simple web application developed using Laravel 12. It allows students to browse available university courses, view course details, and find information about their instructors.

The application contains 10 sample courses and 3 instructors stored in an SQLite database. All sample data is fictional.

## Project Features

- Display a list of available courses.
- View individual course details.
- Display the instructor assigned to each course.
- Use Laravel routing and controllers.
- Use reusable Blade components and layouts.
- Manage database records using Eloquent ORM.
- Implement one-to-many database relationships.
- Handle empty course lists and invalid course IDs.

## Technologies Used

- PHP 8.4
- Laravel 12
- Composer
- SQLite
- Blade Templates
- HTML and CSS
- Git and GitHub

## Installation and Setup

Requirements: PHP 8.2 or later, required Laravel PHP extensions including PDO SQLite, Composer, and Git.

Run the following commands from the project directory:

```bash
composer install
```

```bash
php -r "if (!file_exists('.env')) copy('.env.example', '.env');"
```

```bash
php artisan key:generate
```

```bash
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
```

Ensure that `DB_CONNECTION=sqlite` is configured in the `.env` file.

```bash
php artisan migrate --seed
```

```bash
php artisan serve
```

Open the application in your browser:

http://127.0.0.1:8000/courses

No Node.js build is required.

## Application Routes

| Method | Route | Description |
|---|---|---|
| GET | /courses | Display all courses |
| GET | /courses/{id} | Display course details and instructor |

Both routes are handled by the CourseController.

## Database and Relationships

The application uses two main database tables:

- **Instructors:** Stores instructor information.
- **Courses:** Stores course information and the instructor foreign key.

The Instructor model uses a `hasMany` relationship, and the Course model uses a `belongsTo` relationship.

The database seeder provides 3 instructors and 10 courses.

## Laravel Request Lifecycle

When a student opens a page in the browser, the request enters Laravel through the public/index.php file. Laravel initializes the application, processes middleware, and checks the requested route. The route calls the appropriate method in CourseController. The controller retrieves course and instructor information from the database using Eloquent ORM. Blade then displays the information as an HTML page, and Laravel returns the response to the browser.

## Testing

Run the following command to execute the automated tests:

```bash
php artisan test
```

Test results:

- 3 tests passed.
- 11 assertions passed.
- Course listing verified.
- Course details verified.
- Database relationships verified.
- Empty catalog behavior verified.
- Invalid course ID handling verified.

## Professional and Ethical Practices

Git was used to maintain version control throughout the project setup. The `.env` file, vendor directory, and local SQLite database are excluded from the repository to protect sensitive information and avoid unnecessary files.

## AI-Use Disclosure

OpenAI ChatGPT was used to understand the assignment requirements, generate the project code, prepare database migrations and seeders, create Blade templates and CSS styling, develop automated tests, prepare the installation script, troubleshoot installation and testing issues, and draft this README.

The application was installed and executed locally by the student, and all automated tests passed successfully.

## Author

**AliMohamed**

**Student ID: 202202179**

SENG 494 - Assignment 2