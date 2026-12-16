<?php

namespace App\Http\Controllers\Asrama\Penghuni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asrama\UploadBuktiRequest;
use App\Models\DutySchedule;
use App\Models\DutyTask;
use App\Models\Photo;
use App\Models\PhotoCaptureToken;
use App\Support\Asrama\Wib;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PiketController extends Controller
{
    private function canSubmit(?DutySchedule $schedule): bool
    {
        return $schedule !== null && ($schedule->status === 'dijadwalkan' || $schedule->verification_status === 'ditolak');
    }

    private function todaySchedule($resident): ?DutySchedule
    {
        if (! $resident) {
            return null;
        }

        return DutySchedule::with(['task', 'verifier', 'submissions'])->where('resident_id', $resident->id)
            ->whereDate('duty_date', Wib::today()->toDateString())->orderBy('id')->get()
            ->sortBy(fn (DutySchedule $s): int => $this->canSubmit($s) ? 0 : 1)->first();
    }

    public function index()
    {
        $resident = auth()->user()->resident;
        $today = Wib::today();

        $upcoming = $resident ? DutySchedule::with('task')->where('resident_id', $resident->id)
            ->whereDate('duty_date', '>=', $today->toDateString())->whereDate('duty_date', '<=', $today->copy()->addDays(21)->toDateString())
            ->orderBy('duty_date')->get() : collect();
        $history = $resident ? DutySchedule::with(['task', 'photos', 'verifier', 'submissions.photos', 'submissions.verifier'])->where('resident_id', $resident->id)
            ->whereDate('duty_date', '<=', $today->toDateString())->orderByDesc('duty_date')->limit(30)->get() : collect();

        return view('asrama.penghuni.piket', [
            'resident' => $resident, 'today' => $today, 'upcoming' => $upcoming, 'history' => $history,
            'todaySchedule' => $this->todaySchedule($resident),
            'tasks' => DutyTask::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /** Terbitkan token sekali pakai (satu per foto), berlaku 2 menit. */
    public function tokens(Request $request)
    {
        $resident = auth()->user()->resident;
        $schedule = $this->todaySchedule($resident);
        abort_unless($this->canSubmit($schedule), 403, 'Anda tidak terjadwal piket hari ini.');

        $n = max(2, min(4, (int) $request->input('count', 2)));
        $tokens = [];
        for ($i = 0; $i < $n; $i++) {
            $t = Str::random(64);
            PhotoCaptureToken::create(['resident_id' => $resident->id, 'token' => $t, 'expires_at' => now()->addMinutes(2)]);
            $tokens[] = $t;
        }

        return response()->json(['tokens' => $tokens]);
    }

    public function store(UploadBuktiRequest $request)
    {
        $resident = auth()->user()->resident;
        $schedule = $this->todaySchedule($resident);
        if (! $this->canSubmit($schedule)) {
            return response()->json(['message' => 'Anda tidak terjadwal piket hari ini atau laporan sudah dikirim.'], 403);
        }

        $files = array_values($request->file('photos'));
        $tokenStrs = array_values($request->input('tokens'));
        if (count($files) !== count($tokenStrs)) {
            return response()->json(['message' => 'Jumlah foto dan token tidak sama.'], 422);
        }

        try {
            DB::transaction(function () use ($files, $tokenStrs, $resident, $schedule, $request): void {
                $now = now();
                $note = $request->filled('note') ? trim((string) $request->input('note')) : null;

                $maxAttempt = (int) $schedule->submissions()->max('attempt');
                if ($maxAttempt === 0 && $schedule->verification_status === 'ditolak') {
                    $legacySub = $schedule->submissions()->create([
                        'attempt' => 1,
                        'submitted_at' => $schedule->completed_at ?? $schedule->created_at ?? $now,
                        'report_note' => $schedule->report_note,
                        'verification_status' => 'ditolak',
                        'verified_by' => $schedule->verified_by,
                        'verified_at' => $schedule->verified_at,
                        'verification_note' => $schedule->verification_note,
                    ]);
                    $schedule->photos()->whereNull('duty_submission_id')->update(['duty_submission_id' => $legacySub->id]);
                    $maxAttempt = 1;
                }

                $submission = $schedule->submissions()->create([
                    'attempt' => $maxAttempt + 1,
                    'submitted_at' => $now,
                    'report_note' => $note,
                    'verification_status' => 'menunggu',
                ]);

                foreach ($files as $i => $file) {
                    $token = PhotoCaptureToken::where('token', $tokenStrs[$i])->where('resident_id', $resident->id)
                        ->whereNull('used_at')->where('expires_at', '>', $now)->lockForUpdate()->first();
                    if (! $token) {
                        throw new \DomainException('Sesi kamera kedaluwarsa. Ambil ulang foto.');
                    }
                    $sha = hash_file('sha256', $file->getRealPath());
                    if (Photo::where('sha256', $sha)->exists()) {
                        throw new \DomainException('Foto yang sama sudah pernah diunggah.');
                    }
                    $path = Storage::disk('public')->putFile('piket/'.Wib::today()->format('Y/m'), $file);
                    Photo::create([
                        'resident_id' => $resident->id,
                        'photoable_type' => DutySchedule::class,
                        'photoable_id' => $schedule->id,
                        'duty_submission_id' => $submission->id,
                        'capture_token_id' => $token->id,
                        'disk' => 'public',
                        'path' => $path,
                        'mime_type' => 'image/jpeg',
                        'size_bytes' => $file->getSize(),
                        'sha256' => $sha,
                        'capture_source' => 'camera',
                        'captured_at' => $now,
                        'latitude' => $request->lat,
                        'longitude' => $request->lng,
                        'device_info' => Str::limit((string) $request->userAgent(), 250, ''),
                    ]);
                    $token->update(['used_at' => $now]);
                }

                $schedule->update([
                    'status' => 'selesai',
                    'completed_at' => $now,
                    'report_note' => $note,
                    'verification_status' => 'menunggu',
                    'verified_by' => null,
                    'verified_at' => null,
                    'verification_note' => null,
                ]);
            });
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Laporan piket terkirim.', 'redirect' => route('app.piket')]);
    }
}
