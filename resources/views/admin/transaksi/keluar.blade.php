<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar | Wuling</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Poppins, sans-serif;
            background: #f4f5f7;
            color: #222;
        }

        header {
            background: #171717;
            color: white;
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header span {
            color: #e31e24;
        }

        .logout button {
            background: #df1e26;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
        }

        main {
            padding: 35px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .top h2 {
            margin-bottom: 5px;
        }

        .top p {
            color: #777;
            font-size: 13px;
        }

        .back {
            color: #df1e26;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            display: grid;
            grid-template-columns: 350px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
        }

        h3 {
            margin-bottom: 20px;
            font-size: 17px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 8px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #df1e26;
            box-shadow: 0 0 0 2px #df1e2615;
        }

        textarea {
            resize: vertical;
        }

        .field {
            margin-bottom: 15px;
        }

        .submit-btn {
            background: #df1e26;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
            width: 100%;
            font-family: inherit;
            font-weight: 600;
        }

        .submit-btn:hover {
            background: #bd151c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            min-width: 750px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #171717;
            color: white;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error {
            color: #dc2626;
            font-size: 11px;
            margin-top: 3px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .jumlah {
            color: #dc2626;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 7px 11px;
            margin: 2px;
            border-radius: 5px;
            text-decoration: none;
            border: 1px solid #ddd;
            color: #333;
        }

        .pagination [aria-current="page"] span {
            background: #df1e26;
            color: white;
            border-color: #df1e26;
        }

        .stock-note {
            color: #777;
            font-size: 11px;
            margin-top: 3px;
        }

        @media(max-width: 1000px) {
            .container {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            header {
                padding: 15px 20px;
            }

            main {
                padding: 20px 15px;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>
<body>

<header>
    <h2>WULING<span>.</span> ADMIN</h2>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<main>

    <div class="top">
        <div>
            <h2>Barang Keluar</h2>
            <p>Pencatatan pengeluaran stok gudang Wuling</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-box">
            <strong>Terjadi kesalahan!</strong>
            <ul style="margin: 7px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container">

        <!-- FORM BARANG KELUAR -->
        <div class="card">
            <h3>Form Barang Keluar</h3>

            <form action="{{ route('admin.barang-keluar.store') }}" method="POST">
                @csrf

                <div class="field">
                    <label>Nama Barang</label>

                    <select name="barang_id" required>
                        <option value="">-- Pilih Barang --</option>

                        @foreach($barangs as $barang)
                            <option
                                value="{{ $barang->id }}"
                                {{ old('barang_id') == $barang->id ? 'selected' : '' }}
                            >
                                {{ $barang->nama_barang }}
                                - Stok: {{ number_format($barang->stok, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>

                    <div class="stock-note">
                        Pilih barang dan periksa stok yang tersedia sebelum menyimpan.
                    </div>

                    @error('barang_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Jumlah Barang</label>

                    <input
                        type="number"
                        name="jumlah"
                        min="1"
                        value="{{ old('jumlah') }}"
                        placeholder="Masukkan jumlah barang keluar"
                        required
                    >

                    @error('jumlah')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Tanggal Keluar</label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                        required
                    >

                    @error('tanggal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Keterangan</label>

                    <textarea
                        name="keterangan"
                        rows="3"
                        maxlength="1000"
                        placeholder="Contoh: Pengeluaran barang untuk kebutuhan operasional"
                    >{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">
                    - Simpan Barang Keluar
                </button>
            </form>
        </div>

        <!-- RIWAYAT BARANG KELUAR -->
        <div class="card">
            <h3>Riwayat Barang Keluar</h3>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Admin</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksis as $transaksi)
                            <tr>
                                <td>
                                    {{ $transaksis->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $transaksi->tanggal
                                        ? $transaksi->tanggal->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $transaksi->barang->kode_barang ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaksi->barang->nama_barang ?? '-' }}
                                </td>

                                <td class="jumlah">
                                    -{{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $transaksi->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaksi->keterangan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada transaksi barang keluar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $transaksis->links() }}
            </div>
        </div>

    </div>
</main>

</body>
</html>
