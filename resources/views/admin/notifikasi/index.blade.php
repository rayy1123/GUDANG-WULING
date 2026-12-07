<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Admin | Wuling</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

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

        .navbar h2 span {
            color: #e31e24;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            background: #e31e24;
            padding: 10px 18px;
            border-radius: 7px;
            font-size: 13px;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 35px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 25px;
        }

        .header p {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            border: none;
            padding: 11px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            text-decoration: none;
        }

        .btn-red {
            background: #e31e24;
            color: white;
        }

        .btn-dark {
            background: #171717;
            color: white;
        }

        .summary {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 5px solid #e31e24;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .summary h3 {
            font-size: 14px;
            color: #777;
        }

        .summary h2 {
            font-size: 30px;
            margin-top: 5px;
            color: #e31e24;
        }

        .notification {
            background: white;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            border-left: 5px solid #ddd;
        }

        .notification.unread {
            border-left-color: #e31e24;
            background: #fffafa;
        }

        .notification h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .notification p {
            color: #666;
            font-size: 13px;
            line-height: 1.7;
        }

        .date {
            font-size: 11px !important;
            color: #999 !important;
            margin-top: 10px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            margin-top: 9px;
        }

        .status.unread {
            background: #ffe5e5;
            color: #d71920;
        }

        .status.read {
            background: #e8f5e9;
            color: #27833b;
        }

        .empty {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 12px;
            color: #888;
        }

        .empty h3 {
            color: #333;
            margin-bottom: 8px;
        }

        .action form {
            margin-top: 12px;
        }

        .alert {
            padding: 13px 17px;
            background: #e8f5e9;
            color: #27833b;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 650px) {
            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .notification {
                flex-direction: column;
            }

            .container {
                width: 94%;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <h2>WULING <span>ADMIN</span></h2>
    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
</nav>

<div class="container">

    <div class="header">
        <div>
            <h1>Notifikasi Admin</h1>
            <p>Informasi permintaan barang dari Customer.</p>
        </div>

        @if($totalBelumDibaca > 0)
            <form action="{{ route('admin.notifikasi.baca-semua') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-dark">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="summary">
        <h3>Notifikasi Belum Dibaca</h3>
        <h2>{{ $totalBelumDibaca }}</h2>
    </div>

    @forelse($notifikasis as $notifikasi)

        <div class="notification {{ !$notifikasi->dibaca ? 'unread' : '' }}">

            <div>
                <h3>{{ $notifikasi->judul }}</h3>

                <p>{{ $notifikasi->pesan }}</p>

                @if($notifikasi->permintaanBarang)
                    <p>
                        Barang:
                        {{ $notifikasi->permintaanBarang->barang->nama_barang ?? '-' }}
                    </p>

                    <p>
                        Jumlah:
                        {{ $notifikasi->permintaanBarang->jumlah ?? '-' }}
                    </p>

                    <p>
                        Customer:
                        {{ $notifikasi->permintaanBarang->customer->name ?? '-' }}
                    </p>
                @endif

                <p class="date">
                    {{ $notifikasi->created_at->format('d-m-Y H:i') }}
                </p>

                @if($notifikasi->dibaca)
                    <span class="status read">Sudah Dibaca</span>
                @else
                    <span class="status unread">Belum Dibaca</span>
                @endif
            </div>

            @if(!$notifikasi->dibaca)
                <div class="action">
                    <form action="{{ route('admin.notifikasi.baca', $notifikasi->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-red">
                            Tandai Dibaca
                        </button>
                    </form>
                </div>
            @endif

        </div>

    @empty

        <div class="empty">
            <h3>Belum Ada Notifikasi</h3>
            <p>Notifikasi permintaan barang dari Customer akan muncul di sini.</p>
        </div>

    @endforelse

    <div class="pagination">
        {{ $notifikasis->links() }}
    </div>

</div>

</body>
</html>
