<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use App\Models\TrainerBankInformation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TrainerBankInformationController extends Controller
{
    public function index(Trainer $trainer): Response
    {
        $trainer->load('bankInformation');

        return Inertia::render('App/Trainers/Bank/Index', [
            'trainer' => $trainer,
        ]);
    }

    public function create(Trainer $trainer): Response
    {
        return Inertia::render('App/Trainers/Bank/Create', [
            'trainer' => $trainer,
        ]);
    }

    public function store(Request $request, Trainer $trainer): RedirectResponse
    {
        $validated = $request->validate([
            'account_holder' => ['required', 'string', 'max:255'],
            'bank_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:50'],
            'branch_name' => ['nullable', 'string', 'max:255'],
        ]);

        TrainerBankInformation::updateOrCreate(
            ['trainer_id' => $trainer->id],
            $validated
        );

        return redirect()->route('app.trainers.bank.index', $trainer)->with('success', 'Bank information saved successfully.');
    }

    public function update(Request $request, Trainer $trainer, TrainerBankInformation $bank): RedirectResponse
    {
        $validated = $request->validate([
            'account_holder' => ['required', 'string', 'max:255'],
            'bank_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'routing_number' => ['nullable', 'string', 'max:50'],
            'branch_name' => ['nullable', 'string', 'max:255'],
        ]);

        $bank->update($validated);

        return redirect()->route('app.trainers.bank.index', $trainer)->with('success', 'Bank information updated successfully.');
    }
}
