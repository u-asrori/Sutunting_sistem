<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pengukuran;

class Anak extends Model
{
    protected $fillable = [
        'nama_anak',
        'tanggal_lahir',
        'jenis_kelamin',
    ];

    // RELASI: 1 anak punya banyak pengukuran
    public function pengukurans()
    {
        return $this->hasMany(Pengukuran::class);
    }
}