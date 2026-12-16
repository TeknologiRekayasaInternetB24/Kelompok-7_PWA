<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    protected $guarded = [];

    protected $casts = ['captured_at' => 'datetime'];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(DutySubmission::class, 'duty_submission_id');
    }

    public function photoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }
}
