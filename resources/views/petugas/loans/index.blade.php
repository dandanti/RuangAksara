<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas - Peminjaman</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/petugas-loans.css') }}">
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
        <a href="{{ route('petugas.loans.index') }}" class="active">Kelola Peminjaman</a>
            <a href="{{ route('petugas.returns.index') }}">Pengajuan Pengembalian</a>
            <a href="{{ route('petugas.books.index') }}">Data Buku</a>
            <a href="{{ route('petugas.users.index') }}">Data User</a>
            <a href="#">Profile</a>
            <a href="{{ route('logout') }}">Logout</a>
    </aside>

    <main class="main-content">

        <div class="loan-card">

            <div class="page-header">
                <div>
                    <h2>PEMINJAMAN</h2>
                    <p>Kelola status peminjaman buku dari user.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ route('petugas.loans.index') }}" class="filter-box">
                <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                </select>

                <button type="submit" class="btn-filter">Filter</button>

                <a href="{{ route('petugas.loans.print', request()->query()) }}" target="_blank" class="print-btn">
                    <img src="{{ asset('images/icons/print.png') }}" alt="print">
                </a>
            </form>

            <div class="table-wrapper">
                <table class="loan-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Buku</th>
                            <th>Penulis</th>
                            <th>Tanggal Pinjam</th>
                            <th>Kembali</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($loans as $loan)
                            <tr>
                                <td>{{ $loan->user->name ?? '-' }}</td>
                                <td>{{ $loan->book->judul ?? '-' }}</td>
                                <td>{{ $loan->book->penulis ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('d-m-Y') }}</td>

                                <td>
                                    <span class="status-badge
                                        @if($loan->status == 'pending') status-pending
                                        @elseif($loan->status == 'disetujui') status-disetujui
                                        @elseif($loan->status == 'dipinjam') status-dipinjam
                                        @elseif($loan->status == 'ditolak') status-ditolak
                                        @elseif($loan->status == 'dibatalkan') status-dibatalkan
                                        @elseif($loan->status == 'dikembalikan') status-dikembalikan
                                        @endif
                                    ">
                                        {{ ucfirst(str_replace('_', ' ', $loan->status)) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        @if($loan->status == 'pending')
                                            <form action="{{ route('petugas.loans.approve', $loan->id) }}" method="POST">
                                                @csrf
                                                <button class="btn-action green">Setujui</button>
                                            </form>

                                            <form action="{{ route('petugas.loans.reject', $loan->id) }}" method="POST">
                                                @csrf
                                                <button class="btn-action red">Tolak</button>
                                            </form>

                                        @elseif($loan->status == 'disetujui')
                                            <form action="{{ route('petugas.loans.borrowed', $loan->id) }}" method="POST">
                                                @csrf
                                                <button class="btn-action green">Dipinjam</button>
                                            </form>

                                            <form action="{{ route('petugas.loans.cancel', $loan->id) }}" method="POST">
                                                @csrf
                                                <button class="btn-action red">Batal</button>
                                            </form>
                                        @else
                                            <span class="no-action">Selesai</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-text">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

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
