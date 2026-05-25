<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Akun Admin RuangAksara</title>
</head>
<body>
    <h2>Akun Admin RuangAksara</h2>

    <p>Halo {{ $admin->name }},</p>

    <p>Akun admin kamu sudah dibuat.</p>

    <p>
        <strong>Email:</strong> {{ $admin->email }}<br>
        <strong>Password sementara:</strong> {{ $password }}
    </p>

    <p>Silakan login melalui halaman admin:</p>

    <p>
        <a href="{{ url('/admin/login') }}">Login Admin RuangAksara</a>
    </p>

    <p>Setelah login, kamu bisa mengganti password akunmu.</p>

    <p>Terima kasih,<br>RuangAksara</p>
</body>
</html>
