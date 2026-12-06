@php $r = $room ?? null; @endphp

<div class="row g-3">
    <div class="col-md-4">
        <label for="room_number" class="form-label fw-semibold">Nomor Kamar <span class="required-mark">*</span></label>
        <input type="text" id="room_number" name="room_number" value="{{ old('room_number', $r->room_number ?? '') }}"
               class="form-control @error('room_number') is-invalid @enderror" required maxlength="20" placeholder="mis. A1">
        @error('room_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="size" class="form-label fw-semibold">Ukuran</label>
        <input type="text" id="size" name="size" value="{{ old('size', $r->size ?? '') }}" class="form-control @error('size') is-invalid @enderror"
               maxlength="30" placeholder="3x4 m">
        @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="price_monthly" class="form-label fw-semibold">Harga / bulan (Rp) <span class="required-mark">*</span></label>
        <input type="number" id="price_monthly" name="price_monthly" value="{{ old('price_monthly', $r->price_monthly ?? '') }}"
               class="form-control @error('price_monthly') is-invalid @enderror" required min="0" step="1000" placeholder="1000000">
        @error('price_monthly')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3 mt-3">
    <label for="facilities" class="form-label fw-semibold">Fasilitas Kamar <span class="text-muted small">(pisahkan dengan koma)</span></label>
    <input type="text" id="facilities" name="facilities" value="{{ old('facilities', isset($r) ? implode(', ', $r->facilityList()) : '') }}"
           class="form-control @error('facilities') is-invalid @enderror" maxlength="1000" placeholder="AC, Kasur, Lemari, Kamar Mandi Dalam">
    @error('facilities')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $r->is_available ?? true))>
    <label class="form-check-label" for="is_available">Kamar tersedia untuk disewa</label>
</div>
