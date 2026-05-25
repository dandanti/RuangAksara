<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="{{ url('/') }}" class="back">‹</a>
    <a href="{{ url('/') }}" class="logo">RuangAksara</a>
</nav>

<section class="auth-area">
    <div class="left-content">
        <img src="{{ asset('images/mascot-register.png.jpg') }}" alt="Mascot">

        <div class="text-box">
            <h1>Read. Learn.<br>Grow.</h1>
            <p>
                Pikirkan besar dan jangan terbatas oleh apa yang kamu ketahui,
                perbanyak wawasanmu dengan membaca di perpustakaan.
            </p>
        </div>
    </div>

    <div class="card">
        <h2>Sign Up</h2>

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <input 
        type="text" 
        name="name" 
        placeholder="Nama Lengkap"
        value="{{ old('name') }}"
        class="input @error('name') input-error @enderror"
        required
    >
    <input 
    type="email" 
    name="email" 
    placeholder="Email"
    value="{{ old('email') }}"
    class="input @error('email') input-error @enderror"
    required
>
    <input 
        type="password" 
        name="password" 
        placeholder="Password"
        class="input @error('password') input-error @enderror"
    >
    

    <select name="alamat" class="input @error('alamat') input-error @enderror" required>
        <option value="">Pilih Kota</option>
        <option value="Jakarta" {{ old('alamat') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
        <option value="Bogor" {{ old('alamat') == 'Bogor' ? 'selected' : '' }}>Bogor</option>
        <option value="Depok" {{ old('alamat') == 'Depok' ? 'selected' : '' }}>Depok</option>
        <option value="Tangerang" {{ old('alamat') == 'Tangerang' ? 'selected' : '' }}>Tangerang</option>
        <option value="Bekasi" {{ old('alamat') == 'Bekasi' ? 'selected' : '' }}>Bekasi</option>
    </select>
    <button type="submit" class="btn">
        Sign Up
    </button>
</form>
<p class="small-text">
    Have account?
    <a href="{{ route('login') }}">SIGN IN</a>
</p>
</section>

@include('partials.footer')

</body>
</html>