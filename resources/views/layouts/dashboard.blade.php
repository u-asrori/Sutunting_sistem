<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SiGizi — Sistem Deteksi Stunting Anak</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<header>

    <div class="logo">Si<span>Toddler</span></div>

    <!-- Hamburger -->
    <button class="menu-toggle" id="menuToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- MENU -->
    <nav class="desktop-nav">

        <button
            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
            onclick="window.location.href='{{ route('dashboard') }}'">
            Dashboard
        </button>

        <button
            class="{{ request()->routeIs('anaks.*') ? 'active' : '' }}"
            onclick="window.location.href='{{ route('anaks.index') }}'">
            Data Anak
        </button>

        <button
            class="{{ request()->routeIs('riwayat.*') ? 'active' : '' }}"
            onclick="window.location.href='{{ route('riwayat.semua') }}'">
            Riwayat
        </button>

        <button
            class="{{ request()->routeIs('panduan') ? 'active' : '' }}"
            onclick="window.location.href='{{ route('panduan') }}'">
            Panduan
        </button>

        
    </nav>

    <!-- Profile hanya desktop -->
    <div class="profile-dropdown desktop-profile">

        <div class="profile-toggle">
            <i class="bi bi-person-circle"></i>
            <span>{{ Auth::user()->name }}</span>
            <i class="bi bi-chevron-down"></i>
        </div>

        <div class="profile-menu">

            <a href="{{ route('profile.edit') }}">
                <i class="bi bi-person"></i>
                Profil
            </a>
            <a href="#"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
            </a>

        </div>

    </div>

</header>
<div class="menu-overlay" id="menuOverlay"></div>
            <form id="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
            </form>
<div class="mobile-menu" id="mobileMenu">
    <button class="close-menu" id="closeMenu">
        <i class="bi bi-x-lg"></i>
    </button>

    <button onclick="window.location.href='{{ route('dashboard') }}'">
        Dashboard
    </button>

    <button onclick="window.location.href='{{ route('anaks.index') }}'">
        Data Anak
    </button>

    <button onclick="window.location.href='{{ route('riwayat.semua') }}'">
        Riwayat
    </button>

    <button onclick="window.location.href='{{ route('panduan') }}'">
        Panduan
    </button>

    <hr class="menu-divider">

    <a href="{{ route('profile.edit') }}">
        <i class="bi bi-person"></i>
        Profil
    </a>

    <a href="#"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>

</div>
<main>

  <!-- DASHBOARD -->
  <div id="sec-dashboard" class="section active">
     <!-- Hero section -->
    <div class="dashboard-hero">

    <div class="hero-content">

        <span class="hero-badge">
            <i class="bi bi-heart-pulse-fill"></i>
            Sistem Prediksi Berbasis Machine Learning
        </span>

        <h1 class="hero-title">
            Selamat Datang 👋
        </h1>

        <h2 class="hero-heading">
            Dashboard Sistem Prediksi
            <span>Risiko Stunting Anak</span>
        </h2>

        <p class="hero-sub">
            Sistem ini membantu melakukan prediksi risiko stunting berdasarkan
            data pengukuran anak menggunakan algoritma
            <strong>Random Forest</strong> dan
            <strong>Decision Tree</strong>.
        </p>

        <div class="hero-info">

            <div>

                <i class="bi bi-calendar-event"></i>

                {{ now()->translatedFormat('l, d F Y') }}

            </div>

            <div>

                <i class="bi bi-cpu-fill"></i>

                Model Aktif :
                Random Forest

            </div>

        </div>

        <div class="hero-buttons">

            <a href="{{ route('anaks.create') }}" class="hero-btn-primary">
                <i class="bi bi-person-plus-fill"></i>
                Tambah Data Anak
            </a>

            <a href="{{ route('riwayat.semua') }}" class="hero-btn-secondary">
                <i class="bi bi-clock-history"></i>
                Lihat Riwayat
            </a>

        </div>

    </div>

    <div class="hero-image">

        <div class="hero-overlay"></div>

        <img
            src="{{ asset('image/Hero-dashboard.jpeg') }}"
            alt="Hero">

    </div>

</div>

       <!-- Stats section -->
    <div class="stats-grid">

    <div class="stat-card blue">

        <div class="card-icon">
            <i class="bi bi-people-fill"></i>
        </div>

        <div class="card-body">

            <div class="stat-value">
                {{ $totalAnak }}
            </div>

            <div class="stat-label">
                Total Anak
            </div>

            <small>
                Anak terdaftar
            </small>

        </div>

    </div>

    <div class="stat-card green">

        <div class="card-icon">

            <i class="bi bi-clipboard2-pulse-fill"></i>

        </div>

        <div class="card-body">

            <div class="stat-value">
                {{ $totalPemeriksaan }}
            </div>

            <div class="stat-label">
                Pemeriksaan
            </div>

            <small>
                Data pemeriksaan
            </small>

        </div>

    </div>

    <div class="stat-card red">

        <div class="card-icon">

            <i class="bi bi-heart-pulse-fill"></i>

        </div>

        <div class="card-body">

            <div class="stat-value">
                {{ $totalStunting }}
            </div>

            <div class="stat-label">
                Prediksi Stunting
            </div>

            <small>
                Hasil prediksi
            </small>

        </div>

    </div>

    <div class="stat-card amber">

        <div class="card-icon">

            <i class="bi bi-person-fill"></i>

        </div>

        <div class="card-body">

            <div class="stat-value">
                {{ $totalNormal }}
            </div>

            <div class="stat-label">
                Status Normal
            </div>

            <small>
                Hasil prediksi normal
            </small>

        </div>

    </div>

  </div>
  <div class="chart-section">

    <div class="dashboard-card">

        <div class="card-header">

            <h3>

                <i class="bi bi-bar-chart-fill"></i>

                Statistik Pemeriksaan

            </h3>

        </div>

        <div class="chart-container">
    <canvas id="pemeriksaanChart"></canvas>
