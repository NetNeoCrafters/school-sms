<?php
 
namespace App\Http\Controllers;
 
use App\Models\AuditLog;
use App\Models\Guardian;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
 
class GuardianController extends Controller
{
    public function index()
    {
        $guardians = Guardian::with('students')->latest()->paginate(15);
        $students = Student::orderBy('first_name')->get();
 
        return view('guardians.index', compact('guardians', 'students'));
    }
 
    public function store(Request $request)
    {
        $data = $this->validateGuardian($request);
 
        $guardian = DB::transaction(function () use ($data) {
            $parentRole = Role::where('name', 'parent')->first();
 
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'role_id' => $parentRole?->id,
                'password' => Hash::make('Parent@123'),
                'status' => 'active',
            ]);
 
            $guardian = Guardian::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'relationship' => $data['relationship'] ?? null,
            ]);
 
            $guardian->students()->sync($data['student_ids'] ?? []);
 
            return $guardian;
        });
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'created', 'model_type' => 'Guardian',
            'model_id' => $guardian->id, 'new_values' => $data, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Parent/Guardian added. Default portal password: Parent@123.');
    }
 
    public function update(Request $request, Guardian $guardian)
    {
        $data = $this->validateGuardian($request, $guardian->id, $guardian->user_id);
 
        DB::transaction(function () use ($guardian, $data) {
            $guardian->update([
                'name' => $data['name'], 'phone' => $data['phone'],
                'email' => $data['email'], 'relationship' => $data['relationship'] ?? null,
            ]);
 
            $guardian->user?->update(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone']]);
            $guardian->students()->sync($data['student_ids'] ?? []);
        });
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'updated', 'model_type' => 'Guardian',
            'model_id' => $guardian->id, 'new_values' => $data, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Guardian details updated.');
    }
 
    public function destroy(Request $request, Guardian $guardian)
    {
        $guardian->delete();
 
        AuditLog::create([
            'user_id' => auth()->id(), 'action' => 'deleted', 'model_type' => 'Guardian',
            'model_id' => $guardian->id, 'ip_address' => $request->ip(),
        ]);
 
        return back()->with('success', 'Guardian record removed.');
    }
 
    private function validateGuardian(Request $request, ?int $ignoreGuardianId = null, ?int $ignoreUserId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($ignoreUserId)],
            'phone' => ['required', 'string', 'max:30'],
            'relationship' => ['nullable', 'string', 'max:50'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['exists:students,id'],
        ]);
    }
}
 
