<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Certificate extends Model
{
    protected $fillable = [
        'student_id',
        'institute_id',
        'issued_by_user_id',
        'certificate_code',
        'verification_token',
        'certificate_title',
        'graduation_year',
        'issue_date',
        'status',
        'source_type',
        'pdf_path',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'revoked_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function institute(): BelongsTo
    {
        return $this->belongsTo(Institute::class);
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_user_id');
    }

    public function verificationLogs(): HasMany
    {
        return $this->hasMany(VerificationLog::class);
    }
}

