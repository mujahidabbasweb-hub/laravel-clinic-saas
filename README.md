# CareMatch Clinic SaaS

CareMatch is a Laravel clinic platform for symptom- and area-based doctor matching, appointment scheduling, prescriptions, invoices, and wa.me sharing without paid third-party APIs. Separate patient, doctor, and Super Admin areas support role-isolated clinical workflows.

## Requirements

- PHP 8.3 or later
- Composer
- MySQL 8 or compatible
- Node.js and npm

## Local setup

1. Install PHP and JavaScript dependencies:

   ```sh
   composer install
   npm install
   ```

2. Copy `.env.example` to `.env`, then set your database connection and a unique Super Admin email and password. `SUPER_ADMIN_PASSWORD` must be at least 16 characters.

3. Generate the application key and create the database schema and local demo records:

   ```sh
   php artisan key:generate
   php artisan migrate --seed
   ```

4. Build the frontend assets and start the development server:

   ```sh
   npm run build
   php artisan serve
   ```

## Database

The database schema is maintained in `database/migrations`, and `database/seeders` contains the Super Admin and local demo seeders. The demo seeder is skipped in production. Do not commit `.env` files, database dumps, or real patient/clinic records.

## License

This project is distributed under the MIT license.
