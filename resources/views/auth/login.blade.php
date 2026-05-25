<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="{{ url('/') }}" class="back">‹</a>
    <a href="{{ url('/') }}" class="logo">RuangAksara</a>
</nav>

<section class="auth-area">
    
    <!-- LEFT -->
    <div class="left-content">
        <img src="{{ asset('images/mascot-login.png.jpg') }}" alt="Mascot">

        <div class="text-box">
            <h1>Read. Learn.<br>Grow.</h1>
            <p>
                Pikirkan besar dan jangan terbatas oleh apa yang kamu ketahui,
                perbanyak wawasanmu dengan membaca di perpustakaan.
            </p>
        </div>
    </div>

    <!-- RIGHT CARD -->
    <div class="card">
        <h2>Sign In</h2>

        @if(session('error'))
            <p style="color:red;">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <input 
                type="email" 
                name="email" 
                placeholder="Email" 
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <p style="color:red;">{{ $message }}</p>
            @enderror

            <input 
                type="password" 
                name="password" 
                placeholder="Password" 
                required
            >

            @error('password')
                <p style="color:red;">{{ $message }}</p>
            @enderror

            <div class="option">
                <label>
                    <input type="checkbox" style="width:auto; height:auto; margin:0;">
                    Remember me
                </label>

                <a href="{{ route('forgot.password') }}">Forgot Password</a>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <p class="small-text">Don't have account?</p>

        <p class="small-text" style="margin-top: 8px;">
            <a href="{{ route('register') }}">Register</a>
        </p>
    </div>

</section>

@include('partials.footer')

</body>
</html>