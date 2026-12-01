<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Nilai awal master data. Jenis layanan & kategori keluhan masih sementara (ditinjau mitra saat UAT)
class MasterDataSeeder extends Seeder
{
    public const VALUES = [
        'jenis_layanan' => ['Akademik', 'Pribadi', 'Sosial', 'Karier'],
        'kategori_keluhan' => ['Akademik', 'Keluarga', 'Relasi Sosial', 'Emosional', 'Karier'],
        'tingkat_urgensi' => ['Rendah', 'Sedang', 'Tinggi'],
        'status_laporan' => ['Draf', 'Diajukan', 'Revisi', 'Disetujui'],
    ];

    public function run(): void
    {
        foreach (self::VALUES as $table => $values) {
            DB::table($table)->insert(array_map(fn ($nama) => ['nama' => $nama], $values));
        }
    }
}
