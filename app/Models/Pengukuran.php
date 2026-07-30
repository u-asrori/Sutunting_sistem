<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengukuran extends Model
{
    protected $fillable = [
        'anak_id',
        'tanggal_ukur',
        'usia_saat_ukur',
        'berat_badan',
        'tinggi_badan',
        'zscore_tb_u',
        'zscore_bb_u',
        'zscore_bb_tb',
        'status_tb_u',
        'status_bb_u',
        'status_bb_tb',
        'status_stunting',
        'confidence',
        'rekomendasi',
        'model_comparison',
    ];

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}
