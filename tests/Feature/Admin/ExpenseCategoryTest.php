<?php

use App\Models\ExpenseCategory;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.expense-categories.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.expense-categories.index'))
        ->assertForbidden();
});

test('admin can list expense categories', function () {
    ExpenseCategory::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.expense-categories.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/ExpenseCategories/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.expense-categories.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/ExpenseCategories/Create'));
});

test('admin can store an expense category', function () {
    $this->actingAs($this->admin)
        ->post(route('app.expense-categories.store'), [
            'name' => 'Electricity',
            'description' => 'Monthly electricity bills',
        ])
        ->assertRedirect(route('app.expense-categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('expense_categories', ['name' => 'Electricity']);
});

test('category name is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.expense-categories.store'), [])
        ->assertSessionHasErrors('name');
});

test('admin can view the edit form', function () {
    $category = ExpenseCategory::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.expense-categories.edit', $category))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/ExpenseCategories/Edit'));
});

test('admin can update an expense category', function () {
    $category = ExpenseCategory::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.expense-categories.update', $category), [
            'name' => 'Updated Category',
        ])
        ->assertRedirect(route('app.expense-categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('expense_categories', [
        'id' => $category->id,
        'name' => 'Updated Category',
    ]);
});

test('admin can delete an expense category', function () {
    $category = ExpenseCategory::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.expense-categories.destroy', $category))
        ->assertRedirect(route('app.expense-categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('expense_categories', ['id' => $category->id]);
});
