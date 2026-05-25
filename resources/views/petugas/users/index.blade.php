<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas - Data User</title>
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
        <a href="{{ route('petugas.returns.index') }}">Pengajuan Pengembalian</a>
        <a href="{{ route('petugas.books.index') }}">Data Buku</a>
        <a href="{{ route('petugas.users.index') }}" class="active">Data User</a>
        <a href="#">Profile</a>
        <a href="{{ route('logout') }}">Logout</a>
    </aside>

    <main class="main-content">
        <div class="loan-card">
            <div class="admin-filter-header">
                <h2>DATA USER</h2>

                <form method="GET" action="{{ route('petugas.users.index') }}" class="filter-form">
                    <select name="alamat">
                        <option value="">Semua Alamat</option>
                        <option value="Jakarta" {{ request('alamat') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                        <option value="Bogor" {{ request('alamat') == 'Bogor' ? 'selected' : '' }}>Bogor</option>
                        <option value="Depok" {{ request('alamat') == 'Depok' ? 'selected' : '' }}>Depok</option>
                        <option value="Tangerang" {{ request('alamat') == 'Tangerang' ? 'selected' : '' }}>Tangerang</option>
                        <option value="Bekasi" {{ request('alamat') == 'Bekasi' ? 'selected' : '' }}>Bekasi</option>
                    </select>

                    <button type="submit" class="filter-btn">Filter</button>

                    <a href="{{ route('petugas.users.print', request()->query()) }}" target="_blank" class="print-link">
                        <img src="{{ asset('images/icons/print.png') }}" alt="print">
                    </a>
                </form>
            </div>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            <table class="loan-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Role</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->alamat ?? '-' }}</td>
                            <td>{{ $user->role }}</td>
                            <td>
                                <form action="{{ route('petugas.users.destroy', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn-delete-user" onclick="return confirm('Hapus user ini?')">
                                        HAPUS
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;">Tidak ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($users->hasPages())
                <div class="pagination-wrap">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </main>
</section>

@include('partials.footer')

</body>
</html>
