<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Result;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Term;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * This page proves the database connection is working end-to-end:
     * it pulls real rows from MySQL (via XAMPP) through Eloquent and
     * renders them in the UI --- plus a few charts summarising the
     * school's current standing at a glance.
     */
    public function index(): View
    {
        $currentYear = AcademicYear::where('is_current', true)->first();

        $stats = [
            'students' => Student::count(),
            'teachers' => Teacher::count(),
            'classes' => SchoolClass::count(),
            'current_year' => $currentYear?->name ?? 'Not set',
        ];

        $recentStudents = Student::with(['schoolClass', 'stream'])
            ->latest()
            ->limit(10)
            ->get();

        $currentTerm = Term::where('is_current', true)->first();

        return view('dashboard.index', compact(
            'stats',
            'recentStudents',
            'currentTerm',
        ) + [
            'studentsPerClassChart' => $this->studentsPerClass(),
            'genderChart' => $this->genderDistribution(),
            'classAveragesChart' => $currentTerm ? $this->classAverages($currentTerm) : null,
            'gradeDistributionChart' => $currentTerm ? $this->gradeDistribution($currentTerm) : null,
        ]);
    }

    protected function studentsPerClass(): array
    {
        $rows = SchoolClass::withCount('students')
            ->orderBy('level_order')
            ->get();

        return [
            'labels' => $rows->pluck('name')->values(),
            'data' => $rows->pluck('students_count')->values(),
        ];
    }

    protected function genderDistribution(): array
    {
        return [
            'labels' => ['Boys', 'Girls'],
            'data' => [
                Student::where('gender', 'male')->where('status', 'active')->count(),
                Student::where('gender', 'female')->where('status', 'active')->count(),
            ],
        ];
    }

    protected function classAverages(Term $term): array
    {
        $rows = SchoolClass::with(['students.results' => function ($q) use ($term) {
            $q->where('term_id', $term->id)->where('status', 'published');
        }])->orderBy('level_order')->get();

        $labels = [];
        $data = [];

        foreach ($rows as $class) {
            $averages = $class->students->flatMap->results->pluck('average')->filter();
            if ($averages->isEmpty()) {
                continue;
            }
            $labels[] = $class->name;
            $data[] = round($averages->avg(), 1);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    protected function gradeDistribution(Term $term): array
    {
        $counts = Result::where('term_id', $term->id)
            ->where('status', 'published')
            ->whereNotNull('grade')
            ->selectRaw('grade, count(*) as total')
            ->groupBy('grade')
            ->pluck('total', 'grade');

        $order = ['A', 'B', 'C', 'D', 'E'];

        return [
            'labels' => $order,
            'data' => collect($order)->map(fn ($g) => $counts[$g] ?? 0)->values(),
        ];
    }
}
