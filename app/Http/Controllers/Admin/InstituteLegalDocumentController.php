<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\InstituteLegalDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InstituteLegalDocumentController extends Controller
{
    public function index(Institute $institute): Response
    {
        $institute->load('legalDocuments');

        return Inertia::render('App/Institute/Docs/Index', [
            'institute' => $institute,
        ]);
    }

    public function create(Institute $institute): Response
    {
        return Inertia::render('App/Institute/Docs/Create', [
            'institute' => $institute,
        ]);
    }

    public function store(Request $request, Institute $institute): RedirectResponse
    {
        $validated = $request->validate([
            'document_name' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $path = $request->file('file')->store('institute-documents', 'public');

        $institute->legalDocuments()->create([
            'document_name' => $validated['document_name'],
            'file_path' => $path,
        ]);

        return redirect()->route('app.institute.docs.index', $institute)->with('success', 'Document uploaded successfully.');
    }

    public function destroy(Institute $institute, InstituteLegalDocument $doc): RedirectResponse
    {
        $doc->delete();

        return redirect()->route('app.institute.docs.index', $institute)->with('success', 'Document deleted successfully.');
    }
}
