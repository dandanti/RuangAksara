<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
</head>
<body>

<!-- TOP BAR -->
<div class="top-bar">
    <span>📍 Jawa Barat, Bogor, Jl. in aja dulu</span>
</div>

<!-- NAVBAR -->
<nav class="user-navbar">

    <div class="nav-inner">

        <h2>Ruang Aksara</h2>

        <div class="search-box">
            <input type="text" placeholder="Search">
            <button>Search</button>
        </div>

       <div class="nav-icons">
            <a href="{{ route('wishlist.index') }}">
                        <img src="{{ asset('images/icons/heart.png') }}">
            </a>
            <a href="{{ route('profile') }}">
                <img src="{{ asset('images/icons/profile.png') }}">
            </a>
        </div>

    </div>

    <!-- MENU -->
    <div class="menu">
        <a href="{{ route('user') }}" class="{{ request()->routeIs('user') ? 'active' : '' }}">Home</a>
        <a href="#categories">Genre</a>
        <a href="{{ route('buku') }}">Buku</a>
        <a href="{{ route('profile') }}#history">Riwayat</a>
    </div>  

</nav>

<section class="user-hero-wrapper">

    <div class="hero-grid">

        <!-- LEFT -->
        <div class="hero-main">
            <img src="{{ asset('images/smiski-reading.jpg') }}" alt="Hero">

            <div class="hero-main-text">
                <h1>Where Knowledge<br>Lives</h1>

                <div class="hero-white-card">
                    <h3>Baca buku dengan<br>RuangAksara</h3>
                    <p>Gratis baca dimana saja dan kapan saja</p>
                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="hero-side">

            <div class="hero-side-top">
                <p>RUANGAKSARA</p>
                <h2>Akses Cepat</h2>
                <img src="{{ asset('images/smiski-laptop.png') }}">
            </div>

            <div class="hero-side-bottom">
                <img src="{{ asset('images/image-reading.jpg') }}">

                <div class="side-overlay">
                    <p>BEST BOOK</p>
                    <h2>Special Fictional<br>Book of the Month</h2>
                    <a href="#">Read Now →</a>
                </div>
            </div>

        </div>

    </div>

    <!-- FEATURE -->
    <div class="feature-card-row">

        <div class="feature-item">
            <img src="{{ asset('images/icons/ikon-page.png') }}">
            <div>
                <h4>Fleksibel</h4>
                <p>Baca dimana saja dan kapan saja</p>
            </div>
        </div>

        <div class="feature-item">
            <img src="{{ asset('images/icons/ikon-badge.png') }}">
            <div>
                <h4>100% Original</h4>
                <p>kami menjamin original buku</p>
            </div>
        </div>

        <div class="feature-item">
            <img src="{{ asset('images/icons/ikon-data-collection.png') }}">
            <div>
                <h4>Koleksi Lengkap</h4>
                <p>Temukan berbagai buku dalam satu tempat</p>
            </div>
        </div>

    </div>
</section>

<section id="categories" class="category-section">
    <div class="section-title category-section-title">
        
        <a href="{{ route('buku') }}">See All</a>
    </div>

         <div class="category-grid">

    @foreach($genres ?? [] as $genre)
        @php
            $genreName = data_get($genre, 'nama');
            $lowerName = strtolower($genreName ?? '');

            if ($lowerName === 'fiksi') {
                $genreImage = asset('images/chategory3.jpg');
            } elseif (!empty($genre->gambar)) {
                $genreImage = asset('storage/' . $genre->gambar);
            } else {
                $genreImage = asset('images/chategory2.jpg');
            }
        @endphp

        <a href="{{ route('buku', ['kategori' => $genreName]) }}" class="category-card">
            <img src="{{ $genreImage }}" alt="{{ $genreName }}">
            <p>{{ $genreName }}</p>
        </a>
    @endforeach

</div>
</section>
<section class="popular-user">
    <div class="section-title">
        <h3>Popular Books</h3>
        <a href="#">Read More</a>
    </div>

    <div class="book-list">
        
        <a href="{{ route('buku.detail', 1) }}" class="book-card">
            <img src="{{ asset('images/book1.png') }}">
            <h4>Sang Alkemis</h4>
            <p>Paulo Coelho</p>
        </a>

        <a href="{{ route('buku.detail', 2) }}" class="book-card">
            <img src="{{ asset('images/book2.png') }}">
            <h4>Seporsi Mie Ayam Sebelum Mati</h4>
            <p>Brian Khrisna</p>
        </a>

        <a href="{{ route('buku.detail', 3) }}" class="book-card">
            <img src="{{ asset('images/book3.png') }}">
            <h4>Cantik Itu Luka</h4>
            <p>Eka Kurniawan</p>
        </a>

    </div>
</section>

<section class="cta-user">
    <img src="{{ asset('images/mascot-laptop.png') }}" class="cta-img">

    <div class="cta-content">
        <h2>Perpustakaan digital<br>yang menyediakan<br>ribuan koleksi buku.</h2>
        <a href="#" class="cta-btn">Temukan</a>
    </div>

    <img src="{{ asset('images/reading-miring.png') }}" class="cta-img">
</section>

@include('partials.footer')

</body>
</html>
