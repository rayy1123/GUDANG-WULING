<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Permintaan | Wuling</title>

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
            min-height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 5%;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            gap: 15px;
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

        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-right a {
            color: #222;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .nav-right a:hover {
            color: #d71920;
        }

        .logout-btn {
            background: #d71920;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .logout-btn:hover,
        .add-btn:hover {
            background: #a80f16;
        }

        .container {
            padding: 40px 5%;
            min-height: 75vh;
            max-width: 1600px;
            margin: auto;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
        }

        .page-header p {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .top-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .top-content h3 {
            font-size: 16px;
        }

        .total-data {
            color: #888;
            font-size: 11px;
            margin-top: 5px;
        }

        .add-btn {
            background: #d71920;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th {
            background: #222;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 12px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
            vertical-align: middle;
        }

        tr:hover td {
            background: #fafafa;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .menunggu {
            background: #fff4d6;
            color: #9a6700;
        }

        .disetujui {
            background: #e6f7ec;
            color: #16803c;
        }

        .ditolak {
            background: #fdeaea;
            color: #d71920;
        }

        .status-lain {
            background: #eee;
            color: #555;
        }

        .keterangan {
            max-width: 200px;
            color: #666;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .catatan-admin {
            max-width: 200px;
            color: #d71920;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
        }

        .pagination {
            margin-top: 22px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #888;
            font-size: 11px;
        }

        @media(max-width: 650px) {
            .navbar {
                padding: 12px 4%;
                flex-wrap: wrap;
                gap: 12px;
            }

            .nav-right {
                gap: 10px;
                flex-wrap: wrap;
            }

            .container {
                padding: 25px 4%;
            }

            .content-card {
                padding: 15px;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .top-content {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="logo">WU<span>LING.</span></div>

        <div class="nav-right">
            <a href="{{ route('customer.dashboard') }}">Dashboard</a>
            <a href="{{ route('customer.profile') }}">Profil</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>

    </header>

    <main class="container">

        <!-- HEADER HALAMAN -->
        <div class="page-header">
            <h1>Riwayat Permintaan Barang</h1>
            <p>
                Pantau permintaan barang Anda di Gudang Wuling Kramat Jati.
            </p>
        </div>

        <!-- TABEL RIWAYAT -->
        <section class="content-card">

            <div class="top-content">

                <div>
                    <h3>Daftar Permintaan Barang</h3>

                    <p class="total-data">
                        Total {{ $permintaans->total() }} permintaan barang
                    </p>
                </div>

                <a href="{{ route('customer.permintaan.create') }}"
                   class="add-btn">
                    + Buat Permintaan
                </a>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Permintaan</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Catatan Admin</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($permintaans as $index => $permintaan)

                            <tr>

                                <td>
                                    {{ $permintaans->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $permintaan->created_at
                                        ? $permintaan->created_at->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $permintaan->barang->kode_barang ?? '-' }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $permintaan->barang->nama_barang ?? 'Barang dihapus' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ number_format($permintaan->jumlah, 0, ',', '.') }}
                                </td>

                                <td>

                                    @if($permintaan->status === 'menunggu')

                                        <span class="badge menunggu">
                                            Menunggu
                                        </span>

                                    @elseif($permintaan->status === 'disetujui')

                                        <span class="badge disetujui">
                                            Disetujui
                                        </span>

                                    @elseif($permintaan->status === 'ditolak')

                                        <span class="badge ditolak">
                                            Ditolak
                                        </span>

                                    @else

                                        <span class="badge status-lain">
                                            {{ ucfirst($permintaan->status) }}
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    <div class="keterangan">
                                        {{ $permintaan->keterangan ?: '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="catatan-admin">
                                        {{ $permintaan->catatan_admin ?: '-' }}
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty">
                                    Anda belum memiliki riwayat permintaan barang.
                                    <br><br>

                                    <a href="{{ route('customer.permintaan.create') }}"
                                       class="add-btn">
                                        Buat Permintaan Sekarang
                                    </a>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="pagination">
                {{ $permintaans->links() }}
            </div>

        </section>

    </main>

    <footer>
        &copy; {{ date('Y') }} Gudang Wuling Kramat Jati.
        Semua Hak Dilindungi.
    </footer>

</body>
</html>
