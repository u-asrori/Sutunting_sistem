<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Pengukuran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnak = Anak::count();

        $totalPemeriksaan = Pengukuran::count();

        $totalStunting = Pengukuran::where('status_stunting', 'Stunting')->count();

       $totalNormal = Pengukuran::where('status_stunting', 'Normal')->count();

        // Grafik Pemeriksaan per Bulan
        $pemeriksaanBulanan = Pengukuran::select(
                DB::raw('MONTH(tanggal_ukur) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Grafik Hasil Prediksi
        $prediksiChart = Pengukuran::select(
                'status_stunting',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status_stunting')
            ->get();
        // ===============================
        // AMBIL METRICS DARI FLASK API
        // ===============================

        try {

            $response = Http::timeout(5)->get('http://127.0.0.1:5000/metrics');

            $metrics = $response->json();
           
        } catch (\Exception $e) {

            $metrics = [
                'status' => 'error',
                'random_forest' => [
                    'accuracy' => 0
                ],
                'decision_tree' => [
                    'accuracy' => 0
                ],
                'best_model' => '-'
            ];

        }
        // ===============================
        // 4 PEMERIKSAAN TERBARU
        // ===============================

        $pemeriksaanTerbaru = Pengukuran::with('anak')
            ->orderBy('tanggal_ukur', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();


        return view('dashboard', [
            'totalAnak' => $totalAnak,
            'totalPemeriksaan' => $totalPemeriksaan,
            'totalStunting' => $totalStunting,
            'totalNormal' => $totalNormal,
            'pemeriksaanBulanan' => $pemeriksaanBulanan,
            'prediksiChart' => $prediksiChart,
            'metrics' => $metrics,
            'pemeriksaanTerbaru' => $pemeriksaanTerbaru,
        ]);
    }
}