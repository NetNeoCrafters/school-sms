<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body { font-family: DejaVu Sans, sans-serif; color: #2B2320; font-size:
    12px; }
.header { text-align: center; border-bottom: 3px solid #7B1E3A;
    padding-bottom: 10px; margin-bottom: 15px; }
.header h2 { color: #7B1E3A; margin: 0; }
.header .gold-line { height: 3px; background: #C9A227; width: 80px;
    margin: 6px auto; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
th { background: #F5EFE6; color: #7B1E3A; }
.summary { margin-top: 15px; }
.summary td { border: none; padding: 4px 8px; }
.footer { margin-top: 40px; display: flex; justify-content:
    space-between; }
.stamp-box { border: 1px dashed #999; padding: 20px; text-align: center;
    width: 150px; font-size: 10px; color: #888; }
</style>
</head>
<body>
<div class="header">
<h2>{{ config('app.name') }}</h2>
<div class="gold-line"></div>
<div>Student Report Card --- {{ $result->term->name }} ({{
            $result->term->academicYear->name ?? '' }})</div>
</div>
<table class="summary">
<tr>
<td><strong>Name:</strong> {{ $result->student->full_name
}}</td>
<td><strong>Admission No:</strong> {{
        $result->student->admission_no }}</td>
</tr>
<tr>
<td><strong>Class:</strong> {{
        $result->student->schoolClass->name ?? '---' }}</td>
<td><strong>Stream:</strong> {{ $result->student->stream->name
        ?? '---' }}</td>
</tr>
</table>
<table>
<thead>
<tr><th>Subject</th><th>Average
Score</th><th>Grade</th></tr>
</thead>
<tbody>
@foreach ($marks as $subjectName => $subjectMarks)
<tr>
<td>{{ $subjectName }}</td>
<td>{{ round($subjectMarks->avg('score'), 2) }}</td>
<td>{{ \App\Http\Controllers\MarkController::scoreToGrade((float)
            $subjectMarks->avg('score')) }}</td>
</tr>
@endforeach
</tbody>
</table>
<table class="summary">
<tr>
<td><strong>Total:</strong> {{ $result->total }}</td>
<td><strong>Average:</strong> {{ $result->average }}</td>
<td><strong>Position:</strong> {{ $result->position }}</td>
<td><strong>Overall Grade:</strong> {{ $result->grade }}</td>
</tr>
<tr>
<td colspan="4"><strong>Remarks:</strong> {{ $result->remarks
        ?? 'Keep working hard.' }}</td>
</tr>
</table>
<div class="footer">
<div class="stamp-box">Head Teacher's Signature & School
Stamp</div>
<div style="font-size: 10px; color: #888;">Generated on {{
        now()->format('d M Y') }}</div>
</div>
</body>
</html>
