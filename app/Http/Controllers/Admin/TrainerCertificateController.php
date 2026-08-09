<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use App\Models\TrainerCertificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TrainerCertificateController extends Controller
{
    public function index(Trainer $trainer): Response
    {
        $trainer->load('certificates');

        return Inertia::render('App/Trainers/Certificates/Index', [
            'trainer' => $trainer,
        ]);
    }

    public function create(Trainer $trainer): Response
    {
        return Inertia::render('App/Trainers/Certificates/Create', [
            'trainer' => $trainer,
        ]);
    }

    public function store(Request $request, Trainer $trainer): RedirectResponse
    {
        $validated = $request->validate([
            'certificate_name' => ['required', 'string', 'max:255'],
            'file_path' => ['nullable', 'file', 'max:5120'],
        ]);

        if (isset($validated['file_path']) && $request->hasFile('file_path')) {
            $validated['file_path'] = $request->file('file_path')->store('certificates', 'public');
        }

        $trainer->certificates()->create($validated);

        return redirect()->route('app.trainers.certificates.index', $trainer)->with('success', 'Certificate added successfully.');
    }

    public function destroy(Trainer $trainer, TrainerCertificate $certificate): RedirectResponse
    {
        $certificate->delete();

        return redirect()->route('app.trainers.certificates.index', $trainer)->with('success', 'Certificate deleted successfully.');
    }
}
