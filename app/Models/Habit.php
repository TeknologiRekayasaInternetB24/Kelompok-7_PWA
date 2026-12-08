<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habit extends Model
{
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];

    public function targets(): HasMany { return $this->hasMany(HabitTarget::class); }
    public function logs(): HasMany { return $this->hasMany(HabitLog::class); }
}
