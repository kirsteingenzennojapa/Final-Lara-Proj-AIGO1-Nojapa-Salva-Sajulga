# Clinic Appointment Management System (CAMS)

**IT 110 — Final Group Project**

The Clinic Appointment Management System (CAMS) is a web-based clinic administration system developed using Laravel 12. It is designed to support clinic operations through centralized patient records, doctor management, appointment scheduling, user administration, and dashboard analytics.

CAMS provides role-based access for administrators and clinic staff, ensuring that users can access features appropriate to their assigned responsibilities.

## Project Status

**Status: Under Active Development**

The Member 1 foundation, Member 2 Patient and Doctor Management modules, and Member 3 Appointment Management module are implemented and integrated. The complete automated test suite passes against an isolated SQLite database.

### Implemented Features

- Laravel 12 application foundation
- Laravel Breeze authentication
- User login, registration, and logout
- Administrator and Staff roles
- Role-based access control and middleware
- Administrator-only User Management
- User creation, viewing, updating, and deletion
- User search and role filtering
- Patient and Doctor Management CRUD with search and filtering
- User input validation
- Administrator self-deletion protection
- Last-administrator account protection
- Profile and password management
- Responsive application layout
- Shared sidebar and navigation
- Database-backed dashboard statistics
- Chart.js appointment analytics
- Shared Patient, Doctor, and Appointment models and migrations
- Appointment Management CRUD with search, filtering, pagination, and role-based deletion
- Appointment status transitions and doctor scheduling conflict protection
- Appointment list, creation, editing, and detail pages integrated with the shared layout
- Secure environment-based development account seeding
- Automated authentication and authorization testing

### Pending Development

- MySQL-specific scheduling concurrency verification
- Final project documentation

## User Roles and Permissions

| Feature | Administrator | Staff |
|---|---|---|
| Login and logout | Yes | Yes |
| Access dashboard | Yes | Yes |
| View and update own profile | Yes | Yes |
| Manage own password | Yes | Yes |
| Access User Management | Yes | No |
| Create user accounts | Yes | No |
| Update user accounts | Yes | No |
| Delete eligible user accounts | Yes | No |
| Search and filter users | Yes | No |
| View, search, and filter appointments | Yes | Yes |
| Create and update appointments and statuses | Yes | Yes |
| Delete appointments | Yes | No |

All CAMS user accounts must use an `@cams.test` email address. This rule is enforced on public registration, Admin-managed account creation and updates, and profile email changes. Public registration creates Staff accounts by default; administrator privileges cannot be assigned through public registration. Gmail addresses are not valid CAMS account addresses.

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 12 | Backend application framework |
| PHP | Server-side programming |
| Laravel Breeze | Authentication scaffolding |
| Blade | Template engine |
| Tailwind CSS | User interface styling |
| Alpine.js | Frontend interactivity |
| Chart.js | Dashboard data visualization |
| MySQL 8.4 | Relational database |
| SQLite | Isolated automated testing |
| Vite | Frontend asset compilation |
| PHPUnit | Automated application testing |
| Git and GitHub | Version control and collaboration |

## System Requirements

Before installing the application, ensure the following tools are available:

- PHP 8.5 — current development environment
- Composer
- Node.js and npm
- MySQL 8.4
- Git
- Laravel Herd or an equivalent compatible PHP environment
- Visual Studio Code (recommended)
- MySQL Workbench (optional)

Required PHP extensions include PDO MySQL and PDO SQLite.

## Installation and Local Setup

### Step 1: Clone the Repository

Open a terminal and execute:

```bash
git clone https://github.com/kirsteingenzennojapa/Final-Lara-Proj-AIGO1-Nojapa-Salva-Sajulga.git
```

Navigate to the project directory:

```bash
cd Final-Lara-Proj-AIGO1-Nojapa-Salva-Sajulga
```

Fetch the available development branches:

```bash
git fetch origin
```

For the Member 1 development foundation, switch to:

```bash
git switch dev-member1-Nojapa
```

Group members should use their assigned development branches once created.

### Step 2: Install Project Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies using the committed package lock file:

```bash
npm.cmd ci
```

On systems that do not require the Windows command wrapper, use `npm ci`.

### Step 3: Configure the Environment

Create a local `.env` file from the provided `.env.example`.

For Windows Command Prompt:

