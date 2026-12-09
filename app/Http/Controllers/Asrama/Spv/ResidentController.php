<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asrama\ResidentRequest;
use App\Models\PasswordResetRequest;
use App\Models\Resident;
use App\Models\Room;
use App\Models\User;
use App\Support\Asrama\Wib;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $q = Resident::with(['room', 'user'])->orderBy('full_name');
        if ($s = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('full_name', 'like', "%$s%")->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%$s%")));
        }
        if (in_array($request->query('status'), ['aktif', 'keluar'], true)) {
            $q->where('status', $request->query('status'));
        }
        if ($room = $request->query('kamar')) {
            $q->where('room_id', $room);
        }

        return view('asrama.spv.penghuni', [
            'residents' => $q->paginate(12)->withQueryString(),
            'rooms' => Room::orderBy('room_number')->get(),
            'resetRequests' => PasswordResetRequest::pending()->with(['user.resident.room'])->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('asrama.spv.penghuni-form', ['resident' => null, 'rooms' => Room::orderBy('room_number')->get()]);
    }

    public function store(ResidentRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->full_name, 'username' => $request->username, 'email' => $request->email,
                'password' => $request->password, 'role' => 'penghuni', 'is_active' => true,
            ]);
            Resident::create($request->safe()->only(['room_id', 'full_name', 'origin_city', 'campus', 'study_program', 'batch_year', 'move_in_date', 'study_end_date'])
                + ['user_id' => $user->id, 'status' => 'aktif']);
        });

        return redirect()->route('spv.penghuni')->with('toast', 'Penghuni ditambahkan.');
    }

    public function edit(Resident $resident)
    {
        return view('asrama.spv.penghuni-form', ['resident' => $resident->load('user'), 'rooms' => Room::orderBy('room_number')->get()]);
    }

    public function update(ResidentRequest $request, Resident $resident)
    {
        DB::transaction(function () use ($request, $resident) {
            $resident->update($request->safe()->only(['room_id', 'full_name', 'origin_city', 'campus', 'study_program', 'batch_year', 'move_in_date', 'study_end_date']));
            $resident->user->update([
                'name' => $request->full_name,
                'username' => $request->username,
                'email' => $request->email,
            ]);
        });

        return redirect()->route('spv.penghuni')->with('toast', 'Data penghuni diperbarui.');
    }

    public function resolveReset(Request $request, PasswordResetRequest $resetRequest)
    {
        abort_unless($resetRequest->status === 'pending' && $resetRequest->user?->role === 'penghuni', 404);

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:100'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($resetRequest, $data): void {
            $resetRequest->user->update(['password' => $data['password']]);
            $resetRequest->update([
                'status' => 'selesai',
                'handled_by' => auth()->id(),
                'handled_at' => now(),
            ]);
        });

        return back()->with('toast', 'Kata sandi '.$resetRequest->user->name.' berhasil direset.');
    }

    public function dismissReset(PasswordResetRequest $resetRequest)
    {
        abort_unless($resetRequest->status === 'pending', 404);

        $resetRequest->update([
            'status' => 'ditolak',
            'handled_by' => auth()->id(),
            'handled_at' => now(),
        ]);

        return back()->with('toast', 'Permintaan reset kata sandi ditutup.');
    }

    /** Nonaktifkan (lulus/keluar) atau aktifkan kembali. Data riwayat tidak dihapus. */
    public function toggle(Resident $resident)
    {
        $keluar = $resident->status === 'aktif';
        DB::transaction(function () use ($resident, $keluar) {
            $resident->update(['status' => $keluar ? 'keluar' : 'aktif', 'move_out_date' => $keluar ? Wib::today()->toDateString() : null]);
            $resident->user->update(['is_active' => ! $keluar]);
        });

        return back()->with('toast', $keluar ? 'Penghuni dinonaktifkan (riwayat tetap tersimpan).' : 'Penghuni diaktifkan kembali.');
    }
}
