# Task Management System

A powerful Laravel-based task management system  for organizing projects and managing tasks efficiently. Built with Laravel 12, PHP 8.3, and modern web technologies.

---

## Table of Contents
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [Database Setup](#database-setup)
- [Project Structure](#project-structure)
- [Available Routes](#available-routes)
- [Troubleshooting](#troubleshooting)

---

## Features

✅ **Task Management**
- Create, view, edit, and delete tasks
- Reorder tasks via drag and drop functionality
- Assign tasks to specific projects
- Filter tasks by project
- Task status tracking

✅ **Project Management**
- Create and manage projects
- Organize tasks within projects
- View project-specific tasks

✅ **Database Flexibility**
- Support for both SQLite (development) and MySQL (production)
- Easy database switching

✅ **Modern Stack**
- Laravel 12 framework
- PHP 8.3
- Vite for asset bundling
- Blade templating engine

---

## Requirements

### System Requirements
- **PHP**: 8.3.0 or higher
- **Composer**: Latest version
- **Node.js**: 16.0 or higher (optional, for asset compilation)
- **Database**: SQLite (built-in) OR MySQL 5.7+

### Windows Specific
- PowerShell 5.1 or higher
- PHP 8.3 binary executable

---

## Installation

### Step 1: Clone the Repository
Navigate to your desired directory and ensure you have the project files ready.

### Step 2: Install PHP Dependencies
```bash
composer install
```

### Step 3: Copy Environment File
The `.env` file has already been configured. Review it to ensure the settings match your environment:
```bash

type .env
```

### Step 4: Generate Application Key (if not already done)
```bash
php artisan key:generate
```

---

## Configuration

### Database Setup

Choose **ONE** of the options below:

#### Option A: SQLite (Recommended for Development)
SQLite requires no external setup and is ideal for local development.

**Update `.env` file:**
```dotenv
DB_CONNECTION=sqlite
# Comment out or remove MySQL settings:
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=task_manager
# DB_USERNAME=root
# DB_PASSWORD=
```

#### Option B: MySQL (Production)
For production environments or if you have MySQL installed.

**Prerequisites:**
- MySQL 5.7+ server running
- Database created: `task_manager`
- User with privileges on that database

**Update `.env` file:**
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

**Start MySQL Service** (Windows):
```bash
# Using Services
net start MySQL

# Or using Laragon/Local environment tool
# Manually start from MySQL installation
```

---

## Running the Application

### Step 1: Create Database (SQLite only)
SQLite database will be created automatically during migration if using SQLite.

### Step 2: Run Migrations
```bash
php artisan migrate
```

If prompted to create the SQLite database, answer `yes`.

### Step 3: Seed Database (Optional)
Populate the database with sample data:
```bash
php artisan db:seed
```

Or migrate and seed in one command:
```bash
php artisan migrate:fresh --seed
```

### Step 4: Install Node Dependencies (Optional)
For Vite asset compilation:
```bash
npm install
npm run build
```

For development with hot reload:
```bash
npm run dev
```

### Step 5: Start the Development Server

**Option A: Using PHP Artisan Serve**
```bash
php artisan serve
```
Access the application at: **http://127.0.0.1:8000**

**Option B: Using Batch File (if available)**
```bash
.\serve.bat
```

**Option C: Using Specific PHP 8.3 Path**
```bash
& "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan serve
```

---

## Database Setup

### Database Structure

#### Users Table
- Stores user credentials and information
- Fields: id, name, email, password, timestamps

#### Projects Table
- Stores project information
- Fields: id, name, description, user_id, timestamps

#### Tasks Table
- Stores task details
- Fields: id, title, description, project_id, status, user_id, order, timestamps

#### Sessions Table
- Manages user sessions (if using database session driver)
- Created automatically with migration

#### Cache Table
- Stores cached data
- Created automatically with migration

### Running Specific Migrations

Run a single migration:
```bash
php artisan migrate --path=database/migrations/2026_02_07_120549_create_projects_table.php
```

Rollback all migrations:
```bash
php artisan migrate:rollback
```

Rollback and remigrate:
```bash
php artisan migrate:refresh
```

---

## Project Structure

```
task_mngmnt_systm/
├── app/
│   ├── Http/
│   │   └── Controllers/          # Application controllers
│   ├── Models/                   # Eloquent models
│   │   ├── User.php
│   │   ├── Project.php
│   │   └── Task.php
│   └── Providers/                # Service providers
├── bootstrap/
│   └── app.php                   # Bootstrap configuration
├── config/
│   ├── app.php                   # Application configuration
│   ├── auth.php                  # Authentication settings
│   ├── database.php              # Database configuration
│   └── ...
├── database/
│   ├── migrations/               # Database migrations
│   ├── seeders/                  # Database seeders
│   └── factories/                # Model factories
├── public/
│   ├── index.php                 # Entry point
│   └── ...
├── resources/
│   ├── views/                    # Blade templates
│   │   ├── welcome.blade.php
│   │   ├── layouts/              # Layout templates
│   │   └── tasks/                # Task views
│   ├── css/                      # Stylesheets
│   └── js/                       # JavaScript files
├── routes/
│   ├── web.php                   # Web routes
│   └── console.php               # Console commands
├── storage/                      # Application storage
├── tests/                        # Test files
├── vendor/                       # Composer dependencies
├── .env                          # Environment configuration
├── artisan                       # Laravel CLI
├── compose.json                  # Composer configuration
├── package.json                  # Node.js dependencies
└── README.md                     # This file
```

---

## Available Routes

### Task Routes
| Method | Route | Controller | Description |
|--------|-------|-----------|-------------|
| GET | `/tasks` | `TestTaskController@index` | List all tasks |
| GET | `/tasks/{id}` | `TestTaskController@show` | Show specific task |
| POST | `/tasks` | `TestTaskController@store` | Create new task |
| PUT | `/tasks/{id}` | `TestTaskController@update` | Update task |
| DELETE | `/tasks/{id}` | `TestTaskController@destroy` | Delete task |

### Project Routes
| Method | Route | Controller | Description |
|--------|-------|-----------|-------------|
| GET | `/projects` | `ProjectController@index` | List all projects |
| GET | `/projects/{id}` | `ProjectController@show` | Show specific project |

### Web Routes
View all configured routes:
```bash
php artisan route:list
```

---

## Troubleshooting

### Issue: Connection Refused Error (2002)
**Problem:** `SQLSTATE[HY000] [2002] No connection could be made`

**Solutions:**
1. **If using MySQL:** Ensure MySQL service is running
   ```bash
   # Check service status
   Get-Service | Where-Object {$_.Name -like '*MySQL*'}
   
   # Start service
   net start MySQL
   ```

2. **If using SQLite:** Switch to SQLite in `.env`
   ```bash
   DB_CONNECTION=sqlite
   ```

3. **Run migrations:**
   ```bash
   php artisan migrate
   ```

### Issue: PHP CLI Not Found
**Problem:** `php` command not recognized

**Solutions:**
1. Add PHP to PATH in environment variables
2. Use full path to PHP executable:
   ```bash
   & "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan serve
   ```

### Issue: Permission Denied (storage/logs)
**Problem:** Cannot write to storage directory

**Solutions:**
```bash
# Ensure storage directory exists
mkdir storage/logs -Force
mkdir storage/framework -Force
mkdir storage/app -Force
```

### Issue: Key Missing Error
**Problem:** `No application encryption key has been specified`

**Solutions:**
```bash
php artisan key:generate
```

### Issue: Database Not Found
**Problem:** SQLite `database.sqlite` file missing

**Solutions:**
```bash
# Run migrations - this creates the SQLite file
php artisan migrate
```

### Issue: Port 8000 Already in Use
**Problem:** `Address already in use`

**Solutions:**
```bash
# Use different port
php artisan serve --port=8001

# Or kill the process using port 8000 (PowerShell)
Get-Process -Name 'php' | Stop-Process -Force
```

---

## Quick Start Guide

For the fastest setup:

```bash
# 1. Install dependencies
composer install

# 2. Create SQLite database and run migrations
php artisan migrate

# 3. Seed sample data (optional)
php artisan db:seed

# 4. Start development server
php artisan serve
```

Then open your browser to **http://127.0.0.1:8000**

---

## Environment Variables Quick Reference

```dotenv
APP_NAME=Task Management System      # Application name
APP_ENV=local                        # Environment (local, production)
APP_DEBUG=true                       # Debug mode (true for development)
APP_KEY=base64:...                   # Application key (generated by artisan)
APP_URL=http://localhost             # Application URL

DB_CONNECTION=sqlite                 # Database driver (sqlite or mysql)
DB_HOST=127.0.0.1                    # Database host (MySQL only)
DB_PORT=3306                         # Database port (MySQL only)
DB_DATABASE=task_manager             # Database name
DB_USERNAME=root                     # Database username (MySQL only)
DB_PASSWORD=                         # Database password (MySQL only)

SESSION_DRIVER=database              # Session driver
CACHE_STORE=database                 # Cache driver
QUEUE_CONNECTION=database            # Queue driver

APP_TIMEZONE=Asia/Kolkata            # Application timezone
```

---

## Support & Development

### Running Tests
```bash
php artisan test
```

### Clearing Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Resetting Database
```bash
# Reset and reseed
php artisan migrate:fresh --seed

# Only reset migrations
php artisan migrate:reset
```

### Tinker (Laravel REPL)
Interactive shell for testing code:
```bash
php artisan tinker
```

---

## Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel API Documentation](https://laravel.com/api)
- [Eloquent ORM Documentation](https://laravel.com/docs/11.x/eloquent)
- [Blade Template Engine](https://laravel.com/docs/11.x/blade)

---

**Last Updated:** February 8, 2026  
**Laravel Version:** 12.50.0  
**PHP Version:** 8.3.29
