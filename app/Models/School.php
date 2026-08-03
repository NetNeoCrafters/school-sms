<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class School extends Model
{
    protected $fillable = [
        'name', 'logo_path', 'stamp_path', 'address', 'phone', 'email', 'default_theme',
    ];
}
 
