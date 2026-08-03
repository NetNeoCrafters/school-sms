<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;
 
    protected $fillable = [
        'role_id', 'name', 'email', 'phone', 'password', 'status', 'theme_preference',
    ];
 
    protected $hidden = [
        'password', 'remember_token',
    ];
 
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
 
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
 
    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }
 
    public function guardianProfile(): HasOne
    {
        return $this->hasOne(Guardian::class);
    }
 
    public function hasRole(string $roleName): bool
    {
        return $this->role && $this->role->name === $roleName;
    }
 
    public function hasPermission(string $permissionName): bool
    {
        return $this->role
            ? $this->role->permissions()->where('name', $permissionName)->exists()
            : false;
    }
}
 
