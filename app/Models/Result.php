<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Result extends Model
{
    protected $fillable = [
        'student_id', 'term_id', 'total', 'average', 'position', 'grade', 'remarks', 'status', 'published_at',
    ];
 
    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }
 
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
 
    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }
 
    public function reviews(): HasMany
    {
        return $this->hasMany(ResultReview::class);
    }
 
    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }
}
 
