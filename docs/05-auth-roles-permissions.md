# 05 — Authentication, Roles & Permissions

## 5.1 Authentication

Laravel Breeze (Inertia stack) handles authentication. Single `web` guard for all users.

Only **Admin**, **Manager**, and **Trainer** user types have login access. Students and Employees are standalone records — no user accounts.

```php
// config/auth.php
'guards' => [
    'web' => ['driver' => 'session', 'provider' => 'users'],
],

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],
],
```

## 5.2 Mobile Number Validation

Bangladeshi mobile number format — 11 digits, starts with valid operator prefix:

```php
'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/']
```

## 5.3 Login Flow

1. User enters `phone` + `password` on `/app/login`
2. Backend looks up user by `phone`
3. Validates password with `Hash::check()`
4. Checks `is_active` — abort 403 if disabled
5. Creates session, redirects to dashboard

**Login throttling:** `throttle:6,1` (6 attempts per minute per phone)

## 5.4 Password Reset (Phone + OTP)

Password reset uses SMS OTP instead of email token:

1. User enters `phone` on `/app/forgot-password`
2. System generates 6-digit OTP, stores hashed in `password_reset_tokens` (keyed by `phone`)
3. OTP sent via SMS (configurable: SMS or WhatsApp)
4. User enters OTP + new password on `/app/reset-password`
5. System verifies OTP, updates password, clears token

**OTP expiry:** 10 minutes

## 5.5 Registration Flow (Phone Verification)

New admin/manager/trainer users register with phone + OTP verification:

1. User fills form: `name`, `phone`, `password`, `password_confirmation`
2. System checks phone uniqueness
3. 6-digit OTP sent via SMS
4. User enters OTP on `/app/verify-phone`
5. `phone_verified_at` set on User model
6. Account activated

## 5.6 Middleware: `EnsurePermission`

```php
class EnsurePermission
{
    public function handle($request, Closure $next, string $type)
    {
        $user = $request->user();

        $allowed = match ($type) {
            'admin'   => $user->user_type === 'admin',
            'manager' => $user->user_type === 'manager',
            'trainer' => $user->user_type === 'trainer',
            default   => false,
        };

        abort_unless($allowed, 403);

        return $next($request);
    }
}
```

## 5.7 Route Groups

```php
// routes/app.php
Route::middleware(['auth'])->prefix('app')->name('app.')->group(function () {

    Route::middleware('permission:admin')->group(function () {
        // Admin routes (full access to all modules)
    });

    Route::middleware('permission:manager')->group(function () {
        // Manager routes (limited via Spatie permissions)
    });

    Route::middleware('permission:trainer')->group(function () {
        // Trainer routes (scoped to own trade)
    });
});
```

## 5.8 Spatie Permissions

Use `spatie/laravel-permission` for fine-grained permissions within the `admin` user_type.

**Seeded Roles:**

| Role | Permissions |
|------|-------------|
| Admin | `*` (all) |
| Accountant | `expenses.*`, `assets.*`, `reports.financial` |
| Manager | `students.*`, `trainers.*`, `employees.*` |

**Permission Keys:**

```
trades.view       trades.create     trades.update     trades.delete
trainers.view     trainers.create   trainers.update   trainers.delete
students.view     students.create   students.update   students.delete
employees.view    employees.create  employees.update  employees.delete
assets.*          expenses.*        institutes.*
settings.manage   users.manage      roles.manage
web.*             forms.*
```

## 5.9 Registration Flows

| User Type | How Created | Phone Verified? |
|-----------|-------------|-----------------|
| Admin | Admin creates user account | Yes (OTP) |
| Manager | Admin creates user account | Yes (OTP) |
| Trainer | Admin creates user + trainer record in one transaction | Yes (OTP sent) |
| Student | Admin creates student record OR public admission form → student record | N/A (no login) |
| Employee | Admin creates employee record | N/A (no login) |

## 5.10 Security

- Login throttling: `throttle:6,1` (6 attempts per minute)
- Password hashing: bcrypt (Laravel default)
- Session: `secure`, `http_only`, `same_site=lax`
- OTP expiry: 10 minutes
- OTP length: 6 digits
- Phone uniqueness: global
- No email in auth flow
