<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Penggunaan</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:wght@600&display=swap" rel="stylesheet">
</head>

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

    <div class="dashboard-hero">

        <div class="hero-content">

            <span class="hero-badge">
                <i class="bi bi-book-half"></i>
                Panduan Penggunaan
            </span>

            <h2 class="hero-heading">
                Cara Menggunakan
                <span>SiToddler</span>
            </h2>

            <p class="hero-sub">
                Ikuti langkah-langkah berikut untuk melakukan prediksi risiko
                stunting secara benar agar hasil yang diperoleh lebih akurat.
            </p>

        </div>

    </div>

    <div class="guide-grid">

        <div class="guide-card">

            <div class="guide-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <h3>1. Tambahkan Data Anak</h3>

            <p>
                Masukkan nama anak, tanggal lahir, dan jenis kelamin.
            </p>

        </div>

        <div class="guide-card">

            <div class="guide-icon">
                <i class="bi bi-rulers"></i>
            </div>

            <h3>2. Input Pengukuran</h3>

            <p>
                Masukkan berat badan, tinggi badan, dan tanggal pengukuran.
            </p>

        </div>

        <div class="guide-card">

            <div class="guide-icon">
                <i class="bi bi-cpu-fill"></i>
            </div>

            <h3>3. Prediksi Otomatis</h3>

            <p>
                Sistem menghitung usia, Z-Score WHO, kemudian melakukan prediksi
                menggunakan Random Forest dan Decision Tree.
            </p>

        </div>

        <div class="guide-card">

            <div class="guide-icon">
                <i class="bi bi-bar-chart-fill"></i>
            </div>

            <h3>4. Lihat Hasil</h3>

            <p>
                Hasil menampilkan status prediksi, confidence, nilai Z-Score,
                dan rekomendasi.
            </p>

        </div>

    </div>

    <div class="info-card">

        <h2>
            <i class="bi bi-info-circle-fill"></i>
            Hal yang Perlu Diperhatikan
        </h2>

        <ul>

            <li>Pastikan tanggal lahir anak sesuai dengan kondisi sebenarnya.</li>

            <li>Gunakan hasil pengukuran berat badan dan tinggi badan yang akurat.</li>

            <li>Kesalahan input data dapat menyebabkan nilai Z-Score dan hasil prediksi menjadi kurang sesuai.</li>

            <li>Lakukan pengukuran secara berkala untuk memantau pertumbuhan anak.</li>

        </ul>

    </div>

    <div class="info-card warning">

        <h2>

            <i class="bi bi-exclamation-triangle-fill"></i>

            Disclaimer

        </h2>

        <p>

            Hasil prediksi pada aplikasi ini merupakan hasil analisis berbasis
            Machine Learning dan perhitungan Z-Score WHO. Hasil yang diberikan
            hanya sebagai informasi awal dan tidak menggantikan diagnosis
            maupun konsultasi dengan tenaga kesehatan profesional.

        </p>

    </div>

    <div class="faq-card">

        <h2>

            <i class="bi bi-question-circle-fill"></i>

            Pertanyaan yang Sering Diajukan

        </h2>

        <details>

            <summary>
                Apakah aplikasi ini dapat menggantikan dokter?
            </summary>

            <p>
                Tidak. Sistem hanya memberikan prediksi awal berdasarkan data
                pengukuran anak.
            </p>

        </details>

        <details>

            <summary>
                Mengapa hasil prediksi bisa berubah?
            </summary>

            <p>
                Karena hasil bergantung pada data yang dimasukkan seperti usia,
                berat badan, tinggi badan, dan tanggal pengukuran.
            </p>

        </details>

        <details>

            <summary>
                Apa yang harus dilakukan jika hasil menunjukkan stunting?
            </summary>

            <p>
                Segera konsultasikan dengan tenaga kesehatan atau fasilitas
                pelayanan kesehatan terdekat.
            </p>

        </details>

    </div>

</main>

</body>
</html>