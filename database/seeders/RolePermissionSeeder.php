<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'trades.view', 'trades.create', 'trades.update', 'trades.delete',
            'trainers.view', 'trainers.create', 'trainers.update', 'trainers.delete',
            'students.view', 'students.create', 'students.update', 'students.delete',
            'employees.view', 'employees.create', 'employees.update', 'employees.delete',
            'assets.view', 'assets.create', 'assets.update', 'assets.delete',
            'expenses.view', 'expenses.create', 'expenses.update', 'expenses.delete',
            'institutes.view', 'institutes.create', 'institutes.update', 'institutes.delete',
            'users.manage', 'roles.manage', 'settings.manage',
            'web.hero', 'web.about', 'web.courses', 'web.gallery', 'web.events', 'web.notice', 'web.social-links',
            'forms.admissions', 'forms.trainers', 'forms.bank',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin = Role::findOrCreate('Admin', 'web');
        $admin->syncPermissions($permissions);

        $accountant = Role::findOrCreate('Accountant', 'web');
        $accountant->syncPermissions([
            'assets.view', 'assets.create', 'assets.update', 'assets.delete',
            'expenses.view', 'expenses.create', 'expenses.update', 'expenses.delete',
        ]);

        $manager = Role::findOrCreate('Manager', 'web');
        $manager->syncPermissions([
            'students.view', 'students.create', 'students.update', 'students.delete',
            'trainers.view', 'trainers.create', 'trainers.update', 'trainers.delete',
            'employees.view', 'employees.create', 'employees.update', 'employees.delete',
        ]);

        $modules = [
            'Dashboard' => 'dashboard',
            'Trades' => 'trades',
            'Trainers' => 'trainers',
            'Students' => 'students',
            'Employees' => 'employees',
            'Student Admissions' => 'student-admissions',
            'Trainer Forms' => 'trainer-forms',
            'Bank Information Forms' => 'bank-information-forms',
            'Assets' => 'assets',
            'Expenses' => 'expenses',
            'Institute' => 'institute',
            'Users' => 'users',
            'Roles' => 'roles',
            'Website' => 'website',
            'Settings' => 'settings',
        ];

        foreach ($modules as $name => $slug) {
            Module::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
