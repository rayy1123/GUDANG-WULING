<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Gudang Wuling</title>

    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: sans-serif;
            font-size: 9px;
            color: #222;
        }

        h2, h3, p {
            text-align: center;
            margin: 5px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #df1e26;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h2 {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .header h3 {
            font-size: 12px;
            margin-top: 8px;
        }

        .header p {
            font-size: 9px;
        }

        .summary {
            width: 100%;
            margin-top: 15px;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 12px 5px;
            text-align: center;
            width: 25%;
        }

        .summary-title {
            font-size: 9px;
            color: #666;
        }

        .summary-number {
            font-size: 16px;
            font-weight: bold;
            margin-top: 5px;
        }

        .section {
            margin-top: 22px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            text-align: left;
            padding: 7px;
            background: #eee;
            border-left: 4px solid #df1e26;
            margin-bottom: 8px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data th {
            background: #222;
            color: white;
            font-size: 8px;
            text-align: center;
        }

        table.data th,
        table.data td {
            border: 1px solid #ccc;
            padding: 7px 5px;
            vertical-align: middle;
        }

        table.data td {
            font-size: 8px;
        }

        .center {
            text-align: center;
        }

        .masuk {
            color: #166534;
            font-weight: bold;
        }

        .keluar {
            color: #991b1b;
            font-weight: bold;
        }

        .stok-habis {
            color: #991b1b;
            font-weight: bold;
        }

        .stok-tersedia {
            color: #166534;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 15px;
        }

        .footer {
            margin-top: 25px;
            font-size: 8px;
            color: #777;
            text-align: right;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body>

    <!-- KOP LAPORAN -->
    <div class="header">
        <h2>WULING MOTORS</h2>

        <h3>LAPORAN PERSEDIAAN DAN TRANSAKSI GUDANG</h3>

        <p>
            Periode:
            {{ $tanggalMulai
                ? \Carbon\Carbon::parse($tanggalMulai)->format('d-m-Y')
                : 'Semua tanggal' }}
            sampai
            {{ $tanggalSelesai
                ? \Carbon\Carbon::parse($tanggalSelesai)->format('d-m-Y')
                : 'Sekarang' }}
        </p>

        <p>
            Dicetak pada: {{ now()->format('d-m-Y H:i') }}
        </p>
    </div>

    <!-- RINGKASAN -->
    <table class="summary">
        <tr>
            <td>
                <div class="summary-title">Total Jenis Barang</div>
                <div class="summary-number">
                    {{ $barangs->count() }}
                </div>
            </td>

            <td>
                <div class="summary-title">Total Stok Saat Ini</div>
                <div class="summary-number">
                    {{ number_format($barangs->sum('stok'), 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-title">Total Barang Masuk</div>
                <div class="summary-number">
                    {{ number_format($totalMasuk, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-title">Total Barang Keluar</div>
                <div class="summary-number">
                    {{ number_format($totalKeluar, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- DATA PERSEDIAAN -->
    <div class="section">

        <div class="section-title">
            DATA PERSEDIAAN BARANG SAAT INI
        </div>

        <table class="data">
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="12%">Kode</th>
                    <th width="22%">Nama Barang</th>
                    <th width="13%">Kategori</th>
                    <th width="10%">Stok</th>
                    <th width="10%">Satuan</th>
                    <th width="15%">Lokasi</th>
                    <th width="14%">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($barangs as $barang)
                    <tr>
                        <td class="center">{{ $loop->iteration }}</td>

                        <td>{{ $barang->kode_barang }}</td>

                        <td>{{ $barang->nama_barang }}</td>

                        <td>{{ $barang->kategori }}</td>

                        <td class="center">
                            {{ number_format($barang->stok, 0, ',', '.') }}
                        </td>

                        <td class="center">{{ $barang->satuan }}</td>

                        <td>{{ $barang->lokasi ?? '-' }}</td>

                        <td class="center">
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

    <!-- RIWAYAT TRANSAKSI -->
    <div class="section">

        <div class="section-title">
            RIWAYAT TRANSAKSI GUDANG
        </div>

        <table class="data">
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="12%">Tanggal</th>
                    <th width="12%">Kode Barang</th>
                    <th width="19%">Nama Barang</th>
                    <th width="10%">Jenis</th>
                    <th width="9%">Jumlah</th>
                    <th width="14%">Admin</th>
                    <th width="20%">Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksis as $transaksi)
                    <tr>
                        <td class="center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="center">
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

                        <td class="center">
                            @if($transaksi->jenis == 'masuk')
                                <span class="masuk">MASUK</span>
                            @else
                                <span class="keluar">KELUAR</span>
                            @endif
                        </td>

                        <td class="center">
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

    <!-- FOOTER -->
    <div class="footer">
        Laporan Gudang Wuling |
        Halaman <span class="page-number"></span>
    </div>

</body>
</html>
