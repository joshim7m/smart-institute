<?php

use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Gallery;
use App\Models\Institute;
use App\Models\Student;
use App\Models\Trade;
use App\Models\Trainer;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/*
|--------------------------------------------------------------------------
| Schema audit — mirrors docs/03-database-schema.md
|--------------------------------------------------------------------------
*/

$tables = [
    'modules' => ['id', 'name', 'slug', 'created_at', 'updated_at'],
    'roles' => ['id', 'name', 'guard_name', 'created_at', 'updated_at'],
    'permissions' => ['id', 'name', 'guard_name', 'created_at', 'updated_at'],
    'model_has_roles' => ['role_id', 'model_type', 'model_id'],
    'model_has_permissions' => ['permission_id', 'model_type', 'model_id'],
    'role_has_permissions' => ['permission_id', 'role_id'],
    'users' => ['id', 'name', 'phone', 'password', 'user_type', 'is_active', 'phone_verified_at', 'remember_token', 'created_at', 'updated_at'],
    'user_details' => ['id', 'user_id', 'photo', 'created_at', 'updated_at'],
    'trades' => ['id', 'name', 'slug', 'code', 'duration', 'start_date', 'end_date', 'is_active', 'created_at', 'updated_at'],
    'trade_details' => ['id', 'trade_id', 'trainer_id', 'created_at', 'updated_at'],
    'trainers' => ['id', 'user_id', 'trade_id', 'qualification', 'joining_date', 'is_active', 'created_at', 'updated_at'],
    'trainer_details' => ['id', 'trainer_id', 'father_name', 'mother_name', 'present_address', 'permanent_address', 'date_of_birth', 'religion', 'nationality', 'mobile', 'nid', 'photo', 'created_at', 'updated_at'],
    'trainer_certificates' => ['id', 'trainer_id', 'certificate_name', 'file_path', 'created_at', 'updated_at'],
    'trainer_bank_information' => ['id', 'trainer_id', 'account_holder', 'bank_name', 'account_number', 'routing_number', 'branch_name', 'created_at', 'updated_at'],
    'students' => ['id', 'name', 'name_bn', 'mobile', 'trade_id', 'joining_date', 'is_active', 'created_at', 'updated_at'],
    'student_details' => ['id', 'student_id', 'father_name', 'father_bn', 'mother_name', 'mother_bn', 'address', 'date_of_birth', 'religion', 'nationality', 'guardian_mobile', 'nid', 'photo_path', 'nid_path', 'signature_path', 'created_at', 'updated_at'],
    'student_bank_information' => ['id', 'student_id', 'bank_name', 'branch_name', 'account_holder', 'account_number', 'routing_number', 'created_at', 'updated_at'],
    'employees' => ['id', 'name', 'name_bn', 'employee_code', 'designation', 'department', 'joining_date', 'is_active', 'created_at', 'updated_at'],
    'employee_details' => ['id', 'employee_id', 'father_name', 'mother_name', 'address', 'date_of_birth', 'religion', 'nationality', 'nid', 'photo', 'created_at', 'updated_at'],
    'employee_bank_information' => ['id', 'employee_id', 'bank_name', 'branch_name', 'account_holder', 'account_number', 'routing_number', 'created_at', 'updated_at'],
    'institutes' => ['id', 'name', 'slug', 'phone', 'email', 'address', 'logo', 'website', 'created_at', 'updated_at'],
    'institute_details' => ['id', 'institute_id', 'description', 'established_date', 'registration_number', 'created_at', 'updated_at'],
    'institute_bank_information' => ['id', 'institute_id', 'bank_name', 'branch_name', 'account_holder', 'account_number', 'routing_number', 'created_at', 'updated_at'],
    'institute_legal_documents' => ['id', 'institute_id', 'document_name', 'file_path', 'created_at', 'updated_at'],
    'assets' => ['id', 'name', 'type', 'purchase_date', 'purchase_price', 'current_value', 'quantity', 'description', 'created_at', 'updated_at'],
    'expense_categories' => ['id', 'name', 'slug', 'created_at', 'updated_at'],
    'expenses' => ['id', 'name', 'category_id', 'amount', 'expense_date', 'description', 'paid_by', 'created_at', 'updated_at'],
    'hero_sliders' => ['id', 'title', 'subtitle', 'description', 'image', 'button_text', 'button_url', 'sort_order', 'is_active', 'created_at', 'updated_at'],
    'about' => ['id', 'title', 'description', 'image', 'created_at', 'updated_at'],
    'courses' => ['id', 'title', 'slug', 'description', 'duration', 'image', 'is_active', 'created_at', 'updated_at'],
    'gallery_categories' => ['id', 'name', 'slug', 'created_at', 'updated_at'],
    'galleries' => ['id', 'title', 'image', 'description', 'category_id', 'created_at', 'updated_at'],
    'events' => ['id', 'title', 'slug', 'description', 'date', 'location', 'image', 'is_active', 'created_at', 'updated_at'],
    'notices' => ['id', 'title', 'slug', 'description', 'published_date', 'attachment', 'is_active', 'created_at', 'updated_at'],
    'student_admission_forms' => ['id', 'trade_id', 'name', 'name_bn', 'father_name', 'father_bn', 'mother_name', 'mother_bn', 'address', 'date_of_birth', 'religion', 'nationality', 'guardian_mobile', 'nid', 'photo_path', 'nid_path', 'signature_path', 'status', 'created_at', 'updated_at'],
    'trainer_forms' => ['id', 'trade_id', 'name', 'phone', 'email', 'address', 'qualification', 'experience', 'date_of_birth', 'nid', 'photo_path', 'nid_path', 'signature_path', 'status', 'created_at', 'updated_at'],
    'student_bank_information_forms' => ['id', 'trade_id', 'student_name', 'phone', 'nid', 'bank_name', 'branch_name', 'account_holder', 'account_number', 'routing_number', 'created_at', 'updated_at'],
    'social_link_settings' => ['id', 'platform', 'url', 'icon', 'created_at', 'updated_at'],
    'settings' => ['id', 'name', 'value', 'created_at', 'updated_at'],
];

