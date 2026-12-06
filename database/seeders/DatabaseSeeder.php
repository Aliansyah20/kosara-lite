<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Kos;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ------------------------------------------------------------------
        // 1) Pengguna (multiuser) + ADMIN WAJIB: username admin / Admin1234*
        // ------------------------------------------------------------------
        $admin = User::create([
            'name' => 'Administrator KOSARA',
            'username' => 'admin',
            'email' => 'admin@kosara.local',
            'password' => Hash::make('Admin1234*'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        $pemilik = User::create([
            'name' => 'Pemilik Kos Andi',
            'username' => 'pemilik',
            'email' => 'pemilik@kosara.local',
            'password' => Hash::make('Pemilik1234'),
            'role' => 'pemilik',
            'phone' => '081298765432',
        ]);

        $penghuni = User::create([
            'name' => 'Budi Santoso',
            'username' => 'penghuni',
            'email' => 'penghuni@kosara.local',
            'password' => Hash::make('Penghuni1234'),
            'role' => 'penghuni',
            'phone' => '085712345678',
        ]);

        // ------------------------------------------------------------------
        // 2) Data master Kos + Kamar
        // ------------------------------------------------------------------
        $kos1 = Kos::create([
            'user_id' => $pemilik->id,
            'name' => 'Kos Melati Putri',
            'slug' => 'kos-melati-putri',
            'description' => 'Kos putri nyaman di kawasan perkuliahan. Kamar bersih, aman, WiFi kencang, dan lingkungan tenang.',
            'address' => 'Jl. Melati No. 12, RT 03/RW 05',
            'city' => 'Bandung',
            'type' => 'putri',
            'facilities' => json_encode(['WiFi', 'Parkir Motor', 'Kamar Mandi Dalam', 'Laundry', 'CCTV']),
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        $kos2 = Kos::create([
            'user_id' => $pemilik->id,
            'name' => 'Kos Sahabat Putra',
            'slug' => 'kos-sahabat-putra',
            'description' => 'Kos putra strategis dekat kampus. Fasilitas lengkap, harga terjangkau, ketat & ramah.',
            'address' => 'Jl. Diponegoro No. 45',
            'city' => 'Bandung',
            'type' => 'putra',
            'facilities' => json_encode(['WiFi', 'Parkir Motor', 'Parkir Mobil', 'Dapur Bersama', 'Kulkas']),
            'phone' => '081298765432',
            'is_active' => true,
        ]);

        $kos3 = Kos::create([
            'user_id' => $admin->id,
            'name' => 'Kos Berkah Campur',
            'slug' => 'kos-berkah-campur',
            'description' => 'Kos campur (putra & putri kamar terpisah) area sejuk. Cocok pasangan atau keluarga kecil.',
            'address' => 'Perumahan Griya Asri Blok C3',
            'city' => 'Cimahi',
            'type' => 'campur',
            'facilities' => json_encode(['WiFi', 'AC', 'Kamar Mandi Dalam', 'Taman', 'Keamanan 24 Jam']),
            'phone' => '085712345678',
            'is_active' => true,
        ]);

        // Kamar Kos Melati Putri
        foreach ([
            ['room_number' => 'A1', 'size' => '3x4 m', 'price_monthly' => 950000, 'facilities' => json_encode(['AC', 'Kasur', 'Lemari', 'Meja Belajar'])],
            ['room_number' => 'A2', 'size' => '3x4 m', 'price_monthly' => 950000, 'facilities' => json_encode(['AC', 'Kasur', 'Lemari', 'Meja Belajar'])],
            ['room_number' => 'B1', 'size' => '3x3 m', 'price_monthly' => 800000, 'facilities' => json_encode(['Kipas Angin', 'Kasur', 'Lemari'])],
            ['room_number' => 'B2', 'size' => '3x3 m', 'price_monthly' => 800000, 'facilities' => json_encode(['Kipas Angin', 'Kasur', 'Lemari'])],
        ] as $r) {
            $kos1->rooms()->create($r + ['is_available' => true]);
        }

        // Kamar Kos Sahabat Putra
        foreach ([
            ['room_number' => '1', 'size' => '3x4 m', 'price_monthly' => 900000, 'facilities' => json_encode(['AC', 'Kasur', 'Lemari'])],
            ['room_number' => '2', 'size' => '3x4 m', 'price_monthly' => 900000, 'facilities' => json_encode(['AC', 'Kasur', 'Lemari'])],
            ['room_number' => '3', 'size' => '3x3 m', 'price_monthly' => 750000, 'facilities' => json_encode(['Kipas Angin', 'Kasur'])],
        ] as $r) {
            $kos2->rooms()->create($r + ['is_available' => true]);
        }

        // Kamar Kos Berkah Campur
        foreach ([
            ['room_number' => 'K1', 'size' => '3x4 m', 'price_monthly' => 1200000, 'facilities' => json_encode(['AC', 'Kamar Mandi Dalam', 'Kasur'])],
            ['room_number' => 'K2', 'size' => '3x4 m', 'price_monthly' => 1200000, 'facilities' => json_encode(['AC', 'Kamar Mandi Dalam', 'Kasur'])],
            ['room_number' => 'K3', 'size' => '4x4 m', 'price_monthly' => 1500000, 'facilities' => json_encode(['AC', 'Kamar Mandi Dalam', 'Kasur', 'Meja Kerja'])],
        ] as $r) {
            $kos3->rooms()->create($r + ['is_available' => true]);
        }

        // ------------------------------------------------------------------
        // 3) Data transaksi contoh (kontrak + pembayaran)
        // ------------------------------------------------------------------
        $roomB1 = $kos1->rooms()->where('room_number', 'B1')->first();
        if ($roomB1) {
            $contract = Contract::create([
                'user_id' => $penghuni->id,
                'room_id' => $roomB1->id,
                'renter_name' => 'Budi Santoso',
                'renter_phone' => '085712345678',
                'renter_email' => 'penghuni@kosara.local',
                'start_date' => now()->subMonth()->toDateString(),
                'end_date' => now()->addMonths(5)->toDateString(),
                'duration_months' => 6,
                'total_price' => 800000 * 6,
                'status' => 'approved',
                'notes' => 'Penghuni contoh dari seeder.',
            ]);
            $roomB1->update(['is_available' => false]);

            Payment::create([
                'contract_id' => $contract->id,
                'amount' => 800000,
                'payment_method' => 'transfer',
                'paid_at' => now()->subMonth()->toDateString(),
                'status' => 'verified',
                'proof_note' => 'Transfer bulan pertama.',
                'created_by' => $admin->id,
            ]);
            Payment::create([
                'contract_id' => $contract->id,
                'amount' => 800000,
                'payment_method' => 'transfer',
                'paid_at' => now()->toDateString(),
                'status' => 'pending',
                'proof_note' => 'Menunggu verifikasi admin.',
                'created_by' => $penghuni->id,
            ]);
        }
    }
}
