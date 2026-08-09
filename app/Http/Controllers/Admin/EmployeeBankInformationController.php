<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeBankInformation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeBankInformationController extends Controller
{
    public function index(Employee $employee): Response
    {
        $employee->load('bankInformation');

        return Inertia::render('App/Employees/Bank/Index', [
            'employee' => $employee,
        ]);
    }

    public function create(Employee $employee): Response
    {
        return Inertia::render('App/Employees/Bank/Create', [
            'employee' => $employee,
        ]);
    }

    public function store(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:50'],
        ]);

        EmployeeBankInformation::updateOrCreate(
            ['employee_id' => $employee->id],
            $validated
        );

        return redirect()->route('app.employees.bank.index', $employee)->with('success', 'Bank information saved successfully.');
    }

    public function update(Request $request, Employee $employee, EmployeeBankInformation $bank): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:50'],
        ]);

        $bank->update($validated);

        return redirect()->route('app.employees.bank.index', $employee)->with('success', 'Bank information updated successfully.');
    }
}
