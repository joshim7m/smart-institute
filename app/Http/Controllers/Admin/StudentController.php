<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Trade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    public function index(Request $request): Response
    {
        $students = Student::with('trade')
            ->when($request->search, fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('mobile', 'like', "%{$request->search}%")))
            ->when($request->trade_id, fn ($q) => $q->where('trade_id', $request->trade_id))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('App/Students/Index', [
            'students' => $students,
            'filters' => $request->only(['search', 'trade_id']),
            'trades' => Trade::all(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Students/Create', [
            'trades' => Trade::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'mobile' => ['nullable', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'trade_id' => ['nullable', 'exists:trades,id'],
            'joining_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
            'detail' => ['nullable', 'array'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $student = Student::create($validated);

        if ($request->filled('detail')) {
            $student->detail()->create($request->input('detail'));
        }

        return redirect()->route('app.students.index')->with('success', 'Student created successfully.');
    }

    public function show(Student $student): Response
    {
        $student->load(['trade', 'detail', 'bankInformation']);

        return Inertia::render('App/Students/Show', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student): Response
    {
        $student->load('detail');

        return Inertia::render('App/Students/Edit', [
            'student' => $student,
            'trades' => Trade::where('is_active', true)->get(),
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'mobile' => ['nullable', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'trade_id' => ['nullable', 'exists:trades,id'],
            'joining_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
            'detail' => ['nullable', 'array'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $student->update($validated);

        if ($request->filled('detail')) {
            $student->detail()->updateOrCreate(['student_id' => $student->id], $request->input('detail'));
        }

        return redirect()->route('app.students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('app.students.index')->with('success', 'Student deleted successfully.');
    }
}
