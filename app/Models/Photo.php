<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, MorphTo};
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    protected $guarded = [];
    protected $casts = ['captured_at' => 'datetime'];

    public function resident(): BelongsTo { return $this->belongsTo(Resident::class); }
    public function photoable(): MorphTo { return $this->morphTo(); }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }
}
