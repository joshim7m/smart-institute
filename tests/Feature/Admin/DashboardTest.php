<?php

use App\Models\Asset;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Student;
use App\Models\StudentAdmissionForm;
use App\Models\Trade;
use App\Models\Trainer;
use App\Models\TrainerForm;

test('guests are redirected to login', function () {
    $this->get(route('app.dashboard'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.dashboard'))
        ->assertForbidden();
});

test('manager can view the dashboard', function () {
    $this->actingAs($this->managerUser())
        ->get(route('app.dashboard'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Dashboard/Index'));
});

test('admin can view the dashboard', function () {
    $this->actingAs($this->adminUser())
        ->get(route('app.dashboard'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Dashboard/Index'));
});

test('dashboard aggregates module statistics', function () {
    $admin = $this->adminUser();

    Trade::factory()->inactive()->create();
    $trade = Trade::factory()->active()->create();
    Trainer::factory()->count(3)->create();
    Student::factory()->count(4)->create(['trade_id' => $trade->id]);
    Employee::factory()->count(2)->create();
    Asset::factory()->count(3)->create();
    ExpenseCategory::factory()->count(2)->create();
    Expense::factory()->count(2)->create(['amount' => 1000, 'expense_date' => now()]);
    StudentAdmissionForm::factory()->count(2)->create(['trade_id' => $trade->id]);
    TrainerForm::factory()->count(1)->create(['trade_id' => $trade->id]);

    $this->actingAs($admin)
        ->get(route('app.dashboard'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('App/Dashboard/Index')
            ->where('stats.trades', 5)
            ->where('stats.activeTrades', 4)
            ->where('stats.trainers', 3)
            ->where('stats.activeTrainers', 3)
            ->where('stats.students', 4)
            ->where('stats.activeStudents', 4)
            ->where('stats.employees', 2)
            ->where('stats.assets', 3)
            ->where('stats.totalExpenses', 2000)
            ->where('stats.pendingAdmissions', 2)
            ->where('stats.pendingTrainerForms', 1)
            ->has('recentStudents', 4));
});
