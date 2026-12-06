<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Kos $kos)
    {
        $rooms = $kos->rooms()->orderBy('room_number')->paginate(15);

        return view('admin.rooms.index', compact('kos', 'rooms'));
    }

    public function create(Kos $kos)
    {
        return view('admin.rooms.create', compact('kos'));
    }

    public function store(Request $request, Kos $kos)
    {
        $data = $this->validated($request, $kos);
        $data['kos_id'] = $kos->id;
        $data['is_available'] = $request->boolean('is_available', true);
        $kos->rooms()->create($data);

        return redirect()->route('admin.kos.rooms.index', $kos)->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Kos $kos, Room $room)
    {
        abort_if($room->kos_id !== $kos->id, 404);

        return view('admin.rooms.edit', compact('kos', 'room'));
    }

    public function update(Request $request, Kos $kos, Room $room)
    {
        abort_if($room->kos_id !== $kos->id, 404);
        $data = $this->validated($request, $kos, $room->id);
        $data['is_available'] = $request->boolean('is_available');
        $room->update($data);

        return redirect()->route('admin.kos.rooms.index', $kos)->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Kos $kos, Room $room)
    {
        abort_if($room->kos_id !== $kos->id, 404);
        $room->delete();

        return redirect()->route('admin.kos.rooms.index', $kos)->with('success', 'Kamar berhasil dihapus.');
    }

    private function validated(Request $request, Kos $kos, ?int $ignoreRoomId = null): array
    {
        $validated = $request->validate([
            'room_number' => [
                'required', 'string', 'max:20',
                Rule::unique('rooms', 'room_number')->where('kos_id', $kos->id)->ignore($ignoreRoomId),
            ],
            'size' => ['nullable', 'string', 'max:30'],
            'price_monthly' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'facilities' => ['nullable', 'string', 'max:1000'],
            'is_available' => ['nullable', 'boolean'],
        ], [
            'room_number.required' => 'Nomor kamar wajib diisi.',
            'room_number.unique' => 'Nomor kamar sudah ada di kos ini.',
            'price_monthly.required' => 'Harga sewa wajib diisi.',
            'price_monthly.numeric' => 'Harga sewa harus berupa angka.',
            'price_monthly.min' => 'Harga sewa tidak boleh negatif.',
        ]);

        $facilities = array_filter(array_map('trim', explode(',', $validated['facilities'] ?? '')));
        $validated['facilities'] = json_encode(array_values($facilities));

        return $validated;
    }
}
