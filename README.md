# Leave Management System - Submission
This is a ready-to-review submission for the "Leave Management System" Laravel task.

## What is included
- Migrations: create_leave_requests_table
- Model: LeaveRequest
- Controller: LeaveRequestController
- Routes: routes/web.php (examples for Admin & Employee)
- Views: simple Blade templates for employee & admin
- Events & Listeners: stubs for LeaveRequestedEvent and SendLeaveNotification listener
- Seeder: roles & demo users (Admin and Employee)
- .env.example with mail and database placeholders
- API_DOCUMENTATION.md and SETUP.md with clear submission instructions

## How to run (quick)
1. Clone or unzip this folder into your Laravel project root.
2. Copy `.env.example` to `.env` and update DB & MAIL settings.
3. Run `composer install` (if not already installed).
4. Run `php artisan migrate --seed`.
5. Serve: `php artisan serve`
6. Login using seeded accounts:
   - Admin: admin@test.com / password
   - Employee: employee@test.com / password

## Note
This package contains a complete scaffold (migrations, models, controllers, routes, views, events, listeners and docs).
Implementations of mail templates & production-ready polish can be added if requested.
