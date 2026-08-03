<?php
 
namespace App\Http\Controllers;
 
use App\Models\AuditLog;
use App\Models\SchoolClass;
use App\Models\Stream;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
 
class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['schoolClass', 'stream'])->latest()->paginate(15);
        $classes = SchoolClass::orderBy('level_order')->with('streams')->get();
 
        return view('students.index', compact('students', 'classes'));
    }
 
    public function store(Request $request)
    {
        $data = $this->validateStudent($request);
 
        $student = Student::create($data);
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'created', 'model_type' => 'Student',
            'model_id' => $student->id, 'new_values' => $data, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Student registered successfully.');
    }
 
    public function update(Request $request, Student $student)
    {
        $data = $this->validateStudent($request, $student->id);
        $old = $student->only(array_keys($data));
 
        $student->update($data);
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'updated', 'model_type' => 'Student',
            'model_id' => $student->id, 'old_values' => $old, 'new_values' => $data, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Student details updated.');
    }
 
    public function destroy(Request $request, Student $student)
    {
        $student->delete();
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'deleted', 'model_type' => 'Student',
            'model_id' => $student->id, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Student record removed.');
    }
 
    private function validateStudent(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'admission_no' => ['required', 'string', 'max:50', Rule::unique('students', 'admission_no')->ignore($ignoreId)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:male,female'],
            'date_of_birth' => ['nullable', 'date'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'stream_id' => ['nullable', 'exists:streams,id'],
            'status' => ['required', 'in:active,suspended,transferred,graduated'],
            'admission_date' => ['required', 'date'],
            'medical_info' => ['nullable', 'string'],
        ]);
    }
}
