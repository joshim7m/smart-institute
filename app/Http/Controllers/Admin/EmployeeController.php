<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    public function index(Request $request): Response
    {
        $employees = Employee::with('detail')
            ->when($request->search, fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('employee_code', 'like', "%{$request->search}%")))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('App/Employees/Index', [
            'employees' => $employees,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Employees/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'employee_code' => ['required', 'string', 'max:50', 'unique:employees,employee_code'],
            'designation' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'joining_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
            'detail' => ['nullable', 'array'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $employee = Employee::create($validated);

        if ($request->filled('detail')) {
            $employee->detail()->create($request->input('detail'));
        }

        return redirect()->route('app.employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee): Response
    {
        $employee->load(['detail', 'bankInformation']);

        return Inertia::render('App/Employees/Show', [
            'employee' => $employee,
        ]);
    }

    public function edit(Employee $employee): Response
    {
        $employee->load('detail');

        return Inertia::render('App/Employees/Edit', [
            'employee' => $employee,
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'employee_code' => ['required', 'string', 'max:50', 'unique:employees,employee_code,'.$employee->id],
            'designation' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'joining_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
            'detail' => ['nullable', 'array'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $employee->update($validated);

        if ($request->filled('detail')) {
            $employee->detail()->updateOrCreate(['employee_id' => $employee->id], $request->input('detail'));
        }

        return redirect()->route('app.employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()->route('app.employees.index')->with('success', 'Employee deleted successfully.');
    }
}
