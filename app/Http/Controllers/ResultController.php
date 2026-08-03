<?php
 
namespace App\Http\Controllers;
 
use App\Models\AuditLog;
use App\Models\Mark;
use App\Models\Result;
use App\Models\ResultReview;
use App\Models\Approval;
use App\Models\Term;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
 
class ResultController extends Controller
{
    public function index(Request $request)
    {
        $terms = Term::orderByDesc('start_date')->get();
        $termId = $request->integer('term_id') ?: optional(Term::where('is_current', true)->first())->id;
 
        $results = Result::with(['student.schoolClass', 'reviews', 'approvals'])
            ->when($termId, fn ($q) => $q->where('term_id', $termId))
            ->orderByDesc('average')
            ->paginate(20);
 
        return view('results.index', compact('terms', 'termId', 'results'));
    }
 
    /**
     * Automatically compute Total / Average / Grade / Position for every
     * active student in the given term, based on marks entered so far.
     */
    public function process(Request $request, Term $term)
    {
        $students = Student::where('status', 'active')->get()->groupBy('school_class_id');
 
        DB::transaction(function () use ($students, $term) {
            foreach ($students as $classId => $classStudents) {
                $summaries = [];
 
                foreach ($classStudents as $student) {
                    $subjectAverages = Mark::whereHas('exam', fn ($q) => $q->where('term_id', $term->id))
                        ->where('student_id', $student->id)
                        ->selectRaw('subject_id, AVG(score) as avg_score')
                        ->groupBy('subject_id')
                        ->pluck('avg_score');
 
                    if ($subjectAverages->isEmpty()) {
                        continue;
                    }
 
                    $total = round($subjectAverages->sum(), 2);
                    $average = round($subjectAverages->avg(), 2);
 
                    $summaries[$student->id] = ['total' => $total, 'average' => $average];
                }
 
                // Rank within the class by average (highest = position 1)
                $ranked = collect($summaries)->sortByDesc('average')->keys()->values();
 
                foreach ($summaries as $studentId => $summary) {
                    $position = $ranked->search($studentId) + 1;
                    $grade = \App\Http\Controllers\MarkController::scoreToGrade($summary['average']);
 
                    Result::updateOrCreate(
                        ['student_id' => $studentId, 'term_id' => $term->id],
                        [
                            'total' => $summary['total'],
                            'average' => $summary['average'],
                            'position' => $position,
                            'grade' => $grade,
                            'status' => 'under_review',
                        ]
                    );
                }
            }
        });
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'processed_results', 'model_type' => 'Term',
            'model_id' => $term->id, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', "Results processed for {$term->name}. They are now Under Review.");
    }
 
    /** Teacher review step — mandatory comment, then approve-to-next-stage or return for correction */
    public function review(Request $request, Result $result)
    {
        $data = $request->validate([
            'comment' => ['required', 'string', 'max:1000'],
            'decision' => ['required', 'in:approved,returned'],
        ]);
 
        ResultReview::create([
            'result_id' => $result->id,
            'reviewed_by' => auth()->id(),
            'comment' => $data['comment'],
            'status' => $data['decision'],
        ]);
 
        $result->update([
            'status' => $data['decision'] === 'approved' ? 'ready_for_approval' : 'returned',
        ]);
 
        return back()->with('success', 'Review submitted.');
    }
 
    /** Multi-level approval — Class Teacher(1) -> Assistant Head(2) -> Head Teacher(3) */
    public function approve(Request $request, Result $result)
    {
        $data = $request->validate([
            'comment' => ['nullable', 'string', 'max:1000'],
            'decision' => ['required', 'in:approved,rejected'],
            'level' => ['required', 'integer', 'min:1', 'max:3'],
        ]);
 
        Approval::create([
            'result_id' => $result->id,
            'approver_id' => auth()->id(),
            'level' => $data['level'],
            'status' => $data['decision'],
            'comment' => $data['comment'] ?? null,
        ]);
 
        $result->update([
            'status' => $data['decision'] === 'rejected' ? 'returned' : 'approved',
        ]);
 
        return back()->with('success', 'Approval decision recorded.');
    }
 
    /** Head Teacher publishes approved results so parents can view them */
    public function publish(Request $request, Term $term)
    {
        $count = Result::where('term_id', $term->id)
            ->where('status', 'approved')
            ->update(['status' => 'published', 'published_at' => now()]);
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'published_results', 'model_type' => 'Term',
            'model_id' => $term->id, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', "{$count} result(s) published for {$term->name}.");
    }
 
    /** PDF Report Card export (requires: composer require barryvdh/laravel-dompdf) */
    public function reportCard(Result $result)
    {
        $result->load('student.schoolClass', 'student.stream', 'term');
        $marks = Mark::with('subject')
            ->whereHas('exam', fn ($q) => $q->where('term_id', $result->term_id))
            ->where('student_id', $result->student_id)
            ->get()
            ->groupBy('subject.name');
 
        $pdf = Pdf::loadView('results.report-card-pdf', compact('result', 'marks'));
 
        return $pdf->download("report-card-{$result->student->admission_no}.pdf");
    }
}
 
