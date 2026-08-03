<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class SchoolClass extends Model
{
    protected $table = 'school_classes';
 
    protected $fillable = ['name', 'level_order'];
 
    public function streams(): HasMany
    {
        return $this->hasMany(Stream::class);
    }
 
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
 
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'school_class_subject');
    }
}
 
