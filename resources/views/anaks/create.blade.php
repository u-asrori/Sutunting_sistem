<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pengukuran Anak</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<div class="container">

    <div class="form-card">

        <div class="card-header">
            <h2>🩺 Input Data Anak</h2>
            <p>
                Masukkan data anak dan hasil pengukuran untuk memperoleh
                prediksi risiko stunting.
            </p>
        </div>

        <form action="{{ route('pengukurans.store') }}" method="POST">

            @csrf

            <h4>Data Anak</h4>

            <div class="form-group">
                <label><i class="bi bi-person-fill"></i> Nama Anak</label>
                <input
                    type="text"
                    name="nama_anak"
                    placeholder="Masukkan nama anak"
                    required>
            </div>

            <div class="form-group">
                <label><i class="bi bi-gender-ambiguous"></i> Jenis Kelamin</label>

                <select name="jenis_kelamin" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="1">Laki-laki</option>
                    <option value="0">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="bi bi-calendar-date"></i> Tanggal Lahir</label>

                <input
                    type="date"
                    name="tanggal_lahir"
                    id="tgl_lahir"
                    required>
            </div>

            <h4>Data Pengukuran</h4>

            <div class="form-group">
                <label><i class="bi bi-calendar-check"></i> Tanggal Pemeriksaan</label>

                <input
                    type="date"
                    name="tanggal_ukur"
                    id="tgl_ukur"
                    required>
            </div>

            <div class="row">

                <div class="form-group">
                    <label><i class="bi bi-speedometer2"></i> Berat Badan (kg)</label>

                    <input
                        type="number"
                        step="0.1"
                        name="berat_badan"
                        placeholder="Contoh : 11.5"
                        required>
                </div>

                <div class="form-group">
                    <label><i class="bi bi-rulers"></i> Tinggi Badan (cm)</label>

                    <input
                        type="number"
                        step="0.1"
                        name="tinggi_badan"
                        placeholder="Contoh : 84.5"
                        required>
                </div>

            </div>

            <div class="form-group">
                <label><i class="bi bi-clock-history"></i> Usia Saat Pemeriksaan</label>

                <input
                    type="text"
                    id="usia"
                    name="usia_saat_ukur"
                    readonly
                    placeholder="Otomatis dihitung">
            </div>
            <div class="button-group">

                <a href="{{ route('anaks.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            <button class="btn-submit">
                <i class="bi bi-calculator-fill"></i>
                Simpan & Hitung Prediksi
            </button>
            </div>

        </form>

    </div>

</div>

<script>

const lahir=document.getElementById('tgl_lahir');
const ukur=document.getElementById('tgl_ukur');
const usia=document.getElementById('usia');

function hitungUsia(){

    if(lahir.value && ukur.value){

        let d1=new Date(lahir.value);
        let d2=new Date(ukur.value);

        let bulan=(d2-d1)/(1000*60*60*24*30.4375);

        usia.value=Math.floor(bulan)+" Bulan";

    }

}

lahir.addEventListener('change',hitungUsia);
ukur.addEventListener('change',hitungUsia);

</script>

</body>
</html>