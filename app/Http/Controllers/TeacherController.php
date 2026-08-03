<?php
 
namespace App\Http\Controllers;
 
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
 
class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user.role')->latest()->paginate(15);
        $roles = Role::whereIn('name', ['head_teacher', 'assistant_head_teacher', 'academic_teacher', 'class_teacher', 'subject_teacher'])->get();
 
        return view('teachers.index', compact('teachers', 'roles'));
    }
 
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:30'],
            'staff_no' => ['required', 'string', Rule::unique('teachers', 'staff_no')],
            'qualification' => ['nullable', 'string', 'max:150'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);
 
        $teacher = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role_id' => $data['role_id'],
                'password' => Hash::make('Teacher@123'), // default password, must be changed on first login
                'status' => 'active',
            ]);
 
            return Teacher::create([
                'user_id' => $user->id,
                'staff_no' => $data['staff_no'],
                'qualification' => $data['qualification'] ?? null,
            ]);
        });
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'created', 'model_type' => 'Teacher',
            'model_id' => $teacher->id, 'new_values' => $data, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Teacher added. Default password: Teacher@123 (ask them to change it after login).');
    }
 
    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($teacher->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'staff_no' => ['required', 'string', Rule::unique('teachers', 'staff_no')->ignore($teacher->id)],
            'qualification' => ['nullable', 'string', 'max:150'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);
 
        DB::transaction(function () use ($teacher, $data) {
            $teacher->user->update([
                'name' => $data['name'], 'email' => $data['email'],
                'phone' => $data['phone'] ?? null, 'role_id' => $data['role_id'],
            ]);
            $teacher->update([
                'staff_no' => $data['staff_no'], 'qualification' => $data['qualification'] ?? null,
            ]);
        });
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'updated', 'model_type' => 'Teacher',
            'model_id' => $teacher->id, 'new_values' => $data, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Teacher details updated.');
    }
 
    public function destroy(Request $request, Teacher $teacher)
    {
        $teacher->delete();
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'deleted', 'model_type' => 'Teacher',
            'model_id' => $teacher->id, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Teacher record removed.');
    }
}
 
