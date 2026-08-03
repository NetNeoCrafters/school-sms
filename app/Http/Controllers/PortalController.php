<?php
 
namespace App\Http\Controllers;
 
use App\Models\Result;
use Illuminate\Support\Facades\Auth;
 
class PortalController extends Controller
{
    /** Parent Portal: view published results for all linked children only */
    public function results()
    {
        $guardian = Auth::user()->guardianProfile;
        $studentIds = $guardian ? $guardian->students->pluck('id') : collect();
 
        $results = Result::with(['student.schoolClass', 'term'])
            ->whereIn('student_id', $studentIds)
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('student.first_name');
 
        return view('portal.results', compact('results'));
    }
}
 
