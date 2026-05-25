<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Buku</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/book-create.css') }}">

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

    <!-- SIDEBAR -->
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

    <!-- MAIN -->
    <main class="main-content">

        <!-- HEADER ACTION -->
        <!-- HEADER ACTION -->
<div class="admin-book-header">
    <h2>Kelola Buku</h2>

    <form method="GET" action="{{ route('admin.books.index') }}" class="book-filter-form">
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

    <a href="{{ route('admin.books.print', request()->query()) }}" target="_blank" class="print-link">
        <img src="{{ asset('images/icons/print.png') }}" alt="print">
    </a>

    <a href="{{ route('admin.books.create') }}" class="add-book-btn">Tambah Buku</a>
</div>

<div class="buku-grid">

    @foreach($books as $book)
        <a href="{{ route('admin.books.show', $book->id) }}" class="book-card">

            <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">

            <h4>{{ $book->judul }}</h4>
            <p>{{ $book->penulis }}</p>

        </a>
    @endforeach

</div>

<div class="pagination-wrap">
    {{ $books->links() }}
</div>

    </main>

</section>
@include('partials.footer')
</body>
</html>
