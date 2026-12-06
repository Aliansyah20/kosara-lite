<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Kos;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'kos' => Kos::count(),
            'rooms' => Room::count(),
            'available' => Room::where('is_available', true)->count(),
            'contracts_pending' => Contract::where('status', 'pending')->count(),
            'contracts_approved' => Contract::where('status', 'approved')->count(),
            'payments_pending' => Payment::where('status', 'pending')->count(),
            'revenue' => (float) Payment::where('status', 'verified')->sum('amount'),
            'users' => User::count(),
        ];

        $recentContracts = Contract::with('room.kos')->latest()->take(5)->get();
        $recentPayments = Payment::with('contract.room.kos')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentContracts', 'recentPayments'));
    }
}
