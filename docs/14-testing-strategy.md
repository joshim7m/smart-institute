# 14 — Testing Strategy

> How the smart-institute platform is tested: stack, test data, access control,
> the standard CRUD pattern, and the full coverage plan.

---

## 1. Stack & Setup

| Item | Value |
|------|-------|
| Test framework | **Pest v5** (`pestphp/pest`, `pestphp/pest-plugin-laravel`) |
| Test runner | `composer test` (clears config, runs `php artisan test`) |
| Database | MySQL `smart_institute_test` (created, on `127.0.0.1:3306`) |
| Migrations | `RefreshDatabase` applied to **all Feature tests** via `tests/Pest.php` |
| Vite | `tests/TestCase.php` calls `withoutVite()` — Inertia page assertions don't need a built manifest |

`phpunit.xml` pins the test environment: `APP_ENV=testing`, `DB_CONNECTION=mysql`,
`DB_DATABASE=smart_institute_test`, `SESSION_DRIVER=array`, `CACHE_STORE=array`,
`MAIL_MAILER=array`, `QUEUE_CONNECTION=sync`, `BCRYPT_ROUNDS=4`.

> Note: `RefreshDatabase` migrates but **does not seed**. Tests that hit admin
> routes must seed roles/permissions explicitly (see §3).

---

## 2. What We Test

- **Every implemented admin resource**: the full CRUD cycle (index, create,
  store, show, edit, update, destroy) plus custom actions (`approve`/`reject`,
  nested bank update, file uploads).
- **Access control**: guests, non-admin users, and users lacking a module
  permission.
- **Public website**: the three submission forms (admission, trainer, bank) and
  read-only page smoke tests.
- **Schema / seeder integrity**: `tests/Feature/SchemaAuditTest.php` mirrors
  `03-database-schema.md` (tables, columns, unique indexes, FK on-delete rules,
  model fillables, seeder idempotency).

We do **not** test routes a controller doesn't implement (e.g. `RoleController`
has no `create`/`store`/`destroy`; form controllers only have
`index`/`show`/`approve`/`reject`).

---

## 3. Test Data Strategy

Only `UserFactory` exists out of the box. Factories are added for every CRUD
model so each test file can build clean, isolated records.

### 3.1 Model factories (`database/factories/`)

Every CRUD model gets `HasFactory` + a factory definition. Minimum set:

| Group | Models |
|-------|--------|
| Academic | `Trade`, `TradeDetail`, `Trainer`, `TrainerDetail`, `TrainerCertificate`, `TrainerBankInformation`, `Student`, `StudentDetail`, `StudentBankInformation`, `Employee`, `EmployeeDetail`, `EmployeeBankInformation` |
| Finance | `Asset`, `ExpenseCategory`, `Expense` |
| Institute | `Institute`, `InstituteDetail`, `InstituteBankInformation`, `InstituteLegalDocument` |
| Users | `User` (exists), roles via seeders |
| CMS | `HeroSlider`, `About`, `WebCourse`, `GalleryCategory`, `Gallery`, `Event`, `Notice`, `SocialLinkSetting` |
| Forms | `StudentAdmissionForm`, `TrainerForm`, `StudentBankInformationForm` |

> Pure-detail children (`StudentDetail`, `TrainerDetail`, `EmployeeDetail`,
> `InstituteDetail`) are normally created through their parent's `detail` array,
> so tests pass raw arrays; their factories are optional but included for
> consistency.

### 3.2 Admin user helper

Admin routes are protected by **two** layers:

1. `EnsurePermission` middleware — gates the panel by `user_type`
   (`admin`/`manager` allowed for `permission:admin`).
2. Spatie `can:<module>.view` gates — checked against the user's **role
   permissions**.

A test user therefore needs both `user_type = 'admin'` **and** the `Admin`
role. Pattern used across admin test files:

```php
beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function adminUser(): User
{
    $user = User::factory()->admin()->create();
    $user->assignRole('Admin');

    return $user;
}
```

- `$this->seed()` (full `DatabaseSeeder`) is used where demo data is useful
  (e.g. `SettingsTest` needs an Institute, forms need a Trade).
- `RolePermissionSeeder` alone is enough for plain CRUD tests and is fast.

---

## 4. Access Control Tests

Every resource file starts with the same three guards:

```php
test('guests are redirected to login', function () {
    $this->get(route('app.trades.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('app.trades.index'))
        ->assertForbidden();
});

test('users without the module permission are forbidden', function () {
    $this->seed(RolePermissionSeeder::class);
    $accountant = User::factory()->create()->assignRole('Accountant');

    $this->actingAs($accountant)
        ->get(route('app.trades.index'))
        ->assertForbidden();
});
```

---

## 5. Standard CRUD Pattern (per resource)

Each resource test file covers, for every implemented method:

