<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>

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

        th, td {
            border: 1px solid #000;
            padding: 7px;
            text-align: center;
        }

        th {
            font-weight: bold;
            background: #f0f0f0;
        }

       .signature{
            width: fit-content;

            margin-left: 500px;
            margin-top: 55px;

            text-align: left;
            font-size: 11px;
            line-height: 1.25;
        }

        .ttd-space{
            height: 58px;
        }
    </style>
</head>
<body>

    <div class="title">
        LAPORAN PEMINJAMAN BUKU<br>
        DI PERPUSTAKAAN RUANGAKSARA
        @if($judulTanggal)
            {{ $judulTanggal }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Pengembalian</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($loans as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->user->name ?? '-' }}</td>
                    <td>{{ $loan->book->judul ?? '-' }}</td>
                    <td>{{ $loan->book->penulis ?? '-' }}</td>
                    <td>{{ $loan->tanggal_pinjam }}</td>
                    <td>{{ $loan->tanggal_pengembalian }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $loan->status)) }}</td>
                </tr>
            @endforeach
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