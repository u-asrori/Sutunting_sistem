<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Risiko Stunting</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<header class="navbar">
    <div class="container">

        <!-- Logo -->
        <a href="/" class="logo">
            <i class="bi bi-heart-pulse-fill"></i>
            Si<span>Toddler</span>
        </a>

        <!-- Menu Desktop -->
        <nav class="menu">
            <<a href="#">Home</a>
        <a href="#tentang">Tentang</a>
        <a href="#fitur">Fitur</a>
        <a href="#kontak">Kontak</a>
        </nav>

        <!-- Tombol Desktop -->
        <div class="nav-button">
            <a href="{{ route('login') }}" class="btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn-register">Daftar</a>
        </div>

        <!-- Hamburger -->
        <button class="menu-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>

    </div>
</header>

<div class="menu-overlay" id="menuOverlay"></div>

<nav class="mobile-menu" id="mobileMenu">

    <button class="close-menu" id="closeMenu">
        <i class="bi bi-x-lg"></i>
    </button>

    <a href="#">Home</a>
    <a href="#tentang">Tentang</a>
    <a href="#fitur">Fitur</a>
    <a href="#kontak">Kontak</a>

    <div class="mobile-buttons">

        <a href="{{ route('login') }}" class="btn-login">
            Login
        </a>

        <a href="{{ route('register') }}" class="btn-register">
            Daftar
        </a>

    </div>

</nav>
<!-- Hero -->
<section class="hero">

    <div class="hero-content">

        <span class="badge badge-green">
            Machine Learning
        </span>

        <h1>
            Prediksi Risiko
            <span class="hero-highlight">Stunting Anak</span>
        </h1>

        <p>
            Aplikasi ini membantu masyarakat mengetahui risiko
            stunting berdasarkan usia, jenis kelamin, berat badan,
            dan tinggi badan menggunakan algoritma Random Forest
            dan Decision Tree.
        </p>

        <div class="hero-buttons">

            <a href="{{ route('register') }}" class="btn btn-primary">
                Mulai Sekarang
            </a>

            <a href="{{ route('login') }}" class="btn btn-outline-primary">
                Login
            </a>

        </div>

    </div>

    <div class="hero-image">

        <div class="hero-overlay"></div>

        <img src="{{ asset('image/gambar-mengukur.jpg') }}" alt="Hero">

    </div>

</section>

<!-- Tentang -->
<section id="tentang" class="py-5 bg-white">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Tentang Aplikasi</h2>
            <p class="text-muted">
                Sistem Prediksi Risiko Stunting Berbasis Machine Learning
            </p>
        </div>

        <div class="row align-items-center">

            <div class="col-lg-6">

                <img src="{{ asset('image/grafik.jpg') }}"
                     class="img-fluid"
                     alt="Tentang Aplikasi">

            </div>

            <div class="col-lg-6">

                <h3 class="fw-bold mb-3">
                    Prediksi Risiko Stunting Secara Cepat dan Mudah
                </h3>

                <p class="text-muted">
                    Aplikasi ini dikembangkan sebagai media untuk membantu masyarakat
                    mengetahui risiko stunting pada anak berdasarkan data usia,
                    jenis kelamin, berat badan, dan tinggi badan.
                </p>

                <p class="text-muted">
                    Sistem memanfaatkan algoritma <strong>Random Forest</strong> dan
                    <strong>Decision Tree</strong> serta menggunakan standar
                    <strong>WHO Z-Score</strong> untuk memberikan hasil prediksi
                    yang informatif.
                </p>

                <div class="row mt-4">

                    <div class="col-6 mb-3">
                        <div class="feature-mini">
                            <i class="bi bi-cpu"></i>
                            <span>Machine Learning</span>
                        </div>
                    </div>

                    <div class="col-6 mb-3">
                        <div class="feature-mini">
                            <i class="bi bi-clipboard2-pulse"></i>
                            <span>WHO Z-Score</span>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="feature-mini">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat</span>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="feature-mini">
                            <i class="bi bi-file-earmark-excel"></i>
                            <span>Export Excel</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- Fitur -->
<section id="fitur" class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Keunggulan Aplikasi</h2>
            <p class="text-muted">
                Fitur utama yang tersedia pada sistem prediksi risiko stunting
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <i class="bi bi-cpu feature-icon"></i>
                    <h5 class="mt-3">Machine Learning</h5>
                    <p>
                        Menggunakan algoritma Random Forest dan Decision Tree
                        untuk melakukan prediksi risiko stunting.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <i class="bi bi-bar-chart-line feature-icon"></i>
                    <h5 class="mt-3">Perbandingan Model</h5>
                    <p>
                        Menampilkan confidence dan akurasi dari kedua model
                        sehingga hasil lebih informatif.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <i class="bi bi-clipboard2-pulse feature-icon"></i>
                    <h5 class="mt-3">WHO Z-Score</h5>
                    <p>
                        Menghitung indikator BB/U, TB/U dan BB/TB
                        sesuai standar WHO.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <i class="bi bi-clock-history feature-icon"></i>
                    <h5 class="mt-3">Riwayat Prediksi</h5>
                    <p>
                        Semua hasil prediksi tersimpan dan dapat
                        diunduh dalam format Excel.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- Cara Penggunaan -->
