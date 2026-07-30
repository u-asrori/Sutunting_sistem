<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Anak;

class Riwayat extends Model
{
    protected $table = 'riwayats';

    protected $fillable = [
        'anak_id',
        'tanggal_ukur',
        'tinggi_badan',
        'berat_badan',
    ];

    // RELASI: setiap riwayat milik 1 anak
    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}