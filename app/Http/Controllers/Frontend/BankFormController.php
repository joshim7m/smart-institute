<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\StudentBankInformationForm;
use App\Models\Trade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BankFormController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Forms/Bank', [
            'trades' => Trade::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'trade_id' => ['required', 'exists:trades,id'],
            'student_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'nid' => ['nullable', 'string', 'max:30'],
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_name' => ['required', 'string', 'max:255'],
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:50'],
            'routing_number' => ['nullable', 'string', 'max:50'],
        ]);

        StudentBankInformationForm::create($validated);

        return redirect()->route('front.forms.bank')->with('success', 'Your bank information has been submitted successfully.');
    }
}
