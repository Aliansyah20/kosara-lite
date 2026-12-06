@php
    $c = $contract ?? null;
    $rooms = $rooms ?? collect();
    $users = $users ?? collect();
    $selectedRoom = $selectedRoom ?? null;
@endphp

<div class="mb-3">
    <label for="room_id" class="form-label fw-semibold">Kamar <span class="required-mark">*</span></label>
    <select id="room_id" name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
        <option value="">— Pilih kamar —</option>
        @foreach($rooms as $room)
            @php $label = ($room->kos->name ?? 'Kos') . ' · Kamar ' . $room->room_number . ' · Rp ' . number_format($room->price_monthly,0,',','.') . '/bln' . ($room->is_available ? '' : ' (terisi)'); @endphp
            <option value="{{ $room->id }}" @selected(old('room_id', $c->room_id ?? optional($selectedRoom)->id) == $room->id)>{{ $label }}</option>
        @endforeach
    </select>
    @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

@if($users->isNotEmpty())
<div class="mb-3">
    <label for="user_id" class="form-label fw-semibold">Akun Penghuni <span class="text-muted small">(opsional)</span></label>
    <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
        <option value="">— Tanpa akun —</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}" @selected(old('user_id', $c->user_id ?? null) == $user->id)>{{ $user->name }} ({{ $user->username }})</option>
        @endforeach
    </select>
    @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@endif

<div class="mb-3">
    <label for="renter_name" class="form-label fw-semibold">Nama Penyewa <span class="required-mark">*</span></label>
    <input type="text" id="renter_name" name="renter_name" value="{{ old('renter_name', $c->renter_name ?? '') }}" class="form-control @error('renter_name') is-invalid @enderror" required minlength="3" maxlength="100">
    @error('renter_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label for="renter_phone" class="form-label fw-semibold">No. Telepon <span class="required-mark">*</span></label>
        <input type="tel" id="renter_phone" name="renter_phone" value="{{ old('renter_phone', $c->renter_phone ?? '') }}" class="form-control @error('renter_phone') is-invalid @enderror" required maxlength="30" pattern="[0-9+\-\s]{6,30}">
        @error('renter_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="renter_email" class="form-label fw-semibold">Email</label>
        <input type="email" id="renter_email" name="renter_email" value="{{ old('renter_email', $c->renter_email ?? '') }}" class="form-control @error('renter_email') is-invalid @enderror" maxlength="150">
        @error('renter_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-5">
        <label for="start_date" class="form-label fw-semibold">Tanggal Mulai <span class="required-mark">*</span></label>
        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', optional($c->start_date)->format('Y-m-d') ?? date('Y-m-d')) }}" class="form-control @error('start_date') is-invalid @enderror" required>
        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="duration_months" class="form-label fw-semibold">Durasi (bln) <span class="required-mark">*</span></label>
        <input type="number" id="duration_months" name="duration_months" value="{{ old('duration_months', $c->duration_months ?? 1) }}" class="form-control @error('duration_months') is-invalid @enderror" required min="1" max="36" step="1">
        @error('duration_months')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3 mt-3">
    <label for="notes" class="form-label fw-semibold">Catatan</label>
    <textarea id="notes" name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2" maxlength="1000">{{ old('notes', $c->notes ?? '') }}</textarea>
    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
