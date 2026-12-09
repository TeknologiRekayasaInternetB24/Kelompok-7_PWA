<?php

namespace App\Http\Controllers\Asrama\Spv;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asrama\RoomRequest;
use App\Models\Resident;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::with(['activeResidents' => fn ($q) => $q->orderBy('full_name')])
            ->orderBy('room_number')
            ->get();

        $unassignedResidents = Resident::active()
            ->whereNull('room_id')
            ->orderBy('full_name')
            ->get();

        return view('asrama.spv.kamar', [
            'rooms' => $rooms,
            'unassignedResidents' => $unassignedResidents,
        ]);
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $room->update([
            'capacity' => (int) $request->validated('capacity'),
            'is_under_maintenance' => $request->boolean('is_under_maintenance'),
            'notes' => $request->validated('notes'),
        ]);

        return back()->with('toast', 'Kamar '.$room->room_number.' berhasil diperbarui.');
    }

    public function assignResident(Request $request, Room $room): RedirectResponse
    {
        $data = $request->validate([
            'resident_id' => ['required', 'exists:residents,id'],
        ], [
            'resident_id.required' => 'Pilih penghuni yang ingin ditempatkan.',
        ]);

        if ($room->is_under_maintenance) {
            return back()->with('error', 'Kamar '.$room->room_number.' sedang dalam perbaikan dan tidak dapat ditempati.');
        }

        if ($room->activeResidents()->count() >= $room->capacity) {
            return back()->with('error', 'Kamar '.$room->room_number.' sudah penuh (kapasitas '.$room->capacity.' orang).');
        }

        $resident = Resident::findOrFail($data['resident_id']);
        $resident->update(['room_id' => $room->id]);

        return back()->with('toast', $resident->full_name.' ditempatkan di Kamar '.$room->room_number.'.');
    }

    public function removeResident(Room $room, Resident $resident): RedirectResponse
    {
        abort_unless((int) $resident->room_id === (int) $room->id, 404);

        $resident->update(['room_id' => null]);

        return back()->with('toast', $resident->full_name.' dikeluarkan dari Kamar '.$room->room_number.'.');
    }
}
