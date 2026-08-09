<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Inertia\Inertia;
use Inertia\Response;

class TrainerDashboardController extends Controller
{
    public function index(): Response
    {
        $trainer = auth()->user()->trainer?->load(['trade', 'detail']);

        abort_if(! $trainer, 403, 'No trainer profile is linked to your account.');

        $students = Student::with('detail')
            ->where('trade_id', $trainer->trade_id)
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return Inertia::render('App/TrainerDashboard/Index', [
            'trainer' => $trainer,
            'trade' => $trainer->trade,
            'students' => $students,
            'stats' => [
                'students' => Student::where('trade_id', $trainer->trade_id)->count(),
                'activeStudents' => Student::where('trade_id', $trainer->trade_id)->where('is_active', true)->count(),
            ],
        ]);
    }
}
