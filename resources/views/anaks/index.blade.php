<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiGizi — Data Anak</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300&display=swap" rel="stylesheet">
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

    <!-- HEADER SECTION -->
    <div class="section-header">
        <h2 class="section-title">
            <i class="bi bi-people-fill"></i>
            Data Anak
        </h2>

        <a href="{{ route('anaks.create') }}">
            <button class="btn-primary">
                <i class="bi bi-plus-circle-fill"></i>
                Tambah Anak
            </button>
        </a>
    </div>

    <!-- TABLE WRAPPER -->
    <div class="table-wrap">

        <!-- SEARCH BAR (opsional kalau nanti mau fitur search) -->
       <form action="{{ route('anaks.index') }}" method="GET" class="search-bar">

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
                <i class="bi bi-search"></i>
                Cari
                
            </button>
            <a href="{{ route('anaks.index') }}" class="btn-secondary">
                <i class="bi bi-arrow-clockwise"></i>
                Reset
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
                    <th>Pemeriksaan Terakhir</th>
                    <th>Status Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($anaks as $anak)
                @php
                    $terakhir = $anak->pengukurans->first();
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>

                        <div class="child-name">

                            <i class="bi bi-person-circle"></i>

                            {{ $anak->nama_anak }}

                        </div>

                    </td>
                    <td>{{ \Carbon\Carbon::parse($anak->tanggal_lahir)->age }} tahun</td>
                    <td>
                        @if($anak->jenis_kelamin == '1')
                            <span class="badge badge-l">Laki-laki</span>
                        @else
                            <span class="badge badge-p">Perempuan</span>
                        @endif
                    </td>
                    <td>
                        @if($terakhir)
                            {{ \Carbon\Carbon::parse($terakhir->tanggal_ukur)->translatedFormat('d M Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($terakhir)

                            @if($terakhir->status_stunting == 'Normal')

                                <span class="badge badge-normal">
                                    Normal
                                </span>

                            @else

                                <span class="badge badge-danger">
                                    Stunting
                                </span>

                            @endif

                        @else

                            <span class="badge">
                                Belum Ada Pemeriksaan
                            </span>

                        @endif
                    </td>
                    

                    <td>

                        <div class="action-group">

                            <a href="{{ route('pengukurans.create', ['anak_id' => $anak->id]) }}"
                            class="action-btn action-add"
                            title="Tambah Pemeriksaan">

                                <i class="bi bi-plus-circle-fill"></i>

                            </a>

                            <a href="/anaks/{{ $anak->id }}/edit"
                            class="action-btn action-edit"
                            title="Edit">

                                <i class="bi bi-pencil-fill"></i>

                            </a>

                            <form action="/anaks/{{ $anak->id }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="action-btn action-delete"
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    <i class="bi bi-trash-fill"></i>

                                </button>

                            </form>

                        </div>

                        </td>
                </tr>
                @endforeach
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