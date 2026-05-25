<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book['judul'] }} - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
</head>
<body>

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
        <a href="{{ route('user') }}">Home ▾</a>
        <a href="{{ route('user') }}#categories">Genre</a>
        <a href="{{ route('buku') }}" class="active">Buku</a>
        <a href="#">Riwayat</a>
    </div>
</nav>

<section class="detail-container">

    <div class="detail-top">

        <div class="detail-image">
            <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
        </div>

        <div class="detail-content">
            <h1>{{ strtoupper($book['judul']) }}</h1>

            <div class="rating">
                ⭐⭐⭐⭐⭐ <span>4 Review</span>
            </div>

            <h3 class="author">{{ strtoupper($book['author']) }}</h3>

            <p class="desc">
                {{ $book['desc'] }}
            </p>
            <h3 class="penulis">
                {{ $book->penulis }}
            </h3>

            <p class="ringkasan">
                {{ $book->ringkasan }}
            </p>

            @auth
                <button type="button" class="btn-pinjam" onclick="openPopup()">
                    Pinjam Buku
                </button>
            @else
                <button type="button" class="btn-pinjam" onclick="window.location.href='{{ route('login') }}'">
                    Pinjam Buku
                </button>
            @endauth

            <p class="category">Category: {{ $book['category'] ?? 'Fiksi' }}</p>
        </div>

    </div>

        <section class="review-section">

            <h3 class="review-title">Ulasan Pembaca</h3>

            @forelse($reviews as $review)

            <div class="market-review">

                <div class="review-top">
                    <div class="user-left">

                        <div class="review-avatar">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                        </div>

                        <div>
                            <h4>{{ $review->user->name }}</h4>

                            <div class="review-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>
                        </div>

                    </div>

                    <span class="review-date">
                        {{ $review->created_at->diffForHumans() }}
                    </span>
                </div>

                <div class="review-body">

                    <span class="condition">
                        Kondisi: {{ $review->kondisi_buku }}
                    </span>

                    <p>{{ $review->ulasan }}</p>

                </div>

            </div>

            @empty

            <p class="empty-review">
                Belum ada ulasan untuk buku ini.
            </p>

            @endforelse

            @if($reviews->hasPages())
                <div class="pagination-wrap">
                    {{ $reviews->links() }}
                </div>
            @endif

        </section>
</section>

@include('partials.footer')


<div class="popup-overlay" id="popupPinjam">
    <div class="popup-box">
        <button type="button" class="popup-close" onclick="document.getElementById('popupPinjam').style.display='none'">×</button>

        <div class="popup-img">
            <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
        </div>

        <div class="popup-content">
            <h2>{{ strtoupper($book['judul']) }}</h2>

            <div class="rating">
                ⭐⭐⭐⭐⭐ <span>4 Review</span>
            </div>

            <h3>{{ strtoupper($book['author']) }}</h3>

            <form action="{{ route('loan.store') }}" method="POST">
                @csrf

                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <label>Tanggal Peminjaman</label>
                <input type="date" name="tanggal_pinjam" id="tanggalPinjam" required readonly>

                <label>Tanggal Pengembalian</label>
                <input type="date" name="tanggal_pengembalian" id="tanggalKembali" required readonly>

                <button type="submit" class="btn-popup">Pinjam Buku</button>
                <p>Noted : tanggal yang tertera adalah 7 hari setelah peminjaman, tanggal terisi secara otomatis saat kamu membuka form ini! </p>
            </form>
        </div>
    </div>
</div>

<!-- POPUP STATUS PEMINJAMAN -->
<div class="popup-overlay" id="popupStatus" style="display:none;">
    <div class="popup-box status-box-style">

        <button type="button" class="popup-close" onclick="closeStatus()">×</button>

        <div class="popup-img">
            <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
        </div>

        <div class="popup-content">
            <h2>{{ strtoupper($book['judul']) }}</h2>

            <div class="rating">
                ⭐⭐⭐⭐⭐ <span>4 Review</span>
            </div>

            <h3>{{ strtoupper($book['author']) }}</h3>

            <div class="status-card">
                <p>Status Peminjaman</p>
                <button 
                        type="button" 
                        class="status-btn" 
                        onclick="window.location.href='{{ route('profile') }}#history'"
                    >
                        Menunggu Konfirmasi
                </button>
            </div>
        </div>

    </div>
</div>


<script>
function openPopup() {
    const popup = document.getElementById('popupPinjam');

    popup.style.display = 'flex';

    setTimeout(() => {
        popup.classList.add('show');
    }, 10);

    let tanggalPinjam = document.getElementById('tanggalPinjam');
    let tanggalKembali = document.getElementById('tanggalKembali');

    let today = new Date();

    tanggalPinjam.value = today.toISOString().split('T')[0];

    let kembali = new Date(today);
    kembali.setDate(kembali.getDate() + 7);

    tanggalKembali.value = kembali.toISOString().split('T')[0];
}
</script>
<script>
function openPopup() {
    const popup = document.getElementById('popupPinjam');

    popup.style.display = 'flex';
    setTimeout(() => {
        popup.classList.add('show');
    }, 10);

    let tanggalPinjam = document.getElementById('tanggalPinjam');
    let tanggalKembali = document.getElementById('tanggalKembali');

    let today = new Date();

    tanggalPinjam.value = today.toISOString().split('T')[0];

    let kembali = new Date(today);
    kembali.setDate(kembali.getDate() + 7);

    tanggalKembali.value = kembali.toISOString().split('T')[0];
}

function closePopup(id) {
    const popup = document.getElementById(id);

    popup.classList.remove('show');

    setTimeout(() => {
        popup.style.display = 'none';
    }, 350);
}

function pinjamBuku() {
    closePopup('popupPinjam');

    setTimeout(() => {
        const status = document.getElementById('popupStatus');

        status.style.display = 'flex';

        setTimeout(() => {
            status.classList.add('show');
        }, 10);
    }, 350);
}

function closeStatus() {
    closePopup('popupStatus');
}
</script>

</body>
</html>
