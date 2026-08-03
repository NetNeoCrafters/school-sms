<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateTemplate extends Model
{
    protected $fillable = [
        'name', 'type', 'image_path', 'image_width', 'image_height', 'fields', 'is_active',
    ];

    protected $casts = [
        'fields' => 'array',
        'is_active' => 'boolean',
    ];

    public function generatedCertificates(): HasMany
    {
        return $this->hasMany(GeneratedCertificate::class);
    }
}
