<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Expenses/Index', [
            'expenses' => Expense::with('category')
                ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
                ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
                ->when($request->from, fn ($q) => $q->whereDate('expense_date', '>=', $request->from))
                ->when($request->to, fn ($q) => $q->whereDate('expense_date', '<=', $request->to))
                ->orderByDesc('expense_date')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search', 'category_id', 'from', 'to']),
            'categories' => ExpenseCategory::all(),
            'total' => Expense::sum('amount'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Expenses/Create', [
            'categories' => ExpenseCategory::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:expense_categories,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'paid_by' => ['nullable', 'string', 'max:255'],
        ]);

        Expense::create($validated);

        return redirect()->route('app.expenses.index')->with('success', 'Expense created successfully.');
    }

    public function edit(Expense $expense): Response
    {
        return Inertia::render('App/Expenses/Edit', [
            'expense' => $expense,
            'categories' => ExpenseCategory::all(),
        ]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:expense_categories,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'paid_by' => ['nullable', 'string', 'max:255'],
        ]);

        $expense->update($validated);

        return redirect()->route('app.expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()->route('app.expenses.index')->with('success', 'Expense deleted successfully.');
    }
}
