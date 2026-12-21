# Hospital Management System (HMS)

A full-stack Hospital Management System built using Laravel, React, and MySQL. This project is designed to manage hospital operations, including departments, doctors, patients, appointments, and hospital settings.

## Features

- **Authentication:** User registration, login, and logout.
- **Dashboard:** Overview of hospital management activities.
- **Department Management:** Create, view, update, and delete departments.
- **Doctor Management:** Manage doctor information and department assignments.
- **Patient Management:** Register and manage patient records.
- **Appointment Management:** Schedule, update, search, filter, and cancel appointments.
- **Profile Management:** Update user profile and password.
- **Hospital Settings:** Manage hospital information and logo.
- **Role-Based Access:** Admin and receptionist access control.
- **Responsive Interface:** User-friendly React interface.

## Technology Stack

### Backend
- PHP
- Laravel 12
- MySQL
- Laravel Sanctum
- REST API

### Frontend
- React
- Vite
- Tailwind CSS
- JavaScript

### Development Tools
- Git and GitHub
- Composer
- Node.js and npm
- XAMPP
- PHPUnit
- Vitest
- React Testing Library

## Project Structure

```text
hospital-management-system/
│
├── backend/
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   └── Models/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── routes/
│   ├── tests/
│   └── ...
│
├── frontend/
│   ├── src/
│   │   ├── components/
│   │   ├── features/
│   │   ├── services/
│   │   └── ...
│   ├── public/
│   └── ...
│
├── README.md
└── .gitignore
```

## Requirements

Make sure the following tools are installed:

- PHP 8.2 or later
- Composer
- Node.js and npm
- MySQL
- Git

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/aryanyadav7/hospital-management-system.git
cd hospital-management-system
```

### 2. Backend Setup

```bash
cd backend
composer install
```

Create your environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database credentials in the backend `.env` file.

Create the database in MySQL, then run:

```bash
php artisan migrate
```

Optionally, seed the database if the project seeders are configured:

```bash
php artisan db:seed
```

Start the Laravel development server:

```bash
php artisan serve
```

Backend API:

```text
http://127.0.0.1:8000
```

### 3. Frontend Setup

Open another terminal:

```bash
cd frontend
npm install
```

Start the Vite development server:

```bash
npm run dev
```

Open the frontend URL displayed in your terminal.

## Testing

### Backend Tests

From the backend directory:

```bash
php artisan test
```

### Frontend Tests

From the frontend directory:

```bash
npm run test:run
```

Run frontend lint checks:

```bash
npm run lint
```

Create a production build:

```bash
npm run build
```

## Development Workflow

This project follows a feature-based Git workflow:

1. Create a feature branch from `main`.
2. Implement the required changes.
3. Test the changes locally.
4. Commit using meaningful commit messages.
5. Push the feature branch to GitHub.
6. Create a Pull Request.
7. Review and merge the changes into `main`.

## Security Notes

- Never commit `.env` files.
- Never expose database passwords, API keys, or secret tokens.
- Use `.env.example` for sharing environment configuration templates.
- Keep sensitive credentials outside version control.

## Project Status

The project is under active development. Features and improvements are being added incrementally as part of the development roadmap.

## Repository

GitHub: https://github.com/aryanyadav7/hospital-management-system

---

**Developed as a learning project using Laravel, React, and MySQL.**