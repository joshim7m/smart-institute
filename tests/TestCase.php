<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * Seed roles/permissions (required by the Spatie can: middleware).
     */
    protected function seedRoles(): void
    {
        $this->seed(RolePermissionSeeder::class);
    }

    /**
     * An admin user (user_type=admin) holding the Admin role with all permissions.
     */
    protected function adminUser(): User
    {
        $this->seedRoles();

        $user = User::factory()->admin()->create();
        $user->assignRole('Admin');

        return $user;
    }

    /**
     * A manager user (user_type=manager) holding the Manager role — passes the
     * admin-panel gate but lacks module permissions such as trades/expenses.
     */
    protected function managerUser(): User
    {
        $this->seedRoles();

        $user = User::factory()->manager()->create();
        $user->assignRole('Manager');

        return $user;
    }

    /**
     * A plain trainer user with no roles.
     */
    protected function trainerUser(): User
    {
        return User::factory()->trainer()->create();
    }
}
