<?php

use App\Http\Controllers\Admin\ContractController as AdminContractController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KosController as AdminKosController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PaymentController;
use App\Models\Kos;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| KOSARA - Routes
|--------------------------------------------------------------------------
*/

// ---------- Public ----------
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/kos', [KosController::class, 'index'])->name('kos.index');
Route::get('/kos/{kos}', [KosController::class, 'show'])->name('kos.show');

// ---------- Auth (multiuser) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Penghuni (user login biasa) ----------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [LandingController::class, 'dashboard'])->name('dashboard');

    // Transaksi sewa kos
    Route::get('/kos/{kos}/sewa', function (Kos $kos) {
        $room = $kos->rooms()->where('is_available', true)->orderBy('room_number')->first() ?? $kos->rooms()->orderBy('room_number')->first();
        if (! $room) {
            return redirect()->route('kos.show', $kos)->with('error', 'Kos ini belum memiliki kamar.');
        }

        return redirect()->route('contracts.create', $room);
    })->name('kos.sewa');
    Route::get('/sewa/{room}', [ContractController::class, 'create'])->name('contracts.create');
    Route::post('/sewa', [ContractController::class, 'store'])->name('contracts.store');
    Route::get('/my/contracts', [ContractController::class, 'my'])->name('my.contracts');
    Route::get('/my/payments', [PaymentController::class, 'my'])->name('my.payments');
    Route::post('/my/payments', [PaymentController::class, 'store'])->name('my.payments.store');
});

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Kos
    Route::resource('kos', AdminKosController::class)->parameters(['kos' => 'kos'])->except(['show']);

    // CRUD Kamar (nested di bawah kos)
    Route::get('kos/{kos}/rooms', [AdminRoomController::class, 'index'])->name('kos.rooms.index');
    Route::get('kos/{kos}/rooms/create', [AdminRoomController::class, 'create'])->name('kos.rooms.create');
    Route::post('kos/{kos}/rooms', [AdminRoomController::class, 'store'])->name('kos.rooms.store');
    Route::get('kos/{kos}/rooms/{room}/edit', [AdminRoomController::class, 'edit'])->name('kos.rooms.edit');
    Route::put('kos/{kos}/rooms/{room}', [AdminRoomController::class, 'update'])->name('kos.rooms.update');
    Route::delete('kos/{kos}/rooms/{room}', [AdminRoomController::class, 'destroy'])->name('kos.rooms.destroy');

    // Kontrak sewa (transaksi)
    Route::resource('contracts', AdminContractController::class);
    Route::post('contracts/{contract}/approve', [AdminContractController::class, 'approve'])->name('contracts.approve');
    Route::post('contracts/{contract}/reject', [AdminContractController::class, 'reject'])->name('contracts.reject');
    Route::post('contracts/{contract}/complete', [AdminContractController::class, 'complete'])->name('contracts.complete');

    // Pembayaran (transaksi)
    Route::resource('payments', AdminPaymentController::class)->except(['show']);
    Route::post('payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::post('payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    // Reporting
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // Kelola user (multiuser)
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
});
