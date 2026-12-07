<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Permintaan Barang | Wuling</title>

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
            background: #171717;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .logo span {
            color: #e31e24;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .navbar a:hover {
            color: #e31e24;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        h1 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #e6f7ec;
            color: #16803c;
        }

        .alert-error {
            background: #fdeaea;
            color: #c62828;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #e31e24;
            box-shadow: 0 0 0 2px rgba(227,30,36,.08);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #c62828;
            font-size: 11px;
            margin-top: 6px;
        }

        .stock-info {
            background: #f4f5f7;
            padding: 12px;
            border-radius: 7px;
            font-size: 12px;
            color: #666;
            margin-top: 9px;
        }

        .stock-info strong {
            color: #16803c;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: .2s;
        }

        .submit-btn {
            background: #e31e24;
            color: white;
            flex: 1;
        }

        .submit-btn:hover {
            background: #b9151b;
        }

        .submit-btn:disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        .back-btn {
            background: #eee;
            color: #333;
        }

        .back-btn:hover {
            background: #ddd;
        }

        .required {
            color: #e31e24;
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 16px 5%;
            }

            .card {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }

            h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="logo">WU<span>LING</span></div>

    <a href="{{ route('customer.dashboard') }}">Dashboard</a>
</nav>

<div class="container">

    <div class="card">

        <h1>Buat Permintaan Barang</h1>

        <p class="subtitle">
            Silakan isi formulir untuk mengajukan permintaan barang Gudang Wuling.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                Terdapat kesalahan pada formulir. Silakan periksa kembali data Anda.
            </div>
        @endif

        <form action="{{ route('customer.permintaan.store') }}" method="POST">
            @csrf

            <!-- PILIH BARANG -->
            <div class="form-group">

                <label>
                    Nama Barang <span class="required">*</span>
                </label>

                <select name="barang_id" id="barang_id" required>
                    <option value="">-- Pilih Barang --</option>

                    @foreach($barangs as $barang)
                        <option
                            value="{{ $barang->id }}"
                            data-stok="{{ $barang->stok }}"
                            {{ old('barang_id') == $barang->id ? 'selected' : '' }}
                        >
                            {{ $barang->nama_barang }} - {{ $barang->kode_barang }}
                        </option>
                    @endforeach

                </select>

                @error('barang_id')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="stock-info" id="stock-info">
                    Pilih barang untuk melihat stok tersedia.
                </div>

                @if($barangs->isEmpty())
                    <div class="error">
                        Saat ini tidak ada barang dengan stok tersedia.
                    </div>
                @endif

            </div>

            <!-- JUMLAH -->
            <div class="form-group">

                <label>
                    Jumlah Permintaan <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="jumlah"
                    id="jumlah"
                    min="1"
                    value="{{ old('jumlah') }}"
                    placeholder="Masukkan jumlah barang"
                    required
                >

                @error('jumlah')
                    <div class="error">{{ $message }}</div>
                @enderror

                <div class="error" id="jumlah-error"></div>

            </div>

            <!-- KETERANGAN -->
            <div class="form-group">

                <label>Keterangan</label>

                <textarea
                    name="keterangan"
                    placeholder="Tuliskan alasan atau keterangan permintaan barang..."
                >{{ old('keterangan') }}</textarea>

                @error('keterangan')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <!-- TOMBOL -->
            <div class="button-group">

                <button
                    type="submit"
                    class="btn submit-btn"
                    id="submit-btn"
                    {{ $barangs->isEmpty() ? 'disabled' : '' }}
                >
                    Kirim Permintaan
                </button>

                <a href="{{ route('customer.riwayat') }}" class="btn back-btn">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

<script>
    const barangSelect = document.getElementById('barang_id');
    const stockInfo = document.getElementById('stock-info');
    const jumlahInput = document.getElementById('jumlah');
    const jumlahError = document.getElementById('jumlah-error');
    const submitBtn = document.getElementById('submit-btn');

    let stokTersedia = 0;

    function perbaruiStok() {
        const selected = barangSelect.options[barangSelect.selectedIndex];

        if (!selected || !selected.value) {
            stokTersedia = 0;
            stockInfo.textContent = 'Pilih barang untuk melihat stok tersedia.';
            jumlahInput.removeAttribute('max');
            submitBtn.disabled = true;
            validasiJumlah();
            return;
        }

        stokTersedia = parseInt(selected.dataset.stok) || 0;

        stockInfo.innerHTML = 'Stok tersedia: <strong>' + stokTersedia + ' unit</strong>';

        jumlahInput.max = stokTersedia;

        submitBtn.disabled = stokTersedia <= 0;

        if (stokTersedia <= 0) {
            stockInfo.textContent = 'Stok barang tidak tersedia.';
        }

        validasiJumlah();
    }

    function validasiJumlah() {
        const jumlah = parseInt(jumlahInput.value) || 0;

        jumlahError.textContent = '';

        if (jumlah < 1 && jumlahInput.value !== '') {
            jumlahError.textContent = 'Jumlah minimal adalah 1.';
            submitBtn.disabled = true;
        } else if (jumlah > stokTersedia && stokTersedia > 0) {
            jumlahError.textContent = 'Jumlah permintaan melebihi stok tersedia.';
            submitBtn.disabled = true;
        } else {
            submitBtn.disabled = !barangSelect.value || stokTersedia <= 0;
        }
    }

    barangSelect.addEventListener('change', perbaruiStok);
    jumlahInput.addEventListener('input', validasiJumlah);

    perbaruiStok();
</script>

</body>
</html>
