<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TingkatUrgensi extends Model
{
    protected $table = 'tingkat_urgensi';

    public $timestamps = false;

    protected $fillable = ['nama', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];
}
