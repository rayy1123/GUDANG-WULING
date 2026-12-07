<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Models\Transaksi;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PermintaanBarangController extends Controller
{
    // ========================================
    // CUSTOMER
    // ========================================

    // Menampilkan daftar permintaan Customer.
    public function index()
    {
        $userId = auth()->id();

        $permintaans = PermintaanBarang::with('barang')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPermintaan = PermintaanBarang::where('user_id', $userId)
            ->count();

        $totalMenunggu = PermintaanBarang::where('user_id', $userId)
            ->where('status', 'menunggu')
            ->count();

        $totalDisetujui = PermintaanBarang::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->count();

        $totalDitolak = PermintaanBarang::where('user_id', $userId)
            ->where('status', 'ditolak')
            ->count();

        return view('customer.permintaan.index', compact(
            'permintaans',
            'totalPermintaan',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    // Menampilkan form permintaan barang.
    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        return view('customer.permintaan.create', compact('barangs'));
    }

    // Menyimpan permintaan barang Customer.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $customerId = auth()->id();
        $namaCustomer = auth()->user()->name;

        DB::transaction(function () use (
            $validated,
            $customerId,
            $namaCustomer
        ) {
            // Mengunci data barang selama proses permintaan.
            $barang = Barang::whereKey($validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa stok terbaru.
            if ($barang->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah permintaan melebihi stok tersedia. Stok saat ini: '
                        . $barang->stok . ' unit.',
                ]);
            }

            // Menyimpan permintaan Customer.
            $permintaan = PermintaanBarang::create([
                'user_id' => $customerId,
                'barang_id' => $barang->id,
                'jumlah' => $validated['jumlah'],
                'keterangan' => $validated['keterangan'] ?? null,
                'status' => 'menunggu',
            ]);

            // Mengirim notifikasi kepada seluruh Admin.
            $admins = User::where('role', 'admin')->get();

            foreach ($admins as $admin) {
                Notifikasi::create([
                    'user_id' => $admin->id,
                    'permintaan_barang_id' => $permintaan->id,
                    'judul' => 'Permintaan Barang Baru',
                    'pesan' => $namaCustomer
                        . ' mengajukan permintaan '
                        . $barang->nama_barang
                        . ' sebanyak '
                        . $permintaan->jumlah
                        . ' unit.',
                    'dibaca' => false,
                ]);
            }
        });

        return redirect()
            ->route('customer.permintaan.index')
            ->with('success', 'Permintaan barang berhasil dikirim.');
    }


    // ========================================
    // ADMIN
    // ========================================

    // Menampilkan seluruh permintaan Customer.
    public function adminIndex()
    {
        $permintaans = PermintaanBarang::with([
            'customer',
            'barang',
        ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPermintaan = PermintaanBarang::count();

        $totalMenunggu = PermintaanBarang::where('status', 'menunggu')
            ->count();

        return view('admin.permintaan.index', compact(
            'permintaans',
            'totalPermintaan',
            'totalMenunggu'
        ));
    }


    // ========================================
    // UPDATE STATUS PERMINTAAN
    // ========================================

    public function updateStatus(
        Request $request,
        PermintaanBarang $permintaan
    ) {
        $validated = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use (
            $validated,
            $permintaan
        ) {
            // Mengunci permintaan agar tidak diproses dua kali.
            $permintaan = PermintaanBarang::whereKey($permintaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan permintaan masih menunggu.
            if ($permintaan->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Permintaan ini sudah pernah diproses.',
                ]);
            }

            // Mengunci data barang.
            $barang = Barang::whereKey($permintaan->barang_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengambil nama Customer.
            $namaCustomer = User::whereKey($permintaan->user_id)
                ->value('name') ?? 'Customer';

            // ========================================
            // JIKA DISETUJUI
            // ========================================

            if ($validated['status'] === 'disetujui') {

                // Memeriksa stok terbaru.
                if ($barang->stok < $permintaan->jumlah) {
                    throw ValidationException::withMessages([
                        'status' => 'Stok barang tidak mencukupi. Permintaan tidak dapat disetujui.',
                    ]);
                }

                // Mengurangi stok barang.
                $barang->decrement('stok', $permintaan->jumlah);

                // Mencatat transaksi barang keluar.
                Transaksi::create([
                    'barang_id' => $barang->id,
                    'user_id' => auth()->id(),
                    'jenis' => 'keluar',
                    'jumlah' => $permintaan->jumlah,
                    'tanggal' => now()->toDateString(),
                    'keterangan' => 'Permintaan Customer #'
                        . $permintaan->id
                        . ' - '
                        . $namaCustomer,
                ]);
            }

            // ========================================
            // MENYIMPAN STATUS PERMINTAAN
            // ========================================

            $permintaan->update([
                'status' => $validated['status'],
                'catatan_admin' => $validated['catatan_admin'] ?? null,
            ]);

            // ========================================
            // MENYIAPKAN NOTIFIKASI CUSTOMER
            // ========================================

            if ($validated['status'] === 'disetujui') {

                $judul = 'Permintaan Barang Disetujui';

                $pesan = 'Permintaan '
                    . $barang->nama_barang
                    . ' sebanyak '
                    . $permintaan->jumlah
                    . ' unit telah disetujui oleh Admin.';

            } else {

                $judul = 'Permintaan Barang Ditolak';

                $pesan = 'Permintaan '
                    . $barang->nama_barang
                    . ' sebanyak '
                    . $permintaan->jumlah
                    . ' unit telah ditolak oleh Admin.';
            }

            // Menambahkan catatan Admin ke notifikasi.
            if (!empty($validated['catatan_admin'])) {
                $pesan .= ' Catatan Admin: '
                    . $validated['catatan_admin'];
            }

            // Mengirim notifikasi kepada Customer.
            Notifikasi::create([
                'user_id' => $permintaan->user_id,
                'permintaan_barang_id' => $permintaan->id,
                'judul' => $judul,
                'pesan' => $pesan,
                'dibaca' => false,
            ]);
        });

        // ========================================
        // PESAN SETELAH BERHASIL
        // ========================================

        $pesan = $validated['status'] === 'disetujui'
            ? 'Permintaan berhasil disetujui. Stok diperbarui, transaksi dicatat, dan Customer menerima notifikasi.'
            : 'Permintaan berhasil ditolak dan Customer menerima notifikasi.';

        return redirect()
            ->route('admin.permintaan.index')
            ->with('success', $pesan);
    }
}
