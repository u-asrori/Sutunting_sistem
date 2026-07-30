<?php

namespace App\Exports;

use App\Models\Pengukuran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PengukuranExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Pengukuran::with('anak')->get()->map(function ($item) {

            // Ambil data perbandingan model
            $comparison = is_array($item->model_comparison)
                ? $item->model_comparison
                : json_decode($item->model_comparison, true);

            return [
                $item->anak->nama_anak,
                $item->anak->jenis_kelamin,
                $item->anak->tanggal_lahir,

                $item->tanggal_ukur,
                $item->usia_saat_ukur,

                $item->berat_badan,
                $item->tinggi_badan,

                $item->zscore_bb_u,
                $item->zscore_tb_u,
                $item->zscore_bb_tb,

                $item->status_bb_u,
                $item->status_tb_u,
                $item->status_bb_tb,

                $item->status_stunting,
                $item->confidence,

                $comparison['random_forest']['prediction'] ?? '',
                $comparison['random_forest']['confidence'] ?? '',
                $comparison['random_forest']['accuracy'] ?? '',

                $comparison['decision_tree']['prediction'] ?? '',
                $comparison['decision_tree']['confidence'] ?? '',
                $comparison['decision_tree']['accuracy'] ?? '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Anak',
            'Jenis Kelamin',
            'Tanggal Lahir',

            'Tanggal Ukur',
            'Usia (Bulan)',

            'Berat Badan (kg)',
            'Tinggi Badan (cm)',

            'Z-Score BB/U',
            'Z-Score TB/U',
            'Z-Score BB/TB',

            'Status BB/U',
            'Status TB/U',
            'Status BB/TB',

            'Prediksi Terbaik',
            'Confidence (%)',

        ];
    }
}