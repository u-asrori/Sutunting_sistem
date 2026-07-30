<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Data Anak</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<header>

<div class="logo">
Si<span>Toddler</span>
</div>

<nav>

<button onclick="window.location.href='{{ route('dashboard') }}'">
Dashboard
</button>

<button class="active">
Data Anak
</button>

</nav>

</header>

<main>

<div class="form-card">

<h2>
<i class="bi bi-pencil-square"></i>
Edit Data Anak
</h2>

<p>
Perbarui informasi dasar anak.
</p>

<form action="/anaks/{{ $anak->id }}" method="POST">

@csrf
@method('PUT')

<label>Nama Anak</label>

<input
type="text"
name="nama_anak"
value="{{ $anak->nama_anak }}"
required>

<label>Tanggal Lahir</label>

<input
type="date"
name="tanggal_lahir"
value="{{ $anak->tanggal_lahir }}"
required>

<label>Jenis Kelamin</label>

<select name="jenis_kelamin">

<option value="L"
{{ $anak->jenis_kelamin=='L' ? 'selected':'' }}>
Laki-laki
</option>

<option value="P"
{{ $anak->jenis_kelamin=='P' ? 'selected':'' }}>
Perempuan
</option>

</select>

<div class="form-buttons">

<a href="{{ route('anaks.index') }}"
class="btn-secondary">

Kembali

</a>

<button class="btn-primary">

<i class="bi bi-check-circle-fill"></i>

Simpan Perubahan

</button>

</div>

</form>

</div>

</main>

</body>
</html>