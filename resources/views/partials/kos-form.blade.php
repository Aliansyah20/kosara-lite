@php $k = $kos ?? null; @endphp

<div class="mb-3">
    <label for="name" class="form-label fw-semibold">Nama Kos <span class="required-mark">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $k->name ?? '') }}" class="form-control @error('name') is-invalid @enderror"
           required minlength="3" maxlength="150" placeholder="mis. Kos Melati Putri">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3">
    <div class="col-md-8">
        <label for="address" class="form-label fw-semibold">Alamat <span class="required-mark">*</span></label>
        <input type="text" id="address" name="address" value="{{ old('address', $k->address ?? '') }}" class="form-control @error('address') is-invalid @enderror"
               required maxlength="255" placeholder="Jl. ... No. ...">
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="city" class="form-label fw-semibold">Kota <span class="required-mark">*</span></label>
        <input type="text" id="city" name="city" value="{{ old('city', $k->city ?? '') }}" class="form-control @error('city') is-invalid @enderror"
               required maxlength="100" placeholder="Bandung">
        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-4">
        <label for="type" class="form-label fw-semibold">Tipe Kos <span class="required-mark">*</span></label>
        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
            @foreach(config('kosara.kos_types') as $val => $label)
                <option value="{{ $val }}" @selected(old('type', $k->type ?? 'campur') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="phone" class="form-label fw-semibold">No. Telepon</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', $k->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror"
               maxlength="30" pattern="[0-9+\-\s]{6,30}" placeholder="0812xxxxxxx">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="thumbnail" class="form-label fw-semibold">URL Thumbnail</label>
        <input type="url" id="thumbnail" name="thumbnail" value="{{ old('thumbnail', $k->thumbnail ?? '') }}" class="form-control @error('thumbnail') is-invalid @enderror"
               maxlength="500" placeholder="https://...">
        @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3 mt-3">
    <label for="description" class="form-label fw-semibold">Deskripsi</label>
    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3" maxlength="2000" placeholder="Deskripsi kos...">{{ old('description', $k->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="facilities" class="form-label fw-semibold">Fasilitas Kos <span class="text-muted small">(pisahkan dengan koma)</span></label>
    <input type="text" id="facilities" name="facilities" value="{{ old('facilities', isset($k) ? implode(', ', $k->facilityList()) : '') }}"
           class="form-control @error('facilities') is-invalid @enderror" maxlength="1000" placeholder="WiFi, Parkir, Kamar Mandi Dalam, Laundry">
    @error('facilities')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $k->is_active ?? true))>
    <label class="form-check-label" for="is_active">Kos aktif (tampil di katalog publik)</label>
</div>
