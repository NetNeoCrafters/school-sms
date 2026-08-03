<?php

namespace App\Http\Controllers;

use App\Models\CertificateTemplate;
use App\Models\GeneratedCertificate;
use App\Models\Result;
use App\Models\Student;
use App\Services\CertificateGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    // ---- Templates ----

    public function index()
    {
        $templates = CertificateTemplate::latest()->get();

        return view('certificates.index', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:leaving,award,best_student,custom'],
            'image' => ['required', 'image', 'max:5120'], // 5MB
        ]);

        $path = $request->file('image')->store('certificates/templates', 'public');
        [$width, $height] = getimagesize(Storage::disk('public')->path($path));

        CertificateTemplate::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'image_path' => $path,
            'image_width' => $width,
            'image_height' => $height,
            'fields' => [],
        ]);

        return back()->with('success', 'Certificate template uploaded. Now position the text fields.');
    }

    // ---- Field positioner ----

    public function positioner(CertificateTemplate $certificateTemplate)
    {
        // Fixed list of placeholders the admin can drop onto the image.
        $availableFields = [
            'student_name' => 'Student Name',
            'admission_no' => 'Admission Number',
            'class_name' => 'Class',
            'stream_name' => 'Stream',
            'academic_year' => 'Academic Year',
            'term_name' => 'Term',
            'date_issued' => 'Date Issued',
            'position_text' => 'Position / Rank (e.g. Best Academic Student - Boys)',
            'average_score' => 'Average Score',
            'grade' => 'Grade',
        ];

        return view('certificates.positioner', [
            'template' => $certificateTemplate,
            'availableFields' => $availableFields,
        ]);
    }

    public function saveFields(Request $request, CertificateTemplate $certificateTemplate)
    {
        $data = $request->validate([
            'fields' => ['required', 'array'],
            'fields.*.key' => ['required', 'string'],
            'fields.*.label' => ['nullable', 'string'],
            'fields.*.x' => ['required', 'numeric'],
            'fields.*.y' => ['required', 'numeric'],
            'fields.*.font_size' => ['required', 'numeric', 'min:8', 'max:200'],
            'fields.*.color' => ['nullable', 'string'],
            'fields.*.align' => ['nullable', 'in:left,center,right'],
            'fields.*.bold' => ['nullable', 'boolean'],
        ]);

        $certificateTemplate->update(['fields' => $data['fields']]);

        return back()->with('success', 'Field positions saved.');
    }

    // ---- Generate a single certificate (e.g. Leaving Certificate) ----

    public function generateForStudent(Request $request, CertificateTemplate $certificateTemplate, CertificateGenerator $generator)
    {
        $request->validate(['student_id' => ['required', 'exists:students,id']]);

        $student = Student::with(['schoolClass', 'stream'])->findOrFail($request->student_id);

        $path = $generator->generate($certificateTemplate, [
            'student_name' => trim($student->first_name.' '.$student->last_name),
            'admission_no' => $student->admission_no,
            'class_name' => $student->schoolClass->name ?? '',
            'stream_name' => $student->stream->name ?? '',
            'date_issued' => now()->format('d M Y'),
        ]);

        GeneratedCertificate::create([
            'certificate_template_id' => $certificateTemplate->id,
            'student_id' => $student->id,
            'type' => $certificateTemplate->type,
            'file_path' => $path,
            'issued_at' => now(),
        ]);

        return Storage::disk('public')->download($path, str($student->first_name.'-'.$student->last_name.'-certificate.png')->slug().'.png');
    }

    // ---- Best Academic Student (one boy, one girl) ----

    public function bestStudentsForm()
    {
        $templates = CertificateTemplate::where('type', 'best_student')->orWhere('type', 'award')->get();

        return view('certificates.best-students', compact('templates'));
    }

    public function generateBestStudents(Request $request, CertificateGenerator $generator)
    {
        $data = $request->validate([
            'term_id' => ['required', 'exists:terms,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'certificate_template_id' => ['required', 'exists:certificate_templates,id'],
        ]);

        $template = CertificateTemplate::findOrFail($data['certificate_template_id']);
        $issued = [];

        foreach (['male' => 'Best Academic Student - Boys', 'female' => 'Best Academic Student - Girls'] as $gender => $label) {
            $topResult = Result::with('student.schoolClass', 'student.stream')
                ->whereHas('student', fn ($q) => $q->where('gender', $gender)->where('status', 'active'))
                ->where('term_id', $data['term_id'])
                ->whereNotNull('average')
                ->orderByDesc('average')
                ->first();

            if (! $topResult) {
                continue;
            }

            $student = $topResult->student;

            $path = $generator->generate($template, [
                'student_name' => trim($student->first_name.' '.$student->last_name),
                'admission_no' => $student->admission_no,
                'class_name' => $student->schoolClass->name ?? '',
                'stream_name' => $student->stream->name ?? '',
                'date_issued' => now()->format('d M Y'),
                'position_text' => $label,
                'average_score' => number_format((float) $topResult->average, 2),
                'grade' => $topResult->grade,
            ]);

            $cert = GeneratedCertificate::create([
                'certificate_template_id' => $template->id,
                'student_id' => $student->id,
                'academic_year_id' => $data['academic_year_id'],
                'term_id' => $data['term_id'],
                'type' => 'best_student',
                'file_path' => $path,
                'meta' => ['gender' => $gender, 'average' => $topResult->average, 'label' => $label],
                'issued_at' => now(),
            ]);

            $issued[] = $cert;
        }

        return back()->with('success', count($issued).' certificate(s) generated for the top boy and top girl.')
            ->with('generated', $issued);
    }

    public function download(GeneratedCertificate $generatedCertificate)
    {
        return Storage::disk('public')->download(
            $generatedCertificate->file_path,
            str($generatedCertificate->student->first_name.'-certificate')->slug().'.png'
        );
    }
}
