<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Student extends Model
{
    use SoftDeletes;
 
    protected $fillable = [
        'user_id', 'admission_no', 'first_name', 'last_name', 'gender', 'date_of_birth',
        'school_class_id', 'stream_id', 'status', 'admission_date', 'medical_info', 'photo_path',
    ];
 
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
        ];
    }
 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }
 
    public function stream(): BelongsTo
    {
        return $this->belongsTo(Stream::class);
    }
 
    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class, 'guardian_student')
            ->withPivot('is_primary_contact');
    }
 
    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }
 
    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
 
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
 
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
 
