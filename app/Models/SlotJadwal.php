<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SlotJadwal extends Model
{
    protected $table = 'slot_jadwal';

    protected $fillable = ['konselor_id', 'mulai', 'selesai', 'lokasi', 'aktif'];

    protected $casts = ['mulai' => 'datetime', 'selesai' => 'datetime', 'aktif' => 'boolean'];

    public function konselor(): BelongsTo
    {
        return $this->belongsTo(Konselor::class);
    }

    public function registrasi(): HasMany
    {
        return $this->hasMany(Registrasi::class);
    }

    // Status terisi tidak disimpan sebagai kolom; ditentukan dari registrasi aktif (normalisasi ERD)
    public function registrasiAktif(): HasOne
    {
        return $this->hasOne(Registrasi::class)->where('status', 'aktif');
    }
}
