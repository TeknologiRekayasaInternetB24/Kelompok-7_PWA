<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Resident extends Model
{
    protected $guarded = [];
    protected $casts = ['move_in_date' => 'date', 'study_end_date' => 'date', 'move_out_date' => 'date'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function room(): BelongsTo { return $this->belongsTo(Room::class); }
    public function habitLogs(): HasMany { return $this->hasMany(HabitLog::class); }
    public function dutySchedules(): HasMany { return $this->hasMany(DutySchedule::class); }
    public function activityParticipations(): HasMany { return $this->hasMany(ActivityParticipant::class); }

    public function scopeActive($q) { return $q->where('status', 'aktif'); }
}
