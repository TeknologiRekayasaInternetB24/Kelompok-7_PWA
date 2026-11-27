<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Activity extends Model
{
    protected $guarded = [];
    protected $casts = ['activity_date' => 'date', 'week_start' => 'date'];

    protected static function booted(): void
    {
        static::saving(function (Activity $a) {
            $a->week_start = $a->activity_date->copy()->startOfWeek(Carbon::MONDAY);
        });
    }

    public function participants(): HasMany { return $this->hasMany(ActivityParticipant::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
