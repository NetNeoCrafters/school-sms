<?php
 
namespace App\Http\Controllers;
 
use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\SchoolClass;
use App\Models\Stream;
use App\Models\Subject;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
 
class AcademicController extends Controller
{
    public function index()
    {
        $years = AcademicYear::with('terms')->orderByDesc('start_date')->get();
        $classes = SchoolClass::with('streams')->orderBy('level_order')->get();
        $subjects = Subject::orderBy('name')->get();
 
        return view('academic.index', compact('years', 'classes', 'subjects'));
    }
 
    // ---- Academic Years ----
    public function storeYear(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_current' => ['nullable', 'boolean'],
        ]);
 
        if ($request->boolean('is_current')) {
            AcademicYear::query()->update(['is_current' => false]);
        }
 
        AcademicYear::create($data + ['is_current' => $request->boolean('is_current')]);
 
        return back()->with('success', 'Academic year saved.');
    }
 
    // ---- Terms ----
    public function storeTerm(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_current' => ['nullable', 'boolean'],
        ]);
 
        if ($request->boolean('is_current')) {
            Term::query()->update(['is_current' => false]);
        }
 
        Term::create($data + ['is_current' => $request->boolean('is_current')]);
 
        return back()->with('success', 'Term saved.');
    }
 
    // ---- Classes ----
    public function storeClass(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('school_classes', 'name')],
            'level_order' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
 
        SchoolClass::create($data);
 
        return back()->with('success', 'Class added.');
    }
 
    // ---- Streams ----
    public function storeStream(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'name' => ['required', 'string', 'max:50'],
        ]);
 
        Stream::create($data);
 
        return back()->with('success', 'Stream added.');
    }
 
    // ---- Subjects ----
    public function storeSubject(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', Rule::unique('subjects', 'code')],
        ]);
 
        Subject::create($data);
 
        AuditLog::create([
            'user_id' => Auth::id(), 'action' => 'created', 'model_type' => 'Subject',
            'new_values' => $data, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Subject added.');
    }
 
    public function allocateSubjects(Request $request, SchoolClass $schoolClass)
    {
        $data = $request->validate([
            'subject_ids' => ['nullable', 'array'],
            'subject_ids.*' => ['exists:subjects,id'],
        ]);
 
        $schoolClass->subjects()->sync($data['subject_ids'] ?? []);
 
        return back()->with('success', "Subjects allocated to {$schoolClass->name}.");
    }
}
 
