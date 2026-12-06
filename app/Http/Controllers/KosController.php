<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    public function index(Request $request)
    {
        $query = Kos::where('is_active', true)->withCount(['rooms', 'rooms as available_rooms_count' => fn ($q) => $q->where('is_available', true)]);

        if ($request->filled('q')) {
            $q = trim($request->string('q'));
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%");
            });
        }
        if ($request->filled('type') && in_array($request->type, ['putra', 'putri', 'campur'])) {
            $query->where('type', $request->type);
        }
        if ($request->filled('city')) {
            $query->where('city', $request->string('city'));
        }

        $kos = $query->orderBy('name')->paginate(9)->withQueryString();
        $cities = Kos::where('is_active', true)->distinct()->orderBy('city')->pluck('city');

        return view('kos.index', compact('kos', 'cities'));
    }

    public function show(Kos $kos)
    {
        $kos->load(['rooms' => fn ($q) => $q->orderBy('room_number')]);

        return view('kos.show', compact('kos'));
    }
}
