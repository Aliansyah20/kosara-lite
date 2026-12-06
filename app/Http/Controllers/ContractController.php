<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ContractController extends Controller
{
    public function create(Room $room)
    {
        $room->load('kos');

        return view('contracts.create', compact('room'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'renter_name' => ['required', 'string', 'min:3', 'max:100'],
            'renter_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{6,30}$/'],
            'renter_email' => ['nullable', 'email', 'max:150'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:36'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'room_id.required' => 'Kamar wajib dipilih.',
            'renter_name.required' => 'Nama penyewa wajib diisi.',
            'renter_name.min' => 'Nama penyewa minimal 3 karakter.',
            'renter_phone.required' => 'Nomor telepon wajib diisi.',
            'renter_phone.regex' => 'Nomor telepon tidak valid.',
            'renter_email.email' => 'Format email tidak valid.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'duration_months.required' => 'Durasi sewa wajib diisi.',
            'duration_months.integer' => 'Durasi harus berupa angka.',
            'duration_months.min' => 'Durasi minimal 1 bulan.',
            'duration_months.max' => 'Durasi maksimal 36 bulan.',
        ]);

        $room = Room::with('kos')->findOrFail($data['room_id']);

        if (! $room->is_available) {
            return back()->withInput()->withErrors(['room_id' => 'Kamar ini sudah terisi.']);
        }

        $start = Carbon::parse($data['start_date']);
        $end = (clone $start)->addMonths($data['duration_months']);
        $total = $room->price_monthly * $data['duration_months'];

        $contract = Contract::create([
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'renter_name' => $data['renter_name'],
            'renter_phone' => $data['renter_phone'],
            'renter_email' => $data['renter_email'] ?? (auth()->user()->email ?? null),
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'duration_months' => $data['duration_months'],
            'total_price' => $total,
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('my.contracts')->with('success', 'Permintaan sewa berhasil dikirim. Menunggu persetujuan admin. Nomor kontrak #'.$contract->id.'.');
    }

    public function my(Request $request)
    {
        $contracts = Contract::with('room.kos', 'payments')
            ->where('user_id', auth()->id())
            ->latest()->paginate(10);

        return view('contracts.my', compact('contracts'));
    }
}
