<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas - Edit Buku</title>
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
    <div class="profile-icon">&hearts;</div>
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
        <div class="book-form-card">
            <div class="book-form-header">
                <div>
                    <h2>Edit Buku</h2>
                    <p>Perbarui data buku koleksi RuangAksara.</p>
                </div>
                <a href="{{ route('petugas.books.show', $book->id) }}" class="btn-back">Kembali</a>
            </div>

            @if($errors->any())
                <div class="error-box">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if(session('success'))
                <div class="success-box">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('petugas.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="book-form">
                @csrf
                @method('PUT')

                <div class="form-left">
                    <label>Nama Buku</label>
                    <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" placeholder="Nama Buku" required>

                    <label>Nama Penulis Buku</label>
                    <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}" placeholder="Nama Penulis" required>

                    <label>Ringkasan Buku</label>
                    <textarea name="ringkasan" placeholder="Ringkasan Buku">{{ old('ringkasan', $book->ringkasan) }}</textarea>

                    <label>Stok Buku</label>
                    <input type="number" name="stok" value="{{ old('stok', $book->stok) }}" min="0">

                    <div class="genre-card">
                        <h3>Genre</h3>

                        <div class="genre-list">
                            @forelse($genres as $genre)
                                @php
                                    $genreNama = data_get($genre, 'nama');
                                @endphp

                                <label class="genre-option">
                                    <input type="radio" name="kategori" value="{{ $genreNama }}" {{ old('kategori', $book->kategori) == $genreNama ? 'checked' : '' }} required>
                                    <span>{{ $genreNama }}</span>
                                </label>
                            @empty
                                <p class="empty-genre">Belum ada genre.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="cover-section">
                    <div class="cover-preview">
                        <img id="previewImage" src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
                    </div>

                    <label class="choose-image">
                        Choose Image
                        <input type="file" name="gambar" accept="image/*" onchange="previewBookImage(event)">
                    </label>
                </div>

                <div class="form-submit">
                    <button type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </main>
</section>

@include('partials.footer')

<script>
function previewBookImage(event) {
    const image = document.getElementById('previewImage');

    if (event.target.files && event.target.files[0]) {
        image.src = URL.createObjectURL(event.target.files[0]);
    }
}
</script>

</body>
</html>