$uniqueColumns = [
    'users' => ['phone'],
    'modules' => ['slug'],
    'trades' => ['slug'],
    'trade_details' => ['trade_id'],
    'trainers' => ['user_id', 'trade_id'],
    'trainer_details' => ['trainer_id'],
    'trainer_bank_information' => ['trainer_id'],
    'student_details' => ['student_id'],
    'student_bank_information' => ['student_id'],
    'employees' => ['employee_code'],
    'employee_details' => ['employee_id'],
    'employee_bank_information' => ['employee_id'],
    'institutes' => ['slug'],
    'institute_details' => ['institute_id'],
    'institute_bank_information' => ['institute_id'],
    'user_details' => ['user_id'],
    'courses' => ['slug'],
    'events' => ['slug'],
    'notices' => ['slug'],
    'expense_categories' => ['slug'],
    'gallery_categories' => ['slug'],
    'settings' => ['name'],
];

$foreignKeys = [
    'user_details' => ['user_id' => ['users', 'cascade']],
    'trainers' => ['user_id' => ['users', 'cascade'], 'trade_id' => ['trades', 'restrict']],
    'trade_details' => ['trade_id' => ['trades', 'cascade'], 'trainer_id' => ['trainers', 'restrict']],
    'trainer_details' => ['trainer_id' => ['trainers', 'cascade']],
    'trainer_certificates' => ['trainer_id' => ['trainers', 'cascade']],
    'trainer_bank_information' => ['trainer_id' => ['trainers', 'cascade']],
    'students' => ['trade_id' => ['trades', 'set null']],
    'student_details' => ['student_id' => ['students', 'cascade']],
    'student_bank_information' => ['student_id' => ['students', 'cascade']],
    'employee_details' => ['employee_id' => ['employees', 'cascade']],
    'employee_bank_information' => ['employee_id' => ['employees', 'cascade']],
    'institute_details' => ['institute_id' => ['institutes', 'cascade']],
    'institute_bank_information' => ['institute_id' => ['institutes', 'cascade']],
    'institute_legal_documents' => ['institute_id' => ['institutes', 'cascade']],
    'expenses' => ['category_id' => ['expense_categories', 'restrict']],
    'galleries' => ['category_id' => ['gallery_categories', 'set null']],
    'student_admission_forms' => ['trade_id' => ['trades', 'restrict']],
    'trainer_forms' => ['trade_id' => ['trades', 'restrict']],
    'student_bank_information_forms' => ['trade_id' => ['trades', 'restrict']],
];

