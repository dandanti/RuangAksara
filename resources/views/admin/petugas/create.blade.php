<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Petugas</title>
    <link rel="stylesheet" href="{{ asset('css/petugas-create.css') }}">
</head>
<body>

<div class="top-bar">
    <a href="{{ route('admin.petugas.index') }}">←</a>
    <h2>RuangAksara</h2>
</div>

<div class="container">

    <div class="left-content">
        <img src="{{ asset('images/mascot-reading.png') }}" alt="maskot">

        <div class="text-area">
            <h1>Read. Learn.<br>Grow.</h1>

            <p>
                Pikiran besar dan jangan terbatas oleh apa
                yang kamu ketahui, perbanyak wawasanmu
                dengan membaca di perpustakaan.
            </p>
        </div>
    </div>

    <div class="form-box">

        <h3>Tambah Petugas</h3>

        <form action="{{ route('admin.petugas.store') }}" method="POST">
        @csrf

        <input type="text"
            name="name"
            placeholder="Nama Petugas"
            required>

        <input type="email"
            name="email"
            placeholder="Email Petugas"
            required>

        <button type="submit">
            Tambah Petugas
        </button>
    </form>

    </div>

</div>

@include('partials.footer')

</body>
</html>