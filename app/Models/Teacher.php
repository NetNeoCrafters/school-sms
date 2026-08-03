<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Teacher extends Model
{
    use SoftDeletes;
 
    protected $fillable = ['user_id', 'staff_no', 'qualification'];
 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    public function subjectAssignments(): HasMany
    {
        return $this->hasMany(TeacherSubjectClass::class);
    }
 
    public function classTeacherAssignments(): HasMany
    {
        return $this->hasMany(ClassTeacher::class);
    }
}
 