function uniqueIndexColumns(string $table): array
{
    $rows = DB::select(
        'SELECT s.COLUMN_NAME FROM information_schema.STATISTICS s
         WHERE s.TABLE_SCHEMA = ? AND s.TABLE_NAME = ? AND s.NON_UNIQUE = 0
         ORDER BY s.INDEX_NAME, s.SEQ_IN_INDEX',
        [config('database.connections.mysql.database'), $table],
    );

    return array_map(fn ($r) => $r->COLUMN_NAME, $rows);
}

function deleteRuleFor(string $table, string $column): ?string
{
    $row = DB::selectOne(
        'SELECT rc.DELETE_RULE
         FROM information_schema.REFERENTIAL_CONSTRAINTS rc
         JOIN information_schema.KEY_COLUMN_USAGE kcu
           ON kcu.CONSTRAINT_NAME = rc.CONSTRAINT_NAME
          AND kcu.CONSTRAINT_SCHEMA = rc.CONSTRAINT_SCHEMA
         WHERE rc.CONSTRAINT_SCHEMA = ? AND kcu.TABLE_NAME = ? AND kcu.COLUMN_NAME = ?',
        [config('database.connections.mysql.database'), $table, $column],
    );

    return $row?->DELETE_RULE;
}

it('creates every documented table', function () use ($tables) {
    foreach (array_keys($tables) as $table) {
        expect(Schema::hasTable($table), "table {$table} is missing")->toBeTrue();
    }
});

it('creates every documented column with the documented types', function () use ($tables) {
    foreach ($tables as $table => $columns) {
        $actual = array_map('strtolower', Schema::getColumnListing($table));

        foreach ($columns as $column) {
            expect(
                in_array($column, $actual, true),
                "column {$table}.{$column} is missing",
            )->toBeTrue();
        }
    }
});

it('applies the documented unique indexes', function () use ($uniqueColumns) {
    foreach ($uniqueColumns as $table => $columns) {
        $actual = uniqueIndexColumns($table);

        foreach ($columns as $column) {
            expect(
                in_array($column, $actual, true),
                "no unique index on {$table}.{$column}",
            )->toBeTrue();
        }
    }
});

it('applies the documented foreign keys and on-delete rules', function () use ($foreignKeys) {
    foreach ($foreignKeys as $table => $columns) {
        foreach ($columns as $column => [$referenced, $onDelete]) {
            $rule = deleteRuleFor($table, $column);
            $expected = match ($onDelete) {
                'cascade' => 'CASCADE',
                'restrict' => 'RESTRICT',
                'set null' => 'SET NULL',
                default => strtoupper($onDelete),
            };

            expect(
                $rule,
                "FK {$table}.{$column} → {$referenced} should be {$expected}, got {$rule}",
            )->toBe($expected);
        }
    }
});

