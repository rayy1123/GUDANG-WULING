<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Customer | Wuling</title>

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
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            box-shadow: 0 2px 12px #0000000d;
        }

        .logo {
            color: #d71920;
            font-size: 25px;
            font-weight: 800;
        }

        .logo span {
            color: #222;
        }

        .admin-info {
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            padding: 40px 5%;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            font-size: 27px;
        }

        .header p {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .back-btn {
            background: #222;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 6px;
            font-size: 12px;
        }

        .summary {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border-left: 5px solid #d71920;
            margin-bottom: 25px;
        }

        .summary small {
            color: #777;
        }

        .summary h2 {
            font-size: 30px;
            margin-top: 5px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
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
            font-family: inherit;
        }

        .search-btn {
            background: #d71920;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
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

        .status {
            background: #e6f7ec;
            color: #16803c;
            padding: 6px 12px;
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

        @media(max-width: 650px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-form,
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

<header class="navbar">
    <div class="logo">WU<span>LING.</span></div>
    <div class="admin-info">ADMINISTRATOR</div>
</header>

<main class="container">

    <div class="header">
        <div>
            <h1>Data Customer</h1>
            <p>Informasi daftar pengguna aplikasi Gudang Wuling.</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="summary">
        <small>Total Customer Terdaftar</small>
        <h2>{{ $customers->total() }}</h2>
    </div>

    <section class="content-card">

        <div class="toolbar">
            <h3>Daftar Customer</h3>

            <form action="{{ route('admin.customer.index') }}"
                  method="GET" class="search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama atau email..."
                    value="{{ $search }}"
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
                        <th>Nama Customer</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $index => $customer)
                        <tr>
                            <td>{{ $customers->firstItem() + $index }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->created_at->format('d-m-Y') }}</td>
                            <td><span class="status">Customer</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $customers->links() }}
        </div>

    </section>

</main>

</body>
</html>
