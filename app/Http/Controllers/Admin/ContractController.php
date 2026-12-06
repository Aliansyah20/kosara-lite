<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        $query = Contract::with('room.kos', 'user', 'payments');

        if ($request->filled('status') && in_array($request->status, ['pending', 'approved', 'rejected', 'completed'])) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = trim($request->string('q'));
            $query->where(function ($w) use ($q) {
                $w->where('renter_name', 'like', "%{$q}%")
                    ->orWhere('renter_phone', 'like', "%{$q}%")
                    ->orWhere('renter_email', 'like', "%{$q}%");
            });
        }

        $contracts = $query->latest()->paginate(12)->withQueryString();

        return view('admin.contracts.index', compact('contracts'));
    }

    public function create(Request $request)
    {
        $rooms = Room::with('kos')->where('is_available', true)->orderBy('kos_id')->orderBy('room_number')->get();
        $users = User::where('role', '!=', 'admin')->orderBy('name')->get();
        $selectedRoom = $request->filled('room_id') ? Room::with('kos')->find($request->room_id) : null;

        return view('admin.contracts.create', compact('rooms', 'users', 'selectedRoom'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $room = Room::findOrFail($data['room_id']);

        $start = Carbon::parse($data['start_date']);
        $end = (clone $start)->addMonths($data['duration_months']);
        $total = $room->price_monthly * $data['duration_months'];

        $contract = Contract::create([
            ...$data,
            'end_date' => $end->toDateString(),
            'total_price' => $total,
            'status' => 'pending',
        ]);

        return redirect()->route('admin.contracts.show', $contract)->with('success', 'Kontrak berhasil dibuat.');
    }

    public function show(Contract $contract)
    {
        $contract->load('room.kos', 'user', 'payments');

        return view('admin.contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        $rooms = Room::with('kos')->orderBy('kos_id')->orderBy('room_number')->get();

        return view('admin.contracts.edit', compact('contract', 'rooms'));
    }

    public function update(Request $request, Contract $contract)
    {
        $data = $this->validated($request, true);
        $room = Room::findOrFail($data['room_id']);

        $start = Carbon::parse($data['start_date']);
        $end = (clone $start)->addMonths($data['duration_months']);
        $total = $room->price_monthly * $data['duration_months'];

        $contract->update([...$data, 'end_date' => $end->toDateString(), 'total_price' => $total]);

        return redirect()->route('admin.contracts.show', $contract)->with('success', 'Kontrak berhasil diperbarui.');
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();

        return redirect()->route('admin.contracts.index')->with('success', 'Kontrak berhasil dihapus.');
    }

    public function approve(Contract $contract)
    {
        $contract->update(['status' => 'approved']);
        $contract->room?->update(['is_available' => false]);

        return back()->with('success', 'Kontrak disetujui dan kamar ditandai terisi.');
    }

    public function reject(Contract $contract)
    {
        $contract->update(['status' => 'rejected']);
        $contract->room?->update(['is_available' => true]);

        return back()->with('success', 'Kontrak ditolak.');
    }

    public function complete(Contract $contract)
    {
        $contract->update(['status' => 'completed']);
        $contract->room?->update(['is_available' => true]);

        return back()->with('success', 'Kontrak ditandai selesai dan kamar kosong kembali.');
    }

    private function validated(Request $request, bool $isUpdate = false): array
    {
        return $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'renter_name' => ['required', 'string', 'min:3', 'max:100'],
            'renter_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{6,30}$/'],
            'renter_email' => ['nullable', 'email', 'max:150'],
            'start_date' => ['required', 'date', $isUpdate ? 'date' : 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:36'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'room_id.required' => 'Kamar wajib dipilih.',
            'room_id.exists' => 'Kamar tidak ditemukan.',
            'renter_name.required' => 'Nama penyewa wajib diisi.',
            'renter_name.min' => 'Nama penyewa minimal 3 karakter.',
            'renter_phone.required' => 'Nomor telepon penyewa wajib diisi.',
            'renter_phone.regex' => 'Nomor telepon tidak valid.',
            'renter_email.email' => 'Format email penyewa tidak valid.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'duration_months.required' => 'Durasi sewa wajib diisi.',
            'duration_months.integer' => 'Durasi harus berupa angka.',
            'duration_months.min' => 'Durasi minimal 1 bulan.',
            'duration_months.max' => 'Durasi maksimal 36 bulan.',
        ]);
    }
}
