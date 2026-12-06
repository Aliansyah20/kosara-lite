@php
    $p = $payment ?? null;
    $contracts = $contracts ?? collect();
    $selectedContract = $selectedContract ?? null;
    $methodLabels = config('kosara.payment_methods');
@endphp

<div class="mb-3">
    <label for="contract_id" class="form-label fw-semibold">Kontrak <span class="required-mark">*</span></label>
    <select id="contract_id" name="contract_id" class="form-select @error('contract_id') is-invalid @enderror" required>
        <option value="">— Pilih kontrak —</option>
        @foreach($contracts as $c)
            <option value="{{ $c->id }}" @selected(old('contract_id', $p->contract_id ?? optional($selectedContract)->id) == $c->id)>
                #{{ $c->id }} {{ $c->renter_name }} · {{ $c->room->kos->name ?? '' }} Kamar {{ $c->room->room_number ?? '' }} · Rp {{ number_format($c->total_price,0,',','.') }}
            </option>
        @endforeach
    </select>
    @error('contract_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3">
    <div class="col-md-5">
        <label for="amount" class="form-label fw-semibold">Jumlah (Rp) <span class="required-mark">*</span></label>
        <input type="number" id="amount" name="amount" value="{{ old('amount', $p->amount ?? '') }}" class="form-control @error('amount') is-invalid @enderror" required min="1" step="1000">
        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="payment_method" class="form-label fw-semibold">Metode <span class="required-mark">*</span></label>
        <select id="payment_method" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
            @foreach($methodLabels as $val => $label)<option value="{{ $val }}" @selected(old('payment_method', $p->payment_method ?? 'transfer')==$val)>{{ $label }}</option>@endforeach
        </select>
        @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="paid_at" class="form-label fw-semibold">Tgl Bayar</label>
        <input type="date" id="paid_at" name="paid_at" value="{{ old('paid_at', optional($p->paid_at)->format('Y-m-d') ?? date('Y-m-d')) }}" class="form-control" max="{{ date('Y-m-d') }}">
    </div>
</div>

<div class="mb-3 mt-3">
    <label for="proof_note" class="form-label fw-semibold">Catatan / Bukti</label>
    <input type="text" id="proof_note" name="proof_note" value="{{ old('proof_note', $p->proof_note ?? '') }}" class="form-control" maxlength="255" placeholder="mis. ref transfer / nama pengirim">
</div>
