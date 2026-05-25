<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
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
        <a href="#">Kelola Data Admin</a>
        <a class="active" href="{{ route('admin.books.index') }}">Kelola Data Buku</a>
        <a href="{{ route('admin.petugas.index') }}">Kelola Data Petugas</a>
        <a href="{{ route('admin.loans.index') }}">Kelola Peminjaman</a>
        <a href="{{ route('admin.returns.index') }}">Pengajuan Pengembalian</a>
        <a href="#">Profile</a>
    </aside>

    <main class="main-content">

        <div class="edit-book-card">
            <h2>Edit Buku</h2>

            <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="edit-book-layout">

                    <div class="edit-form-left">

                        <label>Nama Buku</label>
                        <input type="text" name="judul" value="{{ old('judul', $book->judul) }}">

                        <label>Nama Penulis Buku</label>
                        <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}">

                        <label>Ringkasan Buku</label>
                        <textarea name="ringkasan">{{ old('ringkasan', $book->ringkasan) }}</textarea>

                        <label>Stok Buku</label>
                        <input type="number" name="stok" value="{{ old('stok', $book->stok) }}">

                        <div class="genre-box">
                            <h3>RuangAksara</h3>

                            @foreach($genres ?? [] as $genre)
                                @php
                                    $genreNama = data_get($genre, 'nama');
                                @endphp

                                <p class="genre-item {{ $book->kategori == $genreNama ? 'active' : '' }}" data-value="{{ $genreNama }}">
                                    {{ $genreNama }}
                                </p>
                            @endforeach

                            <input type="hidden" name="kategori" id="kategori" value="{{ old('kategori', $book->kategori) }}">
                        </div>

                        <div class="edit-actions">
                            <button type="submit" class="btn-save-book">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('admin.books.show', $book->id) }}" class="btn-cancel-book">
                                Batal
                            </a>
                        </div>

                    </div>

                    <div class="edit-form-right">
                        <img src="{{ asset('storage/' . $book->gambar) }}" class="preview-book" id="preview">

                        <label class="choose-image">
                            Choose Image
                            <input type="file" name="gambar" onchange="previewImage(event)">
                        </label>
                    </div>

                </div>
            </form>
        </div>

    </main>

</section>
@include('partials.footer')

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
}

document.addEventListener('DOMContentLoaded', function () {
    const genreItems = document.querySelectorAll('.genre-item');
    const kategoriInput = document.getElementById('kategori');

    genreItems.forEach(function (item) {
        item.addEventListener('click', function () {
            genreItems.forEach(function (i) {
                i.classList.remove('active');
            });

            item.classList.add('active');
            kategoriInput.value = item.getAttribute('data-value');
        });
    });
});
</script>

</body>
</html>
