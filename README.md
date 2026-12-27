# Clinic Appointment Management System (CAMS)

CAMS is a Laravel 12 clinic administration system.

## Implemented

- Laravel Breeze authentication
- Admin and Staff roles
- Admin-only user management
- Responsive dashboard and Chart.js analytics
- Shared Patient, Doctor, Appointment models and migrations
- Secure environment-based seed accounts

## Technology

- Laravel 12
- Blade
- Tailwind CSS
- Alpine.js
- Chart.js
- MySQL 8.4

## Requirements

- PHP 8.5
- Composer
- Node.js and npm
- MySQL 8.4
- Laravel Herd

## Setup

1. Install dependencies:
   ```powershell
   composer install
   npm.cmd install
   npm.cmd run build
   ```
2. Copy `.env.example` to `.env` and configure MySQL.
3. Set `CAMS_ADMIN_PASSWORD` and `CAMS_STAFF_PASSWORD` in `.env`.
4. Generate the application key:
   ```powershell
   php artisan key:generate
   ```
5. Run migrations and seeders:
   ```powershell
   php artisan migrate
   php artisan db:seed
   ```

Development accounts are `admin@cams.test` and `staff@cams.test`. Passwords are read only from local environment variables.

## Testing

```powershell
php artisan test
npm.cmd run build
php artisan route:list
```

Tests use an isolated in-memory SQLite database.

## Team

- Kirstein Genzen O. Nojapa
- Mark Salva
- Dianah Pauline L. Sajulga

Patient, Doctor, and Appointment CRUD is separate Member 2 and Member 3 work. Shared routes and models are prepared for integration.
