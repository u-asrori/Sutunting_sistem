@php
use Carbon\Carbon;
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengukuran Anak</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600&display=swap" rel="stylesheet">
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
            <form id="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
            </form>
<div class="mobile-menu" id="mobileMenu">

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

<div class="section-header">

    <div>

        <h2 class="section-title">
            <i class="bi bi-clipboard2-pulse-fill"></i>
            Riwayat Pengukuran Anak
        </h2>

        <p class="section-subtitle">
            Riwayat hasil pemeriksaan dan prediksi risiko stunting anak.
        </p>

    </div>

    <div class="header-actions">

        <a href="{{ route('riwayat.semua') }}" class="btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Riwayat
        </a>

        <a href="{{ route('pengukurans.create') }}" class="btn-primary">
            <i class="bi bi-plus-circle-fill"></i>
            Tambah Pengukuran
        </a>

    </div>


</div>


<div class="stats-grid">

    <div class="stat-card">

        <div class="icon-circle green">
            👶
        </div>

        <div>

            <div class="stat-label">
                Nama Anak
            </div>

            <div class="stat-value">
                {{ $anak->nama_anak }}
            </div>

        </div>

    </div>

    <div class="stat-card">

        <div class="icon-circle blue">
            🎂
        </div>

        <div>

            <div class="stat-label">
                Umur
            </div>

            <div class="stat-value">
                {{ $anak->pengukurans->first()?->usia_saat_ukur ?? Carbon::parse($anak->tanggal_lahir)->age * 12 }} Bulan
            </div>

        </div>

    </div>

    <div class="stat-card">

        <div class="icon-circle amber">
            🚻
        </div>

        <div>

            <div class="stat-label">
                Jenis Kelamin
            </div>

            <div class="stat-value">
                {{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
            </div>

        </div>

    </div>

    <div class="stat-card">

        <div class="icon-circle purple">
            📊
        </div>

        <div>

            <div class="stat-label">
                Total Pengukuran
            </div>

            <div class="stat-value">
                {{ $anak->pengukurans->count() }} Kali
            </div>

        </div>

    </div>

</div>

@php
$terakhir = $anak->pengukurans->sortByDesc('tanggal_ukur')->first();
@endphp

@if($terakhir)

<div class="summary-card">

    <div>

        <div class="summary-title">
            Pengukuran Terakhir
        </div>

        <div class="summary-date">
            {{ Carbon::parse($terakhir->tanggal_ukur)->translatedFormat('d F Y') }}
        </div>

    </div>

    <div>

        <div class="summary-title">
            Status
        </div>

        <span class="badge {{ $terakhir->status_stunting=='Stunting' ? 'badge-danger':'badge-success' }}">
            {{ $terakhir->status_stunting }}
        </span>

    </div>

    <div>

        <div class="summary-title">
            Confidence
        </div>

        <strong>{{ number_format($terakhir->confidence,2) }} %</strong>

    </div>

</div>

@endif


<div class="table-wrap">

    <form action="{{ route('riwayat.index', $anak->id) }}"
      method="GET"
      class="search-bar">

        <div class="search-box">

            <i class="bi bi-search"></i>

            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Cari tanggal, status, BB, TB..."
                value="{{ request('search') }}">

        </div>

        <button type="submit" class="btn-primary">
            <i class="bi bi-search"></i>
            Cari
        </button>

    </form>

    <table>

        <thead>

        <tr>

            <th>Tanggal Ukur</th>
            <th>Usia</th>
            <th>Berat Badan</th>
            <th>Tinggi Badan</th>
            <th>Status</th>
            <th>Confidence</th>
            <th>Aksi</th>

        </tr>

        </thead>

        <tbody>

        @forelse($pengukurans as $r)

        <tr>

            <td>
                {{ Carbon::parse($r->tanggal_ukur)->format('d-m-Y') }}
            </td>

            <td>
                {{ $r->usia_saat_ukur }} Bulan
            </td>

            <td>
                {{ $r->berat_badan }} kg
            </td>

            <td>
                {{ $r->tinggi_badan }} cm
            </td>

            <td>

                @if($r->status_stunting == 'Stunting')

                    <span class="badge badge-danger">
                        Stunting
                    </span>

                @else

                    <span class="badge badge-success">
                        Normal
                    </span>

                @endif

            </td>

            <td>

                @if($r->confidence)

                    {{ number_format($r->confidence,2) }} %

                @else

                    -

                @endif

            </td>
            <td>

                <a href="{{ route('pengukurans.show',$r->id) }}" class="btn-detail">

                <i class="bi bi-eye-fill"></i>

                Detail

                </a>

                </td>

        </tr>

        @empty

        <tr>

            <td colspan="7" style="text-align:center; padding:20px;">
                Belum ada data pengukuran.
            </td>

        </tr>

        @endforelse

        </tbody>

    </table>
    <div style="margin-top:20px; display:flex; justify-content:center;">
    {{ $pengukurans->withQueryString()->links() }}
    </div>

</div>



</main>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>