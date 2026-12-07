<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer | Wuling</title>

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
            flex-wrap: wrap;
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
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-right a {
            text-decoration: none;
            color: #333;
            font-size: 12px;
            font-weight: 600;
        }

        .nav-right a:hover {
            color: #d71920;
        }

        .customer-info {
            font-size: 12px;
            font-weight: 600;
        }

        .notification-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 12px;
            background: #fff3f3;
            color: #d71920 !important;
            border-radius: 7px;
        }

        .notification-icon {
            font-size: 19px;
        }

        .notification-count {
            position: absolute;
            top: -7px;
            right: -7px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            background: #d71920;
            color: white;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 10px;
            font-weight: 700;
            border: 2px solid white;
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

        .logout-btn:hover {
            background: #a80f16;
        }

        .container {
            padding: 40px 5%;
        }

        .welcome {
            background: #222;
            color: white;
            padding: 35px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 6px solid #d71920;
        }

        .welcome h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 13px;
            color: #ddd;
            line-height: 1.7;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            border-left: 5px solid #d71920;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .summary-card small {
            color: #777;
            font-size: 12px;
        }

        .summary-card h2 {
            font-size: 27px;
            margin-top: 8px;
        }

        .summary-card p {
            color: #888;
            font-size: 10px;
            margin-top: 5px;
        }

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .menu-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-decoration: none;
            color: #222;
            border: 1px solid #eee;
            transition: .2s;
        }

        .menu-card:hover {
            border-color: #d71920;
            transform: translateY(-3px);
        }

        .menu-card h3 {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .menu-card p {
            font-size: 11px;
            color: #888;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            margin-bottom: 25px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .toolbar h3 {
            font-size: 17px;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        .search-form input {
            width: 260px;
            padding: 11px 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
        }

        .search-btn {
            background: #d71920;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
        }

        .search-btn:hover {
            background: #a80f16;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #222;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 12px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }

        tr:hover td {
            background: #fafafa;
        }

        .stock {
            background: #e6f7ec;
            color: #16803c;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
        }

        .pagination {
            margin-top: 22px;
        }

        .notification-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 0;
            border-bottom: 1px solid #eee;
            flex-wrap: wrap;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-name {
            font-size: 13px;
            font-weight: 600;
        }

        .notification-detail {
            font-size: 11px;
            color: #888;
            margin-top: 5px;
        }

        .notification-note {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }

        .unread-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #d71920;
            border-radius: 50%;
            margin-right: 6px;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-menunggu {
            background: #fff4d6;
            color: #9a6700;
        }

        .badge-disetujui {
            background: #e6f7ec;
            color: #16803c;
        }

        .badge-ditolak {
            background: #fdeaea;
            color: #d71920;
        }

        .badge-belum {
            background: #fff0f0;
            color: #d71920;
        }

        .view-all {
            text-decoration: none;
            color: #d71920;
            font-size: 12px;
            font-weight: 600;
        }

        .view-all:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #888;
            font-size: 11px;
        }

        @media(max-width: 1000px) {
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-menu {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .navbar {
                padding: 12px 4%;
            }

            .nav-right {
                gap: 12px;
            }

            .customer-info {
                display: none;
            }

            .container {
                padding: 25px 4%;
            }

            .summary-grid,
            .quick-menu {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 21px;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                width: 100%;
            }

            .content-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="logo">WU<span>LING.</span></div>

        <div class="nav-right">

            <a href="{{ route('customer.dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('customer.profile') }}">
                Profil
            </a>

            <a href="{{ route('customer.riwayat') }}">
                Riwayat
            </a>

            <!-- NOTIFIKASI -->
            <a href="{{ route('customer.notifikasi.index') }}"
               class="notification-link">

                <span class="notification-icon">🔔</span>
                <span>Notifikasi</span>

                @if(($totalNotifikasiBelumDibaca ?? 0) > 0)
                    <span class="notification-count">
                        {{ $totalNotifikasiBelumDibaca > 99
                            ? '99+'
                            : $totalNotifikasiBelumDibaca }}
                    </span>
                @endif

            </a>

            <div class="customer-info">
                {{ Auth::user()->name }}
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>

        </div>

    </header>


    <main class="container">

        <!-- WELCOME -->
        <section class="welcome">

            <h1>
                Selamat Datang, {{ Auth::user()->name }}!
            </h1>

            <p>
                Selamat datang di Dashboard Customer Gudang Wuling Kramat Jati.
                Silakan lihat ketersediaan barang dan ajukan permintaan barang
                melalui aplikasi ini.
            </p>

        </section>


        <!-- SUMMARY -->
        <section class="summary-grid">

            <div class="summary-card">
                <small>Jenis Barang Tersedia</small>
                <h2>{{ number_format($totalBarang, 0, ',', '.') }}</h2>
                <p>Jenis barang dengan stok tersedia</p>
            </div>

            <div class="summary-card">
                <small>Total Stok Barang</small>
                <h2>{{ number_format($totalStok, 0, ',', '.') }}</h2>
                <p>Jumlah seluruh stok tersedia</p>
            </div>

            <div class="summary-card">
                <small>Total Permintaan Saya</small>
                <h2>{{ number_format($totalPermintaan, 0, ',', '.') }}</h2>
                <p>Seluruh permintaan barang Anda</p>
            </div>

            <div class="summary-card">
                <small>Permintaan Menunggu</small>
                <h2>{{ number_format($totalMenunggu, 0, ',', '.') }}</h2>
                <p>Menunggu persetujuan admin</p>
            </div>

        </section>


        <!-- MENU CUSTOMER -->
        <section class="quick-menu">

            <a href="{{ route('customer.permintaan.create') }}"
               class="menu-card">

                <h3>+ Buat Permintaan Barang</h3>
                <p>Ajukan permintaan barang kepada admin gudang.</p>

            </a>

            <a href="{{ route('customer.riwayat') }}"
               class="menu-card">

                <h3>Riwayat Permintaan</h3>
                <p>Lihat status dan catatan permintaan barang Anda.</p>

            </a>

            <a href="{{ route('customer.profile') }}"
               class="menu-card">

                <h3>Profil Saya</h3>
                <p>Lihat dan perbarui informasi akun Anda.</p>

            </a>

            <a href="{{ route('customer.notifikasi.index') }}"
               class="menu-card">

                <h3>
                    Notifikasi
                    @if(($totalNotifikasiBelumDibaca ?? 0) > 0)
                        <span class="badge badge-belum">
                            {{ $totalNotifikasiBelumDibaca }} Baru
                        </span>
                    @endif
                </h3>

                <p>Lihat pemberitahuan terbaru dari admin gudang.</p>

            </a>

        </section>


        <!-- NOTIFIKASI -->
        <section class="content-card">

            <div class="toolbar">

                <h3>Notifikasi Terbaru</h3>

                <a href="{{ route('customer.notifikasi.index') }}"
                   class="view-all">
                    Lihat Semua Notifikasi
                </a>

            </div>

            @forelse($notifikasiTerbaru ?? [] as $notifikasi)

                <div class="notification-item">

                    <div>

                        <div class="notification-name">

                            @if(!$notifikasi->dibaca)
                                <span class="unread-dot"></span>
                            @endif

                            {{ $notifikasi->judul }}

                        </div>

                        <div class="notification-detail">
                            {{ $notifikasi->pesan }}
                        </div>

                        <div class="notification-detail">
                            {{ $notifikasi->created_at->format('d-m-Y H:i') }}
                        </div>

                    </div>

                    <div>

                        @if(!$notifikasi->dibaca)
                            <span class="badge badge-belum">
                                Belum Dibaca
                            </span>
                        @else
                            <span class="badge badge-disetujui">
                                Sudah Dibaca
                            </span>
                        @endif

                    </div>

                </div>

            @empty

                <div class="empty">
                    Belum ada notifikasi untuk Anda.
                </div>

            @endforelse

        </section>


        <!-- RIWAYAT PERMINTAAN -->
        <section class="content-card">

            <div class="toolbar">

                <h3>Status Permintaan Barang Terbaru</h3>

                <a href="{{ route('customer.riwayat') }}"
                   class="view-all">
                    Lihat Riwayat
                </a>

            </div>

            @forelse($permintaanTerbaru as $permintaan)

                <div class="notification-item">

                    <div>

                        <div class="notification-name">
                            {{ $permintaan->barang->nama_barang ?? 'Barang dihapus' }}
                        </div>

                        <div class="notification-detail">
                            Jumlah:
                            {{ number_format($permintaan->jumlah, 0, ',', '.') }}
                            &bull;
                            {{ $permintaan->created_at->format('d-m-Y H:i') }}
                        </div>

                        @if($permintaan->catatan_admin)
                            <div class="notification-note">
                                Catatan admin:
                                {{ $permintaan->catatan_admin }}
                            </div>
                        @endif

                    </div>

                    <div>

                        @if($permintaan->status === 'menunggu')

                            <span class="badge badge-menunggu">
                                Menunggu
                            </span>

                        @elseif($permintaan->status === 'disetujui')

                            <span class="badge badge-disetujui">
                                Disetujui
                            </span>

                        @elseif($permintaan->status === 'ditolak')

                            <span class="badge badge-ditolak">
                                Ditolak
                            </span>

                        @else

                            <span class="badge badge-menunggu">
                                {{ ucfirst($permintaan->status) }}
                            </span>

                        @endif

                    </div>

                </div>

            @empty

                <div class="empty">
                    Belum ada permintaan barang.
                </div>

            @endforelse

        </section>


        <!-- DAFTAR BARANG -->
        <section class="content-card">

            <div class="toolbar">

                <h3>Daftar Barang Gudang</h3>

                <form action="{{ route('customer.dashboard') }}"
                      method="GET"
                      class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama, kode, kategori..."
                        value="{{ $search ?? '' }}"
                    >

                    <button type="submit" class="search-btn">
                        Cari
                    </button>

                </form>

            </div>


            <div class="table-wrapper">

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
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($barangs as $index => $barang)

                            <tr>

                                <td>
                                    {{ $barangs->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $barang->kode_barang }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $barang->nama_barang }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $barang->kategori }}
                                </td>

                                <td>
                                    <span class="stock">
                                        {{ number_format($barang->stok, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    {{ $barang->satuan }}
                                </td>

                                <td>
                                    {{ $barang->lokasi ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    Tidak ada barang tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="pagination">
                {{ $barangs->links() }}
            </div>

        </section>

    </main>


    <footer>
        &copy; {{ date('Y') }} Gudang Wuling Kramat Jati.
        Semua Hak Dilindungi.
    </footer>

</body>
</html>
