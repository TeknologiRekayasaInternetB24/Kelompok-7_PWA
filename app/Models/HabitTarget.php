<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HabitTarget extends Model
{
    protected $guarded = [];
    protected $casts = ['effective_from' => 'date'];

    public function habit(): BelongsTo { return $this->belongsTo(Habit::class); }
}
