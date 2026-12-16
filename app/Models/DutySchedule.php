<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class DutySchedule extends Model
{
    protected $guarded = [];

    protected $casts = [
        'duty_date' => 'date',
        'completed_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(DutyTask::class, 'duty_task_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Bukti foto piket (HANYA piket yang memakai tabel photos)
    public function photos(): MorphMany
    {
        return $this->morphMany(Photo::class, 'photoable');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(DutySubmission::class, 'duty_schedule_id')->orderBy('attempt');
    }

    public function scopePendingVerification(Builder $query): Builder
    {
        return $query->where('status', 'selesai')
            ->where(function (Builder $q): void {
                $q->whereNull('verification_status')
                    ->orWhere('verification_status', 'menunggu');
            });
    }

    public function isVerified(): bool
    {
        return in_array($this->verification_status, ['disetujui', 'ditolak'], true);
    }

    public function effectiveVerificationStatus(): ?string
    {
        if (in_array($this->verification_status, ['disetujui', 'ditolak', 'menunggu'], true)) {
            return $this->verification_status;
        }

        if ($this->status === 'selesai') {
            return 'menunggu';
        }

        return null;
    }

    public function verificationLabel(): string
    {
        return match ($this->effectiveVerificationStatus()) {
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'menunggu' => 'Menunggu Verifikasi',
            default => $this->status === 'terlewat' ? 'Terlewat' : 'Belum Lapor',
        };
    }

    public function verificationTone(): string
    {
        return match ($this->effectiveVerificationStatus()) {
            'disetujui' => 'ok',
            'ditolak' => 'bad',
            'menunggu' => 'warn',
            default => $this->status === 'terlewat' ? 'bad' : 'neutral',
        };
    }
}
