@extends('layouts.dashboard')

@section('content')

<h1 class="page-title">Dashboard Sistem Prediksi Stunting</h1>

<div class="cards">

    <div class="card">
        <h3>Total Anak</h3>
        <p>{{ $totalAnak }}</p>
    </div>

    <div class="card">
        <h3>Data Pemeriksaan</h3>
        <p>0</p>
    </div>

    <div class="card">
        <h3>Prediksi Stunting</h3>
        <p>0</p>
    </div>

    <div class="card">
        <h3>User Terdaftar</h3>
        <p>0</p>
    </div>

</div>

@endsection