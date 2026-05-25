<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas - Detail Buku</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/petugas-book-show.css') }}">
</head>
<body>

<header class="top-navbar">
    <div class="brand">Ruang Aksara</div>

    <div class="search-box">
        <input type="text" placeholder="Search">
        <button>Search</button>
    </div>

    <div class="profile-icon">&hearts;</div>
</header>

<div class="petugas-green-strip"></div>

<section class="content-with-sidebar">
    <aside class="sidebar">
        <h3>RuangAksara</h3>
        <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
        <a href="{{ route('petugas.loans.index') }}">Kelola Peminjaman</a>
        <a href="{{ route('petugas.returns.index') }}">Pengajuan Pengembalian</a>
        <a href="{{ route('petugas.books.index') }}" class="active">Data Buku</a>
        <a href="{{ route('petugas.users.index') }}">Data User</a>
        <a href="#">Profile</a>
        <a href="{{ route('logout') }}">Logout</a>
    </aside>

    <main class="main-content petugas-book-detail-page">
        @php
            $description = data_get($book, 'deskripsi') ?: data_get($book, 'ringkasan');
            $reviewCount = $book->reviews_count ?? $reviews->total();
            $averageRating = $reviewCount ? round($book->reviews_avg_rating ?? 0, 1) : 0;
        @endphp

        <section class="petugas-book-hero">
            <div class="petugas-book-cover">
                <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
            </div>

            <div class="petugas-book-info">
                <h1>{{ $book->judul }}</h1>

                <div class="petugas-rating-row">
                    <span class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($averageRating))
                                &#9733;
                            @else
                                &#9734;
                            @endif
                        @endfor
                    </span>
                    <span>{{ $averageRating }}/5</span>
                    <span>({{ $reviewCount }} review)</span>
                </div>

                <h3>{{ $book->penulis }}</h3>

                <div class="petugas-divider"></div>

                <p class="petugas-description">{{ $description ?: '-' }}</p>

                <a href="{{ route('petugas.books.edit', $book->id) }}" class="petugas-edit-book-btn">
                    EDIT BUKU
                </a>

                <p class="petugas-category">
                    Category:
                    <a href="{{ route('petugas.books.index', ['kategori' => $book->kategori]) }}">
                        {{ $book->kategori ?? '-' }}
                    </a>
                </p>
            </div>
        </section>

        <section class="petugas-feedback">
            <div class="feedback-tabs">
                <h2>Customer Feedback</h2>
            </div>

            @forelse($reviews as $review)
                <article class="feedback-card">
                    <div class="feedback-top">
                        <div class="feedback-user">
                            <div class="feedback-avatar">
                                {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                            </div>

                            <div>
                                <h4>{{ $review->user->name ?? 'User' }}</h4>
                                <div class="feedback-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            &#9733;
                                        @else
                                            &#9734;
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('petugas.reviews.destroy', $review->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete-feedback" onclick="return confirm('Hapus ulasan ini?')">
                                HAPUS
                            </button>
                        </form>
                    </div>

                    <div class="feedback-body">
                        <span>Kondisi: {{ $review->kondisi_buku ?? '-' }}</span>
                        <p>{{ $review->ulasan }}</p>
                        <small>{{ $review->created_at->diffForHumans() }}</small>
                    </div>
                </article>
            @empty
                <p class="empty-feedback">Belum ada ulasan untuk buku ini.</p>
            @endforelse

            @if($reviews->hasPages())
                <div class="pagination-wrap">
                    {{ $reviews->links() }}
                </div>
            @endif
        </section>
    </main>
</section>

@include('partials.footer')

</body>
</html>
