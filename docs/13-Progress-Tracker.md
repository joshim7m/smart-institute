# 13 — Progress Tracker

> Project tasks, current status, completed work, and remaining work.

Last updated: 2026-08-03

---

## Overall Status

| Area | Status |
|------|--------|
| **Documentation** | Complete (14 files) |
| **Project Scaffolding** | Complete — Laravel 13 + Breeze + Inertia + Spatie |
| **Database & Models** | Complete — 37 migrations, models, seeders audited against `03-database-schema.md` |
| **Backend Logic** | Complete — 48 controllers, routes, middleware, seeders; dashboard route collision fixed |
| **Frontend (Vue)** | ~95 pages written — **BUILD FIXED (2026-08-02), `vite build` green** |
| **Testing** | Green — **274 tests / 2148 assertions** against `smart_institute_test` (MySQL); Breeze defaults replaced for phone/OTP auth; full admin CRUD + frontend suite |
| **Smoke Testing** | DONE (2026-08-02) — live-server walk of all modules as admin/manager/trainer; **64/64 checks green** |
| **Deployment** | Security hardening done (2026-08-03) — public form rate limits, strict MIME uploads, HTTPS in production; **server provisioning pending** |

---

## 1. Documentation — DONE

All 14 documentation files are written, consistent, and deduplicated.

| # | File | Status |
|---|------|--------|
| 00 | `00-README.md` | Done |
| 01 | `01-application-overview.md` | Done |
| 02 | `02-menu-structure.md` | Done |
| 03 | `03-database-schema.md` | Done — ~34 tables fully documented |
| 04 | `04-tech-architecture.md` | Done |
| 05 | `05-auth-roles-permissions.md` | Done |
| 06 | `06-installation-setup.md` | Done |
| 07 | `07-routes-controllers.md` | Done |
| 08 | `08-modules-features.md` | Done |
| 09 | `09-frontend-vue-structure.md` | Done — ~86 Vue pages mapped |
| 10 | `10-deployment-checklist.md` | Done — deployment itself not started |
| 11 | `11-design-system.md` | Done |
| 12 | `12-artisan-commands.md` | Done |
| 13 | `13-Progress-Tracker.md` | Done — this file |
| 14 | `14-testing-strategy.md` | Done — full Pest strategy, data plan, CRUD pattern, coverage checklist |

---

## 2. Project Scaffolding — DONE

- Laravel Framework 13.23, PHP 8.3
- Breeze, Inertia (server + Vue), Ziggy, Sanctum
- `spatie/laravel-permission` (roles, permissions, `role`/`can` aliases)
- `barryvdh/laravel-dompdf` (PDF) — package installed
- Vite 8 + Tailwind; `composer dev` script wired (serve + queue + pail + vite)
- `bootstrap/app.php`: `permission`, `role`, `can` middleware aliases; `HandleInertiaRequests` appended

---

## 3. Database & Models — DONE (audited 2026-08-02)

- 37 migrations covering all modules: users, user_details, modules,
  trades, trainers (+details/certificates/bank), students (+details/bank),
  employees (+details/bank), institutes (+details/bank/legal docs),
  assets, expense_categories, expenses, hero_sliders, about, courses,
  gallery_categories, galleries, events, notices, admission/trainer/bank forms,
  social_link_settings, otp_codes — **all 37 run** on `smart_institute` (MySQL).
- 34 models with relations; Spatie permission tables present.
- Seeders: `RolePermissionSeeder` (roles Admin/Accountant/Manager + 41 perms),
  `DemoDataSeeder`, `FrontendContentSeeder`.

### Fixes (2026-08-02)

- **`PermissionDoesNotExist` on fresh seed (root cause fixed):** Spatie's
  `PermissionRegistrar` snapshots the permissions table in-memory per process.
  `RolePermissionSeeder` called `forgetCachedPermissions()` → `findOrCreate()`
  loaded an *empty* snapshot → `syncPermissions()` read that stale empty
  snapshot. Added a second `forgetCachedPermissions()` after permission
  creation; `migrate:fresh --seed` now completes cleanly (verified twice).
- Seeders made idempotent (`updateOrCreate`/`firstOrCreate`) — `db:seed` runs
  repeatedly without duplicate-key failures.
