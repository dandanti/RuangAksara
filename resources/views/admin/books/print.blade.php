<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku</title>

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
            margin-bottom: 35px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 7px;
            text-align: center;
        }

        th {
            background: #f0f0f0;
        }

        .signature{
            width: 210px;
            margin-left: 560px;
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
        LAPORAN DATA BUKU<br>
        PERPUSTAKAAN RUANGAKSARA
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Genre</th>
            </tr>
        </thead>

        <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $book->judul }}</td>
                    <td>{{ $book->penulis }}</td>
                    <td>{{ $book->kategori ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature">
        <div>Danti, {{ now()->translatedFormat('d F Y') }}</div>
        <div>Petugas Administrasi,</div>

        <div class="ttd-space"></div>

        <div><b>Wahyu Tjakra</b></div>
        <div>23131342312</div>
    </div>

</body>
</html>