<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tambah Admin</title>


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
    gap: 14px;
    padding: 0 8%;
}

.top-nav a {
    text-decoration: none;
    color: #4d7d4c;
    font-size: 34px;
    line-height: 1;
}

.top-nav h3 {
    font-size: 22px;
    color: #153b1f;
}

.form-page {
    min-height: 520px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 110px;
    padding: 55px 8%;
}

.left-area {
    display: flex;
    align-items: center;
    gap: 42px;
}

.left-area img {
    width: 300px;
    height: 300px;
    object-fit: contain;
}

.hero-text {
    width: 320px;
}

.hero-text h1 {
    font-size: 48px;
    line-height: 1.05;
    margin-bottom: 24px;
    font-weight: 800;
}

.hero-text p {
    font-size: 16px;
    line-height: 1.6;
    color: #444;
}

.form-card {
    width: 340px;
    background: #fff;
    padding: 28px 28px 24px;
    box-shadow: 0 14px 45px rgba(0,0,0,.10);
    border-radius: 4px;
}

.form-card h2 {
    text-align: center;
    font-size: 25px;
    margin-bottom: 22px;
}

.form-card input {
    width: 100%;
    height: 44px;
    border: 1px solid #e5e5e5;
    padding: 0 14px;
    margin-bottom: 12px;
    font-size: 14px;
    outline: none;
}

.form-card input:focus {
    border-color: #8caf8a;
}

.form-card button {
    width: 100%;
    height: 42px;
    border: none;
    border-radius: 22px;
    background: #8caf8a;
    color: white;
    font-size: 14px;
    font-weight: 700;
    margin-top: 4px;
    cursor: pointer;
}

.form-card button:hover {
    background: #789e76;
}

.small-text {
    text-align: center;
    font-size: 13px;
    color: #666;
    margin-top: 18px;
}

.link-back {
    display: block;
    text-align: center;
    color: #111;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    margin-top: 7px;
}

footer {
    background: #171717;
    color: white;
    padding: 38px 8% 18px;
}

.footer-inner {
    max-width: 950px;
    margin: auto;
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr;
    gap: 80px;
}

.footer-inner h3 {
    font-size: 26px;
    margin-bottom: 14px;
}

.footer-inner h4 {
    font-size: 15px;
    margin-bottom: 14px;
}

.footer-inner p,
.footer-inner span {
    display: block;
    font-size: 14px;
    color: #bbb;
    line-height: 1.8;
}

.copyright {
    max-width: 950px;
    margin: 28px auto 0;
    padding-top: 16px;
    border-top: 1px solid #2a2a2a;
    text-align: center;
    color: #888;
    font-size: 12px;
}

@media (max-width: 900px) {
    .form-page {
        flex-direction: column;
        gap: 35px;
        padding: 40px 22px;
    }

    .left-area {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }

    .hero-text {
        width: 100%;
        max-width: 360px;
    }

    .hero-text h1 {
        font-size: 38px;
    }

    .form-card {
        width: 100%;
        max-width: 340px;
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
    <a href="{{ route('admin.data.index') }}">‹</a>
    <h3>RuangAksara</h3>
</header>

<section class="form-page">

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
    <h2>Tambah Admin</h2>

    @if($errors->any())
        <div style="background:#f8d7da;color:#721c24;padding:10px;margin-bottom:15px;border-radius:4px;font-size:13px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.data.store') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Nama Admin" required>
        <input type="email" name="email" placeholder="Email" required>

        <button type="submit">Simpan & Kirim Akses</button>

        <p class="small-text">Kembali ke halaman admin?</p>
        <a href="{{ route('admin.data.index') }}" class="link-back">Kembali</a>
    </form>
</div>

</section>

@include('partials.footer')

</body>
</html>
