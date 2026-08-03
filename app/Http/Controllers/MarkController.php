<?php
 
namespace App\Http\Controllers;
 
use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 
class MarkController extends Controller
{
    public function entry(Request $request)
    {
        $exams = Exam::with('term')->latest()->get();
        $classes = SchoolClass::orderBy('level_order')->get();
        $subjects = Subject::orderBy('name')->get();
 
        $examId = $request->integer('exam');
        $classId = $request->integer('school_class_id');
        $subjectId = $request->integer('subject_id');
 
        $students = collect();
        $existingMarks = collect();
 
        if ($examId && $classId && $subjectId) {
            $students = Student::where('school_class_id', $classId)
                ->where('status', 'active')
                ->orderBy('first_name')
                ->get();
 
            $existingMarks = Mark::where('exam_id', $examId)
                ->where('subject_id', $subjectId)
                ->pluck('score', 'student_id');
        }
 
        return view('marks.entry', compact(
            'exams', 'classes', 'subjects', 'examId', 'classId', 'subjectId', 'students', 'existingMarks'
        ));
    }
 
    public function store(Request $request)
    {
        $data = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'scores' => ['required', 'array'],
            'scores.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);
 
        DB::transaction(function () use ($data) {
            foreach ($data['scores'] as $studentId => $score) {
                if ($score === null || $score === '') {
                    continue;
                }
 
                Mark::updateOrCreate(
                    [
                        'exam_id' => $data['exam_id'],
                        'student_id' => $studentId,
                        'subject_id' => $data['subject_id'],
                    ],
                    [
                        'score' => $score,
                        'grade' => $this->scoreToGrade((float) $score),
                        'entered_by' => auth()->id(),
                    ]
                );
            }
        });
 
        return back()->with('success', 'Marks saved successfully.');
    }
 
    public static function scoreToGrade(float $score): string
    {
        return match (true) {
            $score >= 75 => 'A',
            $score >= 65 => 'B',
            $score >= 50 => 'C',
            $score >= 30 => 'D',
            default => 'F',
        };
    }
}
 
