<?php
 
namespace App\Http\Controllers;
 
use App\Models\School;
use Illuminate\Http\Request;
 
class SettingsController extends Controller
{
    public function index()
    {
        $school = School::first() ?? new School();
 
        return view('settings.index', compact('school'));
    }
 
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'default_theme' => ['required', 'in:light,dark'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'stamp' => ['nullable', 'image', 'max:2048'],
        ]);
 
        $school = School::first() ?? new School();
 
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('school', 'public');
        }
        if ($request->hasFile('stamp')) {
            $data['stamp_path'] = $request->file('stamp')->store('school', 'public');
        }
 
        $school->fill($data)->save();
 
        return back()->with('success', 'School settings updated.');
    }
}
 
