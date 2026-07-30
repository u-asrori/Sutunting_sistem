<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Prediksi Stunting') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *{ margin:0; padding:0; box-sizing:border-box; font-family:'DM Sans',sans-serif; --green-50:#EAF3DE; --green-100:#C0DD97; --green-200:#97C459; --green-400:#639922; --green-600:#3B6D11; --green-800:#27500A; --gray-50:#F1EFE8; --gray-600:#5F5E5A; }
        body{
            font-family:'DM Sans',sans-serif;
            background:linear-gradient(135deg,var(--green-50),#ffffff);
        }

        .auth-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,.1);
        }

        .left-side{
            background:linear-gradient(
        180deg,
        var(--green-400),
        var(--green-600)
        );
             color:white;
            padding:50px;
        }

        .left-side img{
            max-width:280px;
        }

        .right-side{
            padding:50px;
        }

        .btn-primary{
            background:var(--green-600);
            border-color:var(--green-600);
            border-radius:12px;
            font-weight:600;
            
        }

        @media(max-width:768px){

            .left-side{
                display:none;
            }

            .right-side{
                padding:30px;
            }

        }
    </style>

</head>

<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-10">

<div class="card auth-card">

<div class="row g-0">

<div class="col-md-6 left-side d-flex flex-column justify-content-center align-items-center text-center">

<img src="{{ asset('image/login.jpg') }}" class="img-fluid mb-4">

<h2 class="fw-bold">Prediksi Risiko Stunting</h2>

<p>
Deteksi dini risiko stunting pada anak menggunakan algoritma
<b>Random Forest</b> dan <b>Decision Tree</b>.
</p>

</div>

<div class="col-md-6 right-side">

<div class="text-center mb-4">

@if (request()->routeIs('login'))

    <h3 class="fw-bold mt-3">
        Selamat Datang
    </h3>

    <p class="text-muted">
        Silakan login untuk melanjutkan.
    </p>

@elseif (request()->routeIs('register'))

    <h3 class="fw-bold mt-3">
        Buat Akun Baru
    </h3>

    <p class="text-muted">
        Daftarkan akun untuk mulai menggunakan aplikasi Prediksi Risiko Stunting.
    </p>

@endif

</div>

{{ $slot }}

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>