```cmd
copy .env.example .env
```

For PowerShell:

```powershell
Copy-Item .env.example .env
```

For Linux or macOS:

```bash
cp .env.example .env
```

Do not overwrite an existing configured `.env` file unless necessary.

Generate a unique application encryption key:

```bash
php artisan key:generate
```

### Step 4: Create the MySQL Database

Start the local MySQL server.

Using MySQL Workbench or another MySQL client, execute:

```sql
CREATE DATABASE IF NOT EXISTS clinic_appointment_db;
```

Each group member should maintain their own local development database.

### Step 5: Configure the Database Connection

Open the `.env` file and configure the following values:

```dotenv
APP_NAME=CAMS
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_appointment_db
DB_USERNAME=root
DB_PASSWORD=
```

Replace the database username and password with the credentials configured on your local MySQL server.

### Step 6: Configure Development Accounts

Add or update the following environment variables:

```dotenv
CAMS_ADMIN_PASSWORD=
CAMS_STAFF_PASSWORD=
```

Set strong local development passwords before running the database seeder.

The application provides the following development accounts:

| Role | Email Address | Password Source |
|---|---|---|
| Administrator | admin@cams.test | CAMS_ADMIN_PASSWORD |
| Staff | staff@cams.test | CAMS_STAFF_PASSWORD |

Actual passwords are stored in each developer's local environment and must not be committed to GitHub.

### Step 7: Run Database Migrations and Seeders

Create the required database tables:

```bash
php artisan migrate
```

Initialize the development accounts:

```bash
php artisan db:seed
```

The default seeder also ensures the sample patients and doctors exist, then adds ten fictional appointments. Run it only against your own local development database.

Clear cached application configuration:

```bash
php artisan config:clear
```

Do not use destructive migration commands on databases containing important records.

### Step 8: Build Frontend Assets

```bash
npm.cmd run build
```

On Linux or macOS:

```bash
npm run build
```

## Running the Application

Open two separate terminals inside the project directory.

### Terminal 1 — Laravel Development Server

```bash
php artisan serve --no-reload
```

The `--no-reload` option is a tested workaround for a development server startup issue encountered in the current Windows environment.

### Terminal 2 — Vite Development Server

```bash
npm.cmd run dev
```

Alternatively:

```bash
npm run dev
```

Open the application in your browser:

http://localhost:8000

Use the configured Administrator or Staff development account to log in.

## Automated Testing

The project uses Laravel feature tests and PHPUnit to verify application behavior.

Run the complete test suite:

```bash
php artisan test
```

Run the Member 1 feature tests:

```bash
php artisan test --filter=CamsMemberOneTest
```

Verify the production frontend build:

```bash
npm.cmd run build
```

Inspect application routes:

```bash
php artisan route:list
```

Inspect User Management routes and middleware:

```bash
php artisan route:list --path=users -v
```

### Testing Database

Automated tests are configured to use an isolated SQLite in-memory database through `phpunit.xml`.

```dotenv
APP_ENV=testing
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
```

Verify the testing database configuration before executing tests that refresh or modify database records.

The actual MySQL development database must not be used for destructive automated testing.

### Latest Verified Test Results

| Metric | Result |
|---|---|
| CamsMemberOneTest.php | 15 tests, 55 assertions |
| AppointmentManagementTest.php | 15 tests, 74 assertions |
| Full project suite | 67 tests, 232 assertions |
| Failed tests | 0 |
| Pass rate | 100% |

The Member 1 test cases include:

1. Isolated in-memory SQLite test configuration.
2. Guest dashboard access restriction and valid credential authentication.
3. Staff-only public registration.
4. Staff denial for User Management access and unauthorized create, PUT, PATCH, and delete requests.
5. Rejection of Staff profile role escalation without changing the role.
6. Administrator user creation, updates, listing, and eligible deletion.
7. Administrator self-deletion and last-administrator demotion/deletion protections, including database state checks.
8. Database-backed dashboard statistics, empty state, and actual appointment status counts.

## Project Structure

```text
CAMS/
├── app/
│   ├── Http/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
└── README.md
```

## GitHub Collaboration

The project uses Git branches to allow each member to work independently while preserving the shared application foundation.

### Proposed Branch Structure

