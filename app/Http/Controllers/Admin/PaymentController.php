<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('contract.room.kos', 'contract.user');

        if ($request->filled('status') && in_array($request->status, ['pending', 'verified', 'rejected'])) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->paginate(12)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $contracts = Contract::with('room.kos')
            ->whereIn('status', ['approved', 'pending'])
            ->orderByDesc('id')->get();
        $selectedContract = $request->filled('contract_id') ? Contract::with('room.kos')->find($request->contract_id) : null;

        return view('admin.payments.create', compact('contracts', 'selectedContract'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = auth()->id();
        Payment::create($data);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function edit(Payment $payment)
    {
        $contracts = Contract::with('room.kos')->orderByDesc('id')->get();

        return view('admin.payments.edit', compact('payment', 'contracts'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $this->validated($request);
        $payment->update($data);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil dihapus.');
    }

    public function verify(Payment $payment)
    {
        $payment->update(['status' => 'verified']);

        return back()->with('success', 'Pembayaran diverifikasi.');
    }

    public function reject(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);

        return back()->with('success', 'Pembayaran ditolak.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'contract_id' => ['required', 'exists:contracts,id'],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'payment_method' => ['required', 'in:tunai,transfer,qris,e_wallet'],
            'paid_at' => ['nullable', 'date'],
            'proof_note' => ['nullable', 'string', 'max:255'],
        ], [
            'contract_id.required' => 'Kontrak wajib dipilih.',
            'contract_id.exists' => 'Kontrak tidak ditemukan.',
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount.min' => 'Jumlah pembayaran minimal 1.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'paid_at.date' => 'Tanggal bayar tidak valid.',
        ]);
    }
}
