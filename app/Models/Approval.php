<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class Approval extends Model
{
    protected $fillable = ['result_id', 'approver_id', 'level', 'status', 'comment'];
 
    public function result(): BelongsTo
    {
        return $this->belongsTo(Result::class);
    }
 
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
 
