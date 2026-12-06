<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KosController extends Controller
{
    public function index()
    {
        $kos = Kos::withCount(['rooms', 'rooms as available_rooms_count' => fn ($q) => $q->where('is_available', true)])
            ->orderBy('name')->paginate(10);

        return view('admin.kos.index', compact('kos'));
    }

    public function create()
    {
        return view('admin.kos.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        Kos::create($data);

        return redirect()->route('admin.kos.index')->with('success', 'Kos berhasil ditambahkan.');
    }

    public function edit(Kos $kos)
    {
        return view('admin.kos.edit', compact('kos'));
    }

    public function update(Request $request, Kos $kos)
    {
        $data = $this->validated($request, $kos->id);
        $data['slug'] = $this->uniqueSlug($data['name'], $kos->id);
        $data['is_active'] = $request->boolean('is_active');
        $kos->update($data);

        return redirect()->route('admin.kos.index')->with('success', 'Kos berhasil diperbarui.');
    }

    public function destroy(Kos $kos)
    {
        $kos->delete();

        return redirect()->route('admin.kos.index')->with('success', 'Kos berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:putra,putri,campur'],
            'facilities' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s]{6,30}$/'],
            'thumbnail' => ['nullable', 'string', 'max:500', 'url'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kos wajib diisi.',
            'name.min' => 'Nama kos minimal 3 karakter.',
            'address.required' => 'Alamat wajib diisi.',
            'city.required' => 'Kota wajib diisi.',
            'type.required' => 'Tipe kos wajib dipilih.',
            'type.in' => 'Tipe kos tidak valid.',
            'phone.regex' => 'Nomor telepon tidak valid.',
            'thumbnail.url' => 'URL thumbnail tidak valid.',
        ]);

        // facilities: konversi daftar koma menjadi JSON
        $facilities = array_filter(array_map('trim', explode(',', $validated['facilities'] ?? '')));
        $validated['facilities'] = json_encode(array_values($facilities));

        return $validated;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kos';
        $slug = $base;
        $i = 2;
        while (Kos::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
