<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Barang | Wuling</title>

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
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            color: white;
        }

        .logo span {
            color: #e31e24;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-right a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-right a:hover {
            color: #e31e24;
        }

        .logout button {
            background: #e31e24;
            color: white;
            border: none;
            padding: 9px 17px;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
        }

        .container {
            max-width: 1400px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .page-header h1 {
            font-size: 25px;
            font-weight: 700;
        }

        .page-header p {
            font-size: 13px;
            color: #777;
            margin-top: 5px;
        }

        .add-btn {
            background: #e31e24;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .add-btn:hover {
            background: #bd171c;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #e31e24;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .summary-card p {
            font-size: 12px;
            color: #888;
        }

        .summary-card h2 {
            font-size: 25px;
            margin-top: 7px;
        }

        .summary-card.pending {
            border-left-color: #e5a000;
        }

        .summary-card.approved {
            border-left-color: #168044;
        }

        .summary-card.rejected {
            border-left-color: #c62828;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #e6f7ec;
            color: #176b37;
        }

        .error-alert {
            background: #ffe5e5;
            color: #a51f1f;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #222;
            color: white;
            font-size: 12px;
            text-align: left;
            padding: 15px 12px;
            white-space: nowrap;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
            vertical-align: top;
        }

        tr:hover td {
            background: #fafafa;
        }

        .status {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            display: inline-block;
            white-space: nowrap;
        }

        .menunggu {
            background: #fff2d6;
            color: #a66a00;
        }

        .disetujui {
            background: #e1f7e9;
            color: #168044;
        }

        .ditolak {
            background: #ffe5e5;
            color: #c62828;
        }

        .catatan {
            color: #d71920;
            max-width: 220px;
            overflow-wrap: anywhere;
        }

        .keterangan {
            color: #666;
            max-width: 200px;
            overflow-wrap: anywhere;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 900px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 16px;
                flex-wrap: wrap;
            }

            .nav-right {
                gap: 12px;
                flex-wrap: wrap;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .container {
                padding: 0 15px;
            }

            .summary {
                grid-template-columns: 1fr 1fr;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">

    <div class="logo">WU<span>LING</span></div>

    <div class="nav-right">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <a href="{{ route('customer.permintaan.index') }}">Permintaan Barang</a>
        <a href="{{ route('customer.riwayat') }}">Riwayat</a>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

</nav>

<div class="container">

    <div class="page-header">

        <div>
            <h1>Permintaan Barang</h1>
            <p>Daftar permintaan barang yang telah Anda ajukan ke Gudang Wuling.</p>
        </div>

        <a href="{{ route('customer.permintaan.create') }}" class="add-btn">
            + Buat Permintaan
        </a>

    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- RINGKASAN PERMINTAAN -->
    <div class="summary">

        <div class="summary-card">
            <p>Total Permintaan</p>
            <h2>{{ $totalPermintaan }}</h2>
        </div>

        <div class="summary-card pending">
            <p>Menunggu</p>
            <h2>{{ $totalMenunggu }}</h2>
        </div>

        <div class="summary-card approved">
            <p>Disetujui</p>
            <h2>{{ $totalDisetujui }}</h2>
        </div>

        <div class="summary-card rejected">
            <p>Ditolak</p>
            <h2>{{ $totalDitolak }}</h2>
        </div>

    </div>

    <!-- TABEL PERMINTAAN -->
    <div class="card">

        <h3 class="card-title">Daftar Permintaan Saya</h3>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Kode Barang</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($permintaans as $permintaan)

                        @php
                            $status = strtolower($permintaan->status);
                        @endphp

                        <tr>

                            <td>
                                {{ $permintaans->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $permintaan->created_at
                                    ? $permintaan->created_at->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <strong>
                                    {{ $permintaan->barang->nama_barang ?? 'Barang tidak tersedia' }}
                                </strong>
                            </td>

                            <td>
                                {{ $permintaan->barang->kode_barang ?? '-' }}
                            </td>

                            <td>
                                <strong>{{ number_format($permintaan->jumlah, 0, ',', '.') }}</strong>
                                {{ $permintaan->barang->satuan ?? 'unit' }}
                            </td>

                            <td>
                                <div class="keterangan">
                                    {{ $permintaan->keterangan ?: '-' }}
                                </div>
                            </td>

                            <td>

                                @if($status === 'menunggu')
                                    <span class="status menunggu">Menunggu</span>

                                @elseif($status === 'disetujui')
                                    <span class="status disetujui">Disetujui</span>

                                @elseif($status === 'ditolak')
                                    <span class="status ditolak">Ditolak</span>

                                @else
                                    <span class="status">
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif

                            </td>

                            <td>
                                <div class="catatan">
                                    {{ $permintaan->catatan_admin ?: 'Belum ada catatan Admin' }}
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada permintaan barang.
                                <br><br>
                                Silakan klik tombol Buat Permintaan untuk mengajukan barang.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $permintaans->links() }}
        </div>

    </div>

</div>

</body>
</html>
