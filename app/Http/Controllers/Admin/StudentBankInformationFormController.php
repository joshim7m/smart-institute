<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentBankInformation;
use App\Models\StudentBankInformationForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentBankInformationFormController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Forms/Bank/Index', [
            'forms' => StudentBankInformationForm::with('trade')
                ->when($request->search, fn ($q) => $q->where(fn ($q) => $q
                    ->where('student_name', 'like', "%{$request->search}%")
                    ->orWhere('account_holder', 'like', "%{$request->search}%")
                    ->orWhere('account_number', 'like', "%{$request->search}%")))
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function show(StudentBankInformationForm $form): Response
    {
        $form->load('trade');

        return Inertia::render('App/Forms/Bank/Show', [
            'form' => $form,
            'matchedStudent' => Student::where('mobile', $form->phone)->first(),
        ]);
    }

    public function approve(StudentBankInformationForm $form): RedirectResponse
    {
        $student = Student::where('mobile', $form->phone)->first();

        if (! $student) {
            return back()->with('error', 'No student record matches this phone number.');
        }

        StudentBankInformation::updateOrCreate(
            ['student_id' => $student->id],
            [
                'bank_name' => $form->bank_name,
                'branch_name' => $form->branch_name,
                'account_holder' => $form->account_holder,
                'account_number' => $form->account_number,
                'routing_number' => $form->routing_number,
            ]
        );

        return redirect()->route('app.forms.bank.index')->with('success', 'Bank information attached to student record.');
    }
}
