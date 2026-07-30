<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:wght@600&display=swap" rel="stylesheet">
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

    

</div>
<main>

<div class="dashboard-hero">

    <div class="hero-content">

        <span class="hero-badge">
            <i class="bi bi-person-circle"></i>
            Akun Pengguna
        </span>

        <h2 class="hero-heading">
            Profil <span>Pengguna</span>
        </h2>

        <p class="hero-sub">
            Kelola informasi akun, ubah password, dan pengaturan keamanan akun Anda.
        </p>

    </div>
<div class="profile-info">

    <i class="bi bi-person-circle profile-avatar"></i>

    <h2>{{ Auth::user()->name }}</h2>

    <p>{{ Auth::user()->email }}</p>

    <span>
        Bergabung
        {{ Auth::user()->created_at->translatedFormat('d F Y') }}
    </span>

</div>

</div>
    

    <div class="profile-container">

        <div class="profile-card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="profile-card">
            @include('profile.partials.update-password-form')
        </div>

        <div class="profile-card danger">
            @include('profile.partials.delete-user-form')
        </div>

    </div>
</main>
<script src="{{ asset('js/app.js') }}"></script>
</body>

</html>

