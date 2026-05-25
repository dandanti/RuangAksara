<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
    <p>📍 Lokasi perpustakaan : jln. in aja dulu rt 1/11 Cicadas, Bogor Jawabarat</p>
</div>

<!-- MAIN NAVBAR -->
<nav class="navbar">
    <div class="navbar-inner">

        <!-- LEFT MENU -->
        <div class="nav-left">
            <a href="#">Home</a>
            <a href="#">Categories</a>
            <a href="#">Books</a>
            <a href="#">Blog</a>
            <a href="#">About Us</a>
            <a href="#">Contact Us</a>
        </div>

        <!-- LOGO CENTER -->
        <div class="nav-logo">
            <a href="/">RuangAksara</a>
        </div>

        <!-- RIGHT MENU -->
        <div class="nav-right">
            <a href="{{ route('login') }}">Sign In</a>
            <span>OR</span>
            <a href="{{ route('register') }}">Sign Up</a>
        </div>

    </div>
</nav>
<section class="hero">
    <img src="{{ asset('images/mascot-generalpage.png') }}" alt="Mascot">

    <div class="hero-text">
        <h1>Membuka Dunia<br>Lewat Setiap<br>Halaman.</h1>
        <p>
            Temukan berbagai koleksi buku pilihan, perluas wawasan,
            dan nikmati pengalaman membaca yang nyaman bersama RuangAksara.
        </p>
        <a href="{{ route('login') }}" class="btn">Mulai Membaca</a>
    </div>
</section>
<div class="info-box">

    <div class="info-item">
        <img src="{{ asset('images/icons/ikon-books.png') }}">
        <p>Ruang tanpa batas untuk setiap aksara</p>
    </div>

    <div class="info-item">
        <img src="{{ asset('images/icons/ikon-page.png') }}">
        <p>Baca dimana saja dan kapan saja</p>
    </div>

    <div class="info-item">
        <img src="{{ asset('images/icons/ikon-badge.png') }}">
        <p>Kami menjamin original buku </p>
    </div>

    <div class="info-item">
        <img src="{{ asset('images/icons/ikon-data-collection.png') }}">
        <p>Temukan berbagai buku dalam satu tempat</p>
    </div>

</div>

<section class="section about">
    <img src="{{ asset('images/mascot-book.jpg') }}" alt="Library">

    <div class="about-text">
        <h2>Perpustakaan Digital<br>untuk Semua</h2>
        <p>
            RuangAksara hadir untuk memudahkan pengunjung menemukan buku,
            membaca informasi, dan melakukan peminjaman secara lebih praktis.
        </p>
        <br>
        <a href="{{ route('login') }}" class="btn">Lihat Buku</a>
    </div>
</section>

<section class="stats">
    <div>
        <h3>27+</h3>
        <p>Kategori</p>
    </div>
    <div>
        <h3>500+</h3>
        <p>Koleksi Buku</p>
    </div>
    <div>
        <h3>20</h3>
        <p>Petugas</p>
    </div>
    <div>
        <h3>750+</h3>
        <p>Pengunjung</p>
    </div>
</section>

<section class="section feature">
    <div>
        <h2>Perpustakaan Digital<br>Terpercaya</h2>
        <p>
            Kami menyediakan buku yang rapi, mudah dicari, dan dapat
            dipinjam sesuai kebutuhan pengunjung.
        </p>
    </div>

    <img src="{{ asset('images/mascot-reading.jpg') }}" alt="Mascot">
</section>

<section class="why">
    <img src="{{ asset('images/mascot-login.png.jpg') }}" alt="Mascot">

    <div>
        <h2>Kenapa Memilih Kami?</h2>

        <div class="why-grid">
            <div class="why-card">
                <h4>Koleksi Lengkap</h4>
                <p>Banyak pilihan buku untuk berbagai kebutuhan.</p>
            </div>

            <div class="why-card">
                <h4>Mudah Dipakai</h4>
                <p>Tampilan sederhana dan mudah dipahami.</p>
            </div>

            <div class="why-card">
                <h4>Peminjaman Cepat</h4>
                <p>Proses peminjaman dibuat lebih praktis.</p>
            </div>

            <div class="why-card">
                <h4>Data Tertata</h4>
                <p>Buku dan peminjaman tersimpan lebih rapi.</p>
            </div>
        </div>
    </div>
</section>

<section class="categories" id="categories">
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

<section class="books">
    <div class="section-title">
        <h3>Popular Books</h3>
        <a href="{{ route('buku') }}">See All</a>
    </div>

    <div class="buku-grid">
        @foreach($books as $book)
            <a href="{{ route('buku.detail', $book->id) }}" class="book-card">
                <img src="{{ asset('storage/' . $book->gambar) }}">
                <h4>{{ $book->judul }}</h4>
                <p>{{ $book->penulis }}</p>
            </a>
        @endforeach
    </div>
</section>
    
<section class="cta">
    <img src="{{ asset('images/mascot-laptop.png') }}" alt="Mascot">

    <div>
        <h2>Siap membuka<br>Dunia Lewat Setiap<br>Halaman?</h2>
        <a href="{{ route('login') }}" class="btn">Mulai Sekarang</a>
    </div>
</section>

@include('partials.footer')

</body>
</html>