</div>

    </div>

    <div class="dashboard-card">

        <div class="card-header">

            <h3>

                <i class="bi bi-pie-chart-fill"></i>

                Hasil Prediksi

            </h3>

        </div>

        <div class="chart-container">
            <canvas id="prediksiChart"></canvas>
        </div>

    </div>

</div>
<!-- ===========================
     PEMERIKSAAN TERBARU
=========================== -->

<div class="dashboard-card">

    <div class="card-header">

        <h3>
            <i class="bi bi-clock-history"></i>
            4 Pemeriksaan Terbaru
        </h3>

        <a href="{{ route('riwayat.semua') }}" class="lihat-semua">
            Lihat Semua →
        </a>

    </div>

    <div class="activity-list">

        @foreach($pemeriksaanTerbaru as $item)

        <div class="activity-item">

            <div class="activity-icon">

                <i class="bi bi-person-heart"></i>

            </div>

            <div class="activity-content">

                <h4>{{ $item->anak->nama_anak }}</h4>

                <p>

                    {{ \Carbon\Carbon::parse($item->tanggal_ukur)->translatedFormat('d F Y') }}

                    • BB {{ $item->berat_badan }} kg

                    • TB {{ $item->tinggi_badan }} cm

                </p>

            </div>

            <div class="activity-right">

                @if($item->status_stunting=='Normal')

                    <span class="badge-normal">

                        Normal

                    </span>

                @else

                    <span class="badge-risiko">

                        Stunting

                    </span>

                @endif

                <small>

                    {{ number_format($item->confidence,1) }}%

                </small>

                <a href="{{ route('pengukurans.show',$item->id) }}"
                   class="detail-link">

                    Detail

                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>
    <div class="dashboard-bottom">

    <!-- AKSI CEPAT -->
    <div class="dashboard-card">

        <div class="card-header">
            <h3>
                <i class="bi bi-lightning-charge-fill"></i>
                Aksi Cepat
            </h3>
        </div>

        <div class="quick-action">

            <a href="{{ route('pengukurans.create') }}" class="quick-btn">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Tambah Pemeriksaan</span>
            </a>

            <a href="{{ route('anaks.index') }}" class="quick-btn">
                <i class="bi bi-people-fill"></i>
                <span>Data Anak</span>
            </a>

            <a href="{{ route('riwayat.semua') }}" class="quick-btn">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat</span>
            </a>

            <a href="{{ route('pengukurans.export') }}" class="quick-btn">
                <i class="bi bi-file-earmark-excel-fill"></i>
                <span>Export Excel</span>
            </a>

        </div>

    </div>

    <!-- INFORMASI MODEL -->
    <div class="dashboard-card">

        <div class="card-header">
            <h3>
                <i class="bi bi-cpu-fill"></i>
                Machine Learning
            </h3>
        </div>

       <div class="model-item">

            <div>
                <strong>Random Forest</strong>
                <small>Model Prediksi</small>
            </div>

            <span class="badge-normal">
                Accuracy {{ number_format($metrics['random_forest']['accuracy'] * 100, 2) }}%
            </span>

        </div>

        <div class="model-item">

            <div>
                <strong>Decision Tree</strong>
                <small>Model Pembanding</small>
            </div>

            <span class="badge-risiko">
                Accuracy {{ number_format($metrics['decision_tree']['accuracy'] * 100, 2) }}%
            </span>

        </div>

        <hr style="margin:20px 0;">

        <div class="system-status">

            <div>
                🟢 Flask API
            </div>

            <div>
                🟢 Database
            </div>

            <div>
                🟢 Laravel
            </div>

        </div>

    </div>

</div>
  </div>
</main>



<div class="toast" id="toast"></div>

<script>

// ===============================
// GRAFIK PEMERIKSAAN PER BULAN
// ===============================

const pemeriksaan = @json($pemeriksaanBulanan);


const namaBulan = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
];


const bulan = pemeriksaan.map(item => 
    namaBulan[item.bulan - 1]
);


const totalPemeriksaan = pemeriksaan.map(item => 
    item.total
);

new Chart(document.getElementById('pemeriksaanChart'), {

    type: 'bar',

    data: {
        labels: bulan,
        datasets: [{
            label: 'Jumlah Pemeriksaan',
            data: totalPemeriksaan,
            backgroundColor: '#4CAF50'
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }

});

/// ===============================
// GRAFIK HASIL PREDIKSI
// ===============================

const prediksi = @json($prediksiChart);

const warna = prediksi.map(item => {
    if (item.status_stunting === 'Normal') return '#22c55e';
    if (item.status_stunting === 'Stunting') return '#ef4444';
    return '#9ca3af';
});

new Chart(document.getElementById('prediksiChart'), {

    type: 'doughnut',

    data: {
        labels: prediksi.map(item => item.status_stunting),

        datasets: [{
            data: prediksi.map(item => item.total),
            backgroundColor: warna,
            borderWidth: 1
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }

});

</script>
<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>