- Fixed wrong route names in `FrontendContentSeeder`
  (`front.courses` → `courses`, `front.contact` → `contact`).
- **`Trade::trainer()` relation fixed:** was `belongsTo(Trainer::class,
  'trade_id')`; `trainers.trade_id` is unique with the FK on `trainers`, so it
  is now `hasOne(Trainer::class, 'trade_id')`.
- **`03-database-schema.md` corrected:** form tables
  (`student_admission_forms`, `trainer_forms`, `student_bank_information_forms`)
  were documented with UNIQUE `trade_id`, but the migrations intentionally use
  a plain index (frontend controllers allow multiple submissions per trade;
  `Trade` uses `hasMany` for these). Doc now says INDEXED; removed them from
  the Unique Indexes table and corrected the performance-index names.

---

## 4. Backend Logic — DONE

- 48 controllers: 31 admin (trades, trainers, students, employees, institute,
  assets, expenses, web CMS, forms, users, roles, settings, dashboards),
  10 frontend (home, courses, about, gallery, notice, events, contact,
  admission/trainer/bank forms), plus auth + OTP phone verification.
- 211 registered routes; nested resources (`trades.detail`, `trainers.bank`,
  `institute.docs`, etc.) with permission middleware; frontend public routes.
- Middleware: `EnsurePermission` (user_type gate), `HandleInertiaRequests`.
- OTP service (`OtpService`, `LogOtpProvider` for dev).
- RolePermissionSeeder assigns permissions + seeds module menu entries.

### Fix (2026-08-02) — dashboard route collision

`app/dashboard` (admin) and `app/trainer.dashboard` were both registered at
`GET app/dashboard`; the later `trainer.dashboard` overwrote `app.dashboard`,
so `route('app.dashboard')` threw `RouteNotFoundException` (a 500 on login
redirect). Trainer dashboard moved to `app/trainer/dashboard`
(`Route::get('trainer/dashboard', ...)` in `routes/app.php`). Frontend uses
Ziggy route names, so links update automatically.

---

## 5. Frontend (Vue) — WRITTEN, BUILD FIXED ✓

- ~95 pages (7 public + ~86 app + auth), 4 layouts, app components
  (Card, StatCard, Pagination, FlashMessage, StatusBadge, Img, DeleteButton, PageHeader).
- App pages built for every resource above; public site pages complete.

**Import-depth fix applied (2026-08-02) — `vite build` green:**
- Pages nested 3+ directories under `resources/js/Pages/` (e.g.
  `Pages/App/Web/*`, `Pages/App/Forms/*`, plus `Trades/Detail`,
  `Trainers/Certificates|Bank`, `Students/Bank`, `Employees/Bank`,
  `Institute/Docs|Bank|Detail`) imported `Layouts/` and `Components/`
  with `../../../` — one level too shallow — causing 148 unresolved
  imports. Corrected the leading `../` depth for every page (depth-3 →
  `../../../`, depth-4 → `../../../../`) in **35 files**.
- `npx vite build` now completes successfully; `public/build` refreshed.

**Dark mode persistence fixed (2026-08-02):**
- `useTheme.js` registered `watchEffect(applyTheme)` at module scope. On every
  page load the module-import ran it immediately with `isDark=false`, calling
  `applyTheme()` → `localStorage.setItem('theme', 'light')` **before**
  `initTheme()` read the stored value — so the stored `dark` was clobbered on
  every reload and never persisted (the blade inline script painted dark, then
  the JS import flipped it back to light).
- Removed the redundant `watchEffect` (both `initTheme` and `toggleTheme`
  already call `applyTheme()`), wrapped `localStorage` access in try/catch, and
  verified via a Node import-order simulation: old code fails (stored theme
  clobbered to `light`), new code passes.

**Dark mode class coverage completed (2026-08-02):**
- Audited all 122 `.vue` files for light-only surfaces/text lacking a `dark:`
  counterpart (audit script recognizes stateful variants like
  `dark:hover:bg-*` / `dark:file:bg-*`; indigo accents, solid-color buttons,
  overlays and always-dark sidebar/footer surfaces are intentionally skipped).
