<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Skema sesuai ERD laporan (IV.2.6) dan aturan kualitas data DQ-01 s.d. DQ-07
return new class extends Migration
{
    private array $master = ['jenis_layanan', 'kategori_keluhan', 'tingkat_urgensi', 'status_laporan'];

    public function up(): void
    {
        foreach ($this->master as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->string('nama', 50)->unique();
                $table->boolean('aktif')->default(true); // nilai lama dinonaktifkan, tidak dihapus
            });
        }

        Schema::create('konselor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->unique()->constrained('pengguna');
            $table->string('spesialisasi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('slot_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konselor_id')->constrained('konselor');
            $table->dateTime('mulai');
            $table->dateTime('selesai');
            $table->string('lokasi')->default('Onsite, Ruang Konseling');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->unique(['konselor_id', 'mulai']);
        });

        Schema::create('registrasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slot_jadwal_id')->constrained('slot_jadwal');
            $table->foreignId('mahasiswa_id')->constrained('pengguna');
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan');
            $table->string('status', 10)->default('aktif'); // aktif | dibatalkan
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->timestamps();
        });
        // DQ-04: satu slot hanya punya satu registrasi aktif (partial unique index; jalan di PostgreSQL dan SQLite)
        DB::statement("CREATE UNIQUE INDEX uq_slot_aktif ON registrasi (slot_jadwal_id) WHERE status = 'aktif'");

        Schema::create('laporan_konseling', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registrasi_id')->unique()->constrained('registrasi'); // satu laporan per registrasi
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan'); // DQ-05
            $table->foreignId('kategori_keluhan_id')->constrained('kategori_keluhan');
            $table->foreignId('tingkat_urgensi_id')->constrained('tingkat_urgensi');
            $table->foreignId('status_laporan_id')->constrained('status_laporan');
            $table->text('keluhan_utama'); // DQ-01: field wajib NOT NULL
            $table->text('hasil_observasi')->nullable();
            $table->text('rencana_tindak_lanjut');
            $table->date('tanggal_laporan');
            $table->text('catatan_revisi')->nullable();
            $table->timestamp('disetujui_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna'); // DQ-07: pelaku wajib
            $table->string('aksi', 40);
            $table->string('entitas', 30);
            $table->unsignedBigInteger('entitas_id')->nullable();
            $table->string('status_sebelum', 20)->nullable();
            $table->string('status_sesudah', 20)->nullable();
            $table->timestamp('dibuat_pada'); // DQ-07: waktu wajib
        });
    }

    public function down(): void
    {
        foreach (['audit_log', 'laporan_konseling', 'registrasi', 'slot_jadwal', 'konselor', ...$this->master] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
