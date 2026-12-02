# UCC IT Department Portal
Dominique Warren - 20234223
Courtney Webb - 20234050
Duo_5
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

### Dominique Warren - ID#20234223
- Contributed to the planning and overall development of the Laravel application.
- Developed and configured the database structure, migrations, models, and seeders.
- Implemented public-facing pages and navigation.
- Developed course and staff functionality.
- Implemented administrator functionality for managing courses, staff, and contact messages.
- Configured authentication and administrator access control.
- Implemented and tested the courses API endpoint.
- Configured and tested the Progressive Web App (PWA), including the manifest, service worker, and offline page.
- Performed functional testing and troubleshooting.
- Contributed to the README and project documentation.
- Used Git and GitHub for version control and collaborative development.

### Courtney Web - ID#20234050
- Contributed to the planning and development of the Laravel application.
- Assisted with implementation and testing of required application features.
- Contributed to reviewing the database and application functionality.
- Assisted with user interface and usability improvements.
- Participated in functional testing and troubleshooting.
- Contributed to project documentation and final project review.
- Used Git and GitHub to contribute to the shared project repository.

### Shared Responsibilities

Both of us contributed to:
- Planning and reviewing the project requirements.
- Testing the application and identifying errors.
- Reviewing and debugging application functionality.
- Reviewing the completed system against the assignment requirements.
- Preparing project documentation and presentation materials.
- Reviewing the final application before submission.
- Collaborating through GitHub for version control.

## AI Use Statement and Prompt Log

### AI Use Statement

ChatGPT was used as an AI assistance tool during the development of the UCC IT Department Portal.

AI assistance was used for planning, explanations, code drafting, debugging, troubleshooting, documentation feedback and understanding Laravel, PHP, MySQL, Blade, CSS, JavaScript, Git, GitHu, and Progressive Web App (PWA) concepts.

AI-generated suggestions were not accepted without review. Code and recommendations were examined, adapted to the requirements of the project and tested in the development environment. Where suggestions did not match the project's requirements or existing implementation, they were changed or rejected.

The development team remained responsibe for making implementation decisions, testing the application, understanding the final code, and ensuring that the completed system met the assignment requirements.

### AI Prompt Log

| AI Tool | What Was Asked | Why It Was Asked | What Was Kept, Changed or Rejected and Why |
|---|---|---|---|
| ChatGPT (OpenAI) | Explain Laravel project setup, configuration, and development concepts. | To understand the Laravel framework and establish the development environment. | Explanations and relevant setup guidance were used and adapted to the project's XAMPP and MySQL environment. |
| ChatGPT (OpenAI) | Explain Laravel MVC, routes, controllers, models, migrations, seeders, and Blade templates. | To understand how the different parts of the application work together. | Explanations were used to improve understanding and guide implementation. |
| ChatGPT (OpenAI) | Help draft database migrations, models, and seeders for courses, staff, messages, and users. | To establish the application's database structure and sample data. | Code suggestions were reviewed, adapted to the project requirements, and tested using Laravel. |
| ChatGPT (OpenAI) | Help develop public pages, course listings, course details, staff directory, admissions, social media, and contact functionality. | To implement the required public-facing portal features. | Relevant code and design suggestions were adapted to the application's existing structure and tested. |
| ChatGPT (OpenAI) | Help implement administrator functionality for courses, staff, and contact messages. | To implement the required administrative CRUD functionality. | Suggestions were adapted to the project's controllers, routes, validation, and database structure and then tested. |
| ChatGPT (OpenAI) | Explain authentication, sessions, middleware, and administrator route protection. | To understand how administrator access should be restricted. | The relevant authentication and middleware approach was implemented and tested. |
| ChatGPT (OpenAI) | Help troubleshoot PHP, Laravel, Composer, MySQL, routing, and application errors. | To identify and resolve development problems. | Troubleshooting suggestions were evaluated and tested. Solutions that did not apply to the project were changed or rejected. |
| ChatGPT (OpenAI) | Suggest improvements to CSS, page layouts, navigation, forms, cards, and responsive design. | To improve the appearance and usability of the portal. | Design suggestions were reviewed and adapted while maintaining the project's chosen visual design. |
| ChatGPT (OpenAI) | Explain how to configure the Progressive Web App, including the manifest, service worker, and offline page. | To satisfy the PWA requirements of the assignment. | Relevant configuration and implementation guidance was used, adapted, and tested locally. |
| ChatGPT (OpenAI) | Explain how to create and test the `/api/courses` JSON endpoint. | To satisfy the API requirement and understand how the endpoint works. | The endpoint was implemented and tested to confirm that course records were returned as JSON. |
| ChatGPT (OpenAI) | Explain Git and GitHub commands for repository setup, commits, branches, and pushing changes. | To manage the project's source code and collaborate through GitHub. | Git commands and workflow guidance were used and adapted to the team's repository. |
| ChatGPT (OpenAI) | Provide feedback on README structure and project documentation. | To improve the organisation and clarity of the project documentation. | Suggestions were reviewed and adapted to accurately describe the completed project. |

### Responsible Use of AI

AI was used as a development assistance and learning tool rather than as a replacement for the team's own work. The team reviewed and tested AI-assisted code before incorporating it into the project. The team is responsible for understanding the implementation and being able to explain the application's functionality during the project demonstration and assessment.

## Repository

[UCC IT Department Portal – GitHub](https://github.com/Shemari35/ucc-it-department-portal)

## Academic Project

Developed as part of the University of the Commonwealth Caribbean (UCC) IT Department Portal project.
