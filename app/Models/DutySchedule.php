<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, MorphMany};

class DutySchedule extends Model
{
    protected $guarded = [];
    protected $casts = ['duty_date' => 'date', 'completed_at' => 'datetime'];

    public function resident(): BelongsTo { return $this->belongsTo(Resident::class); }
    public function task(): BelongsTo { return $this->belongsTo(DutyTask::class, 'duty_task_id'); }

    // Bukti foto piket (HANYA piket yang memakai tabel photos)
    public function photos(): MorphMany { return $this->morphMany(Photo::class, 'photoable'); }
}
