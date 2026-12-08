<?php

namespace App\Filament\Widgets;

use App\Models\{DutySchedule, HabitLog, Resident};
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AsramaStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $today  = today();
        $aktif  = Resident::active()->count();
        $sudah  = HabitLog::whereDate('log_date', $today)->distinct('resident_id')->count('resident_id');
        $piket  = DutySchedule::whereDate('duty_date', $today);
        $selesai = (clone $piket)->where('status', 'selesai')->count();

        return [
            Stat::make('Penghuni aktif', $aktif),
            Stat::make('Sudah isi amal yaumi hari ini', "$sudah / $aktif")
                ->color($sudah >= $aktif ? 'success' : 'warning'),
            Stat::make('Piket hari ini selesai', $selesai . ' / ' . $piket->count())
                ->color('info'),
        ];
    }
}
