<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Admin</title>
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
        <a href="{{ route('admin.data.index') }}" class="active">Kelola Data Admin</a>
        <a href="{{ route('admin.books.index') }}">Kelola Data Buku</a>
        <a href="{{ route('admin.petugas.index') }}">Kelola Data Petugas</a>
        <a href="{{ route('admin.loans.index') }}">Kelola Peminjaman</a>
        <a href="{{ route('admin.returns.index') }}">Pengajuan Pengembalian</a>
        <a href="#">Profile</a>
    </aside>

    <main class="main-content">

        <div class="data-card">

            <div class="card-header">
                <div>
                    <h1>DATA ADMIN</h1>
                    <p>Kelola akun admin RuangAksara.</p>
                </div>

                <a href="{{ route('admin.data.create') }}" class="btn-add">
                    + Tambah Admin
                </a>
            </div>

            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            @if(session('warning'))
                <div class="alert warning">{{ session('warning') }}</div>
            @endif

            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="action-col">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($admins as $admin)
                            <tr>
                                <td class="name-cell">{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>
                                    <span class="role-badge">{{ $admin->role }}</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.data.edit', $admin->id) }}" class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.data.destroy', $admin->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus admin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-text">Belum ada data admin.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($admins->hasPages())
                <div class="pagination-wrap">
                    {{ $admins->links() }}
                </div>
            @endif

        </div>

    </main>

</section>

@include('partials.footer')

<style>
.data-card {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 10px;
    padding: 42px 46px;
    width: 100%;
    box-shadow: 0 10px 28px rgba(0,0,0,.04);
}

.card-header {
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: center;
    gap: 24px;
    margin-bottom: 34px;
}


.card-header h1 {
    font-size: 34px;
    color: #001b33;
    margin-bottom: 8px;
}

.card-header p {
    color: #6b7280;
    font-size: 15px;
}

.btn-add {
    min-width: 170px;
    height: 48px;
    background: #8caf8a;
    color: #fff;
    text-decoration: none;
    padding: 0 22px;
    border-radius: 26px;
    font-weight: 700;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    overflow: visible;
}

.btn-add:hover {
    background: #789e76;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 720px;
}

.data-table th {
    text-align: left;
    font-size: 16px;
    color: #001b33;
    padding: 16px 14px;
    border-bottom: 1px solid #e5e7eb;
}

.data-table td {
    padding: 18px 14px;
    font-size: 16px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.name-cell {
    font-weight: 700;
    color: #001b33;
}

.role-badge {
    display: inline-block;
    background: #eaf4ec;
    color: #1f6b36;
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
}

.action-col {
    width: 190px;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 10px;
}

.action-buttons form {
    margin: 0;
}

.btn-edit,
.btn-delete {
    border: none;
    border-radius: 18px;
    padding: 9px 16px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-edit {
    background: #eef2ff;
    color: #3730a3;
}

.btn-delete {
    background: #f04b4b;
    color: #fff;
}

.btn-edit:hover {
    background: #e0e7ff;
}

.btn-delete:hover {
    background: #d93f3f;
}

.empty-text {
    text-align: center;
    color: #777;
    padding: 34px !important;
}

.alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.alert.success {
    background: #d4edda;
    color: #155724;
}

.alert.warning {
    background: #fff3cd;
    color: #856404;
}

.alert.error {
    background: #f8d7da;
    color: #721c24;
}

.alert p {
    margin: 0;
}

@media (max-width: 900px) {
    .data-card {
        padding: 28px 22px;
    }

    .card-header {
        grid-template-columns: 1fr;
        align-items: stretch;
    }

    .btn-add {
        width: 100%;
        min-width: 0;
        text-align: center;
    }
}

</style>

</body>
</html>
