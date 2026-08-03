<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
 
class Guardian extends Model
{
    protected $fillable = ['user_id', 'name', 'phone', 'email', 'relationship'];
 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    // Multiple-children support: a guardian can be linked to many students
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'guardian_student')
            ->withPivot('is_primary_contact');
    }
}
 
