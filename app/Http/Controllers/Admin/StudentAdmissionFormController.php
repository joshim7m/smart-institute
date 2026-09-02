<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\StudentAdmissionFormExport;
use App\Models\Student;
use App\Models\StudentAdmissionForm;
use App\Models\StudentDetail;
use App\Models\Trade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Maatwebsite\Excel\Facades\Excel;

class StudentAdmissionFormController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        return Inertia::render('App/Forms/Admissions/Index', [
            'forms' => StudentAdmissionForm::with('trade')
                ->when($request->status, fn ($q) => $q->where('status', $request->status))
                ->when($request->trade_id, fn ($q) => $q->where('trade_id', $request->trade_id))
                ->when($request->search, fn ($q) => $q->where(fn ($q) => $q
                    ->where('name', 'like', "%{$request->search}%")
                    ->orWhere('guardian_mobile', 'like', "%{$request->search}%")))
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search', 'status', 'trade_id']),
            'trades' => Trade::select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    public function show(StudentAdmissionForm $admission): InertiaResponse
    {
        $admission->load('trade');

        return Inertia::render('App/Forms/Admissions/Show', [
            'form' => $admission,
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
            new StudentAdmissionFormExport(
                $request->trade_id ? (int) $request->trade_id : null,
                $ids ?: null,
                $request->status ?: null,
                $request->search ?: null,
            ),
            'admissions_export.xlsx'
        );
    }

    public function approve(StudentAdmissionForm $admission): RedirectResponse
    {
        abort_if($admission->status !== 'pending', 422, 'This form is already processed.');

        DB::transaction(function () use ($admission) {
            $student = Student::create([
                'name' => $admission->name,
                'name_bn' => $admission->name_bn,
                'trade_id' => $admission->trade_id,
                'joining_date' => now()->toDateString(),
                'is_active' => true,
            ]);

            StudentDetail::create([
                'student_id' => $student->id,
                'father_name' => $admission->father_name,
                'father_bn' => $admission->father_bn,
                'mother_name' => $admission->mother_name,
                'mother_bn' => $admission->mother_bn,
                'address' => $admission->address,
                'date_of_birth' => $admission->date_of_birth,
                'religion' => $admission->religion,
                'nationality' => $admission->nationality,
                'guardian_mobile' => $admission->guardian_mobile,
                'nid' => $admission->nid,
            ]);

            $admission->update(['status' => 'approved']);
        });

        return redirect()->route('app.forms.admissions.index')->with('success', 'Application approved. Student record created.');
    }

    public function reject(StudentAdmissionForm $admission): RedirectResponse
    {
        abort_if($admission->status !== 'pending', 422, 'This form is already processed.');

        $admission->update(['status' => 'rejected']);

        return redirect()->route('app.forms.admissions.index')->with('success', 'Application rejected.');
    }
}
