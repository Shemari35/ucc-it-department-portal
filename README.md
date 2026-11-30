# UCC IT Department Portal

## Project Overview

The UCC IT Department Portal is a web-based application developed for the University of the Commonwealth Caribbean (UCC) IT Department. It provides students and visitors with access to information about IT courses, faculty and staff, admissions and department contact information.

The application also includes an administrative dashboard that allows authorised administrators to manage courses, staff records and contact messages.

The project is developed using Laravel, PHP, MySQL, Blade, CSS and JavaScript, with Progressive Web App (PWA) functionality.

## Technologies Used

- **Backend:** PHP 8.2, Laravel 12
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Database:** MySQL 8
- **Authentication:** Laravel Breeze
- **Build Tool:** Vite
- **PWA:** Laravel PWA package, Web App Manifest, Service Worker
- **Version Control:** Git and GitHub

## Main Features

### Public Website

- Home page introducing the IT Department.
- Courses page displaying available IT courses from the database.
- Individual course details pages.
- Faculty and Staff directory with profile information and photographs.
- Admissions information and application link.
- Social media page with department social media links.
- Contact the Head of Department form.
- Floating Email HOD link.

### Administrator Dashboard

- Secure administrator authentication.
- Create, view, edit, and delete courses.
- Add, view, edit, and delete staff records.
- Upload and manage staff photographs.
- View submitted contact messages.
- View individual message details.
- Role-based access restrictions for administrative pages.

### API

The application provides a JSON endpoint for retrieving course information:

`GET /api/courses`

### Progressive Web App (PWA)

The application includes PWA functionality designed to support installation on compatible devices.

Features include:

- Web App Manifest.
- Service Worker registration.
- Offline fallback page.
- Application display configuration.
- Application icons.

## Database

The application uses MySQL and includes the following main tables:

| Table | Purpose |
|---|---|
| users | Stores user authentication and administrator information |
| courses | Stores IT course information |
| staff | Stores faculty and staff information |
| messages | Stores contact form submissions |

Database migrations and seeders are included in the project.

## Installation and Setup

### Requirements

- PHP 8.2 or higher
- Composer
- MySQL 8
- Node.js and npm
- Git

### 1. Clone the repository

```bash
git clone https://github.com/Shemari35/ucc-it-department-portal.git
cd ucc-it-department-portal
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Configure environment variables

Copy the example environment file:

```bash
cp .env.example .env
```

On Windows PowerShell, you can use:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure the database

Create a MySQL database named:

`itportal_laravel`

Update the database configuration in your `.env` file with your local MySQL credentials.

Make sure to add the admin password to your `.env` file or `AdminSeeder` will fail to create the admin account for testing purposes.
`ADMIN_PASSWORD = "password_of_your_choosing_here" `

### 6. Run migrations and seeders

```bash
php artisan migrate --seed
```

### 7. Create the storage link

```bash
php artisan storage:link
```

### 8. Build frontend assets

```bash
npm run build
```

### 9. Start the application

```bash
php artisan serve
```

Open the application at:

`http://127.0.0.1:8000`

## Development Notes

- Do not commit the `.env` file or application credentials.
- The `vendor` and `node_modules` directories are excluded from version control.
- Uploaded staff photographs are stored using Laravel's public storage disk.
- The project uses a separate database from the original Phase 1 application.

## Team Contributions

This project is being developed collaboratively. Both team members are expected to contribute to the application through development tasks, testing, documentation, and GitHub commits.

Individual contributions will be documented in the project submission.

## Repository

[UCC IT Department Portal – GitHub](https://github.com/Shemari35/ucc-it-department-portal)

## Academic Project

Developed as part of the University of the Commonwealth Caribbean (UCC) IT Department Portal project.