<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Gudang Wuling</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Poppins, sans-serif;
            background: #f1f1f1;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .register-box {
            width: 430px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 35px #00000015;
        }
        h1 { text-align: center; }
        h1 span { color: #df1e26; }
        .subtitle {
            text-align: center;
            color: #888;
            font-size: 13px;
            margin: 8px 0 25px;
        }
        label { font-size: 13px; font-weight: 600; }
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 17px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }
        button {
            width: 100%;
            padding: 13px;
            background: #df1e26;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
        }
        .bottom {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
        }
        a { color: #df1e26; text-decoration: none; }
        .error { color: red; font-size: 12px; margin-bottom: 12px; }
    </style>
</head>
<body>

<div class="register-box">
    <h1>WULING<span>.</span></h1>
    <p class="subtitle">Pendaftaran Akun Customer</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Nama lengkap" required>

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Email aktif" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimal 8 karakter" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
               placeholder="Ulangi password" required>

        <button type="submit">DAFTAR SEKARANG</button>
    </form>

    <div class="bottom">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </div>
</div>

</body>
</html>
