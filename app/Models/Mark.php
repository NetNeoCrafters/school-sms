<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class Mark extends Model
{
    protected $fillable = [
        'exam_id', 'student_id', 'subject_id', 'score', 'grade', 'remarks', 'entered_by',
    ];
 
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }
 
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
 
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
 
    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }
}
 
