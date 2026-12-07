<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer | Wuling</title>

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

        .navbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }

        .logo {
            color: #d71920;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logo span {
            color: #222;
        }

        .admin-info {
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            max-width: 750px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
            font-weight: 700;
        }

        .header p {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            border-top: 5px solid #d71920;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #d71920;
        }

        .error {
            color: #d71920;
            font-size: 11px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
        }

        .save-btn,
        .cancel-btn {
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .save-btn {
            background: #d71920;
            color: white;
        }

        .save-btn:hover {
            background: #a80f16;
        }

        .cancel-btn {
            background: #222;
            color: white;
        }

        .cancel-btn:hover {
            background: #444;
        }

        @media(max-width: 600px) {
            .form-card {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .save-btn,
            .cancel-btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <div class="logo">WU<span>LING.</span></div>
        <div class="admin-info">ADMINISTRATOR</div>
    </header>

    <main class="container">

        <div class="header">
            <h1>Edit Data Customer</h1>
            <p>Perbarui informasi customer Gudang Wuling.</p>
        </div>

        <section class="form-card">

            <form action="{{ route('admin.customer.update', $customer->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Customer</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $customer->name) }}"
                        placeholder="Masukkan nama customer"
                        required
                    >

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Customer</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $customer->email) }}"
                        placeholder="Masukkan email customer"
                        required
                    >

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="save-btn">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.customer.index') }}"
                       class="cancel-btn">
                        Batal
                    </a>
                </div>

            </form>

        </section>

    </main>

</body>
</html>
