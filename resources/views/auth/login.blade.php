<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Gudang Wuling</title>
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
        .login-box {
            width: 420px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 35px #00000015;
        }
        h1 { text-align: center; margin-bottom: 8px; }
        h1 span { color: #df1e26; }
        .subtitle {
            text-align: center;
            color: #888;
            font-size: 13px;
            margin-bottom: 30px;
        }
        label { font-size: 13px; font-weight: 600; }
        input {
            width: 100%;
            padding: 13px;
            margin: 8px 0 20px;
            border: 1px solid #ddd;
            border-radius: 7px;
            outline: none;
        }
        input:focus { border-color: #df1e26; }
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
        .error {
            color: #dc2626;
            font-size: 12px;
            margin-bottom: 12px;
        }
        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h1>WULING<span>.</span></h1>
    <p class="subtitle">Login Sistem Gudang Wuling</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Masukkan password" required>

        <button type="submit">LOGIN</button>
    </form>

    <div class="bottom">
        Belum punya akun?
        <a href="{{ route('register') }}">Register</a>
    </div>

    <a href="{{ route('welcome') }}" class="back">← Kembali ke Welcome</a>
</div>

</body>
</html>
