# Laravel Todo App

A simple task management web application built with Laravel. Users can register, log in, and manage their personal tasks through a clean, responsive interface.

## Features

- **Authentication**
  - User registration
  - Login and logout
  - Protected routes for authenticated users

- **Task Management**
  - Create tasks
  - View personal tasks
  - Edit task titles and descriptions
  - Mark tasks as completed or active
  - Delete tasks

- **Search and Filtering**
  - Search tasks by title or description
  - Filter tasks by status:
    - All tasks
    - Active tasks
    - Completed tasks

- **Sorting**
  - Newest first
  - Oldest first
  - Alphabetical order (A–Z)
  - Reverse alphabetical order (Z–A)

- **Pagination**
  - Display tasks in pages
  - Preserve search and filter parameters when navigating between pages

- **Responsive Interface**
  - Desktop, tablet, and mobile layouts

- **User Data Isolation**
  - Users can access and manage only their own tasks

## Tech Stack

- **Backend:** PHP, Laravel 13
- **Database:** MySQL / MariaDB
- **Frontend:** Laravel Blade, HTML, CSS
- **CSS Framework:** Tailwind CSS 4
- **JavaScript Build Tool:** Vite
- **Development Environment:** DDEV, Docker

## Requirements

Before installing the project, make sure you have:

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

### 2. Configure DDEV

```bash
ddev config --project-type=laravel --docroot=public
ddev start
```

### 3. Install PHP dependencies

```bash
ddev composer install
```

### 4. Configure environment variables

Copy the example environment file:

```bash
cp .env.example .env
```

Make sure the database settings in `.env` match the default DDEV database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=db
DB_USERNAME=db
DB_PASSWORD=db
```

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

### 9. Open the application

```bash
ddev launch
```

DDEV will open the local application URL in your browser.

## Production Build

To compile frontend assets for production:

```bash
npm run build
```

The compiled assets are generated in the `public/build` directory.

## Project Structure

```text
laravel-todo/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       └── TaskController.php
│   └── Models/
│       ├── Task.php
│       └── User.php
├── database/
│   └── migrations/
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

## Database Relationships

The application uses a one-to-many relationship:

- A user can have multiple tasks.
- Each task belongs to one user.

The `tasks` table contains a `user_id` foreign key referencing the `users` table.

## Author

Developed as a portfolio project to demonstrate Laravel, PHP, database relationships, authentication, CRUD operations, and server-rendered web application development.
