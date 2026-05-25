<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Petugas</title>

    <style>
        body{
            font-family: "Times New Roman";
            margin:40px;
            font-size:14px;
        }

        .title{
            text-align:center;
            font-size:22px;
            font-weight:bold;
            margin-bottom:40px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:10px;
            text-align:center;
        }

        th{
            background:#eee;
        }

        .ttd{
            width:250px;
            margin-left:auto;
            margin-top:70px;
            text-align:left;
        }
    </style>
</head>
<body>

<div class="title">
    LAPORAN DATA PETUGAS <br>
    PERPUSTAKAAN RUANGAKSARA
</div>

<table>
    <thead>
        <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>EMAIL</th>
        </tr>
    </thead>

    <tbody>
        @foreach($petugas as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->email }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="ttd">
    <p>Bogor, {{ date('d M Y') }}</p>
    <br><br><br>

    <p><b>Petugas Administrasi</b></p>
</div>

</body>
</html>