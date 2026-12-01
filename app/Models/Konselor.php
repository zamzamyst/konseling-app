<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konselor extends Model
{
    protected $table = 'konselor';

    protected $fillable = ['pengguna_id', 'spesialisasi', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function slot(): HasMany
    {
        return $this->hasMany(SlotJadwal::class);
    }
}