| # | Test | Assertions |
|---|------|------------|
| 1 | guest redirected to login | `assertRedirect(route('app.login'))` |
| 2 | non-admin forbidden | `assertForbidden()` |
| 3 | missing module permission forbidden | `assertForbidden()` |
| 4 | `index` renders the list | `assertInertia(fn ($p) => $p->component('App/.../Index'))` |
| 5 | `create` renders the form | `assertInertia(...'Create')` |
| 6 | `store` persists the record | DB row exists + `assertRedirect(index)` + `assertSessionHas('success')` |
| 7 | `store` fails validation | `assertSessionHasErrors([...])` (one missing required field) |
| 8 | `show` renders detail | component `.../Show` (where implemented) |
| 9 | `edit` renders the form | component `.../Edit` |
| 10 | `update` modifies the record | value changed in DB + redirect |
| 11 | `destroy` deletes the record | `assertDatabaseMissing(table, [...])` + redirect |

### 5.1 Inertia assertions

```php
$response->assertInertia(fn ($page) => $page
    ->component('App/Trades/Index')
    ->has('trades.data'));
```

### 5.2 Gotchas handled by the pattern

- **`is_active`** — controllers call `$request->boolean('is_active', true)`;
  send `1`/`0` in payloads.
- **Slugs** — `Trade`, `Event`, `Notice`, `WebCourse`, categories auto-generate
  via `Str::slug`; don't send `slug`, assert it was created.
- **Bank information** — nested routes only expose
  `index`/`create`/`store`/`update`; `store` uses `updateOrCreate` (one record
  per parent), `update` is a `PUT` request.
- **File uploads** (`InstituteLegalDocument`, `TrainerCertificate`, frontend
  forms) — use `Storage::fake('public')` + `UploadedFile::fake()`.
- **`Settings`** — update is a **POST** (not PUT/PATCH) and requires an
  Institute row to exist (`abort_unless`).
- **Phone numbers** — validation regex `/^(013|014|015|016|017|018|019)\d{8}$/`;
  use explicit `01700000000`-style numbers or the factory generator.
- **Frontend forms** — `trade_id` is a required FK (restrict); create a `Trade`
  first.
- **Form approval** — `approve`/`reject` abort with 422 unless status is
  `pending`; approve creates a Student/Trainer (and User for trainer forms)
  inside a DB transaction.

---

## 6. Test File Layout

One Pest file per resource under `tests/Feature/`:

```
tests/Feature/
├── Auth/                     # login, password reset/update, phone verification
├── Admin/
│   ├── TradeTest.php
│   ├── TradeDetailTest.php
│   ├── TrainerTest.php
│   ├── TrainerCertificateTest.php
│   ├── TrainerBankInformationTest.php
│   ├── StudentTest.php
│   ├── StudentBankInformationTest.php
│   ├── EmployeeTest.php
│   ├── EmployeeBankInformationTest.php
│   ├── AssetTest.php
│   ├── ExpenseCategoryTest.php
│   ├── ExpenseTest.php
│   ├── InstituteTest.php
│   ├── InstituteBankInformationTest.php
│   ├── InstituteLegalDocumentTest.php
│   ├── UserTest.php
│   ├── RoleTest.php          # only index/edit/update (no create/store/destroy)
│   ├── SettingsTest.php      # GET index + POST update
│   ├── Web/
│   │   ├── HeroSliderTest.php
│   │   ├── AboutTest.php
│   │   ├── WebCourseTest.php
│   │   ├── GalleryCategoryTest.php
│   │   ├── GalleryTest.php
│   │   ├── EventTest.php
│   │   ├── NoticeTest.php
│   │   └── SocialLinkTest.php
│   └── Forms/
│       ├── StudentAdmissionFormTest.php   # index/show/approve/reject
│       ├── TrainerFormTest.php            # index/show/approve/reject
│       └── StudentBankInformationFormTest.php  # index/show/approve
├── Frontend/
│   ├── PublicAdmissionFormTest.php
│   ├── PublicTrainerFormTest.php
│   ├── PublicBankFormTest.php
│   └── PublicPagesTest.php    # home, courses, about, gallery, notice, events, contact
├── ProfileTest.php
└── SchemaAuditTest.php
```

Read-only dashboards (`DashboardController`, `TrainerDashboardController`)
fold into a small `DashboardTest.php`; frontend page controllers (mostly
read-only) are grouped into `PublicPagesTest.php`.

---

## 7. Running the Suite

```bash
# Full suite (clears config first, then runs php artisan test)
composer test

# Targeted runs during development
vendor/bin/pest tests/Feature/Admin/TradeTest.php
vendor/bin/pest tests/Feature/Admin
vendor/bin/pest tests/Feature/Frontend

# Filter by name
vendor/bin/pest --filter="store"
```

Expected growth: from the current **31 tests / 708 assertions** to **~250+
tests** once all resource files land.

---

## 8. Coverage Checklist

- [ ] Factories for all CRUD models
- [ ] `adminUser()` helper (seeds roles, admin user + `Admin` role)
- [ ] Academic: trades (+detail), trainers (+certificates/bank), students
      (+bank), employees (+bank)
- [ ] Finance: assets, expense categories, expenses
- [ ] Institute: institute (+bank, +legal documents)
- [ ] Users & roles
- [ ] Website CMS: hero, about, courses, gallery (+categories), events,
      notices, social links
- [ ] Forms: admission / trainer / bank (admin index/show/approve/reject)
- [ ] Settings
- [ ] Frontend submission forms + public page smoke tests
- [ ] Access control (guest / non-admin / missing permission) on every resource
- [ ] `docs/13-Progress-Tracker.md` updated with results
