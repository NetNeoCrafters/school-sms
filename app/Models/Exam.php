<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Exam extends Model
{
    protected $fillable = ['name', 'exam_category_id', 'academic_year_id', 'term_id', 'exam_date'];
 
    protected function casts(): array
    {
        return ['exam_date' => 'date'];
    }
 
    public function category(): BelongsTo
    {
        return $this->belongsTo(ExamCategory::class, 'exam_category_id');
    }
 
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
 
    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }
 
    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }
}
 
