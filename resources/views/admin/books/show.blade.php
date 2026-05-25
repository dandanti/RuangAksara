<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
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
        <a href="{{ route('admin.dashboard') }}">Home</a>
        <a href="{{ route('admin.users.index') }}">Kelola Data User</a>
        <a href="{{ route('admin.data.index') }}">Kelola Data Admin</a>
        <a href="{{ route('admin.books.index') }}" class="active">Kelola Data Buku</a>
        <a href="{{ route('admin.petugas.index') }}">Kelola Data Petugas</a>
        <a href="{{ route('admin.loans.index') }}">Kelola Peminjaman</a>
        <a href="{{ route('admin.returns.index') }}">Pengajuan Pengembalian</a>
        <a href="#">Profile</a>
    </aside>

    <main class="main-content">

        <section class="book-detail-admin">
            <div class="book-cover">
                <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
            </div>

            <div class="book-info">
                <h1>{{ $book->judul }}</h1>
                <h3>{{ $book->penulis }}</h3>
                <p>{{ $book->ringkasan ?? '-' }}</p>

                <a href="{{ route('admin.books.edit', $book->id) }}" class="edit-book-btn">
                    EDIT BUKU
                </a>

                <p>
                    Category:
                    <a href="{{ route('admin.books.index', ['kategori' => $book->kategori]) }}" class="category-link">
                        {{ $book->kategori }}
                    </a>
                </p>
            </div>
        </section>

        <section class="review-section">
            <h3 class="review-title">Ulasan Pembaca</h3>

            @forelse($reviews as $review)
                <div class="market-review">
                    <div class="review-top">
                        <div class="user-left">
                            <div class="review-avatar">
                                {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                            </div>

                            <div>
                                <h4>{{ $review->user->name ?? 'User' }}</h4>

                                <div class="review-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete-review" onclick="return confirm('Hapus ulasan ini?')">
                                HAPUS
                            </button>
                        </form>
                    </div>

                    <div class="review-body">
                        <span class="condition">
                            Kondisi: {{ $review->kondisi_buku }}
                        </span>

                        <p>{{ $review->ulasan }}</p>

                        <small>{{ $review->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            @empty
                <p class="empty-review">Belum ada ulasan untuk buku ini.</p>
            @endforelse

            @if($reviews->hasPages())
                <div class="pagination-wrap">
                    {{ $reviews->links() }}
                </div>
            @endif
        </section>

    </main>

</section>

</body>
</html>
