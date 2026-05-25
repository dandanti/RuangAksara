<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku - RuangAksara</title>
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
            <a href="{{ route('profile') }}#history">
                <img src="{{ asset('images/icons/profile.png') }}" alt="profile">
            </a>
        </div>
    </div>

    <div class="menu">
        <a href="{{ route('user') }}">Home</a>
        <a href="{{ route('user') }}#categories">Genre</a>
        <a href="{{ route('buku') }}" class="active">Buku</a>
        <a href="{{ route('profile') }}#history">Riwayat</a>
    </div>
</nav>

<section class="buku-page">
    <div class="buku-grid">

        @foreach($books as $book)

            <div class="book-card">

                <form action="{{ route('wishlist.toggle', $book->id) }}" method="POST" class="wishlist-form">
                    @csrf

                    <button type="submit" class="wishlist-btn">
                        @if(in_array($book->id, session('wishlist', [])))
                            ❤️
                        @else
                            🤍
                        @endif
                    </button>
                </form>

                <a href="{{ route('buku.detail', $book->id) }}">
                    <img src="{{ asset('storage/' . $book->gambar) }}">
                    <h4>{{ $book->judul }}</h4>
                    <p>{{ $book->penulis }}</p>
                </a>

            </div>

        @endforeach

    </div>

    <div class="pagination-wrap">
        {{ $books->links() }}
    </div>
</section>

@include('partials.footer')

</body>
</html>
