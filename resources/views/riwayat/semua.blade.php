@php
use Carbon\Carbon;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Anak</title>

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

    <div class="page-hero">
    <h1 class="page-title">
        Riwayat <em>Pertumbuhan Anak</em>
    </h1>

    <p class="page-sub">
        Daftar seluruh anak beserta jumlah riwayat pengukuran yang telah tersimpan.
    </p>
    </div>

    <div class="section-header">
        <h2 class="section-title">Data Riwayat Anak</h2>
    </div>
        @if(request('search'))

    <div class="alert-search">

        Menampilkan hasil pencarian untuk :

        <strong>"{{ request('search') }}"</strong>

    </div>

        @endif
    <div class="table-wrap">

        <form action="{{ route('riwayat.semua') }}" method="GET" class="search-bar">

            <div class="search-box">

                <i class="bi bi-search"></i>

                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Cari nama anak..."
                    value="{{ request('search') }}">

            </div>

            <button type="submit" class="btn-primary">
                Cari
            </button>

            <a href="{{ route('pengukurans.export') }}" class="btn-secondary">
                <i class="bi bi-file-earmark-excel"></i>
                Export Excel
            </a>

        </form>
        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Anak</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Jumlah Pengukuran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($anaks as $anak)
                <tr>

                    <td>{{ $anaks->firstItem() + $loop->index }}</td>

                    <td>{{ $anak->nama_anak }}</td>

                    <td>{{ Carbon::parse($anak->tanggal_lahir)->age }} Tahun</td>

                    <td>
                        @if($anak->jenis_kelamin == '1')
                            <span class="badge badge-l">
                                Laki-laki
                            </span>
                        @else
                            <span class="badge badge-p">
                                Perempuan
                            </span>
                        @endif
                    </td>

                    <td>
                        <span class="badge badge-normal">
                            {{ $anak->pengukurans_count }} Data
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('riwayat.index', $anak->id) }}">
                            <button class="btn-secondary">
                                Detail Pengukuran
                            </button>
                        </a>
                    </td>

                </tr>
            @empty

                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <h3>Belum Ada Data Anak</h3>
                            <p>Silakan tambahkan data anak terlebih dahulu.</p>
                        </div>
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>
        </div>
        <div style="margin-top:20px; display:flex; justify-content:center;">
            {{ $anaks->withQueryString()->links('vendor.pagination.tailwind') }}
        </div>

    </div>

</main>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>