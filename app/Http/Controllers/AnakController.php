<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use Illuminate\Http\Request;

class AnakController extends Controller
{

    public function index(Request $request)
    {
        $query = Anak::with([
            'pengukurans' => function ($query) {
                $query->latest('tanggal_ukur');
            }
        ]);

        // Fitur pencarian
        if ($request->filled('search')) {

            $query->where('nama_anak', 'like', '%' . $request->search . '%');

        }

        // Pagination
        $anaks = $query
                    ->orderBy('nama_anak')
                    ->paginate(10);

        return view('anaks.index', compact('anaks'));
    }

    public function create()
    {
        return view('anaks.create');
    }

    public function store(Request $request)
    {
        Anak::create([
            'nama_anak' => $request->nama_anak,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect('/anaks')->with('success', 'Data anak berhasil ditambahkan');
    }

    public function edit($id)
    {
        $anak = Anak::findOrFail($id);
        return view('anaks.edit', compact('anak'));
    }

    public function update(Request $request, $id)
    {
        $anak = Anak::findOrFail($id);

        $anak->update([
            'nama_anak' => $request->nama_anak,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect('/anaks')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Anak::findOrFail($id)->delete();

        return redirect('/anaks')->with('success', 'Data berhasil dihapus');
    }
    public function storePengukuran(Request $request)
    {
        $anak = Anak::findOrFail($request->anak_id);

        $usia = Carbon::parse($anak->tanggal_lahir)
            ->diffInMonths($request->tanggal_ukur);

        $pengukuran = Pengukuran::create([
            'anak_id' => $anak->id,
            'tanggal_ukur' => $request->tanggal_ukur,
            'usia_saat_ukur' => $usia,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
        ]);

        $status = ($request->tinggi_badan < 80)
            ? 'Stunting'
            : 'Tidak Stunting';

        $pengukuran->update([
            'status_stunting' => $status
        ]);

        return back()->with('success', 'Pengukuran berhasil ditambahkan');
    }
}