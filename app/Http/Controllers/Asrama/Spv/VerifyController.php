<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Models\DutySchedule;
use App\Support\Asrama\Wib;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifyController extends Controller
{
    public function index(Request $request): View
    {
        $date = Wib::parse($request->query('tanggal'));
        $status = (string) $request->query('status', '');

        $q = DutySchedule::with(['resident.room', 'task', 'photos', 'verifier', 'submissions.photos', 'submissions.verifier'])
            ->whereDate('duty_date', $date->toDateString())
            ->orderBy('id');

        if ($status === 'menunggu') {
            $q->pendingVerification();
        } elseif ($status === 'disetujui') {
            $q->where('verification_status', 'disetujui');
        } elseif ($status === 'ditolak') {
            $q->where(function ($sub): void {
                $sub->where('verification_status', 'ditolak')
                    ->orWhereHas('submissions', fn ($sq) => $sq->where('verification_status', 'ditolak'));
            });
        } elseif ($status === 'dijadwalkan') {
            $q->where('status', 'dijadwalkan')->whereNull('verification_status');
        } elseif (in_array($status, ['selesai', 'terlewat'], true)) {
            $q->where('status', $status);
        }

        return view('asrama.spv.verifikasi', [
            'date' => $date,
            'reports' => $q->paginate(15)->withQueryString(),
            'pendingTotal' => DutySchedule::pendingVerification()->count(),
        ]);
    }

    public function approve(Request $request, DutySchedule $schedule): RedirectResponse
    {
        if ($schedule->isVerified()) {
            return back()->with('error', 'Laporan piket ini sudah diverifikasi dan tidak dapat diubah lagi.');
        }

        $data = $request->validate([
            'verification_note' => ['nullable', 'string', 'max:255'],
        ]);

        $note = isset($data['verification_note']) && trim($data['verification_note']) !== ''
            ? trim($data['verification_note'])
            : null;

        DB::transaction(function () use ($schedule, $note): void {
            $now = now();
            $schedule->update([
                'status' => 'selesai',
                'completed_at' => $schedule->completed_at ?? $now,
                'verification_status' => 'disetujui',
                'verified_by' => auth()->id(),
                'verified_at' => $now,
                'verification_note' => $note,
            ]);

            $this->syncLatestSubmission($schedule, 'disetujui', $note, $now);
        });

        return back()->with('toast', 'Laporan piket '.$schedule->resident->full_name.' disetujui.');
    }

    public function reject(Request $request, DutySchedule $schedule): RedirectResponse
    {
        if ($schedule->isVerified()) {
            return back()->with('error', 'Laporan piket ini sudah diverifikasi dan tidak dapat diubah lagi.');
        }

        $data = $request->validate([
            'verification_note' => ['required', 'string', 'max:255'],
        ], [
            'verification_note.required' => 'Alasan penolakan wajib diisi.',
            'verification_note.max' => 'Alasan penolakan maksimal 255 karakter.',
        ]);

        $note = trim($data['verification_note']);

        DB::transaction(function () use ($schedule, $note): void {
            $now = now();
            $schedule->update([
                'verification_status' => 'ditolak',
                'verified_by' => auth()->id(),
                'verified_at' => $now,
                'verification_note' => $note,
            ]);

            $this->syncLatestSubmission($schedule, 'ditolak', $note, $now);
        });

        return back()->with('toast', 'Laporan piket '.$schedule->resident->full_name.' ditolak.');
    }

    private function syncLatestSubmission(DutySchedule $schedule, string $status, ?string $note, $now): void
    {
        $submission = $schedule->submissions()->reorder()->orderByDesc('attempt')->first();

        if (! $submission) {
            $submission = $schedule->submissions()->create([
                'attempt' => 1,
                'submitted_at' => $schedule->completed_at ?? $now,
                'report_note' => $schedule->report_note,
                'verification_status' => $status,
                'verified_by' => auth()->id(),
                'verified_at' => $now,
                'verification_note' => $note,
            ]);
            $schedule->photos()->whereNull('duty_submission_id')->update(['duty_submission_id' => $submission->id]);

            return;
        }

        $submission->update([
            'verification_status' => $status,
            'verified_by' => auth()->id(),
            'verified_at' => $now,
            'verification_note' => $note,
        ]);
    }
}
