<header>
    <div class="logo">Si<span>Toddler</span></div>

    <nav>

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

        <button onclick="showSection('panduan')">
            Panduan
        </button>

    </nav>
</header>