<section id="cara" class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Cara Menggunakan Aplikasi</h2>
            <p class="text-muted">
                Ikuti langkah-langkah berikut untuk melakukan prediksi risiko stunting.
            </p>
        </div>

        <div class="row text-center">

            <div class="col-md-2 offset-md-1 mb-4">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <i class="bi bi-person-plus-fill step-icon"></i>
                    <h6>Daftar</h6>
                    <p>Buat akun terlebih dahulu.</p>
                </div>
            </div>

            <div class="col-md-2 mb-4">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <i class="bi bi-box-arrow-in-right step-icon"></i>
                    <h6>Login</h6>
                    <p>Masuk menggunakan akun Anda.</p>
                </div>
            </div>

            <div class="col-md-2 mb-4">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <i class="bi bi-pencil-square step-icon"></i>
                    <h6>Input Data</h6>
                    <p>Masukkan data anak dengan lengkap.</p>
                </div>
            </div>

            <div class="col-md-2 mb-4">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <i class="bi bi-cpu-fill step-icon"></i>
                    <h6>Prediksi</h6>
                    <p>Sistem melakukan analisis Machine Learning.</p>
                </div>
            </div>

            <div class="col-md-2 mb-4">
                <div class="step-card">
                    <div class="step-number">5</div>
                    <i class="bi bi-file-earmark-check-fill step-icon"></i>
                    <h6>Hasil</h6>
                    <p>Lihat hasil prediksi dan rekomendasi.</p>
                </div>
            </div>

        </div>

    </div>

</section>
<!-- FAQ -->
<section id="faq" class="py-5">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-muted">
                Beberapa pertanyaan umum mengenai aplikasi prediksi risiko stunting.
            </p>
        </div>

        <div class="accordion" id="faqAccordion">

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Apakah hasil prediksi merupakan diagnosis medis?
                    </button>
                </h2>

                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Tidak. Hasil prediksi hanya sebagai alat bantu berdasarkan model Machine Learning
                        dan perhitungan WHO Z-Score. Untuk diagnosis dan penanganan lebih lanjut,
                        konsultasikan dengan tenaga kesehatan.
                    </div>
                </div>
            </div>

            <div class="accordion-item mt-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                        Data apa saja yang diperlukan?
                    </button>
                </h2>

                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Pengguna perlu memasukkan jenis kelamin, tanggal lahir,
                        tanggal pengukuran, berat badan, dan tinggi badan anak.
                    </div>
                </div>
            </div>

            <div class="accordion-item mt-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Algoritma apa yang digunakan?
                    </button>
                </h2>

                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Sistem menggunakan algoritma Random Forest dan Decision Tree,
                        kemudian menampilkan confidence serta akurasi model sebagai informasi tambahan.
                    </div>
                </div>
            </div>

            <div class="accordion-item mt-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                        Apakah data pengguna aman?
                    </button>
                </h2>

                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Ya. Data pengguna disimpan pada sistem dan hanya digunakan
                        untuk proses prediksi serta riwayat hasil prediksi.
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>
<!-- Footer -->
<footer id="kontak" class="footer">

    <div class="container">

        <div class="row">

            <div class="col-lg-5 mb-4">

                <h3 class="text-white fw-bold">
                    <i class="bi bi-heart-pulse-fill"></i>
                    Sistem Prediksi Risiko Stunting
                </h3>

                <p class="mt-3">
                    Aplikasi berbasis Machine Learning yang membantu masyarakat
                    mengetahui risiko stunting menggunakan algoritma Random Forest,
                    Decision Tree, dan standar WHO Z-Score.
                </p>

            </div>

            <div class="col-lg-3 mb-4">

                <h5>Menu</h5>

                <ul class="footer-menu">

                    <li><a href="#">Home</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#fitur">Fitur</a></li>
                    <li><a href="#faq">FAQ</a></li>

                </ul>

            </div>

            <div class="col-lg-4">

                <h5>Kontak</h5>

                <p>
                    <i class="bi bi-envelope-fill"></i>
                    ulum@example.com
                </p>

                <p>
                    <i class="bi bi-geo-alt-fill"></i>
                    Universitas Putra Bangsa
                </p>

            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center">

            © {{ date('Y') }} Sistem Prediksi Risiko Stunting |
            Dibuat oleh <strong>Ulum Asrori</strong>

        </div>

    </div>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script>

const menu = document.getElementById("mobileMenu");
const overlay = document.getElementById("menuOverlay");

document.getElementById("menuToggle").onclick = function(){

    menu.classList.add("show");
    overlay.classList.add("show");

}

document.getElementById("closeMenu").onclick = closeMenu;

overlay.onclick = closeMenu;

function closeMenu(){

    menu.classList.remove("show");
    overlay.classList.remove("show");

}

</script>
</body>
</html>