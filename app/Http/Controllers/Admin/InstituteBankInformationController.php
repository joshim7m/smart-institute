<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\InstituteBankInformation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InstituteBankInformationController extends Controller
{
    public function index(Institute $institute): Response
    {
        $institute->load('bankInformation');

        return Inertia::render('App/Institute/Bank/Index', [
            'institute' => $institute,
        ]);
    }

    public function create(Institute $institute): Response
    {
        return Inertia::render('App/Institute/Bank/Create', [
            'institute' => $institute,
        ]);
    }

    public function store(Request $request, Institute $institute): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:50'],
        ]);

        InstituteBankInformation::updateOrCreate(
            ['institute_id' => $institute->id],
            $validated
        );

        return redirect()->route('app.institute.bank.index', $institute)->with('success', 'Bank information saved successfully.');
    }

    public function update(Request $request, Institute $institute, InstituteBankInformation $bank): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_name' => ['nullable', 'string', 'max:255'],
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:50'],
        ]);

        $bank->update($validated);

        return redirect()->route('app.institute.bank.index', $institute)->with('success', 'Bank information updated successfully.');
    }
}
