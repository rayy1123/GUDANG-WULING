<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    // ========================================
    // DASHBOARD CUSTOMER
    // ========================================

    public function index(Request $request)
    {
        $userId = auth()->id();
        $search = trim($request->input('search', ''));

        // DAFTAR BARANG TERSEDIA
        $barangs = Barang::where('stok', '>', 0)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // STATISTIK BARANG
        $totalBarang = Barang::where('stok', '>', 0)->count();

        $totalStok = Barang::where('stok', '>', 0)->sum('stok');

        // STATISTIK PERMINTAAN CUSTOMER
        $totalPermintaan = PermintaanBarang::where('user_id', $userId)
            ->count();

        $totalMenunggu = PermintaanBarang::where('user_id', $userId)
            ->where('status', 'menunggu')
            ->count();

        // LIMA PERMINTAAN TERBARU
        $permintaanTerbaru = PermintaanBarang::with('barang')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        // JUMLAH NOTIFIKASI BELUM DIBACA
        $totalNotifikasiBelumDibaca = Notifikasi::where('user_id', $userId)
            ->where('dibaca', false)
            ->count();

        // LIMA NOTIFIKASI TERBARU
        $notifikasiTerbaru = Notifikasi::with([
            'permintaanBarang.barang',
            'permintaanBarang.customer'
        ])
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'barangs',
            'search',
            'totalBarang',
            'totalStok',
            'totalPermintaan',
            'totalMenunggu',
            'permintaanTerbaru',
            'totalNotifikasiBelumDibaca',
            'notifikasiTerbaru'
        ));
    }


    // ========================================
    // HALAMAN PROFIL CUSTOMER
    // ========================================

    public function profile()
    {
        $customer = auth()->user();

        return view('customer.profile', compact('customer'));
    }


    // ========================================
    // UPDATE PROFIL CUSTOMER
    // ========================================

    public function updateProfile(Request $request)
    {
        $customer = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($customer->id),
            ],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customer.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }


    // ========================================
    // RIWAYAT PERMINTAAN CUSTOMER
    // ========================================

    public function riwayat()
    {
        $permintaans = PermintaanBarang::with('barang')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.riwayat', compact('permintaans'));
    }


    // ========================================
    // DAFTAR PERMINTAAN CUSTOMER
    // ========================================

    public function permintaan()
    {
        $permintaans = PermintaanBarang::with('barang')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view(
            'customer.permintaan.index',
            compact('permintaans')
        );
    }
}
