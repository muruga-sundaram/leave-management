# Setup Instructions

1. Ensure PHP, Composer, MySQL are installed.
2. Place these files into a fresh Laravel 10 project.
3. Copy `.env.example` to `.env` and update DB & MAIL credentials.
4. Run:
   - composer install
   - php artisan key:generate
   - php artisan migrate --seed
5. Optionally publish Spatie permission config:
   - php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
6. Serve:
   - php artisan serve
7. Visit:
   - /login -> use seeded accounts
   - /my-leaves (employee)
   - /leave-requests (admin)
