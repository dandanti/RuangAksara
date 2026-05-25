<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman</title>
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

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h3>RuangAksara</h3>

        <a href="{{ route('admin.dashboard') }}">Home</a>
        <a href="{{ route('admin.users.index') }}">Kelola Data User</a>
        <a href="{{ route('admin.data.index') }}">Kelola Data Admin</a>
        <a href="{{ route('admin.books.index') }}">Kelola Data Buku</a>
        <a href="{{ route('admin.petugas.index') }}">Kelola Data Petugas</a>
        <a class="active" href="{{ route('admin.loans.index') }}">Kelola Peminjaman</a>
        <a href="{{ route('admin.returns.index') }}">Pengajuan Pengembalian</a>
        <a href="#">Profile</a>
    </aside>

    <!-- MAIN -->
    <main class="main-content">

        <div class="loan-card">

            <h2>PEMINJAMAN</h2>

            <form method="GET" action="{{ route('admin.loans.index') }}" class="filter-box">
                <input type="date" name="tanggal_awal">
                <input type="date" name="tanggal_akhir">

                <select name="status">
                    <option value="">Keterangan</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="menunggu_pengembalian" {{ request('status') == 'menunggu_pengembalian' ? 'selected' : '' }}>Menunggu Pengembalian</option>
                    <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                </select>

                <button type="submit">Filter</button>
                <td>
                    <a href="{{ route('admin.loans.print', request()->query()) }}" target="_blank">
                        <button type="button" class="print-btn">
                            <img src="{{ asset('images/icons/print.png') }}" alt="print">
                        </button>
                    </a>
                    
                </td>
            </form>

            <table class="loan-table">
                <tr>
                    <th>Nama</th>
                    <th>Buku</th>
                    <th>Penulis</th>
                    <th>Tanggal Pinjam</th>
                    <th>Kembali</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>

                @foreach($loans as $loan)
                <tr>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->book->judul }}</td>
                    <td>{{ $loan->book->penulis }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('d-m-y') }}</td>

                    <td class="
                        @if($loan->status == 'pending') status-pending
                        @elseif($loan->status == 'disetujui') status-disetujui
                        @elseif($loan->status == 'dipinjam') status-dipinjam
                        @elseif($loan->status == 'menunggu_pengembalian') status-pending
                        @elseif($loan->status == 'ditolak') status-ditolak
                        @elseif($loan->status == 'dikembalikan') status-dikembalikan
                        @endif
                    ">
                        {{ ucfirst($loan->status) }}
                    </td>

                    <td>
                        @if($loan->status == 'pending')
                            <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="btn green">Setujui</button>
                            </form>

                            <form action="{{ route('admin.loans.reject', $loan->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="btn red">Tolak</button>
                            </form>

                        @elseif($loan->status == 'disetujui')
                            <form action="{{ route('admin.loans.borrowed', $loan->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="icon-btn">✔</button>
                            </form>

                            <form action="{{ route('admin.loans.cancel', $loan->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="icon-btn">✖</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </table>

            @if($loans->hasPages())
                <div class="pagination-wrap">
                    {{ $loans->links() }}
                </div>
            @endif

        </div>

    </main>

</section>
@include('partials.footer')
</body>
</html>
