<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Pengembalian</title>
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
        <a href="{{ route('admin.data.index') }}">Kelola Data Admin</a>
        <a href="{{ route('admin.books.index') }}">Kelola Data Buku</a>
        <a href="{{ route('admin.petugas.index') }}">Kelola Data Petugas</a>
        <a href="{{ route('admin.loans.index') }}">Kelola Peminjaman</a>
        <a class="active" href="{{ route('admin.returns.index') }}">Pengajuan Pengembalian</a>
        <a href="#">Profile</a>
    </aside>

    <main class="main-content">
        <div class="loan-card">
            <div class="admin-filter-header">
                <h2>PENGAJUAN PENGEMBALIAN</h2>

                <form method="GET" action="{{ route('admin.returns.index') }}" class="filter-form">
                    <select name="status">
                        <option value="">Semua</option>
                        @foreach($returnStatuses as $value => $label)
                            <option value="{{ $value }}" {{ $selectedStatus === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="filter-btn">Filter</button>

                    <a href="{{ route('admin.returns.index') }}" class="filter-btn reset-link">Reset</a>

                    <a href="{{ route('admin.returns.print', request()->query()) }}" target="_blank" class="print-link">
                        <img src="{{ asset('images/icons/print.png') }}" alt="print">
                    </a>
                </form>
            </div>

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
                        @php
                            $returnStatus = $loan->return_status
                                ?: ($loan->status === 'menunggu_pengembalian'
                                    ? 'menunggu_pengembalian'
                                    : ($loan->status === 'dikembalikan'
                                        ? 'disetujui'
                                        : ($loan->status === 'dipinjam' && $loan->catatan_pengembalian ? 'ditolak' : null)));
                            $returnLabel = $returnStatuses[$returnStatus] ?? ucwords(str_replace('_', ' ', $loan->status));
                        @endphp
                        <tr>
                            <td>{{ $loan->user->name ?? '-' }}</td>
                            <td>{{ $loan->book->judul ?? '-' }}</td>
                            <td>{{ $loan->book->penulis ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d-m-y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('d-m-y') }}</td>
                            <td>{{ $returnLabel }}</td>
                            <td>
                                @if($returnStatus === 'menunggu_pengembalian')
                                    <form action="{{ route('admin.returns.approve', $loan->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn-approve">Setujui</button>
                                    </form>

                                    <form action="{{ route('admin.returns.reject', $loan->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn-reject">Tolak</button>
                                    </form>
                                @else
                                    -
                                @endif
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
