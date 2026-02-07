# Laravel Authentication Laboratory Assignment

## Overview
This Laravel application demonstrates user authentication with custom user fields, database seeding, and protected dashboard access using Laravel Breeze.

## Features Implemented
- Custom users table with additional fields (username, is_active, last_login)
- User factory for generating realistic dummy data
- Seeder that populates the database with 100 users
- Authentication scaffolding using Laravel Breeze
- Protected dashboard route accessible only to authenticated users
- Automatic redirect to dashboard after successful login
- Responsive dashboard view displaying user information

## Database Schema
The users table includes these fields:
- id
- username (string, unique)
- name (string)
- email (string, unique)
- password (string)
- is_active (boolean, default: true)
- last_login (timestamp, nullable)
- created_at and updated_at (timestamps)

## Setup Instructions
1. Clone the repository
2. Run `composer install`
3. Configure your database settings in the `.env` file
4. Run `php artisan migrate --seed` to create tables and seed data
5. Run `npm install` and `npm run dev` to compile assets
6. Run `php artisan serve` to start the development server

## Sample Login Credentials
For testing purposes, the following accounts are created:
- Username: `testuser`, Email: `test@example.com`, Password: `password`
- Username: `admin`, Email: `admin@example.com`, Password: `password`

## Directory Structure
- `database/migrations/` - Contains migration files
- `database/factories/` - Contains UserFactory with custom fields
- `database/seeders/` - Contains UserSeeder
- `resources/views/dashboard.blade.php` - Dashboard view
- `routes/web.php` - Contains protected dashboard route

## Key Files
- `database/migrations/2026_02_07_151357_add_fields_to_users_table.php` - Migration for custom fields
- `database/factories/UserFactory.php` - Updated factory with new fields
- `database/seeders/UserSeeder.php` - Seeds 100 users plus test accounts
- `resources/views/dashboard.blade.php` - Dashboard view displaying user info
- `app/Models/User.php` - User model with fillable fields and casts