- Added dark classes to **32 files** that had genuine gaps: `InputError` and
  `ResponsiveNavLink` components; `FrontendLayout` (flash messages, active nav
  link, footer border) and `GuestLayout` (back link); public pages
  `About`, `Contact`, `Courses`, `Courses/Show`, `Events`, `Home`, `Notice`
  and public forms `Admission`/`Trainer` (file inputs); app pages
  `Institute/Index`, `Roles/Index`, `Roles/Edit` (full table/card treatment),
  `Forms/{Admissions,Bank,Trainers}/Show` + Index tbodys, `Web/*/Index`
  tbodys, `Web/SocialLinks/Index` URL cell, `Trades/Show` avatar; and the four
  auth page flash messages (`Login`, `ForgotPassword`, `ResetPassword`,
  `VerifyPhone`).
- `ApplicationLogo` (uses `fill-current`), `NavLink`, solid-red buttons and
  translucent hero controls were confirmed correct without changes.
- `npx vite build` green; `public/build` refreshed.

---

## 6. Testing — GREEN (2026-08-02)

- **31 tests pass (708 assertions)** against MySQL `smart_institute_test`:
  - `tests/Feature/SchemaAuditTest.php` (9 tests / 655 assertions) — tables,
    columns, unique indexes, FKs/on-delete, model fillables, seeder integrity,
    demo-data relations, frontend content, seeding idempotency.
  - Auth/profile tests rewritten for the actual phone/OTP flow (routes
    `app.login`, `app.password.*`, `app.verify-phone`, `app.profile.*`).
- `phpunit.xml` switched from `sqlite :memory:` (pdo_sqlite not installed) to
  MySQL `smart_institute_test` (created). `php artisan migrate:fresh --seed`
  was verified twice before running the suite.
- Removed obsolete Breeze tests: `RegistrationTest`, `PasswordConfirmationTest`,
  `EmailVerificationTest` (no email/registration in this app).
- Added `tests/Support/FakeOtpProvider.php` to capture OTP codes for reset tests.
- `tests/TestCase.php` calls `withoutVite()` so Inertia page tests don't need a
  built Vite manifest (public/build is stale).
- `14-testing-strategy.md` completed (2026-08-02): stack/setup, factory + data
  plan, access-control pattern, standard CRUD test pattern, test-file layout,
  running the suite, and a coverage checklist.

### CRUD suite completed (2026-08-02)

- **30 model factories** added under `database/factories/` (all CRUD models +
  the three frontend forms); `HasFactory` added to all 30 models. `active()` /
  `inactive()` states on Trade/HeroSlider/WebCourse/Notice/Event for frontend tests.
- **`tests/TestCase.php` helpers**: `$this->seedRoles()`, `$this->adminUser()`,
  `$this->managerUser()`, `$this->trainerUser()` (admin = `user_type:admin` +
  `Admin` role so both the `permission:admin` gate and Spatie `can:` pass).
- **27 admin test files** under `tests/Feature/Admin/` — per-resource Pest CRUD
  with access-control guards (guest redirect, non-admin 403, missing permission
  403), render + store/update/delete assertions, validation errors, and nested
  resources (trades.detail, trainers.certificates/bank, students.bank,
  employees.bank, institute.bank/docs). Forms suite covers
  index/show/approve/reject incl. already-processed 422s.
- **3 frontend test files** under `tests/Feature/Frontend/` — home page content
  scoping (active sliders/trades/courses/notices, upcoming active events),
  public page smoke tests (courses/show + inactive-404, about, gallery, notice,
  events, contact), and submission tests for the three public forms (store +
  required-field validation).
- **App bug fixed**: guests hitting `/app/*` previously 500'd because the guest
  redirect target (`route('login')`) was undefined. `bootstrap/app.php` now calls
  `$middleware->redirectGuestsTo(fn () => route('app.login'))`.
- **Ziggy bug fixed**: `AppLayout.vue` (and the unused Breeze
  `AuthenticatedLayout.vue`) called `route('logout')`, but the route is named
  `app.logout` → "route 'logout' is not in the route list" on the frontend.
  Updated to `route('app.logout')` (+ `route('app.profile.edit')`).
- `tests/Feature/Admin/DashboardTest.php` added — guest redirect, trainer 403,
  manager/admin render, and stats-aggregation assertions (trades, trainers,
  students, employees, assets, expenses, pending forms). Cascade trades from
  related factories are contained by reusing one explicit trade.
- Obsolete Breeze scaffold tests `tests/Feature/ExampleTest.php` +
  `tests/Unit/ExampleTest.php` deleted.
