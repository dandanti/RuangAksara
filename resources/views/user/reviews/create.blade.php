<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ulas Buku - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/review.css') }}">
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

    <form action="{{ route('reviews.store', $loan->id) }}" method="POST" class="review-form">
        @csrf

        <div class="review-head">
            <div>
                <h2>Tulis Ulasan Tentang Buku Yang Kamu Baca!</h2>
                <p>Tulis ulasanmu dan bantu pengunjung lain menemukan buku terbaik.</p>
            </div>

            <div class="rating-box">

                <input type="radio" name="rating" id="star5" value="5">
                <label for="star5">★</label>

                <input type="radio" name="rating" id="star4" value="4">
                <label for="star4">★</label>

                <input type="radio" name="rating" id="star3" value="3">
                <label for="star3">★</label>

                <input type="radio" name="rating" id="star2" value="2">
                <label for="star2">★</label>

                <input type="radio" name="rating" id="star1" value="1">
                <label for="star1">★</label>

            </div>
        </div>

        <div class="input-row">
            <input type="text" value="{{ $loan->book->judul ?? '-' }}" readonly>
            <input type="text" value="{{ $loan->book->penulis ?? '-' }}" readonly>
        </div>

        <select name="kondisi_buku" required>
            <option value="">Pilih Kondisi Buku</option>
            <option value="Baik">Baik</option>
            <option value="Cukup Baik">Cukup Baik</option>
            <option value="Rusak Ringan">Rusak Ringan</option>
            <option value="Rusak">Rusak</option>
        </select>

        <textarea name="ulasan" placeholder="Tulis ulasan kamu..." required></textarea>

        <button type="submit">Kirim Ulasan!</button>
    </form>

</section>

@include('partials.footer')

</body>
</html>