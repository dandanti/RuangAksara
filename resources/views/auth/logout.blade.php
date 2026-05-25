<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout - RuangAksara</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff;
        }

        .logout-header {
            height: 65px;
            display: flex;
            align-items: center;
            padding-left: 180px;
            border-bottom: 1px solid #eee;
            font-weight: bold;
            color: #123d19;
        }

        .logout-wrapper {
            min-height: 520px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 35px;
        }

        .logout-img img {
            width: 320px;
        }

        .logout-content {
            width: 330px;
        }

        .logout-content h1 {
            font-size: 40px;
            line-height: 1.1;
            margin: 0 0 10px;
            color: #222;
        }

        .logout-content p {
            font-size: 13px;
            color: #777;
            line-height: 1.5;
        }

        .logout-action {
            width: 320px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 22px;
        }

        .logout-btn-main {
            width: 100%;
            border: none;
            background: #8bad8c;
            color: white;
            padding: 11px;
            border-radius: 20px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="logout-header">
    ‹ &nbsp; RuangAksara
</div>

<div class="logout-wrapper">

    <div class="logout-img">
        <img src="{{ asset('images/smiski.yoga.jpg') }}" alt="logout">
    </div>

    <div class="logout-content">
        <h1>Sampai Jumpa<br>Di lain Waktu.</h1>
        <p>
            Pikiran besar dan jangan terbatas oleh apa yang kamu ketahui,
            perbanyak wawasanmu dengan membaca di perpustakaan.
        </p>
    </div>

    <div class="logout-action">
        <a href="{{ route('landing') }}">
            <button class="logout-btn-main">Log Out</button>
        </a>
    </div>

</div>

</body>
</html>