| Branch | Purpose |
|---|---|
| main | Stable and reviewed project version |
| dev-member1-Nojapa | Core system and Member 1 implementation |
| dev-member2-Salva | Member 2 assigned implementation |
| dev-member3-Sajulga | Member 3 assigned implementation |

Branch names are subject to the team's approved collaboration workflow.

### Creating a Development Branch

After receiving repository access, fetch the latest changes:

```bash
git fetch origin
```

Switch to the approved shared foundation branch:

```bash
git switch dev-member1-Nojapa
git pull --ff-only origin dev-member1-Nojapa
```

Member 2 may create the following branch if it does not already exist:

```bash
git switch -c dev-member2-Salva
```

Member 3 may create the following branch if it does not already exist:

```bash
git switch -c dev-member3-Sajulga
```

If an assigned branch already exists remotely, switch to that branch instead of creating a duplicate.

### Saving Development Changes

Review the current changes:

```bash
git status
git diff
```

Stage the relevant implementation files:

```bash
git add .
```

Review staged changes:

```bash
git diff --cached
```

Create a meaningful commit:

```bash
git commit -m "feat: implement assigned module functionality"
```

Push to the assigned development branch.

For Member 1:

```bash
git push -u origin dev-member1-Nojapa
```

For Member 2:

```bash
git push -u origin dev-member2-Salva
```

For Member 3:

```bash
git push -u origin dev-member3-Sajulga
```

### Collaboration Guidelines

- Work only on your assigned development branch.
- Preserve existing shared layouts and authentication functionality.
- Coordinate changes to shared models, routes, and database migrations.
- Create meaningful commits describing actual implementation changes.
- Review staged files before committing.
- Do not commit credentials or private environment files.
- Do not force push or overwrite another member's work.
- Do not push directly to main without approval.
- Test assigned modules before submitting a pull request.
- Obtain project leader review before merging into the shared project.

## Security and Data Privacy

The application implements the following security measures:

- Laravel authentication.
- Password hashing.
- Role-based authorization.
- Server-side access restrictions.
- CSRF protection through Laravel's web middleware.
- User input validation.
- Administrator account protection.
- Environment-based development credentials.

The following files and data must not be committed to the repository:

- Actual `.env` files.
- Application encryption keys.
- Database passwords.
- Actual user account passwords.
- Personal patient records.
- Private database backups.
- Runtime logs and session files.
- Generated dependency directories such as `vendor/` and `node_modules/`.

The `.env.example` file provides a safe configuration template for all group members.

## Troubleshooting

### Application Configuration Issues

```bash
php artisan config:clear
```

### Database Connection Issues

Verify that:

- MySQL is running.
- The database exists.
- The `.env` database credentials are correct.
- The required PHP database extensions are enabled.

### Missing Frontend Assets

```bash
npm.cmd ci
npm.cmd run build
```

### Missing PHP Dependencies

```bash
composer install
```

### Missing Application Key

For a newly configured local installation:

```bash
php artisan key:generate
```

Do not regenerate an existing application key unnecessarily.

## Development Team

| Member | Responsibility |
|---|---|
| Kirstein Genzen O. Nojapa | Project Leader / Member 1 — Core system, authentication, authorization, User Management, dashboard, shared layout, and project foundation |
| Mark Salva | Member 2 — Assigned module development and integration |
| Dianah Pauline L. Sajulga | Member 3 — Assigned module development and integration |

Patient, Doctor, and Appointment Management CRUD functionalities are assigned to Member 2 and Member 3. Shared models, migrations, and application components are prepared for integration.

## Local Development Accounts


- Admin: `admin@cams.test`
- Staff: `staff@cams.test`

## Repository

GitHub:

https://github.com/kirsteingenzennojapa/Final-Lara-Proj-AIGO1-Nojapa-Salva-Sajulga

Member 1 Development Branch:

https://github.com/kirsteingenzennojapa/Final-Lara-Proj-AIGO1-Nojapa-Salva-Sajulga/tree/dev-member1-Nojapa

## Academic Purpose

This system is developed as an academic group project for IT 110 at Caraga State University.

The application is currently intended for academic demonstration and development. Additional security, privacy, and operational validation would be required before deployment in an actual clinical environment.

---

**Clinic Appointment Management System (CAMS)**

IT 110 — Final Group Project

Developed by Nojapa, Salva, and Sajulga.
