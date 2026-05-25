<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas - Pengajuan Pengembalian</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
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
        <a href="{{ route('petugas.returns.index') }}" class="active">Pengajuan Pengembalian</a>
        <a href="{{ route('petugas.books.index') }}">Data Buku</a>
        <a href="{{ route('petugas.users.index') }}">Data User</a>
        <a href="#">Profile</a>
        <a href="{{ route('logout') }}">Logout</a>
    </aside>

    <main class="main-content">
        <div class="loan-card">
            <h2>PENGAJUAN PENGEMBALIAN</h2>

            <table class="loan-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Buku</th>
                        <th>Penulis</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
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
                            <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('d-m-y') }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $loan->status)) }}</td>
                            <td>
                                <form action="{{ route('petugas.returns.approve', $loan->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-approve">Setujui</button>
                                </form>

                                <form action="{{ route('petugas.returns.reject', $loan->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-reject">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">Belum ada pengajuan pengembalian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($loans->hasPages())
                <div class="pagination-wrap">
                    {{ $loans->links() }}
                </div>
            @endif
        </div>
    </main>
</section>

</body>
</html>
