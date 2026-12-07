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
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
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

        .header h1 {
            font-size: 27px;
            font-weight: 700;
        }

        .header p {
            color: #777;
            font-size: 13px;
            margin-top: 5px;
        }

        .back-btn {
            background: #222;
            color: #fff;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .summary {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            margin-bottom: 25px;
            border-left: 5px solid #d71920;
        }

        .summary small {
            color: #777;
            font-size: 12px;
        }

        .summary h2 {
            font-size: 30px;
            margin-top: 5px;
        }

        .content-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
            flex-wrap: wrap;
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
        }

        .search-btn {
            background: #d71920;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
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
            color: #fff;
            padding: 15px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }

        tr:hover td {
            background: #fafafa;
        }

        .customer-name {
            font-weight: 600;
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

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span[aria-current="page"] span {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 5px;
            background: #d71920;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        .pagination span[aria-disabled="true"] span {
            color: #999;
            background: #eee;
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 12px;
        }

        @media(max-width: 650px) {
            .header {
                align-items: flex-start;
                flex-direction: column;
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

    <header class="navbar">
        <div class="logo">WU<span>LING.</span></div>

        <div class="admin-info">
            ADMINISTRATOR
        </div>
    </header>

    <main class="container">

        <div class="header">
            <div>
                <h1>Data Customer</h1>
                <p>Informasi dan daftar pengguna aplikasi Gudang Wuling.</p>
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
                      method="GET"
                      class="search-form">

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

                                <td class="customer-name">
                                    {{ $customer->name }}
                                </td>

                                <td>{{ $customer->email }}</td>

                                <td>
                                    {{ $customer->created_at->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="status">Customer</span>
                                </td>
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
