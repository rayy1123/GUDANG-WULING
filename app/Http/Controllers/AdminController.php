<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\PermintaanBarang;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // ========================================
        // STATISTIK PERMINTAAN CUSTOMER
        // ========================================

        $totalPermintaanMenunggu = PermintaanBarang::where(
            'status',
            'menunggu'
        )->count();

        $totalPermintaan = PermintaanBarang::count();

        // ========================================
        // NOTIFIKASI ADMIN
        // ========================================

        $totalNotifikasiBelumDibaca = Notifikasi::where(
            'user_id',
            auth()->id()
        )
            ->where('dibaca', false)
            ->count();

        $notifikasiTerbaru = Notifikasi::with([
            'permintaanBarang.barang',
            'permintaanBarang.customer'
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        // ========================================
        // PERMINTAAN CUSTOMER TERBARU
        // ========================================

        $permintaanTerbaru = PermintaanBarang::with([
            'barang',
            'customer'
        ])
            ->latest()
            ->take(5)
            ->get();

        // ========================================
        // STATISTIK PERSEDIAAN BARANG
        // ========================================

        $totalBarang = Barang::count();

        $totalStok = Barang::sum('stok');

        $barangStokHabis = Barang::where('stok', 0)->count();

        // Stok menipis: stok lebih dari 0 dan maksimal 5
        $barangStokMenipis = Barang::where('stok', '>', 0)
            ->where('stok', '<=', 5)
            ->count();

        $daftarStokMenipis = Barang::where('stok', '>', 0)
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->take(5)
            ->get();

        // ========================================
        // STATISTIK TRANSAKSI
        // ========================================

        $barangMasuk = Transaksi::where(
            'jenis',
            'masuk'
        )->sum('jumlah');

        $barangKeluar = Transaksi::where(
            'jenis',
            'keluar'
        )->sum('jumlah');

        $totalTransaksi = Transaksi::count();

        // ========================================
        // TRANSAKSI BULANAN UNTUK GRAFIK
        // ========================================

        $dataTransaksiBulanan = Transaksi::select(
            DB::raw('MONTH(tanggal) as bulan'),
            DB::raw("SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as total_masuk"),
            DB::raw("SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as total_keluar")
        )
            ->whereYear('tanggal', now()->year)
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->orderBy(DB::raw('MONTH(tanggal)'))
            ->get()
            ->keyBy('bulan');

        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $grafikLabel = [];
        $grafikMasuk = [];
        $grafikKeluar = [];

        foreach ($namaBulan as $nomorBulan => $nama) {
            $grafikLabel[] = $nama;

            $grafikMasuk[] = (int) (
                $dataTransaksiBulanan[$nomorBulan]->total_masuk ?? 0
            );

            $grafikKeluar[] = (int) (
                $dataTransaksiBulanan[$nomorBulan]->total_keluar ?? 0
            );
        }

        // ========================================
        // TRANSAKSI TERBARU
        // ========================================

        $transaksiTerbaru = Transaksi::with([
            'barang',
            'user'
        ])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        // ========================================
        // TAMPILKAN DASHBOARD
        // ========================================

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalStok',
            'barangMasuk',
            'barangKeluar',
            'totalTransaksi',
            'transaksiTerbaru',
            'totalPermintaanMenunggu',
            'totalPermintaan',
            'permintaanTerbaru',
            'totalNotifikasiBelumDibaca',
            'notifikasiTerbaru',
            'barangStokHabis',
            'barangStokMenipis',
            'daftarStokMenipis',
            'grafikLabel',
            'grafikMasuk',
            'grafikKeluar'
        ));
    }
}
