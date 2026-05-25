<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengajuan Pengembalian</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            margin: 45px;
            color: #000;
        }

        .title {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.5;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 7px;
            text-align: center;
        }

        th {
            background: #f0f0f0;
        }

        .signature {
            width: fit-content;
            margin-left: 500px;
            margin-top: 55px;
            text-align: left;
            font-size: 11px;
            line-height: 1.25;
        }

        .ttd-space {
            height: 58px;
        }
    </style>
</head>
<body>

    <div class="title">
        LAPORAN PENGAJUAN PENGEMBALIAN<br>
        DI PERPUSTAKAAN RUANGAKSARA{{ $judulStatus }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status Pengembalian</th>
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
                    $returnLabels = [
                        'menunggu_pengembalian' => 'Menunggu Pengembalian',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                    ];
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->user->name ?? '-' }}</td>
                    <td>{{ $loan->book->judul ?? '-' }}</td>
                    <td>{{ $loan->book->penulis ?? '-' }}</td>
                    <td>{{ $loan->tanggal_pinjam ?? '-' }}</td>
                    <td>{{ $loan->tanggal_pengembalian ?? '-' }}</td>
                    <td>{{ $returnLabels[$returnStatus] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data pengajuan pengembalian.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        Danti, {{ now()->translatedFormat('d F Y') }}<br>
        Petugas Administrasi,

        <div class="ttd-space"></div>

        <strong>Wahyu Tjakra</strong><br>
        23131342312
    </div>

</body>
</html>