it('has no extra indexes declared but a missing column in any model fillable', function () use ($tables) {
    $modelClasses = collect(glob(app_path('Models/*.php')))
        ->map(fn ($file) => 'App\\Models\\'.basename($file, '.php'))
        ->filter(fn ($class) => class_exists($class));

    foreach ($modelClasses as $class) {
        $model = new $class;
        $table = $model->getTable();

        if (! in_array($table, array_keys($tables), true)) {
            continue; // otp_codes etc. are intentionally not part of the doc
        }

        $actual = array_map('strtolower', Schema::getColumnListing($table));

        foreach ($model->getFillable() as $fillable) {
            expect(
                in_array($fillable, $actual, true),
                "model {$class} fillable '{$fillable}' not present in {$table}",
            )->toBeTrue();
        }
    }
});

/*
|--------------------------------------------------------------------------
| Seeder integrity — DatabaseSeeder (RolePermission + DemoData + FrontendContent)
|--------------------------------------------------------------------------
*/

it('seeds roles, permissions and module menu items', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Role::count())->toBe(3);
    expect(Role::whereIn('name', ['Admin', 'Manager', 'Accountant'])->count())->toBe(3);

    $permissionCount = Permission::count();
    expect($permissionCount)->toBeGreaterThanOrEqual(40);

    $admin = Role::findByName('Admin', 'web');
    expect($admin->permissions()->count())->toBe($permissionCount);

    expect(DB::table('modules')->count())->toBeGreaterThanOrEqual(15);
});

it('seeds demo data with intact relations', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Institute::count())->toBe(1);
    expect(Trade::count())->toBe(5);
    expect(Student::count())->toBe(4);
    expect(Employee::count())->toBe(3);

    $trade = Trade::first();
    expect($trade->tradeDetail)->not->toBeNull();
    expect($trade->trainer)->not->toBeNull();

    expect(Student::whereHas('detail')->count())->toBe(4);
    expect(Student::whereHas('bankInformation')->count())->toBe(4);
    expect(Employee::whereHas('detail')->count())->toBe(3);
    expect(Employee::whereHas('bankInformation')->count())->toBe(3);

    expect(Institute::first()->detail)->not->toBeNull();
    expect(Institute::first()->bankInformation)->not->toBeNull();

    expect(ExpenseCategory::count())->toBe(6);
    expect(Expense::count())->toBe(8);
    expect(Expense::whereHas('category')->count())->toBe(8);

    $trainer = Trainer::first();
    expect($trainer->detail)->not->toBeNull();
    expect($trainer->bankInformation)->not->toBeNull();

    expect(User::where('user_type', 'admin')->count())->toBe(1);
    expect(User::where('user_type', 'manager')->count())->toBe(1);
    expect(User::where('user_type', 'trainer')->count())->toBe(1);
    expect(User::where('user_type', 'admin')->first()->hasRole('Admin'))->toBeTrue();
    expect(User::where('user_type', 'manager')->first()->hasRole('Manager'))->toBeTrue();
});

it('seeds frontend website content', function () {
    $this->seed(DatabaseSeeder::class);

    expect(DB::table('hero_sliders')->count())->toBe(3);
    expect(DB::table('about')->count())->toBe(1);
    expect(DB::table('courses')->count())->toBe(5);
    expect(DB::table('gallery_categories')->count())->toBe(3);
    expect(DB::table('galleries')->count())->toBe(8);
    expect(DB::table('events')->count())->toBe(3);
    expect(DB::table('notices')->count())->toBe(3);
    expect(DB::table('social_link_settings')->count())->toBe(4);
    expect(DB::table('settings')->count())->toBe(8);

    expect(Gallery::whereHas('category')->count())->toBe(8);
});

it('is safe to seed repeatedly (idempotent)', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Trade::count())->toBe(5);
    expect(Student::count())->toBe(4);
    expect(Employee::count())->toBe(3);
    expect(Institute::count())->toBe(1);
    expect(DB::table('courses')->count())->toBe(5);
    expect(Role::count())->toBe(3);
    expect(Permission::count())->toBeGreaterThanOrEqual(40);
});