- Full suite: `vendor/bin/pest` — **272 passed (2139 assertions)**.

---

## 6.5 End-to-End Smoke Test — DONE (2026-08-02)

Live `php artisan serve` + real session logins (curl + CSRF) walked every module
as each role — **64/64 checks green**:

- **Public pages (anonymous):** `/`, `/courses`, `/about`, `/gallery`,
  `/notice`, `/events`, `/contact`, `/admission`, `/trainer-form`,
  `/bank-information`, `/app/login`, `/app/forgot-password` → all 200.
- **Admin (01700000000/password):** login 302; `/app` → redirects to
  `app/dashboard`; dashboard, profile, and every module index (trades,
  trainers, students, employees, assets, expense-categories, expenses,
  institute, users, roles, web/* CMS, forms/*, settings) → 200; all detail/show
  pages → 200.
- **Manager (01700000001/password):** dashboard + students/trainers/employees →
  200; trades/expenses/assets/users/roles/web/settings → 403 (intended — Manager
  role only grants `students.*`, `trainers.*`, `employees.*`).
- **Trainer (01700000002/password):** login 302 → `app/trainer/dashboard` →
  200; `/app` redirects to trainer dashboard; admin dashboard + trades → 403;
  own `/app/profile` edit → 200.

### Bugs found & fixed (2026-08-02)

1. **`GET /app/assets/{id}` and `/app/expenses/{id}` → 500.**
   `AssetController`/`ExpenseController` have no `show()` and no `Show.vue`
   page, but `Route::resource()` registered the route →
   `Call to undefined method ...::show()`. Routes now use
   `->except(['show'])`; the route is gone (405) instead of a 500.
2. **Trainer login landed on 403.** `AuthenticatedSessionController::store`
   always redirected to `route('app.dashboard')` (admin-only) →
   trainers hit `permission:admin` → 403 after login. Now redirects trainers
   to `route('app.trainer.dashboard')` (matches the `/app` root behavior);
   admin/manager still go to `app.dashboard`.

### Regression tests added

- `AuthenticationTest`: trainer login → redirected to `app.trainer.dashboard`;
  existing "can authenticate" test pinned to an `admin()` user.
- `AssetTest` / `ExpenseTest`: `Route::has('app.assets.show'|'app.expenses.show')`
  is false.

---

## 7. Deployment — PARTIAL (security hardening done; server deploy pending)

- `10-deployment-checklist.md` written; no deploy config, CI, or server work done.
- **Security hardening (2026-08-03):**
  - Public form POST routes (`admission`, `trainer-form`, `bank-information`) now
    rate-limited `throttle:10,1` (auth routes already had `throttle:6,1`).
  - Public form uploads (photo/NID/signature on Admission + Trainer forms)
    restricted to `mimes:jpg,jpeg,png,webp` (drops gif/bmp/svg — svg can carry
    XSS when served inline) + `max:2048`.
  - HTTPS forced in production via `URL::forceScheme('https')` in
    `AppServiceProvider::boot()` (active only when `APP_ENV=production`).
  - 2 regression tests added; suite now **274 tests / 2148 assertions** green.
- **Remaining (needs a server + credentials):** nginx/SSL, Supervisor queue +
  scheduler, `.env` production keys, backups, monitoring, launch items in §10.8.

---

## Suggested Build Order (current state)

1. ~~Fix broken Vite build~~ — **done**: import depth corrected in 35 pages, `vite build` green.
2. ~~Run pending migration~~ — all 37 migrations run (`otp_codes` included).
3. ~~Install php-sqlite~~ — suite runs against MySQL `smart_institute_test`; 31 tests green.
4. ~~Factories + Pest tests~~ — **done**: 30 factories, 27 admin test files,
   3 frontend test files; 266 tests green (see Testing section).
5. ~~Smoke-test each module end-to-end (login as admin/manager/trainer)~~ —
   **done**: 64/64 HTTP checks green; fixed asset/expense `show` 500 and the
   trainer-login → 403 redirect; 272 tests green (see §6.5).
6. ~~Deployment prep — security hardening~~ — **done (2026-08-03)**: public
   form rate limiting, strict MIME on uploads, HTTPS forced in production;
   274 tests green (see §7). Remaining: actual server provisioning.
