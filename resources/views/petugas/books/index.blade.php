<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas - Data Buku</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/petugas-books.css') }}">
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

        <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
        <a href="{{ route('petugas.loans.index') }}">Kelola Peminjaman</a>
        <a href="{{ route('petugas.returns.index') }}">Pengajuan Pengembalian</a>
        <a href="{{ route('petugas.books.index') }}" class="active">Data Buku</a>
        <a href="{{ route('petugas.users.index') }}">Data User</a>
        <a href="#">Profile</a>
        <a href="{{ route('logout') }}">Logout</a>
    </aside>

    <main class="main-content">
        <div class="petugas-book-header">
            <h2>DATA BUKU</h2>

        <div class="petugas-book-actions">
            <form method="GET" action="{{ route('petugas.books.index') }}" class="petugas-book-filter">
                <input type="date" name="start_date" value="{{ request('start_date') }}">
                <input type="date" name="end_date" value="{{ request('end_date') }}">

                <select name="kategori">
                    <option value="">Semua Genre</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->nama }}" {{ request('kategori') == $genre->nama ? 'selected' : '' }}>
                            {{ $genre->nama }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">Filter</button>
            </form>

            <a href="{{ route('admin.books.print', request()->query()) }}" target="_blank" class="petugas-print-link">
                <img src="{{ asset('images/icons/print.png') }}" alt="print">
            </a>

            <a href="{{ route('petugas.books.create') }}" class="petugas-add-book">
                Tambah Buku
            </a>
        </div>
    </div>


        <div class="petugas-book-grid">
            @forelse($books as $book)
                <article class="petugas-book-card">
                    <a href="{{ route('petugas.books.show', $book->id) }}" class="petugas-book-cover-link">
                        <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
                    </a>

                    <div class="petugas-book-info">
                        <small>{{ $book->penulis }}</small>
                        <h4>{{ $book->judul }}</h4>
                        <a href="{{ route('petugas.books.edit', $book->id) }}" class="petugas-book-edit-link">
                            Edit Buku
                        </a>
                    </div>
                </article>
            @empty
                <p class="empty-books">Belum ada data buku.</p>
            @endforelse
        </div>

        <div class="pagination-wrap">
            {{ $books->links() }}
        </div>
    </main>
</section>

@include('partials.footer')

</body>
</html>
