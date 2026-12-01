<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'no_hp',
    ];

    /**
     * Relasi 1:N — Satu siswa dapat melakukan banyak kunjungan ke UKS.
     */
    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'siswa_id');
    }
}
