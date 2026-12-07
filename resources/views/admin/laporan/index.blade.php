<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Gudang | Wuling</title>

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

        .logout {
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

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px #00000008;
        }

        .filters {
            display: flex;
            align-items: end;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filters div {
            flex: 1;
            min-width: 180px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-family: inherit;
            outline: none;
        }

        input:focus {
            border-color: #df1e26;
        }

        button, .reset, .export {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }

        .btn-red {
            background: #df1e26;
            color: white;
        }

        .btn-dark {
            background: #171717;
            color: white;
        }

        .btn-gray {
            background: #777;
            color: white;
        }

        .btn-green {
            background: #15803d;
            color: white;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border-left: 5px solid #df1e26;
            box-shadow: 0 3px 12px #00000008;
        }

        .stat p {
            color: #888;
            font-size: 13px;
        }

        .stat h2 {
            font-size: 27px;
            margin-top: 8px;
        }

        .stat small {
            color: #888;
            font-size: 11px;
        }

        h3 {
            margin-bottom: 18px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            min-width: 750px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #171717;
            color: white;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .masuk {
            color: #166534;
            background: #dcfce7;
            padding: 5px 9px;
            border-radius: 5px;
            font-weight: 600;
        }

        .keluar {
            color: #991b1b;
            background: #fee2e2;
            padding: 5px 9px;
            border-radius: 5px;
            font-weight: 600;
        }

        .stok-habis {
            color: #991b1b;
            background: #fee2e2;
            padding: 5px 9px;
            border-radius: 5px;
        }

        .stok-tersedia {
            color: #166534;
            background: #dcfce7;
            padding: 5px 9px;
            border-radius: 5px;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        .print-header {
            display: none;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 900px) {
            main {
                padding: 20px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            header {
                padding: 15px 20px;
            }

            main {
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 18px;
            }

            .filters {
                align-items: stretch;
                flex-direction: column;
            }

            .filters div {
                width: 100%;
            }

            .filters button,
            .filters a {
                text-align: center;
                width: 100%;
            }
        }

        @media print {
            body {
                background: white;
            }

            header,
            .no-print,
            .filters {
                display: none !important;
            }

            main {
                padding: 0;
            }

            .card,
            .stat {
                box-shadow: none;
                border: 1px solid #ddd;
                break-inside: avoid;
            }

            .print-header {
                display: block;
                text-align: center;
                margin-bottom: 25px;
            }

            table {
                font-size: 9px;
            }

            th {
                background: #eee !important;
                color: black !important;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>WULING<span>.</span> ADMIN</h2>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout">Logout</button>
    </form>
</header>

<main>

    <div class="top">
        <div>
            <h2>Laporan Gudang</h2>
            <p>Rekap persediaan dan transaksi barang Wuling</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back no-print">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- HEADER CETAK -->
    <div class="print-header">
        <h2>WULING MOTORS</h2>
        <h3>LAPORAN PERSEDIAAN DAN TRANSAKSI GUDANG</h3>

        <p>
            Periode:
            {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d-m-Y') : 'Semua tanggal' }}
            sampai
            {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d-m-Y') : 'Sekarang' }}
        </p>

        <p>
            Dicetak: {{ now()->format('d-m-Y H:i') }}
        </p>
    </div>

    <!-- PESAN VALIDASI -->
    @if($errors->any())
        <div class="error-box">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- FILTER LAPORAN -->
    <div class="card no-print">
        <h3>Filter Laporan</h3>

        <form action="{{ route('admin.laporan.index') }}" method="GET" class="filters">

            <div>
                <label>Tanggal Mulai</label>
                <input
                    type="date"
                    name="tanggal_mulai"
                    value="{{ $tanggalMulai }}"
                >
            </div>

            <div>
                <label>Tanggal Selesai</label>
                <input
                    type="date"
                    name="tanggal_selesai"
                    value="{{ $tanggalSelesai }}"
                >
            </div>

            <button type="submit" class="btn-red">
                Tampilkan
            </button>

            <a href="{{ route('admin.laporan.index') }}" class="reset btn-gray">
                Reset
            </a>

            <button type="button" onclick="window.print()" class="btn-dark">
                Cetak
            </button>

            <a
                href="{{ route('admin.laporan.pdf', request()->query()) }}"
                class="export btn-red"
            >
                Download PDF
            </a>

            <a
                href="{{ route('admin.laporan.excel', request()->query()) }}"
                class="export btn-green"
            >
                Download Excel
            </a>

        </form>
    </div>

    <!-- STATISTIK -->
    <div class="stats">

        <div class="stat">
            <p>Total Jenis Barang</p>
            <h2>{{ $barangs->count() }}</h2>
            <small>Jenis barang terdaftar</small>
        </div>

        <div class="stat">
            <p>Total Stok Saat Ini</p>
            <h2>
                {{ number_format($barangs->sum('stok'), 0, ',', '.') }}
            </h2>
            <small>Total seluruh persediaan</small>
        </div>

        <div class="stat">
            <p>Total Transaksi</p>
            <h2>{{ $jumlahTransaksi }}</h2>
            <small>Transaksi sesuai periode filter</small>
        </div>

        <div class="stat">
            <p>Total Barang Masuk</p>
            <h2>{{ number_format($totalMasuk, 0, ',', '.') }}</h2>
            <small>Unit barang masuk</small>
        </div>

        <div class="stat">
            <p>Total Barang Keluar</p>
            <h2>{{ number_format($totalKeluar, 0, ',', '.') }}</h2>
            <small>Unit barang keluar</small>
        </div>

        <div class="stat">
            <p>Stok Kosong</p>
            <h2>{{ $barangs->where('stok', 0)->count() }}</h2>
            <small>Jenis barang dengan stok nol</small>
        </div>

    </div>

    <!-- DATA PERSEDIAAN -->
    <div class="card">
        <h3>Data Persediaan Barang Saat Ini</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($barangs as $barang)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori }}</td>

                            <td>
                                {{ number_format($barang->stok, 0, ',', '.') }}
                            </td>

                            <td>{{ $barang->satuan }}</td>
                            <td>{{ $barang->lokasi ?? '-' }}</td>

                            <td>
                                @if($barang->stok > 0)
                                    <span class="stok-tersedia">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="stok-habis">
                                        Stok Habis
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada data barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- RIWAYAT TRANSAKSI -->
    <div class="card">
        <h3>Riwayat Transaksi Gudang</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Admin</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksis as $transaksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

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

                            <td>
                                @if($transaksi->jenis == 'masuk')
                                    <span class="masuk">Masuk</span>
                                @else
                                    <span class="keluar">Keluar</span>
                                @endif
                            </td>

                            <td>
                                {{ number_format($transaksi->jumlah, 0, ',', '.') }}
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
                            <td colspan="8" class="empty">
                                Belum ada transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</main>

</body>
</html>
