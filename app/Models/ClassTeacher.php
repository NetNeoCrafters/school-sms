<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class ClassTeacher extends Model
{
    protected $table = 'class_teachers';
 
    protected $fillable = ['school_class_id', 'stream_id', 'teacher_id', 'academic_year_id'];
 
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }
 
    public function stream(): BelongsTo
    {
        return $this->belongsTo(Stream::class);
    }
 
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
 
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
 
