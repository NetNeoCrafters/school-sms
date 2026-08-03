<?php
 
namespace App\Http\Controllers;
 
use App\Models\AcademicYear;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Term;
use Illuminate\Http\Request;
 
class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['category', 'academicYear', 'term'])->latest()->paginate(15);
        $categories = ExamCategory::orderBy('name')->get();
        $years = AcademicYear::orderByDesc('start_date')->get();
        $terms = Term::orderByDesc('start_date')->get();
 
        return view('exams.index', compact('exams', 'categories', 'years', 'terms'));
    }
 
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'exam_category_id' => ['required', 'exists:exam_categories,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'term_id' => ['required', 'exists:terms,id'],
            'exam_date' => ['nullable', 'date'],
        ]);
 
        Exam::create($data);
 
        return back()->with('success', 'Exam created.');
    }
 
    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'weight_percent' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
 
        ExamCategory::create($data);
 
        return back()->with('success', 'Exam category added.');
    }
 
    public function destroy(Exam $exam)
    {
        $exam->delete();
 
        return back()->with('success', 'Exam deleted.');
    }
}
 
