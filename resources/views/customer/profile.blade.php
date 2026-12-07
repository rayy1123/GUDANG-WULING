<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Customer | Wuling</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Poppins, sans-serif; background: #f4f5f7; color: #222; }
        header { background: #171717; color: white; padding: 20px 6%; display: flex; justify-content: space-between; }
        .logo { font-size: 23px; font-weight: 700; }
        .logo span { color: #df1e26; }
        a { color: white; text-decoration: none; }
        .container { max-width: 750px; margin: 50px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px #0000000d; }
        h2 { margin-bottom: 8px; }
        .subtitle { color: #777; margin-bottom: 25px; font-size: 13px; }
        label { display: block; margin: 15px 0 7px; font-size: 13px; font-weight: 600; }
        input { width: 100%; padding: 13px; border: 1px solid #ddd; border-radius: 7px; font-family: inherit; }
        button { background: #df1e26; color: white; border: none; padding: 13px 22px; border-radius: 7px; margin-top: 20px; cursor: pointer; font-family: inherit; }
        .success { background: #e4f7e9; color: #21743a; padding: 12px; border-radius: 7px; margin-bottom: 15px; }
        .error { color: #df1e26; font-size: 12px; }
        .back { display: inline-block; margin-top: 20px; color: #df1e26; }
    </style>
</head>
<body>
<header>
    <div class="logo">WU<span>LING.</span></div>
    <a href="{{ route('customer.dashboard') }}">Dashboard</a>
</header>

<div class="container">
    <div class="card">
        <h2>Profil Customer</h2>
        <p class="subtitle">Kelola informasi akun Anda.</p>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $customer->name) }}" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $customer->email) }}" required>

            <button type="submit">Simpan Perubahan</button>
        </form>

        <a class="back" href="{{ route('customer.dashboard') }}">← Kembali ke Dashboard</a>
    </div>
</div>
</body>
</html>
