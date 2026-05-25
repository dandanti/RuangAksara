<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - RuangAksara</title>
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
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
        <a href="{{ route('profile') }}#history"
           class="{{ request()->routeIs('profile') ? 'active' : '' }}">
            Riwayat
        </a>
    </div>
</nav>

<section class="top-profile">
    <div class="card profile-card">
        <img src="{{ asset('images/smiski.yoga.jpg') }}" class="avatar" alt="profile">

        <h3>{{ $user->name }}</h3>
        <p>PEMINJAM</p>
        <a href="#">Edit<br>Profile</a>
    </div>

    <div class="card address-card">
        <h4>BILLING ADDRESS</h4>
        <h3>{{ $user->name }}</h3>
        <p>{{ $user->alamat ?? '-' }}</p>
        <p>{{ $user->email }}</p>

        <a href="{{ route('logout') }}">
            <button style="background:#e74c3c;color:white;border:none;padding:10px 20px;border-radius:20px;margin-top:10px;cursor:pointer;">
                Log Out
            </button>
        </a>
    </div>
</section>

<main class="container">

<section class="history-card" id="history">
    <h2>History Books</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>CETAK</th>
                <th>BUKU</th>
                <th>TANGGAL</th>
                <th>STATUS</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
        @forelse($loans as $loan)
            <tr>
                <td>
                   @if(
                        $loan->status == 'disetujui' ||
                        $loan->status == 'dipinjam' ||
                        $loan->status == 'dikembalikan'
                    )
                        <button class="print" onclick="openReceipt('{{ $loan->id }}')">
                            <img src="{{ asset('images/icons/print.png') }}" alt="print">
                        </button>
                    @else
                        -
                    @endif
                </td>

                <td>{{ $loan->book->judul ?? '-' }}</td>

                <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M, Y') }}</td>

                <td>
                    {{ ucwords(str_replace('_', ' ', $loan->status)) }}
                </td>

                <td>
                   @if($loan->status == 'disetujui' || $loan->status == 'dipinjam')

    <button type="button"
            class="btn-kembali"
            onclick="openReturnForm('{{ $loan->id }}')">
        Kembalikan
    </button>

                @elseif($loan->status == 'menunggu_pengembalian')

                    <span class="status-pending">
                        MENUNGGU
                    </span>

                @elseif($loan->status == 'dikembalikan' && !$loan->review)

                    <a href="{{ route('reviews.create', $loan->id) }}"
                    class="btn-ulasan">
                        Ulas Buku
                    </a>

                @elseif($loan->review)

                    <span class="status-selesai">
                        SUDAH DIULAS
                    </span>

                @elseif($loan->status == 'ditolak')

                    <span class="status-ditolak">
                        DITOLAK
                    </span>

                @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center;">
                    Belum ada riwayat peminjaman
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    @if($loans->hasPages())
        <div class="pagination-wrap">
            {{ $loans->links() }}
        </div>
    @endif
</section>

</main>

@foreach($loans as $loan)

<!-- POPUP STRUK -->
<div class="receipt-overlay" id="receipt-{{ $loan->id }}" style="display:none;">
    <div class="receipt-box">

        <h3>PEMINJAMAN BUKU</h3>

        <div class="receipt-top">
            <div>
                <b>Petugas</b>
                <p>Phone: (029) 555-0114</p>
                <p>Email: ruangaksara@gmail.com</p>
            </div>

            <div>
                <b>RuangAksara</b>
                <p>Cibadak, Kota Bogor</p>
            </div>
        </div>

        <hr>

        <div class="receipt-row">
            <span>Deskripsi Buku</span>
            <span>Qty</span>
        </div>

        <div class="receipt-row">
            <b>{{ $loan->book->judul ?? '-' }}</b>
            <b>1</b>
        </div>

        <div class="receipt-row grey">
            <span>Tanggal Peminjaman</span>
            <span>Tanggal Pengembalian</span>
        </div>

        <div class="receipt-row">
            <b>
                {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d F Y') }}
            </b>

            <b>
                {{ $loan->tanggal_dikembalikan
                    ? \Carbon\Carbon::parse($loan->tanggal_dikembalikan)->format('d F Y')
                    : \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('d F Y')
                }}
            </b>
        </div>

        <hr>

        <div class="receipt-row">
            <div>
                <span>Disetujui Oleh</span>
                <p>Admin RuangAksara</p>
            </div>

            <div>
                <span>Status</span>
                <p>{{ ucwords(str_replace('_', ' ', $loan->status)) }}</p>
            </div>
        </div>

        <div class="receipt-actions">
            <button class="print-receipt" onclick="window.print()">
                <img src="{{ asset('images/icons/print.png') }}" alt="print">
            </button>

            <button class="close-receipt" onclick="closeReceipt('{{ $loan->id }}')">
                Tutup
            </button>
        </div>

    </div>
</div>

<!-- POPUP AJUKAN PENGEMBALIAN -->
<div class="return-overlay" id="return-{{ $loan->id }}" style="display:none;">
    <div class="return-box">
        <h3>Ajukan Pengembalian</h3>

        <p><b>Buku:</b> {{ $loan->book->judul ?? '-' }}</p>
        <p>Yakin ingin mengajukan pengembalian buku ini?</p>

            <form action="{{ route('loans.return.request', $loan->id) }}"
                method="POST"
                onsubmit="return validateReturnForm({{ $loan->id }})">

                @csrf

                <textarea
                    id="catatan-{{ $loan->id }}"
                    name="catatan"
                    placeholder="Alasan pengembalian..."
                    rows="4"></textarea>

                <small id="warning-{{ $loan->id }}"
                    class="error-text"
                    style="display:none;">
                    Alasan pengembalian wajib diisi.
                </small>

                <div class="return-actions">
                    <button type="submit" class="btn-submit-return">
                        Kirim Pengajuan
                    </button>

                    <button type="button"
                            class="btn-cancel-return"
                            onclick="closeReturnForm('{{ $loan->id }}')">
                        Batal
                    </button>
                </div>

            </form>
    </div>
</div>

@endforeach

<script>
function openReceipt(id) {
    const receipt = document.getElementById('receipt-' + id);
    if (receipt) receipt.style.display = 'flex';
}

function closeReceipt(id) {
    const receipt = document.getElementById('receipt-' + id);
    if (receipt) receipt.style.display = 'none';
}

function openReturnForm(id) {
    const form = document.getElementById('return-' + id);
    if (form) form.style.display = 'flex';
}

function closeReturnForm(id) {
    const form = document.getElementById('return-' + id);
    if (form) form.style.display = 'none';
}
function validateReturnForm(id) {

    const textarea = document.getElementById('catatan-' + id);
    const warning = document.getElementById('warning-' + id);

    if (textarea.value.trim() === '') {

        warning.style.display = 'block';
        textarea.focus();

        return false;
    }

    warning.style.display = 'none';

    return true;
}
</script>

</body>
</html>
