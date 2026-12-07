<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Wuling</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f5f7;
            color: #222;
        }

        header {
            background: #171717;
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        header h2 {
            font-size: 24px;
            font-weight: 800;
        }

        header span.brand {
            color: #e31e24;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-name {
            font-size: 13px;
            color: #ddd;
        }

        .bell-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            background: #292929;
            color: white;
            text-decoration: none;
            font-size: 23px;
        }

        .bell-link:hover {
            background: #df1e26;
        }

        .bell-count {
            position: absolute;
            top: -7px;
            right: -7px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 20px;
            background: #df1e26;
            color: white;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 2px solid #171717;
        }

        .logout {
            color: white;
            background: #df1e26;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
        }

        main {
            padding: 35px;
            max-width: 1600px;
            margin: auto;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 25px;
            font-weight: 700;
        }

        .welcome p {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .section-title {
            font-size: 19px;
            margin: 30px 0 15px;
            font-weight: 700;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 25px 0 35px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            border-left: 5px solid #df1e26;
            box-shadow: 0 3px 12px #00000008;
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px #00000012;
        }

        .card p {
            color: #888;
            font-size: 12px;
        }

        .card h2 {
            font-size: 28px;
            margin-top: 10px;
            font-weight: 700;
        }

        .card small {
            color: #999;
            font-size: 10px;
        }

        .card.warning {
            border-left-color: #e6a000;
        }

        .card.danger {
            border-left-color: #df1e26;
        }

        .card.success {
            border-left-color: #16a34a;
        }

        .card.dark {
            border-left-color: #333;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .menu a {
            background: white;
            color: #222;
            text-decoration: none;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #df1e26;
            box-shadow: 0 3px 12px #00000008;
            transition: .3s;
            display: block;
        }

        .menu a:hover {
            background: #df1e26;
            color: white;
            transform: translateY(-3px);
        }

        .menu a strong {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .menu a small {
            font-size: 11px;
            color: #888;
        }

        .menu a:hover small {
            color: white;
        }

        .notification {
            background: #fff3d9;
            border-left: 5px solid #e6a000;
            padding: 15px 20px;
            border-radius: 8px;
            margin: 25px 0;
            font-size: 13px;
            color: #765000;
        }

        .notification a {
            color: #a66a00;
            font-weight: 700;
            text-decoration: none;
            margin-left: 5px;
        }

        .stock-warning {
            background: #fee2e2;
            border-left: 5px solid #df1e26;
            color: #991b1b;
            padding: 15px 20px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 13px;
        }

        .stock-warning a {
            color: #991b1b;
            font-weight: 700;
            text-decoration: none;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
            box-shadow: 0 3px 12px #00000008;
            overflow-x: auto;
        }

        .table-card h3 {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .view-all {
            color: #df1e26;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #171717;
            color: white;
        }

        .badge-masuk,
        .badge-keluar,
        .badge-menunggu,
        .badge-disetujui,
        .badge-ditolak,
        .badge-stok {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-masuk,
        .badge-disetujui,
        .badge-stok {
            background: #dcfce7;
            color: #166534;
        }

        .badge-keluar,
        .badge-ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-menunggu {
            background: #fff4d6;
            color: #9a6700;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        .request-note {
            color: #777;
            font-size: 11px;
            margin-top: 4px;
        }

        .notice-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .notice-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 15px;
            border: 1px solid #eee;
            border-left: 4px solid #df1e26;
            border-radius: 8px;
            background: #fff;
        }

        .notice-item.read {
            border-left-color: #bbb;
            background: #fafafa;
        }

        .notice-item h4 {
            font-size: 13px;
            margin-bottom: 5px;
        }

        .notice-item p {
            font-size: 12px;
            color: #666;
            line-height: 1.6;
        }

        .notice-date {
            color: #999;
            font-size: 11px;
            white-space: nowrap;
        }

        .notice-empty {
            text-align: center;
            color: #888;
            padding: 25px;
            font-size: 13px;
        }

        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
            height: 360px;
        }

        .chart-container h3 {
            font-size: 17px;
            margin-bottom: 20px;
        }

        .chart-area {
            height: 270px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #888;
            font-size: 12px;
        }

        @media(max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .menu {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            header {
                padding: 18px;
                flex-direction: column;
                align-items: flex-start;
            }

            .header-right {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
            }

            main {
                padding: 20px;
            }

            .cards, .menu {
                grid-template-columns: 1fr;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .notice-item {
                flex-direction: column;
            }

            .chart-container {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>WULING<span class="brand">.</span> ADMIN</h2>

    <div class="header-right">

        <span class="admin-name">
            Admin: {{ auth()->user()->name }}
        </span>

        <a href="{{ route('admin.notifikasi.index') }}"
           class="bell-link"
           title="Lihat Notifikasi">
            🔔

            @if($totalNotifikasiBelumDibaca > 0)
                <span class="bell-count">
                    {{ $totalNotifikasiBelumDibaca > 99 ? '99+' : $totalNotifikasiBelumDibaca }}
                </span>
            @endif
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>

    </div>
</header>

<main>

    <div class="welcome">
        <h2>Dashboard Admin</h2>
        <p>
            Selamat datang, {{ auth()->user()->name }}!
            Kelola persediaan Gudang Wuling Kramat Jati.
        </p>
    </div>

    <!-- STATISTIK UTAMA -->
    <h3 class="section-title">Statistik Gudang</h3>

    <div class="cards">

        <div class="card">
            <p>Total Jenis Barang</p>
            <h2>{{ number_format($totalBarang, 0, ',', '.') }}</h2>
        </div>

        <div class="card success">
            <p>Total Stok Saat Ini</p>
            <h2>{{ number_format($totalStok, 0, ',', '.') }}</h2>
        </div>

        <div class="card success">
            <p>Total Barang Masuk</p>
            <h2>{{ number_format($barangMasuk, 0, ',', '.') }}</h2>
        </div>

        <div class="card danger">
            <p>Total Barang Keluar</p>
            <h2>{{ number_format($barangKeluar, 0, ',', '.') }}</h2>
        </div>

        <div class="card dark">
            <p>Total Transaksi</p>
            <h2>{{ number_format($totalTransaksi, 0, ',', '.') }}</h2>
        </div>

        <div class="card danger">
            <p>Barang Stok Habis</p>
            <h2>{{ number_format($barangStokHabis, 0, ',', '.') }}</h2>
        </div>

        <div class="card warning">
            <p>Barang Stok Menipis</p>
            <h2>{{ number_format($barangStokMenipis, 0, ',', '.') }}</h2>
            <small>Batas stok 5 unit atau kurang</small>
        </div>

        <div class="card warning">
            <p>Permintaan Menunggu</p>
            <h2>{{ number_format($totalPermintaanMenunggu, 0, ',', '.') }}</h2>
        </div>

    </div>

    <!-- PERMINTAAN MENUNGGU -->
    @if($totalPermintaanMenunggu > 0)
        <div class="notification">
            Ada <strong>{{ $totalPermintaanMenunggu }}</strong>
            permintaan barang yang menunggu persetujuan.

            <a href="{{ route('admin.permintaan.index') }}">
                Periksa sekarang
            </a>
        </div>
    @else
        <div class="notification">
            Tidak ada permintaan barang yang menunggu persetujuan.
        </div>
    @endif

    <!-- PERINGATAN STOK HABIS -->
    @if($barangStokHabis > 0)
        <div class="stock-warning">
            <strong>Perhatian!</strong>
            Terdapat {{ $barangStokHabis }} jenis barang dengan stok habis.
            <a href="{{ route('admin.barang.index') }}">Periksa data barang</a>
        </div>
    @endif

    <!-- MENU PENGELOLAAN -->
    <h3 class="section-title">Menu Pengelolaan Gudang</h3>

    <div class="menu">

        <a href="{{ route('admin.barang.index') }}">
            <strong>Data Barang</strong>
            <small>Kelola data dan stok barang gudang.</small>
        </a>

        <a href="{{ route('admin.barang-masuk') }}">
            <strong>Barang Masuk</strong>
            <small>Catat barang yang masuk ke gudang.</small>
        </a>

        <a href="{{ route('admin.barang-keluar') }}">
            <strong>Barang Keluar</strong>
            <small>Kelola pengeluaran barang gudang.</small>
        </a>

        <a href="{{ route('admin.customer.index') }}">
            <strong>Data Customer</strong>
            <small>Lihat dan kelola data customer.</small>
        </a>

        <a href="{{ route('admin.permintaan.index') }}">
            <strong>Permintaan Barang Customer</strong>
            <small>Periksa, setujui, atau tolak permintaan barang.</small>
        </a>

        <a href="{{ route('admin.laporan.index') }}">
            <strong>Laporan Gudang</strong>
            <small>Lihat dan unduh laporan persediaan gudang.</small>
        </a>

        <a href="{{ route('admin.notifikasi.index') }}">
            <strong>Notifikasi Admin</strong>
            <small>
                {{ $totalNotifikasiBelumDibaca }}
                notifikasi belum dibaca.
            </small>
        </a>

    </div>

    <!-- GRAFIK TRANSAKSI -->
    <h3 class="section-title">Grafik Transaksi Tahunan</h3>

    <div class="chart-container">
        <h3>Barang Masuk dan Barang Keluar Tahun {{ now()->year }}</h3>

        <div class="chart-area">
            <canvas id="grafikTransaksi"></canvas>
        </div>
    </div>

    <!-- BARANG STOK MENIPIS -->
    <div class="table-card">

        <div class="table-heading">
            <h3>Daftar Barang Stok Menipis</h3>

            <a href="{{ route('admin.barang.index') }}" class="view-all">
                Lihat Semua Barang
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($daftarStokMenipis as $barang)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $barang->kode_barang }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ number_format($barang->stok, 0, ',', '.') }}</td>
                        <td>{{ $barang->satuan }}</td>
                        <td>
                            <span class="badge-menunggu">Stok Menipis</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Tidak ada barang dengan stok menipis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <!-- NOTIFIKASI TERBARU -->
    <div class="table-card">

        <div class="table-heading">
            <h3>Notifikasi Terbaru</h3>

            <a href="{{ route('admin.notifikasi.index') }}" class="view-all">
                Lihat Semua Notifikasi
            </a>
        </div>

        <div class="notice-list">

            @forelse($notifikasiTerbaru as $notifikasi)
                <div class="notice-item {{ $notifikasi->dibaca ? 'read' : '' }}">

                    <div>
                        <h4>{{ $notifikasi->judul }}</h4>
                        <p>{{ $notifikasi->pesan }}</p>

                        @if($notifikasi->permintaanBarang)
                            <p>
                                Status permintaan:
                                <strong>
                                    {{ ucfirst($notifikasi->permintaanBarang->status) }}
                                </strong>
                            </p>
                        @endif
                    </div>

                    <span class="notice-date">
                        {{ $notifikasi->created_at->format('d-m-Y H:i') }}
                    </span>

                </div>
            @empty
                <div class="notice-empty">
                    Belum ada notifikasi baru dari customer.
                </div>
            @endforelse

        </div>
    </div>

    <!-- PERMINTAAN CUSTOMER -->
    <div class="table-card">

        <div class="table-heading">
            <h3>Permintaan Barang Terbaru</h3>

            <a href="{{ route('admin.permintaan.index') }}" class="view-all">
                Kelola Semua Permintaan
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($permintaanTerbaru as $permintaan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $permintaan->created_at->format('d-m-Y H:i') }}
                        </td>

                        <td>
                            {{ $permintaan->customer->name ?? '-' }}
                        </td>

                        <td>
                            {{ $permintaan->barang->nama_barang ?? 'Barang dihapus' }}

                            @if($permintaan->keterangan)
                                <div class="request-note">
                                    {{ $permintaan->keterangan }}
                                </div>
                            @endif
                        </td>

                        <td>
                            {{ number_format($permintaan->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($permintaan->status === 'menunggu')
                                <span class="badge-menunggu">Menunggu</span>
                            @elseif($permintaan->status === 'disetujui')
                                <span class="badge-disetujui">Disetujui</span>
                            @elseif($permintaan->status === 'ditolak')
                                <span class="badge-ditolak">Ditolak</span>
                            @else
                                {{ ucfirst($permintaan->status) }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada permintaan barang dari customer.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <!-- TRANSAKSI TERBARU -->
    <div class="table-card">

        <h3>Aktivitas Transaksi Terbaru</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jenis Transaksi</th>
                    <th>Jumlah</th>
                    <th>Admin</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksiTerbaru as $transaksi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $transaksi->tanggal
                                ? \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $transaksi->barang->nama_barang ?? '-' }}
                        </td>

                        <td>
                            @if($transaksi->jenis == 'masuk')
                                <span class="badge-masuk">Masuk</span>
                            @else
                                <span class="badge-keluar">Keluar</span>
                            @endif
                        </td>

                        <td>
                            {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $transaksi->user->name ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada transaksi barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</main>

<footer>
    &copy; {{ date('Y') }} Gudang Wuling Kramat Jati.
    All Rights Reserved.
</footer>

<script>
    const labelBulan = @json($grafikLabel);
    const dataMasuk = @json($grafikMasuk);
    const dataKeluar = @json($grafikKeluar);

    const ctx = document.getElementById('grafikTransaksi');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: labelBulan,

            datasets: [
                {
                    label: 'Barang Masuk',
                    data: dataMasuk,
                    backgroundColor: '#16a34a',
                    borderRadius: 5
                },
                {
                    label: 'Barang Keluar',
                    data: dataKeluar,
                    backgroundColor: '#df1e26',
                    borderRadius: 5
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    position: 'top'
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

</body>
</html>
