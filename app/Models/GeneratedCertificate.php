<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneratedCertificate extends Model
{
    protected $fillable = [
        'certificate_template_id', 'student_id', 'academic_year_id', 'term_id',
        'type', 'file_path', 'meta', 'issued_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'issued_at' => 'datetime',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(CertificateTemplate::class, 'certificate_template_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
