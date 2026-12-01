<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'email',
        'peran',
        'nim',
        'sso_subject',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    public function konselor(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Konselor::class, 'pengguna_id');
    }

    public function registrasi(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Registrasi::class, 'mahasiswa_id');
    }

    public function inisial(): string
    {
        return collect(explode(' ', preg_replace('/,.*$/', '', $this->nama)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    }

    public function keterangan(): string
    {
        return $this->peran === 'mahasiswa' ? 'Mahasiswa · '.$this->nim : ucfirst($this->peran);
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
