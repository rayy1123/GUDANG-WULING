<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang | Wuling</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: Poppins; background: #f4f5f7; padding: 30px; }
        .container { background: white; padding: 30px; border-radius: 12px; }
        h2 { margin-top: 0; }
        .btn {
            display: inline-block; padding: 10px 16px;
            background: #df1e26; color: white;
            border-radius: 6px; text-decoration: none;
            border: none; cursor: pointer;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 13px; border-bottom: 1px solid #eee; text-align: left; font-size: 13px; }
        th { background: #222; color: white; }
        .edit { color: #2563eb; text-decoration: none; }
        .delete { color: #dc2626; border: none; background: none; cursor: pointer; }
        .success { background: #dcfce7; color: #166534; padding: 12px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Barang Gudang Wuling</h2>
    <p>Kelola seluruh inventaris gudang.</p>

    <a href="{{ route('admin.dashboard') }}" class="btn">Kembali</a>
    <a href="{{ route('admin.barang.create') }}" class="btn">+ Tambah Barang</a>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $barang)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kategori }}</td>
                    <td>{{ $barang->stok }}</td>
                    <td>{{ $barang->satuan }}</td>
                    <td>{{ $barang->lokasi }}</td>
                    <td>
                        <a class="edit" href="{{ route('admin.barang.edit', $barang->id) }}">Edit</a>

                        <form action="{{ route('admin.barang.destroy', $barang->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="delete" onclick="return confirm('Hapus barang ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
