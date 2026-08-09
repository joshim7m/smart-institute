# 04 — Tech Architecture

## 4.1 Tech Stack

| Layer | Choice |
|-------|--------|
| Backend | Laravel 11+, PHP 8.3+ |
| Database | MySQL 8, InnoDB, utf8mb4 |
| Frontend | Inertia.js + Vue 3 (Composition API, `<script setup>`) |
| Styling | Tailwind CSS |
| Auth | Laravel Breeze (Inertia stack) |
| Permissions | spatie/laravel-permission |
| PDF | barryvdh/laravel-dompdf |
| Queues | Redis + Laravel Horizon |

## 4.2 Project Structure

```
academia/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin panel controllers
│   │   │   └── Auth/           # Login, register, password reset
│   │   └── Middleware/
│   │       └── EnsurePermission.php
│   ├── Models/
│   │   └── *.php               # ~34 models
│   └── Actions/                # Business logic classes
├── resources/
│   └── js/
│       ├── Layouts/
│       │   ├── Admin/
│       │   │   ├── AdminLayout.vue
│       │   │   ├── AdminHeader.vue
│       │   │   ├── AdminSidebar.vue
│       │   │   └── MobileMenu.vue
│       │   └── Frontend/
│       │       ├── FrontendLayout.vue
│       │       ├── Header.vue
│       │       ├── Footer.vue
│       │       └── MobileMenu.vue
│       └── Pages/
│           ├── App/            # Admin panel pages
│           ├── FrontEnd/       # Public website pages
│           └── Auth/           # Login, register pages
├── routes/
│   ├── web.php                 # Root redirect
│   ├── app.php                 # Admin routes (/app/*)
│   └── auth.php                # Auth routes
└── database/
    ├── migrations/             # ~35 migrations
    └── seeders/
        ├── RolePermissionSeeder.php
        └── DemoDataSeeder.php
```

## 4.3 Middleware Stack

```
Request
  │
  ├── auth                  # Laravel Breeze authentication
  └── EnsurePermission      # Checks user_type + spatie permissions
  │
  ▼
Controller
```

## 4.4 Request Lifecycle

1. Browser requests `/app/students`
2. `auth` middleware verifies session
3. `EnsurePermission` checks `user_type` matches route group
4. Controller queries data
5. Inertia renders Vue page with props

## 4.5 Layouts

### Admin Layout (`/app/*`)
- **AdminHeader** — Logo, user menu, notifications
- **AdminSidebar** — Dynamic menu based on permissions
- **MobileMenu** — Responsive navigation

### Frontend Layout (`/`)
- **Header** — Logo, navigation, Register
- **Footer** — Links, copyright
- **MobileMenu** — Responsive navigation

## 4.6 Frontend Conventions

- Vue 3 `<script setup>` + Composition API
- `useForm()` for all forms with server-side validation
- Ziggy for named routes: `route('app.trades.index')`
- Shared props via `HandleInertiaRequests` middleware
