# 06 — Installation & Local Setup

## 6.1 Requirements

- PHP 8.3+
- Composer 2.x
- MySQL 8.0+
- Node.js 20+ / npm 10+
- Redis (queues, cache, Horizon)

## 6.2 Steps

```bash
git clone <repo> academia && cd academia
composer install
cp .env.example .env
php artisan key:generate

npm install
npm run build   # or npm run dev for local
```

`.env` essentials:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=academia
DB_USERNAME=joshim
DB_PASSWORD=carbon

QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1

```

## 6.3 Database & Seed

```bash
php artisan migrate
php artisan db:seed --class=RolePermissionSeeder
php artisan db:seed --class=DemoDataSeeder
```

## 6.4 Run

```bash
php artisan serve
npm run dev
```

Visit `http://localhost:8000/app/login` to access the admin panel.

## 6.5 Testing

```bash
php artisan test
# or
./vendor/bin/pest
```