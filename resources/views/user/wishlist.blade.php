<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wishlist - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/book.css') }}">
</head>
<body>

<div class="top-bar">
    <span>📍 Jawa Barat, Bogor, Jl. in aja dulu</span>
</div>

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

    <div class="menu">
        <a href="{{ route('user') }}">Home</a>
        <a href="{{ route('user') }}#categories">Genre</a>
        <a href="{{ route('buku') }}">Buku</a>
        <a href="{{ route('profile') }}#history">Riwayat</a>
    </div>
</nav>

<section class="buku-page">
    <h2>Wishlist Buku</h2>

    <div class="buku-grid">
        @forelse($books as $book)
            <div class="book-card">
                <a href="{{ route('buku.detail', $book->id) }}">
                    <img src="{{ asset('storage/' . $book->gambar) }}">
                    <h4>{{ $book->judul }}</h4>
                    <p>{{ $book->penulis }}</p>
                </a>
            </div>
        @empty
            <p>Belum ada buku di wishlist.</p>
        @endforelse
    </div>
</section>

</body>
</html>