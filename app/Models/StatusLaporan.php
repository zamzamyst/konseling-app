<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusLaporan extends Model
{
    protected $table = 'status_laporan';

    public $timestamps = false;

    protected $fillable = ['nama', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];
}
