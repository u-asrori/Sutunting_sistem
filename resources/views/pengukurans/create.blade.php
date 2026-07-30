<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Input Pengukuran</title>

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="form-page">

    <div class="form-card">

        <div class="form-header">

            <h2>
                <i class="bi bi-clipboard2-pulse-fill"></i>
                Tambah Pemeriksaan Anak
            </h2>

            <p>
                Pilih data anak yang telah terdaftar kemudian
                masukkan hasil pengukuran untuk memperoleh
                prediksi risiko stunting.
            </p>

        </div>

        <form action="{{ route('pengukurans.store') }}" method="POST">

            @csrf

            <div class="section-title">
                Data Anak
            </div>

            <div class="form-group">

                <label>
                    <i class="bi bi-person-fill"></i>
                    Nama Anak
                </label>

                <select name="anak_id" required>

                    <option value="">Pilih Anak</option>

                    @foreach($anaks as $anak)

                    <option value="{{ $anak->id }}">
                        {{ $anak->nama_anak }}
                    </option>

                    @endforeach

                </select>

            </div>

            <div class="section-title">

                Data Pengukuran

            </div>

            <div class="form-group">

                <label>

                    <i class="bi bi-calendar3"></i>

                    Tanggal Pengukuran

                </label>

                <input
                type="date"
                name="tanggal_ukur"
                required>

            </div>

            <div class="grid-2">

                <div class="form-group">

                    <label>

                        <i class="bi bi-speedometer2"></i>

                        Berat Badan (kg)

                    </label>

                    <input
                    type="number"
                    step="0.1"
                    name="berat_badan"
                    placeholder="Contoh : 11.5"
                    required>

                </div>

                <div class="form-group">

                    <label>

                        <i class="bi bi-rulers"></i>

                        Tinggi Badan (cm)

                    </label>

                    <input
                    type="number"
                    step="0.1"
                    name="tinggi_badan"
                    placeholder="Contoh : 84.5"
                    required>

                </div>

            </div>

            <div class="button-group">

                <a href="{{ route('riwayat.index', ['id' => $anak->id]) }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Riwayat
                </a>

                <button class="btn-submit">

                    <i class="bi bi-calculator-fill"></i>

                    Simpan & Hitung

                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>