<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Kos;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Ringkasan umum
        $summary = [
            'total_kos' => Kos::count(),
            'total_rooms' => Room::count(),
            'rooms_available' => Room::where('is_available', true)->count(),
            'rooms_occupied' => Room::where('is_available', false)->count(),
            'occupancy_rate' => Room::count() > 0
                ? round((Room::where('is_available', false)->count() / Room::count()) * 100, 1)
                : 0,
            'contracts_total' => Contract::count(),
            'contracts_pending' => Contract::where('status', 'pending')->count(),
            'contracts_approved' => Contract::where('status', 'approved')->count(),
            'contracts_completed' => Contract::where('status', 'completed')->count(),
            'contracts_rejected' => Contract::where('status', 'rejected')->count(),
            'revenue_verified' => (float) Payment::where('status', 'verified')->sum('amount'),
            'revenue_pending' => (float) Payment::where('status', 'pending')->sum('amount'),
            'total_rental_value' => (float) Contract::whereIn('status', ['approved', 'completed'])->sum('total_price'),
        ];

        // Pendapatan per bulan (12 bulan terakhir, dari pembayaran terverifikasi)
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            $revenueMonthly = Payment::select(
                DB::raw("DATE_FORMAT(COALESCE(paid_at, created_at), '%Y-%m') as bulan"),
                DB::raw('SUM(amount) as total')
            )
                ->where('status', 'verified')
                ->groupBy('bulan')->orderBy('bulan')->get();
        } else {
            $revenueMonthly = Payment::select(
                DB::raw("strftime('%Y-%m', COALESCE(paid_at, created_at)) as bulan"),
                DB::raw('SUM(amount) as total')
            )
                ->where('status', 'verified')
                ->groupBy('bulan')->orderBy('bulan')->get();
        }

        // Kos dengan kamar terisi terbanyak
        $topKos = Kos::withCount(['rooms', 'rooms as occupied' => fn ($q) => $q->where('is_available', false)])
            ->orderByDesc('occupied')->orderBy('name')->take(8)->get();

        // Kontrak per status
        $contractsByStatus = Contract::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status');

        // Kota dengan kos terbanyak
        $byCity = Kos::select('city', DB::raw('COUNT(*) as total'))->groupBy('city')->orderByDesc('total')->take(8)->get();

        return view('admin.reports.index', compact('summary', 'revenueMonthly', 'topKos', 'contractsByStatus', 'byCity'));
    }
}
