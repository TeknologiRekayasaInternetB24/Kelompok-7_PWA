<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Read-only, memetakan VIEW v_habit_weekly_progress (tidak punya kolom id). */
class HabitWeeklyProgress extends Model
{
    protected $table = 'v_habit_weekly_progress';
    public $timestamps = false;
    protected $guarded = [];

    public function getKey()
    {
        return $this->resident_id . '-' . $this->habit_id . '-' . $this->week_start;
    }
}
