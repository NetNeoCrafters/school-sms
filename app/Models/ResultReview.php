<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class ResultReview extends Model
{
    protected $fillable = ['result_id', 'reviewed_by', 'comment', 'status'];
 
    public function result(): BelongsTo
    {
        return $this->belongsTo(Result::class);
    }
 
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
 
