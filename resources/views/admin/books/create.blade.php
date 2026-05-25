<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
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
        <div class="book-form-card">
            <div class="book-form-header">
                <div>
                    <h2>Tambah Buku</h2>
                    <p>Masukkan data buku baru ke koleksi RuangAksara.</p>
                </div>
                <a href="{{ route('admin.books.index') }}" class="btn-back">Kembali</a>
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

            <form id="adminGenreStoreForm" action="{{ route('admin.genres.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
            </form>

            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="book-form">
                @csrf

                <div class="form-left">
                    <label>Nama Buku</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Nama Buku" required>

                    <label>Nama Penulis Buku</label>
                    <input type="text" name="penulis" value="{{ old('penulis') }}" placeholder="Nama Penulis" required>

                    <label>Ringkasan Buku</label>
                    <textarea name="ringkasan" placeholder="Ringkasan Buku">{{ old('ringkasan') }}</textarea>

                    <label>Stok Buku</label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0">

                    <div class="genre-card">
                        <h3>RuangAksara</h3>

                        <div class="genre-list">
                            @forelse($genres as $genre)
                                @php
                                    $genreNama = data_get($genre, 'nama');
                                @endphp

                                <label class="genre-option">
                                    <input type="radio" name="kategori" value="{{ $genreNama }}" {{ old('kategori') == $genreNama ? 'checked' : '' }} required>
                                    <span>{{ $genreNama }}</span>
                                </label>
                            @empty
                                <p class="empty-genre">Belum ada genre.</p>
                            @endforelse
                        </div>

                        <button type="button" class="add-genre-toggle" data-target="adminAddGenreForm">
                            Tambah Genre Lainnya
                        </button>

                        <div id="adminAddGenreForm" class="add-genre-form {{ old('nama') ? 'is-open' : '' }}">
                            <label>Nama Genre</label>
                            <input form="adminGenreStoreForm" type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama kategori/genre">

                            <label>Image Genre</label>
                            <input form="adminGenreStoreForm" type="file" name="gambar" accept="image/*">

                            <button form="adminGenreStoreForm" type="submit">Simpan Genre</button>
                        </div>
                    </div>
                </div>

                <div class="cover-section">
                    <div class="cover-preview">
                        <img id="previewImage" src="{{ asset('images/book1.png') }}" alt="Preview">
                    </div>

                    <label class="choose-image">
                        Choose Image
                        <input type="file" name="gambar" accept="image/*" required onchange="previewBookImage(event)">
                    </label>
                </div>

                <div class="form-submit">
                    <button type="submit">Tambah Buku</button>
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

document.querySelectorAll('.add-genre-toggle').forEach(function (button) {
    button.addEventListener('click', function () {
        const target = document.getElementById(button.dataset.target);

        if (target) {
            target.classList.toggle('is-open');
        }
    });
});
</script>

</body>
</html>
