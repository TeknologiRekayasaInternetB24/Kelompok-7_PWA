<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Models\DutySchedule;
use App\Support\Asrama\Wib;
use Illuminate\Http\Request;

/**
 * Verifikasi piket: skema belum punya status/alasan verifikasi (lihat AUDIT.md).
 * Halaman hanya menampilkan laporan masuk + foto bukti; aksi setuju/tolak dinonaktifkan.
 */
class VerifyController extends Controller
{
    public function index(Request $request)
    {
        $date = Wib::parse($request->query('tanggal'));
        $q = DutySchedule::with(['resident.room', 'task', 'photos'])->whereDate('duty_date', $date->toDateString())->orderBy('id');
        if (in_array($request->query('status'), ['dijadwalkan', 'selesai', 'terlewat'], true)) {
            $q->where('status', $request->query('status'));
        }

        return view('asrama.spv.verifikasi', ['date' => $date, 'reports' => $q->paginate(15)->withQueryString()]);
    }
}
