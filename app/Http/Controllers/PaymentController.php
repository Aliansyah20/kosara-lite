<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function my(Request $request)
    {
        $payments = Payment::with('contract.room.kos')
            ->whereHas('contract', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()->paginate(10);

        $myContracts = Contract::with('room.kos')
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->get();

        return view('payments.my', compact('payments', 'myContracts'));
    }

    /** Penghuni mencatat pembayaran untuk kontrak miliknya (status pending). */
    public function store(Request $request)
    {
        $data = $request->validate([
            'contract_id' => ['required', 'exists:contracts,id'],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'payment_method' => ['required', 'in:tunai,transfer,qris,e_wallet'],
            'paid_at' => ['nullable', 'date'],
            'proof_note' => ['nullable', 'string', 'max:255'],
        ], [
            'contract_id.required' => 'Kontrak wajib dipilih.',
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount.min' => 'Jumlah pembayaran minimal 1.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        $contract = Contract::findOrFail($data['contract_id']);

        // hanya pemilik kontrak atau admin yang boleh mencatat pembayaran
        if ($contract->user_id !== auth()->id() && ! auth()->user()->isAdmin()) {
            abort(403);
        }

        Payment::create([...$data, 'status' => 'pending', 'created_by' => auth()->id()]);

        return back()->with('success', 'Pembayaran tercatat, menunggu verifikasi admin.');
    }
}
