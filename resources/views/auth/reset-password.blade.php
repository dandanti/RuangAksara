<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="{{ route('forgot.password') }}" class="back">‹</a>
    <a href="{{ route('landing') }}" class="logo">RuangAksara</a>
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
        <h2>Forgot Password?</h2>

        <form action="{{ route('reset.update', $email) }}" method="POST">
            @csrf

            <input 
                type="password" 
                name="password" 
                placeholder="Password Baru"
                class="input @error('password') input-error @enderror"
                required
            >

            <input 
                type="password" 
                name="password_confirmation" 
                placeholder="Konfirmasi Password"
                class="input @error('password') input-error @enderror"
                required
            >

            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">Input Password Baru</button>
        </form>

        <p class="small-text">
            Remember Password?
            <a href="{{ route('login') }}">SIGN IN</a>
        </p>
    </div>
</section>

@include('partials.footer')

</body>
</html>