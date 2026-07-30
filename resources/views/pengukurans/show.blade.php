@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endsection
@section('navbar')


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
@endsection
@section('content')
<div class="result-wrapper">

    @php
        $models = json_decode($pengukuran->model_comparison, true) ?? [];
        $rf = collect($models)->firstWhere('model', 'Random Forest') ?? [];
        $dt = collect($models)->firstWhere('model', 'Decision Tree') ?? [];
    @endphp

    {{-- HERO --}}
    <div class="result-hero">

        <div>
            <div class="result-title">Hasil Prediksi</div>
            <div class="result-name">{{ $pengukuran->anak->nama_anak }}</div>

            <div class="result-meta">
                <span>
                    👦 
                    {{ $pengukuran->anak->jenis_kelamin == 1 ? 'Laki-laki' : 'Perempuan' }}
                </span>
                <span>📅 {{ \Carbon\Carbon::parse($pengukuran->tanggal_ukur)->format('d M Y') }}</span>
                <span>🕒 {{ $pengukuran->usia_saat_ukur }} bulan</span>
            </div>
        </div>

        <div class="result-center">
            <div class="label">Status Prediksi</div>

            @if($pengukuran->status_stunting == 'Stunting')
                <span class="result-badge stunting">⚠ STUNTING</span>
            @else
                <span class="result-badge normal">✓ NORMAL</span>
            @endif

            <div style="margin-top:12px;font-size:.95rem;">
                Model: <strong>{{ $rf['model'] ?? 'Random Forest' }}</strong>
            </div>
        </div>

        <div class="result-right">
            <div class="label">Confidence</div>

            <div class="result-progress">
                <div class="result-progress-bar"
                     style="width: {{ $pengukuran->confidence ?? 0 }}%;">
                </div>
            </div>

            <div class="result-percent">
                {{ number_format($pengukuran->confidence ?? 0, 2) }}%
            </div>
        </div>

    </div>

    {{-- Z SCORE --}}
    <div class="result-grid">

        <div class="result-card">
            <span class="result-badge small {{ str_contains(strtolower($pengukuran->status_tb_u), 'normal') ? 'normal' : 'stunting' }}">
                {{ $pengukuran->status_tb_u }}
            </span>

            <div class="label">TB/U</div>
            <div class="value">{{ number_format($pengukuran->zscore_tb_u, 2) }}</div>
            <div class="sub">Tinggi badan menurut umur</div>
        </div>

        <div class="result-card">
            <span class="result-badge small {{ str_contains(strtolower($pengukuran->status_bb_u), 'normal') ? 'normal' : 'stunting' }}">
                {{ $pengukuran->status_bb_u }}
            </span>

            <div class="label">BB/U</div>
            <div class="value">{{ number_format($pengukuran->zscore_bb_u, 2) }}</div>
            <div class="sub">Berat badan menurut umur</div>
        </div>

        <div class="result-card">
            <span class="result-badge small {{ str_contains(strtolower($pengukuran->status_bb_tb), 'normal') ? 'normal' : 'stunting' }}">
                {{ $pengukuran->status_bb_tb }}
            </span>

            <div class="label">BB/TB</div>
            <div class="value">{{ number_format($pengukuran->zscore_bb_tb, 2) }}</div>
            <div class="sub">Berat badan menurut tinggi badan</div>
        </div>

    </div>

    {{-- MODEL COMPARISON --}}
    <div class="result-section">
        <h2>Perbandingan Model Machine Learning</h2>

        <div class="result-grid">

            <div class="result-card result-model green">
                <div class="model-name">🌲 Random Forest</div>
                <div class="model-pred">{{ $rf['prediction'] ?? '-' }}</div>

                <div class="metric">
                    <span>Confidence</span>
                    <strong>{{ number_format($rf['confidence'] ?? 0, 2) }}%</strong>
                </div>

                <div class="metric">
                    <span>Accuracy</span>
                    <strong>{{ number_format($rf['accuracy'] ?? 0, 2) }}%</strong>
                </div>
            </div>

            <div class="result-card result-model blue">
                <div class="model-name">🌳 Decision Tree</div>
                <div class="model-pred">{{ $dt['prediction'] ?? '-' }}</div>

                <div class="metric">
                    <span>Confidence</span>
                    <strong>{{ number_format($dt['confidence'] ?? 0, 2) }}%</strong>
                </div>

                <div class="metric">
                    <span>Accuracy</span>
                    <strong>{{ number_format($dt['accuracy'] ?? 0, 2) }}%</strong>
                </div>
            </div>

        </div>
    </div>

    {{-- BIODATA --}}
    <div class="result-section">
        <h2>Biodata Anak</h2>

        <table class="result-biodata">
            <tr>
                <td>Nama Anak</td>
                <td>{{ $pengukuran->anak->nama_anak }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>
                    {{ $pengukuran->anak->jenis_kelamin == 1 ? 'Laki-laki' : 'Perempuan' }}
                </td>
            </tr>
            <tr>
                <td>Usia Saat Ukur</td>
                <td>{{ $pengukuran->usia_saat_ukur }} bulan</td>
            </tr>
            <tr>
                <td>Berat Badan</td>
                <td>{{ $pengukuran->berat_badan }} kg</td>
            </tr>
            <tr>
                <td>Tinggi Badan</td>
                <td>{{ $pengukuran->tinggi_badan }} cm</td>
            </tr>
            <tr>
                <td>Tanggal Pemeriksaan</td>
                <td>{{ \Carbon\Carbon::parse($pengukuran->tanggal_ukur)->format('d M Y') }}</td>
            </tr>
        </table>
    </div>

    {{-- REKOMENDASI --}}
    <div class="result-section">
        <h2>Rekomendasi</h2>

        <ul class="result-recommend">
            @if($pengukuran->status_stunting == 'Stunting')
                <li class="warn">⚠ Tingkatkan konsumsi protein hewani setiap hari.</li>
                <li class="risk">🏥 Konsultasikan ke Puskesmas atau tenaga kesehatan.</li>
                <li class="warn">📈 Pantau tinggi dan berat badan setiap bulan.</li>
            @else
                <li class="ok">👍 Pertahankan pola makan bergizi seimbang.</li>
                <li class="ok">📅 Lakukan pemantauan pertumbuhan secara rutin.</li>
                <li class="ok">🥚 Berikan sumber protein hewani sesuai usia anak.</li>
            @endif
        </ul>
    </div>

    <div class="result-footer">
        <a href="{{ url()->previous() }}" class="btn-secondary">← Kembali</a>

        <div style="color:#666;font-size:.9rem;">
            Sistem Prediksi Stunting Anak • SiGizi
        </div>
    </div>

</div>
<script src="{{ asset('js/app.js') }}"></script>
@endsection