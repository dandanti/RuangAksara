<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Admin</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #fff;
    color: #111;
}

.top-dark {
    height: 62px;
    background: #1f1f1f;
}

.navbar {
    height: 105px;
    display: flex;
    align-items: center;
    padding: 0 11%;
    background: #fff;
}

.navbar h2 {
    font-size: 44px;
    color: #004322;
    font-weight: 800;
}

.green-strip {
    height: 58px;
    background: #eef8f2;
}

.form-wrapper {
    min-height: calc(100vh - 225px);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 42px 24px 70px;
}

.form-card {
    width: 520px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 28px 34px 30px;
    box-shadow: 0 14px 42px rgba(0,0,0,.08);
}

.back-top {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #004322;
    text-decoration: none;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 24px;
}

.back-top span {
    font-size: 24px;
    line-height: 1;
}

.form-card h1 {
    font-size: 34px;
    color: #001b33;
    margin-bottom: 8px;
    text-align: center;
}

.form-card .subtitle {
    color: #6b7280;
    font-size: 16px;
    line-height: 1.5;
    margin-bottom: 26px;
    text-align: center;
}

.form-card label {
    display: block;
    font-size: 15px;
    font-weight: 700;
    color: #001b33;
    margin-bottom: 8px;
}

.form-card input {
    width: 100%;
    height: 48px;
    border: 1px solid #e5e7eb;
    border-radius: 7px;
    padding: 0 16px;
    font-size: 15px;
    outline: none;
    margin-bottom: 18px;
}

.form-card input:focus {
    border-color: #8caf8a;
    box-shadow: 0 0 0 3px rgba(140, 175, 138, .18);
}

.error-box {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 16px;
    font-size: 13px;
}

.form-action {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 8px;
}

.btn-back,
.btn-save {
    height: 46px;
    border-radius: 24px;
    padding: 0 22px;
    font-size: 15px;
    font-weight: 700;
    text-decoration: none;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-back {
    background: #f3f4f6;
    color: #374151;
}

.btn-save {
    background: #8caf8a;
    color: #fff;
}

.btn-back:hover {
    background: #e5e7eb;
}

.btn-save:hover {
    background: #789e76;
}

@media (max-width: 600px) {
    .navbar {
        height: 90px;
        padding: 0 24px;
    }

    .navbar h2 {
        font-size: 32px;
    }

    .green-strip {
        height: 42px;
    }

    .form-wrapper {
        padding: 30px 18px 50px;
    }

    .form-card {
        width: 100%;
        padding: 24px 20px 26px;
    }

    .form-card h1 {
        font-size: 28px;
    }

    .form-action {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<div class="top-dark"></div>

<nav class="navbar">
    <h2>RuangAksara</h2>
</nav>

<div class="green-strip"></div>

<section class="form-wrapper">
    <div class="form-card">
        <a href="{{ route('admin.data.index') }}" class="back-top">
            <span>‹</span> Kembali ke Data Admin
        </a>

        <h1>Edit Admin</h1>
        <p class="subtitle">Perbarui nama dan email admin.</p>

        <form action="{{ route('admin.data.update', $admin->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Admin</label>
            <input type="text" name="name" value="{{ old('name', $admin->name) }}" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $admin->email) }}" required>

            @if($errors->any())
                <div class="error-box">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="form-action">
                <a href="{{ route('admin.data.index') }}" class="btn-back">Batal</a>
                <button type="submit" class="btn-save">Update Admin</button>
            </div>
        </form>
    </div>
</section>

</body>
</html>
