<?php

namespace App\Http\Controllers;

use App\Exports\PengukuranExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\Pengukuran;
use App\Models\Anak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class PengukuranController extends Controller
{
    public function create()
    {
        $anaks = Anak::all();
        return view('pengukurans.create', compact('anaks'));
    }

    public function store(Request $request)
    {
        // =========================
        // 1. GET / CREATE ANAK
        // =========================
        $anak = $request->anak_id
            ? Anak::findOrFail($request->anak_id)
            : Anak::create([
                'nama_anak' => $request->nama_anak,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
            ]);

        // =========================
        // 2. HITUNG USIA (bulan)
        // =========================
        $lahir = Carbon::parse($anak->tanggal_lahir);
        $ukur  = Carbon::parse($request->tanggal_ukur);

        if ($ukur->lt($lahir)) {
            return back()->with('error', 'Tanggal ukur tidak valid');
        }

        $usia = floor($lahir->diffInDays($ukur) / 30.4375);

        // =========================
        // 3. SIMPAN DATA AWAL
        // =========================
        $pengukuran = Pengukuran::create([
            'anak_id' => $anak->id,
            'tanggal_ukur' => $request->tanggal_ukur,
            'usia_saat_ukur' => $usia,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
        ]);

        // =========================
        // 4. CALL FLASK API
        // =========================
       $response = Http::timeout(60)->post('http://127.0.0.1:5000/predict', [
    'jk'   => in_array($request->jenis_kelamin, ['L', 'Laki-laki', 'laki-laki']) ? 1 : 0,
    'usia' => $usia,
    'bb'   => $request->berat_badan,
    'tb'   => $request->tinggi_badan,
]);

if (!$response->successful()) {
    return back()->with('error', 'API Flask tidak bisa diakses');
}

$result = $response->json();


if (($result['status'] ?? null) !== 'success') {
    return back()->with('error', 'Response AI gagal');
}

/* =========================
   AMBIL DATA DENGAN AMAN
========================= */

$final = $result['final_result'] ?? [];
$who   = $result['who_zscore'] ?? [];

$bb_u  = $who['bb_u'] ?? [];
$tb_u  = $who['tb_u'] ?? [];
$bb_tb = $who['bb_tb'] ?? [];

$model_comparison = $result['model_comparison'] ?? [];

/* =========================
   UPDATE DB
========================= */

$pengukuran->update([
    'status_stunting' => $final['status'] ?? null,
    'confidence'      => $final['confidence'] ?? null,

    'zscore_bb_u'     => $bb_u['zscore'] ?? null,
    'zscore_tb_u'     => $tb_u['zscore'] ?? null,
    'zscore_bb_tb'    => $bb_tb['zscore'] ?? null,

    'status_bb_u'     => $bb_u['status'] ?? null,
    'status_tb_u'     => $tb_u['status'] ?? null,
    'status_bb_tb'    => $bb_tb['status'] ?? null,

    'model_comparison'=> json_encode($model_comparison),
]);
$pengukuran->refresh();



        return redirect()->route('pengukurans.show', $pengukuran->id);
    }

    public function show($id)
    {
        $pengukuran = Pengukuran::with('anak')->findOrFail($id);
        return view('pengukurans.show', compact('pengukuran'));
    }
    /* =========================
         EXPORT EXCEL
    ========================= */
    public function exportExcel()
    {
        return Excel::download(
            new PengukuranExport(),
            'Data_Prediksi_Stunting.xlsx'
        );
    }
}