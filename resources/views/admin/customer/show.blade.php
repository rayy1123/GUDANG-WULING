<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Customer | Wuling</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f5f7;
            color: #222;
        }

        header {
            height: 75px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 6%;
            box-shadow: 0 2px 12px #0000000d;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #d71920;
        }

        .logo span {
            color: #222;
        }

        .container {
            max-width: 850px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000008;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .profile {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #d71920;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .detail {
            padding: 18px 0;
            border-bottom: 1px solid #eee;
        }

        .detail small {
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .detail strong {
            font-size: 14px;
        }

        .status {
            display: inline-block;
            background: #e6f7ec;
            color: #16803c;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 11px;
        }

        .back {
            display: inline-block;
            margin-top: 28px;
            padding: 12px 22px;
            background: #d71920;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        .back:hover {
            background: #a80f16;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">WU<span>LING.</span></div>
    <strong>ADMINISTRATOR</strong>
</header>

<main class="container">

    <section class="card">

        <div class="profile">
            {{ strtoupper(substr($customer->name, 0, 1)) }}
        </div>

        <h1>Detail Customer</h1>
        <p class="subtitle">Informasi lengkap akun customer Gudang Wuling.</p>

        <div class="detail">
            <small>Nama Customer</small>
            <strong>{{ $customer->name }}</strong>
        </div>

        <div class="detail">
            <small>Email</small>
            <strong>{{ $customer->email }}</strong>
        </div>

        <div class="detail">
            <small>Tanggal Pendaftaran</small>
            <strong>{{ $customer->created_at->format('d F Y, H:i') }}</strong>
        </div>

        <div class="detail">
            <small>Role Akun</small>
            <strong>Customer</strong>
        </div>

        <div class="detail">
            <small>Status</small>
            <span class="status">Aktif</span>
        </div>

        <a href="{{ route('admin.customer.index') }}" class="back">
            Kembali ke Data Customer
        </a>

    </section>

</main>

</body>
</html>
