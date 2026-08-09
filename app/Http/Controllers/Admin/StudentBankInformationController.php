<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentBankInformation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentBankInformationController extends Controller
{
    public function index(Student $student): Response
    {
        $student->load('bankInformation');

        return Inertia::render('App/Students/Bank/Index', [
            'student' => $student,
        ]);
    }

    public function create(Student $student): Response
    {
        return Inertia::render('App/Students/Bank/Create', [
            'student' => $student,
        ]);
    }

    public function store(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:50'],
        ]);

        StudentBankInformation::updateOrCreate(
            ['student_id' => $student->id],
            $validated
        );

        return redirect()->route('app.students.bank.index', $student)->with('success', 'Bank information saved successfully.');
    }

    public function update(Request $request, Student $student, StudentBankInformation $bank): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:50'],
        ]);

        $bank->update($validated);

        return redirect()->route('app.students.bank.index', $student)->with('success', 'Bank information updated successfully.');
    }
}
