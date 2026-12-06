<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Room;

class LandingController extends Controller
{
    public function index()
    {
        $featured = Kos::where('is_active', true)
            ->withCount(['rooms', 'rooms as available_rooms_count' => fn ($q) => $q->where('is_available', true)])
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $stats = [
            'kos' => Kos::where('is_active', true)->count(),
            'rooms' => Room::count(),
            'available' => Room::where('is_available', true)->count(),
            'cities' => Kos::where('is_active', true)->distinct('city')->count('city'),
        ];

        return view('landing', compact('featured', 'stats'));
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
