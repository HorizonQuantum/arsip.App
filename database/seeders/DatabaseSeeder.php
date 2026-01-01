<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ArchiveType;
use App\Models\ArchiveBook;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Buat admin
        User::create([
            'name' => 'Admin Disdukcapil',
            'email' => 'admin@disdukcapil.local',
            'nip' => '1234567812345678',
            'phone' => '081234567890',
            'password' => Hash::make('11223344'),
            'role' => 'admin',
            'is_active' => true
        ]);

        // Buat operator
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@disdukcapil.local',
            'nip' => '1978123412345678',
            'phone' => '081234567891',
            'password' => Hash::make('11223344'),
            'role' => 'operator',
            'is_active' => true
        ]);

        // Jenis arsip default
        $kkType = ArchiveType::create([
            'name' => 'Kartu Keluarga',
            'code' => 'KK',
            'description' => 'Arsip Kartu Keluarga'
        ]);

        $alType = ArchiveType::create([
            'name' => 'Akta Lahir',
            'code' => 'AL',
            'description' => 'Arsip Akta Kelahiran'
        ]);

        $akType = ArchiveType::create([
            'name' => 'Akta Kawin',
            'code' => 'AK',
            'description' => 'Arsip Akta Perkawinan'
        ]);

        // Buat buku arsip untuk KK 2023
        $this->createArchiveBooks($kkType->id, 2023, 3, 'KK');
        
        // Buat buku arsip untuk AL 2023
        $this->createArchiveBooks($alType->id, 2023, 2, 'AL');
        
        // Buat buku arsip untuk AK 2023
        $this->createArchiveBooks($akType->id, 2023, 2, 'AK');

        echo "Seeder berhasil!\n";
        echo "Format buku: {KODE}-{TAHUN}-{NOMOR}\n";
        echo "Contoh: KK-2023-001, AL-2023-001\n";
    }

    private function createArchiveBooks($typeId, $year, $numBooks, $prefix)
    {
        for ($i = 1; $i <= $numBooks; $i++) {
            $start = (($i - 1) * 150) + 1;
            $end = $i * 150;
            
            // Status random untuk contoh
            $statuses = ['available', 'available', 'available', 'borrowed', 'missing'];
            $status = $statuses[array_rand($statuses)];
            
            ArchiveBook::create([
                'archive_type_id' => $typeId,
                'book_number' => "{$prefix}-{$year}-" . str_pad($i, 3, '0', STR_PAD_LEFT),
                'year' => $year,
                'start_registration_number' => $start,
                'end_registration_number' => $end,
                'status' => $status,
                'missing_since' => $status === 'missing' ? now()->subDays(rand(1, 30)) : null,
                'location' => "Gudang Arsip - Rak {$i}, Lantai " . ($year - 2020),
                'notes' => "Buku {$prefix} tahun {$year} nomor {$i}"
            ]);
        }
    }
}