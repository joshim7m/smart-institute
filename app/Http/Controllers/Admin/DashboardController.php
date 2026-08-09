<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\Student;
use App\Models\StudentAdmissionForm;
use App\Models\Trade;
use App\Models\Trainer;
use App\Models\TrainerForm;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('App/Dashboard/Index', [
            'stats' => [
                'trades' => Trade::count(),
                'activeTrades' => Trade::where('is_active', true)->count(),
                'trainers' => Trainer::count(),
                'activeTrainers' => Trainer::where('is_active', true)->count(),
                'students' => Student::count(),
                'activeStudents' => Student::where('is_active', true)->count(),
                'employees' => Employee::count(),
                'assets' => Asset::count(),
                'totalExpenses' => (float) Expense::sum('amount'),
                'monthExpenses' => (float) Expense::whereYear('expense_date', now()->year)->whereMonth('expense_date', now()->month)->sum('amount'),
                'pendingAdmissions' => StudentAdmissionForm::where('status', 'pending')->count(),
                'pendingTrainerForms' => TrainerForm::where('status', 'pending')->count(),
            ],
            'recentStudents' => Student::with('trade')->latest()->limit(5)->get(),
            'recentExpenses' => Expense::with('category')->latest('expense_date')->limit(5)->get(),
        ]);
    }
}
