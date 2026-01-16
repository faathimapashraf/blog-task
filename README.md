Blog Management System
=====================

A simple Laravel 12-based Blog Management System with role-based authentication using Spatie Permission package.  
Allows admins to manage users, roles, and blogs. Users can log in and view all blogs.

Features
--------
- Role-based authentication (Admin & User) using Spatie.
- Admin can create roles and manage blogs.
- Users can log in and view all blogs.
- Seeders for Admin user and Roles.
- Laravel migrations to create database tables.
- Simple and clean user interface.

Requirements
------------
- PHP >= 8.1
- Composer
- MySQL or any supported database
- Laravel 12
- Node.js & NPM (for front-end assets)

Installation Instructions
-------------------------
1. Clone the project
   git clone <your-project-repo-link>
   cd blog-management

2. Install dependencies
   composer install
   npm install
   npm run dev

3. Copy `.env` file
   cp .env.example .env
   - Update `.env` with your database credentials:
     DB_DATABASE=blog_management
     DB_USERNAME=root
     DB_PASSWORD=

4. Generate application key
   php artisan key:generate

5. Run migrations and seeders
   php artisan migrate --seed
   - This creates tables and inserts default Admin and Roles.

6. Run the project
   php artisan serve
   - Open browser at http://127.0.0.1:8000

Default Admin Credentials
-------------------------
- Email: admin@example.com
- Password: admin@123
> You can change these in the AdminSeeder.php file before seeding.

Usage
-----
- Admin can log in and:
  - Create roles (via Spatie)
  - Manage blogs (create, edit, delete)
- Users can log in and:
  - View all blogs on the dashboard

Folder Structure
----------------
- app/Models → Models (Blog, User, Role)
- app/Http/Controllers → Controllers
- database/migrations → Database tables
- database/seeders → Admin and Role seeders
- resources/views → Blade templates (Login, Dashboard, Blog Views)
- routes/web.php → Web routes

Notes
-----
- Make sure the database exists before running migrations.
- Role management is handled by Spatie package.
- Keep sensitive files like `.env` private.

