<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #fff;
    color: #111;
}

.top-nav {
    height: 64px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 13%;
}

.top-nav a {
    text-decoration: none;
    color: #4d7d4c;
    font-size: 34px;
    line-height: 1;
}

.top-nav h3 {
    font-size: 18px;
    color: #153b1f;
}

.login-page {
    min-height: 520px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 95px;
    padding: 55px 8%;
}

.left-area {
    display: flex;
    align-items: center;
    gap: 24px;
}

.left-area img {
    width: 360px;
    height: 360px;
    object-fit: contain;
}

.hero-text {
    width: 290px;
    margin-left: -80px;
}

.hero-text h1 {
    font-size: 38px;
    line-height: 1.05;
    margin-bottom: 18px;
    font-weight: 800;
}

.hero-text p {
    font-size: 12px;
    line-height: 1.5;
    color: #555;
}

.form-card {
    width: 330px;
    background: #fff;
    padding: 24px 22px;
    box-shadow: 0 12px 38px rgba(0,0,0,.10);
    border-radius: 4px;
}

.form-card h2 {
    text-align: center;
    font-size: 21px;
    margin-bottom: 18px;
}

.form-card input[type="email"],
.form-card input[type="password"] {
    width: 100%;
    height: 34px;
    border: 1px solid #e5e5e5;
    padding: 0 12px;
    margin-bottom: 10px;
    font-size: 12px;
    outline: none;
}

.form-card input:focus {
    border-color: #8caf8a;
}

.form-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 10px;
    color: #777;
    margin-bottom: 12px;
}

.form-row label {
    display: flex;
    align-items: center;
    gap: 5px;
}

.form-row a {
    color: #777;
    text-decoration: none;
}

.form-card button {
    width: 100%;
    height: 34px;
    border: none;
    border-radius: 18px;
    background: #8caf8a;
    color: white;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.form-card button:hover {
    background: #789e76;
}

.register-text {
    text-align: center;
    font-size: 11px;
    color: #666;
    margin-top: 16px;
}

.register-link {
    display: block;
    text-align: center;
    color: #111;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    margin-top: 7px;
}

.error-box {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    margin-bottom: 14px;
    border-radius: 4px;
    font-size: 12px;
}

footer {
    background: #171717;
    color: white;
    padding: 38px 13% 18px;
}

.footer-inner {
    max-width: 1000px;
    margin: auto;
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr;
    gap: 80px;
}

.footer-inner h3 {
    font-size: 24px;
    margin-bottom: 14px;
}

.footer-inner h4 {
    font-size: 14px;
    margin-bottom: 14px;
}

.footer-inner p,
.footer-inner span {
    display: block;
    font-size: 13px;
    color: #bbb;
    line-height: 1.8;
}

.copyright {
    max-width: 1000px;
    margin: 28px auto 0;
    padding-top: 16px;
    border-top: 1px solid #2a2a2a;
    text-align: center;
    color: #888;
    font-size: 11px;
}

@media (max-width: 900px) {
    .top-nav {
        padding: 0 24px;
    }

    .login-page {
        flex-direction: column;
        gap: 34px;
        padding: 38px 22px;
    }

    .left-area {
        flex-direction: column;
        text-align: center;
    }

    .left-area img {
        width: 280px;
        height: 280px;
    }

    .hero-text {
        width: 100%;
        max-width: 340px;
        margin-left: 0;
    }

    .hero-text h1 {
        font-size: 34px;
    }

    .form-card {
        width: 100%;
        max-width: 330px;
    }

    .footer-inner {
        grid-template-columns: 1fr;
        gap: 28px;
    }
}
</style>
</head>

<body>

<header class="top-nav">
    <a href="{{ route('landing') }}">‹</a>
    <h3>RuangAksara</h3>
</header>

<section class="login-page">
    <div class="left-area">
        <img src="{{ asset('images/smiski.png') }}" alt="RuangAksara">

        <div class="hero-text">
            <h1>Read. Learn.<br>Grow.</h1>
            <p>
                Pikirkan besar dan jangan terbatas oleh apa yang kamu ketahui,
                perbanyak wawasanmu dengan membaca di perpustakaan.
            </p>
        </div>
    </div>

    <div class="form-card">
        <h2>Sign In</h2>

        @if($errors->any())
            <div class="error-box">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf

            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>

            <div class="form-row">
                <label>
                    <input type="checkbox" name="remember">
                    Remember me
                </label>

                <a href="{{ route('forgot.password') }}">Forget Password</a>
            </div>

            <button type="submit">Login</button>

            <p class="register-text">Don't have account?</p>
            <a href="{{ route('register') }}" class="register-link">Register</a>
        </form>
    </div>
</section>

<footer>
    <div class="footer-inner">
        <div>
            <h3>RuangAksara</h3>
            <p>Monitor urusan perpustakaan mulai dari data admin, buku, hingga peminjaman.</p>
            <span>(219) 555-0114</span>
            <span>Ruang@gmail.com</span>
        </div>

        <div>
            <h4>My Account</h4>
            <p>My Account</p>
            <p>Order History</p>
            <p>Shopping Cart</p>
            <p>Wishlist</p>
        </div>

        <div>
            <h4>Helps</h4>
            <p>Contact</p>
            <p>Faqs</p>
            <p>Terms & Condition</p>
            <p>Privacy Policy</p>
        </div>
    </div>

    <div class="copyright">
        RuangAksara © 2027. All Rights Reserved
    </div>
</footer>

</body>
</html>
