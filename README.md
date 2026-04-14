# TiPeed Laravel Actual Conversion Pack

This is a real Laravel MVC conversion pack built from the uploaded plain PHP project structure.

## What this package includes
- routes, controllers, models, migrations, seeders
- Blade views for auth, dashboard, announcements, calendar, communities, feed, tickets, reports, profile, course chats, notifications
- original static assets copied into `public/assets`, `public/css`, `public/java`, `public/uploads`
- inferred database schema from the uploaded PHP code

## What to do
1. Create a fresh Laravel project:
   ```bash
   composer create-project laravel/laravel tipeed-laravel
   ```
2. Copy everything from this package **into that Laravel project root**.
3. Update `.env`:
   ```env
   APP_NAME=TiPeed
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tipeed_laravel
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Run:
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```
5. Sign in with:
   - admin@tipeed.test / password
   - faculty@tipeed.test / password
   - student@tipeed.test / password

## Important honesty note
Your uploaded ZIP did **not** include a full SQL schema dump, so the migrations here were inferred from the PHP queries. The package is built to be runnable and cleanly structured in Laravel, but some low-level legacy edge cases may still need adjustment once you compare it against your original live database.

## Main differences from the old PHP app
- raw `mysqli` replaced with Eloquent models and controllers
- `session_start()` replaced with Laravel auth/session
- many page actions merged into resourceful MVC routes
- PHPMailer not wired yet; use Laravel Mail later if needed

## Recommended next cleanup
- swap the basic auth pages with your exact original HTML if you want an even closer visual match
- add policy classes for admin-only actions
- add richer AJAX/live chat polling if you want parity with the old messaging screens
