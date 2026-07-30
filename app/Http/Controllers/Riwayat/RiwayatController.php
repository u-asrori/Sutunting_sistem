<?php

namespace App\Http\Controllers\Riwayat;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    // Menampilkan daftar seluruh anak beserta jumlah pengukuran
    public function semuaRiwayat(Request $request)
    {
        $query = Anak::withCount('pengukurans');

        if ($request->filled('search')) {

            $query->where('nama_anak', 'like', '%' . $request->search . '%');

        }

        $anaks = $query->orderBy('nama_anak')->paginate(10);

        return view('riwayat.semua', compact('anaks'));
    }

    // Menampilkan riwayat pengukuran berdasarkan anak
   public function index(Request $request, $id)
    {
        $anak = Anak::findOrFail($id);

        $query = $anak->pengukurans()
                    ->latest('tanggal_ukur');

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function($q) use ($search){

                $q->where('tanggal_ukur','like',"%{$search}%")
                ->orWhere('status_stunting','like',"%{$search}%")
                ->orWhere('berat_badan','like',"%{$search}%")
                ->orWhere('tinggi_badan','like',"%{$search}%")
                ->orWhere('usia_saat_ukur','like',"%{$search}%");

            });

        }

        $pengukurans = $query->paginate(10);

        return view('riwayat.riwayat', compact(
            'anak',
            'pengukurans'
        ));
    }
}