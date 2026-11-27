<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $guarded = [];
    protected $casts = ['is_under_maintenance' => 'boolean'];

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }

    public function activeResidents(): HasMany
    {
        return $this->residents()->where('status', 'aktif');
    }

    // Ketersediaan dihitung otomatis: kapasitas - penghuni aktif
    public function getAvailabilityAttribute(): string
    {
        if ($this->is_under_maintenance) return 'perbaikan';
        return $this->activeResidents()->count() >= $this->capacity ? 'penuh' : 'tersedia';
    }
}
