<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Customer | Wuling Admin</title>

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
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            gap: 15px;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
        }

        .logo span {
            color: #e31e24;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .navbar a:hover {
            color: #e31e24;
        }

        .container {
            max-width: 1500px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 25px;
        }

        .header p {
            font-size: 13px;
            color: #777;
            margin-top: 5px;
        }

        .summary {
            display: flex;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .summary-card {
            background: white;
            padding: 18px 22px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            border-left: 4px solid #e31e24;
            min-width: 180px;
        }

        .summary-card p {
            font-size: 11px;
            color: #888;
        }

        .summary-card h2 {
            font-size: 23px;
            margin-top: 5px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .success {
            background: #e1f7e9;
            color: #176b37;
        }

        .error-alert {
            background: #ffe5e5;
            color: #a51f1f;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card-title {
            font-size: 16px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        th {
            background: #222;
            color: white;
            text-align: left;
            padding: 14px 12px;
            font-size: 12px;
            white-space: nowrap;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
            vertical-align: top;
        }

        tr:hover td {
            background: #fafafa;
        }

        small {
            color: #888;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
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

        .action-form {
            min-width: 190px;
        }

        .action-form textarea {
            width: 100%;
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 11px;
            margin-bottom: 8px;
            resize: vertical;
            min-height: 65px;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
        }

        .approve-btn,
        .reject-btn {
            flex: 1;
            border: none;
            padding: 9px 8px;
            border-radius: 5px;
            color: white;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .approve-btn {
            background: #168044;
        }

        .reject-btn {
            background: #e31e24;
        }

        .approve-btn:hover {
            background: #116333;
        }

        .reject-btn:hover {
            background: #bd171c;
        }

        .processed {
            color: #888;
            font-size: 11px;
        }

        .note {
            color: #d71920;
            max-width: 180px;
            overflow-wrap: anywhere;
        }

        .description {
            max-width: 180px;
            overflow-wrap: anywhere;
            color: #666;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 650px) {
            .navbar {
                padding: 16px;
                flex-wrap: wrap;
            }

            .container {
                padding: 0 15px;
            }

            .card {
                padding: 15px;
            }

            .header h1 {
                font-size: 21px;
            }

            .summary-card {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="logo">WU<span>LING</span> ADMIN</div>
    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
</nav>

<div class="container">

    <div class="header">
        <h1>Permintaan Barang Customer</h1>
        <p>Kelola dan periksa permintaan barang dari Customer Gudang Wuling Kramat Jati.</p>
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

    <!-- RINGKASAN -->
    <div class="summary">

        <div class="summary-card">
            <p>Total Permintaan</p>
            <h2>{{ $totalPermintaan }}</h2>
        </div>

        <div class="summary-card">
            <p>Permintaan Menunggu</p>
            <h2>{{ $totalMenunggu }}</h2>
        </div>

    </div>

    <div class="card">

        <h3 class="card-title">Daftar Permintaan Customer</h3>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Barang</th>
                        <th>Stok Saat Ini</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($permintaans as $permintaan)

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
                                    {{ $permintaan->customer->name ?? 'Customer dihapus' }}
                                </strong>
                                <br>
                                <small>
                                    {{ $permintaan->customer->email ?? '-' }}
                                </small>
                            </td>

                            <td>
                                <strong>
                                    {{ $permintaan->barang->nama_barang ?? 'Barang dihapus' }}
                                </strong>
                                <br>
                                <small>
                                    {{ $permintaan->barang->kode_barang ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $permintaan->barang->stok ?? '-' }}
                                {{ $permintaan->barang->satuan ?? 'unit' }}
                            </td>

                            <td>
                                <strong>
                                    {{ number_format($permintaan->jumlah, 0, ',', '.') }}
                                </strong>
                                {{ $permintaan->barang->satuan ?? 'unit' }}
                            </td>

                            <td>
                                <div class="description">
                                    {{ $permintaan->keterangan ?: '-' }}
                                </div>
                            </td>

                            <td>
                                @if($permintaan->status === 'menunggu')
                                    <span class="status menunggu">Menunggu</span>
                                @elseif($permintaan->status === 'disetujui')
                                    <span class="status disetujui">Disetujui</span>
                                @elseif($permintaan->status === 'ditolak')
                                    <span class="status ditolak">Ditolak</span>
                                @else
                                    <span class="status">
                                        {{ ucfirst($permintaan->status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="note">
                                    {{ $permintaan->catatan_admin ?: '-' }}
                                </div>
                            </td>

                            <td>

                                @if($permintaan->status === 'menunggu')

                                    @if($permintaan->barang)

                                        <form
                                            action="{{ route('admin.permintaan.status', $permintaan->id) }}"
                                            method="POST"
                                            class="action-form"
                                            onsubmit="return konfirmasiPermintaan(event)"
                                        >

                                            @csrf
                                            @method('PUT')

                                            <textarea
                                                name="catatan_admin"
                                                placeholder="Catatan Admin (opsional)"
                                                maxlength="1000"
                                            ></textarea>

                                            <div class="action-buttons">

                                                <button
                                                    type="submit"
                                                    name="status"
                                                    value="disetujui"
                                                    class="approve-btn"
                                                >
                                                    Setujui
                                                </button>

                                                <button
                                                    type="submit"
                                                    name="status"
                                                    value="ditolak"
                                                    class="reject-btn"
                                                >
                                                    Tolak
                                                </button>

                                            </div>

                                        </form>

                                    @else

                                        <span class="processed">
                                            Barang sudah tidak tersedia
                                        </span>

                                    @endif

                                @else

                                    <span class="processed">
                                        Sudah diproses
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="empty">
                                Belum ada permintaan barang dari Customer.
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

<script>
    function konfirmasiPermintaan(event) {
        const tombol = event.submitter;

        if (!tombol) {
            return false;
        }

        if (tombol.value === 'disetujui') {
            return confirm(
                'Apakah Anda yakin ingin menyetujui permintaan ini? Stok gudang akan dikurangi.'
            );
        }

        if (tombol.value === 'ditolak') {
            return confirm(
                'Apakah Anda yakin ingin menolak permintaan ini?'
            );
        }

        return false;
    }
</script>

</body>
</html>
