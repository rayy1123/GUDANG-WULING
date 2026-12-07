<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    // ========================================
    // HALAMAN BARANG MASUK
    // ========================================

    public function masuk()
    {
        $transaksis = Transaksi::with(['barang', 'user'])
            ->where('jenis', 'masuk')
            ->orderByDesc('tanggal')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $barangs = Barang::orderBy('nama_barang')->get();

        return view('admin.transaksi.masuk', compact(
            'transaksis',
            'barangs'
        ));
    }


    // ========================================
    // HALAMAN BARANG KELUAR
    // ========================================

    public function keluar()
    {
        $transaksis = Transaksi::with(['barang', 'user'])
            ->where('jenis', 'keluar')
            ->orderByDesc('tanggal')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $barangs = Barang::orderBy('nama_barang')->get();

        return view('admin.transaksi.keluar', compact(
            'transaksis',
            'barangs'
        ));
    }


    // ========================================
    // MENYIMPAN BARANG MASUK
    // ========================================

    public function storeMasuk(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            // Mengunci barang selama proses transaksi.
            $barang = Barang::whereKey($validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Menambahkan stok barang.
            $barang->increment('stok', $validated['jumlah']);

            // Menyimpan riwayat transaksi barang masuk.
            Transaksi::create([
                'barang_id' => $barang->id,
                'user_id' => auth()->id(),
                'jenis' => 'masuk',
                'jumlah' => $validated['jumlah'],
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.barang-masuk')
            ->with(
                'success',
                'Barang masuk berhasil dicatat dan stok berhasil ditambahkan.'
            );
    }


    // ========================================
    // MENYIMPAN BARANG KELUAR
    // ========================================

    public function storeKeluar(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            // Mengunci barang selama proses transaksi.
            $barang = Barang::whereKey($validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa stok terbaru.
            if ($barang->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok barang tidak mencukupi. Stok tersedia: '
                        . $barang->stok . ' unit.',
                ]);
            }

            // Mengurangi stok barang.
            $barang->decrement('stok', $validated['jumlah']);

            // Menyimpan riwayat transaksi barang keluar.
            Transaksi::create([
                'barang_id' => $barang->id,
                'user_id' => auth()->id(),
                'jenis' => 'keluar',
                'jumlah' => $validated['jumlah'],
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.barang-keluar')
            ->with(
                'success',
                'Barang keluar berhasil dicatat dan stok berhasil dikurangi.'
            );
    }
}
