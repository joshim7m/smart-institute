<?php

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('the expense show route is not registered', function () {
    $this->assertFalse(Route::has('app.expenses.show'));
});

test('guests are redirected to login', function () {
    $this->get(route('app.expenses.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.expenses.index'))
        ->assertForbidden();
});

test('admin can list expenses', function () {
    Expense::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.expenses.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Expenses/Index'));
});

test('admin can view the expense create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.expenses.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Expenses/Create'));
});

test('admin can store an expense', function () {
    $category = ExpenseCategory::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.expenses.store'), [
            'name' => 'Electricity Bill',
            'category_id' => $category->id,
            'amount' => 2500,
            'expense_date' => '2025-02-01',
            'description' => 'Monthly bill',
            'paid_by' => 'Admin',
        ])
        ->assertRedirect(route('app.expenses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('expenses', [
        'name' => 'Electricity Bill',
        'category_id' => $category->id,
        'amount' => 2500,
    ]);
});

test('expense name, category and amount are required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.expenses.store'), [])
        ->assertSessionHasErrors(['name', 'category_id', 'amount', 'expense_date']);
});

test('admin can view the expense edit form', function () {
    $expense = Expense::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.expenses.edit', $expense))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Expenses/Edit'));
});

test('admin can update an expense', function () {
    $expense = Expense::factory()->create();
    $category = ExpenseCategory::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.expenses.update', $expense), [
            'name' => 'Updated Expense',
            'category_id' => $category->id,
            'amount' => 5000,
            'expense_date' => '2025-02-05',
        ])
        ->assertRedirect(route('app.expenses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
        'name' => 'Updated Expense',
        'amount' => 5000,
    ]);
});

test('admin can delete an expense', function () {
    $expense = Expense::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.expenses.destroy', $expense))
        ->assertRedirect(route('app.expenses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
});
