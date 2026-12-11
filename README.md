# Laravel Job Portal

A web-based Job Portal developed using the Laravel PHP framework. The application connects employers with jobseekers and provides an administrative panel to manage users, job listings, categories, applications, and website settings.

## Features

### Administrator
- Admin authentication and dashboard
- Manage registered users
- Manage job categories
- Approve and reject job listings
- Manage job applications
- Manage website settings

### Employer
- Employer registration and login
- Manage company profile
- Create, edit, and manage job listings
- View received job applications
- Update application status

### Jobseeker
- User registration and login
- Browse and search job listings
- Apply for jobs
- Upload resumes
- Save jobs
- View application history

## Technologies Used

- Laravel
- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Laravel Blade Templates
- Composer

## System Requirements

Before installing the project, ensure that the following software is installed:

- PHP 8.3 or higher
- Composer
- MySQL or MariaDB
- Git
- XAMPP or another local development environment

## Installation and Setup

### Step 1: Clone the Repository

Open a terminal and execute:

```bash
git clone https://github.com/tarandeepk02/Laravel-Job-Portal.git
```

Navigate to the project directory:

```bash
cd Laravel-Job-Portal
```

### Step 2: Configure the Environment

Create a copy of the `.env.example` file.

For Windows Command Prompt:

```cmd
copy .env.example .env
```

For Git Bash, Linux, or macOS:

```bash
cp .env.example .env
```

### Step 3: Create the Database

Start MySQL from the XAMPP Control Panel.

Open phpMyAdmin:

http://localhost/phpmyadmin/

Create a new empty database named:

```sql
CREATE DATABASE jobportal_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### Step 4: Configure Database Credentials

Open the `.env` file and update the following configuration:

```env
APP_NAME="Job Portal"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jobportal_db
DB_USERNAME=root
DB_PASSWORD=
```

Update the database username and password according to your local environment.

### Step 5: Install Composer Dependencies

```bash
composer install
```

### Step 6: Generate Application Key

```bash
php artisan key:generate
```

### Step 7: Clear Application Cache

```bash
php artisan optimize:clear
```

### Step 8: Run Database Migrations

Execute the following command to create the required database tables:

```bash
php artisan migrate
```

### Step 9: Run Database Seeders

Execute the following command to populate the database with demonstration records:

```bash
php artisan db:seed
```

The seeders provide sample administrator accounts, users, job categories, job listings, job applications, saved jobs, and website settings.

No manual SQL file import is required.

### Step 10: Create Storage Link

```bash
php artisan storage:link
```

This creates a symbolic link for publicly accessible storage files.

### Step 11: Start the Application

```bash
php artisan serve
```

Open the following URL in your browser:

http://127.0.0.1:8000/

The application should now be ready to use.

## Demonstration Accounts

The database seeders provide demonstration accounts for testing the application.

| Role | Email | Password |
|------|-------|----------|
| Administrator | admin@codewithtaran.com | Jobportal123# |
| Employer | employer@gmail.com | Jobportal123# |
| Jobseeker | jobseeker@gmail.com | Jobportal123# |

These credentials are intended for demonstration only.

## Database Structure

The application uses Laravel migrations to manage its database structure.

The database includes the following tables:

- admins
- users
- employers
- categories
- jobs
- job_applications
- saved_jobs
- contacts
- settings
- password_resets
- personal_access_tokens
- failed_jobs
- migrations

## Project Structure

```text
Laravel-Job-Portal/
+-- app/
¦   +-- Http/
¦   +-- Models/
¦   +-- Providers/
+-- bootstrap/
+-- config/
+-- database/
¦   +-- migrations/
¦   +-- seeders/
+-- public/
+-- resources/
¦   +-- views/
+-- routes/
+-- storage/
+-- tests/
+-- .env.example
+-- .gitignore
+-- artisan
+-- composer.json
+-- composer.lock
+-- README.md
```

### Application Cache Issues

```bash
php artisan optimize:clear
```

