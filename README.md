# laracast-php-path

Working through the Laracasts PHP & Laravel path (coming from Flutter/Dart):
- PHP for Beginners (2023)
- Laravel From Scratch (2026)

## Folders

- `php_for_beginners_fundamentals/` - syntax notes and early exercises
- `php_for_beginners_dynamic_web_applications/` - plain PHP notes app from the rest of the course
- `laravel_from_scratch/` - Idea tracker app built in Laravel 13

## Running locally

I ran both apps locally with PHP 8.4 using Laravel Herd.

Notes app:
```bash
cd php_for_beginners_dynamic_web_applications
composer install
php -S localhost:8000 -t public
vendor/bin/pest
```

Idea app:
```bash
cd laravel_from_scratch
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install && npm run build
php artisan serve
php artisan test
```

I deployed the Laravel app on Render free tier using the `Dockerfile` in `laravel_from_scratch/` with SQLite (`DB_CONNECTION=sqlite`, `SESSION_DRIVER=database`, and `APP_KEY` set in the Render dashboard; demo login is `demo@example.com` / `password123`).