<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>

<header class="top-navbar">
    <div class="brand">Ruang Aksara</div>

    <div class="search-box">
        <input type="text" placeholder="Search">
        <button>Search</button>
    </div>

    <div class="profile-icon">♡</div>
</header>

<section class="content-with-sidebar">

    <aside class="sidebar">
        <h3>RuangAksara</h3>
        <a href="{{ route('admin.dashboard') }}" class="active">Home</a>
        <a href="{{ route('admin.users.index') }}">Kelola Data User</a>
        <a href="{{ route('admin.data.index') }}" >Kelola Data Admin</a>
        <a href="{{ route('admin.books.index') }}">Kelola Data Buku</a>
        <a href="{{ route('admin.petugas.index') }}">Kelola Data Petugas</a>
        <a href="{{ route('admin.loans.index') }}">Kelola Peminjaman</a>
        <a href="{{ route('admin.returns.index') }}">Pengajuan Pengembalian</a>

        <a href="#">Profile</a>
    </aside>

    <main class="main-content">

        <section class="hero-card">
            <img src="{{ asset('images/mascot-reading.jpg') }}" alt="Hero">
            <div class="hero-text">
                <h1>Where Knowledge<br>Lives.</h1>
                <p>Baca buku dengan RuangAksara</p>
                <button>Explore More</button>
            </div>
        </section>

        <section class="feature-card">
            <div>
                <h3>Fleksibel</h3>
                <p>Baca dimana saja dan kapan saja</p>
            </div>
            <div>
                <h3>100% Original</h3>
                <p>Kami menjamin original buku</p>
            </div>
        </section>

        <section class="categories" id="categories">
            <div class="section-title category-section-title">
                <a href="{{ route('admin.books.index') }}">See All</a>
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

                <a href="{{ route('admin.books.index', ['kategori' => $genreName]) }}" class="category-card">
                    <img src="{{ $genreImage }}" alt="{{ $genreName }}">
                    <p>{{ $genreName }}</p>
                </a>
            @endforeach

        </div>
        </section>

            <section class="books">

    <div class="section-title">
        <h2>Popular Books</h2>
    </div>

    <div class="buku-grid">

        @foreach($books as $book)
        <a href="{{ route('admin.books.show', $book->id) }}" class="book-card">

            <img src="{{ asset('storage/' . $book->gambar) }}">

            <h4>{{ $book->judul }}</h4>

            <small>{{ $book->penulis }}</small>

        </a>
        @endforeach

    </div>

</section>
           
    </main>

</section>

        <section class="banner">
            <img src="{{ asset('images/mascot-laptop.png') }}">
            <h2>Perpustakaan digital<br>yang menyediakan ribuan koleksi buku<br>untuk memperluas wawasan Anda</h2>
            <img src="{{ asset('images/reading-miring.png') }}">
        </section>

@include('partials.footer')

</body>
</html>
