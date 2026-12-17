# Laravel Todo App

A task management web application built with Laravel 13. Users can register, log in, and manage their personal tasks through a responsive interface.

## Live Demo

Coming soon.

## Features

### Authentication

- User registration
- Login and logout
- Protected routes
- Password hashing
- Session management

### Task Management

- Create tasks
- View personal tasks
- Edit task titles and descriptions
- Mark tasks as completed or active
- Delete tasks

### Search and Filtering

- Search tasks by title or description
- Filter tasks by status:
  - All tasks
  - Active tasks
  - Completed tasks

### Sorting

- Newest first
- Oldest first
- Alphabetical order (A–Z)
- Reverse alphabetical order (Z–A)

### Pagination

- Paginated task lists
- Preserve search and filter parameters between pages

### Other Features

- Responsive interface for desktop, tablet, and mobile
- User-specific task isolation
- Database seeders with demo account and sample tasks

## Tech Stack

- **Backend:** PHP, Laravel 13
- **Database:** MySQL / MariaDB (local development)
- **Frontend:** Laravel Blade, HTML, CSS
- **CSS Framework:** Tailwind CSS 4
- **JavaScript Build Tool:** Vite
- **Development Environment:** DDEV, Docker

## Requirements

- PHP 8.3 or higher
- Composer
- Node.js and npm
- Docker
- DDEV
- Git

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/laravel-todo.git
cd laravel-todo
```

Replace `YOUR_USERNAME` with the GitHub account name that owns the repository.

### 2. Start DDEV

```bash
ddev start
```

The repository includes the DDEV configuration.

### 3. Install PHP dependencies

```bash
ddev composer install
```

### 4. Configure environment variables

Copy the example environment file:

```bash
cp .env.example .env
```

Configure the database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=db
DB_USERNAME=db
DB_PASSWORD=db
```

These are the default database settings for a standard DDEV project.

Do not commit your `.env` file to Git.

### 5. Generate the application key

```bash
ddev artisan key:generate
```

### 6. Run database migrations

```bash
ddev artisan migrate
```

### 7. Install frontend dependencies

```bash
npm install
```

### 8. Start the frontend development server

```bash
npm run dev
```

Keep this command running while developing.

### 9. Seed the database

To create the demo account and sample tasks:

```bash
ddev artisan db:seed
```

The seeder creates a demo user and sample tasks.

### 10. Open the application

```bash
ddev launch
```

DDEV will open the application in your browser.

## Demo Account

Use the following credentials to explore the application:

| Field | Value |
| --- | --- |
| Name | Demo User |
| Email | <demo@example.com> |
| Password | DemoPassword123! |

The demo account contains sample tasks with both completed and active statuses.

**Note:** This is a public demonstration account. Do not use it for personal or sensitive information.

## Database Seeders

The project includes database seeders for generating demonstration data.

### Seeder structure

```text
database/
└── seeders/
    ├── DatabaseSeeder.php
    └── TaskSeeder.php
```

`DatabaseSeeder` calls `TaskSeeder`, which creates the demo user and sample tasks.

### Run seeders

```bash
ddev artisan db:seed
```

The seeder uses `updateOrCreate()` to avoid creating duplicate demo records when executed multiple times.

### Reset the database and seed it again

```bash
ddev artisan migrate:fresh --seed
```

**Warning:** This command drops all existing database tables and data before running migrations and seeders.

Do not use it on a production database.

## Production Build

To compile frontend assets for production:

```bash
npm run build
```

The generated assets are stored in:

```text
public/build/
```

## Project Structure

```text
laravel-todo/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── AuthController.php
│           └── TaskController.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── TaskSeeder.php
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── layouts/
│       └── tasks/
├── routes/
│   └── web.php
├── public/
├── tests/
├── .ddev/
├── .env.example
├── composer.json
├── package.json
└── README.md
```

## Security

- Passwords are hashed before being stored.
- Authentication routes are protected with Laravel middleware.
- Task queries are scoped to the authenticated user.
- Forms use CSRF protection.
- User input is validated before being stored.
- Session identifiers are regenerated after authentication.

## Database Relationships

The application uses a one-to-many relationship:

- A user can have multiple tasks.
- Each task belongs to one user.

The `tasks` table contains a `user_id` foreign key referencing the `users` table.

## Author

Developed as a portfolio project to demonstrate PHP, Laravel, database relationships, authentication, CRUD operations, Eloquent ORM, and server-rendered web application development.
