<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // DAFTAR BARANG
    public function index()
    {
        $barangs = Barang::latest()->get();

        return view('admin.barang.index', compact('barangs'));
    }

    // FORM TAMBAH BARANG
    public function create()
    {
        return view('admin.barang.create');
    }

    // SIMPAN BARANG
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required',
            'lokasi' => 'nullable',
            'deskripsi' => 'nullable',
        ]);

        Barang::create($validated);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    // FORM EDIT
    public function edit(Barang $barang)
    {
        return view('admin.barang.edit', compact('barang'));
    }

    // UPDATE BARANG
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required',
            'kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required',
            'lokasi' => 'nullable',
            'deskripsi' => 'nullable',
        ]);

        $barang->update($validated);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    // HAPUS BARANG
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
