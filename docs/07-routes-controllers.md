# 07 — Routes & Controllers

## 7.1 Route Files

```
routes/
├── web.php       # Root redirect
├── app.php       # Admin panel routes (/app/*)
└── auth.php      # Login, register, password reset
```

## 7.2 `routes/web.php`

```php
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('app.dashboard');
    }
    return Inertia::render('Frontend/Home');
});

require __DIR__.'/auth.php';
require __DIR__.'/app.php';
```

## 7.3 `routes/app.php` — Main Structure

All admin routes under `/app` prefix, gated by `auth` and `permission` middleware.

```php
Route::middleware(['auth'])->prefix('app')->name('app.')->group(function () {

    Route::middleware('permission:admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Academic
        Route::resource('trades', TradeController::class);
        Route::resource('trainers', TrainerController::class);
        Route::resource('trainers.bank', TrainerBankInformationController::class);
        Route::resource('students', StudentController::class);
        Route::resource('students.bank', StudentBankInformationController::class);
        Route::resource('employees', EmployeeController::class);
        Route::resource('employees.bank', EmployeeBankInformationController::class);

        // Finance
        Route::resource('assets', AssetController::class);
        Route::resource('expenses', ExpenseController::class);

        // Institute
        Route::resource('institute', InstituteController::class);
        Route::resource('institute.bank', InstituteBankInformationController::class);
        Route::resource('institute.docs', InstituteLegalDocumentController::class);

        // User Management
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);

        // Website
        Route::resource('web.hero', HeroSliderController::class);
        Route::resource('web.about', AboutController::class);
        Route::resource('web.courses', WebCourseController::class);
        Route::resource('web.gallery', GalleryController::class);
        Route::resource('web.events', EventController::class);
        Route::resource('web.notice', NoticeController::class);

        // Forms
        Route::resource('forms.admissions', StudentAdmissionFormController::class);
        Route::resource('forms.trainers', TrainerFormController::class);
        Route::resource('forms.bank', StudentBankInformationFormController::class);

        // Settings
        Route::get('settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});
```

## 7.4 Controller Summary

| Controller | Actions |
|------------|---------|
| `Admin\DashboardController` | index |
| `Admin\TradeController` | resource |
| `Admin\TrainerController` | resource |
| `Admin\TrainerBankInformationController` | resource |
| `Admin\StudentController` | resource |
| `Admin\StudentBankInformationController` | resource |
| `Admin\EmployeeController` | resource |
| `Admin\EmployeeBankInformationController` | resource |
| `Admin\InstituteController` | resource |
| `Admin\InstituteBankInformationController` | resource |
| `Admin\InstituteLegalDocumentController` | resource |
| `Admin\AssetController` | resource |
| `Admin\ExpenseController` | resource |
| `Admin\UserController` | resource |
| `Admin\RoleController` | resource |
| `Admin\HeroSliderController` | resource |
| `Admin\AboutController` | resource |
| `Admin\WebCourseController` | resource |
| `Admin\GalleryController` | resource |
| `Admin\EventController` | resource |
| `Admin\NoticeController` | resource |
| `Admin\StudentAdmissionFormController` | resource |
| `Admin\TrainerFormController` | resource |
| `Admin\StudentBankInformationFormController` | resource |
| `Admin\SettingsController` | index, update |

## 7.5 Route Naming Convention

All routes use `app.` prefix:

| Route Name | URL | Page |
|------------|-----|------|
| `app.dashboard` | `/app/dashboard` | `App/Dashboard/Index` |
| `app.trades.index` | `/app/trades` | `App/Trades/Index` |
| `app.trainers.index` | `/app/trainers` | `App/Trainers/Index` |
| `app.students.index` | `/app/students` | `App/Students/Index` |
| `app.employees.index` | `/app/employees` | `App/Employees/Index` |
| `app.expenses.index` | `/app/expenses` | `App/Expenses/Index` |
