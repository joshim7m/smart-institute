<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\TrainerFormExport;
use App\Models\Trainer;
use App\Models\TrainerForm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;

class TrainerFormController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Forms/Trainers/Index', [
            'forms' => TrainerForm::with('trade')
                ->when($request->status, fn ($q) => $q->where('status', $request->status))
                ->when($request->search, fn ($q) => $q->where(fn ($q) => $q
                    ->where('name', 'like', "%{$request->search}%")
                    ->orWhere('phone', 'like', "%{$request->search}%")))
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function show(TrainerForm $trainer): Response
    {
        $trainer->load('trade');

        return Inertia::render('App/Forms/Trainers/Show', [
            'form' => $trainer,
        ]);
    }

    public function export(Request $request)
    {
        $ids = collect(explode(',', (string) $request->ids))
            ->map(fn ($id) => (int) trim($id))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return Excel::download(
            new TrainerFormExport(
                $ids ?: null,
                $request->status ?: null,
                $request->search ?: null,
            ),
            'trainer_applications_export.xlsx'
        );
    }

    public function approve(TrainerForm $form): RedirectResponse
    {
        abort_if($form->status !== 'pending', 422, 'This form is already processed.');

        $existing = User::where('phone', $form->phone)->exists();

        if ($existing) {
            return back()->with('error', 'A user already exists with this phone number.');
        }

        $trainer = DB::transaction(function () use ($form) {
            $user = User::create([
                'name' => $form->name,
                'phone' => $form->phone,
                'password' => Hash::make('password'),
                'user_type' => 'trainer',
                'is_active' => true,
                'phone_verified_at' => now(),
            ]);

            $trainer = Trainer::create([
                'user_id' => $user->id,
                'trade_id' => $form->trade_id,
                'qualification' => $form->qualification,
                'joining_date' => now()->toDateString(),
                'is_active' => true,
            ]);

            $form->update(['status' => 'approved']);

            return $trainer;
        });

        return redirect()->route('app.forms.trainers.index')->with('success', 'Application approved. Trainer account created.');
    }

    public function reject(TrainerForm $form): RedirectResponse
    {
        abort_if($form->status !== 'pending', 422, 'This form is already processed.');

        $form->update(['status' => 'rejected']);

        return redirect()->route('app.forms.trainers.index')->with('success', 'Application rejected.');
    }
}
