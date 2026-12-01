<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKeluhan extends Model
{
    protected $table = 'kategori_keluhan';

    public $timestamps = false;

    protected $fillable = ['nama', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];
}
