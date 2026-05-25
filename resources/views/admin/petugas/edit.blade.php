<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Petugas</title>
    <link rel="stylesheet" href="{{ asset('css/petugas-form.css') }}">
</head>
<body>

<nav class="top-nav">
    <a href="{{ route('admin.petugas.index') }}" class="back">‹</a>
    <span>RuangAksara</span>
</nav>

<section class="main-section">
    <div class="mascot-area">
        <img src="{{ asset('images/mascot-reading.png') }}" alt="Mascot">
        <div class="hero-text">
            <h1>Edit.<br>Update.<br>Save.</h1>
            <p>Perbarui data petugas Ruang Aksara dengan rapi dan aman.</p>
        </div>
    </div>

    <div class="form-card">
        <h2>Edit Petugas</h2>

        <form action="{{ route('admin.petugas.update', $petugas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="text" name="name" value="{{ $petugas->name }}" placeholder="Nama Petugas" required>

            <input type="email" name="email" value="{{ $petugas->email }}" placeholder="Email Petugas" required>

            <input type="password" name="password" placeholder="Password baru (opsional)">

            <button type="submit">Update</button>
        </form>
    </div>
</section>
@include('partials.footer')

</body>
</html>