<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DutySubmission extends Model
{
    protected $guarded = [];

    protected $casts = [
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(DutySchedule::class, 'duty_schedule_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class, 'duty_submission_id');
    }

    public function verificationLabel(): string
    {
        return match ($this->verification_status) {
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            default => 'Menunggu Verifikasi',
        };
    }

    public function verificationTone(): string
    {
        return match ($this->verification_status) {
            'disetujui' => 'ok',
            'ditolak' => 'bad',
            default => 'warn',
        };
    }
}
