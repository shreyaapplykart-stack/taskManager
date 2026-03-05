# Task Manager — Laravel CRUD Application

A simple Task Manager web application built with Laravel as part of my internship technical assessment. It lets you create, view, edit and delete tasks connected to a real database.

---

## Tech Stack

- **Laravel** (latest version)
- **PHP** 8.3+
- **MySQL** — database
- **Blade** — frontend templates
- **Laravel Herd** — local development environment

---

## Features

- Add a new task with title, description and status
- View all tasks in a clean table layout
- Edit any existing task
- Delete tasks you no longer need
- Status tracking — Pending, In Progress, Completed

---

## Getting Started

### 1. Clone the repository

    git clone https://github.com/your-username/task-manager.git
    cd task-manager

### 2. Install dependencies

    composer install

### 3. Setup your environment file

    cp .env.example .env
    php artisan key:generate

Now open the `.env` file and update your database details:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=task_manager
    DB_USERNAME=root
    DB_PASSWORD=your_password_here

### 4. Create the database

Make sure MySQL is running, then create a database named `task_manager`:

    mysql -u root -p

    CREATE DATABASE task_manager;
    exit;

### 5. Run the migrations

This will create the `tasks` table in your database:

    php artisan migrate

### 6. Start the server

    php artisan serve

Open your browser and visit `http://localhost:8000`

---

## Author

**Shreya Bista**
Intern @ Applykart
