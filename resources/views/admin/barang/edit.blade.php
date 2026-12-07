<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang | Wuling</title>
    <style>
        body { font-family: Arial; background: #f4f5f7; padding: 40px; }
        .box { background: white; max-width: 600px; margin: auto; padding: 30px; border-radius: 12px; }
        label { display: block; margin-top: 15px; }
        input, textarea {
            width: 100%; padding: 12px; margin-top: 7px;
            border: 1px solid #ddd; border-radius: 6px;
            box-sizing: border-box;
        }
        button { background: #df1e26; color: white; border: none; padding: 12px 20px; margin-top: 20px; border-radius: 6px; cursor: pointer; }
        a { color: #df1e26; text-decoration: none; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="box">
    <h2>Edit Barang Gudang</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.barang.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode Barang</label>
        <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', $barang->kategori) }}" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0" value="{{ old('stok', $barang->stok) }}" required>

        <label>Satuan</label>
        <input type="text" name="satuan" value="{{ old('satuan', $barang->satuan) }}" required>

        <label>Lokasi</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $barang->lokasi) }}">

        <label>Deskripsi</label>
        <textarea name="deskripsi">{{ old('deskripsi', $barang->deskripsi) }}</textarea>

        <button type="submit">Update Barang</button>
        <a href="{{ route('admin.barang.index') }}">Batal</a>
    </form>
</div>
</body>
</html>
