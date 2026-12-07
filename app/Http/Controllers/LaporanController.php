<?php

namespace App\Http\Controllers;

use App\Exports\LaporanGudangExport;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // ========================================
    // QUERY TRANSAKSI BERDASARKAN TANGGAL
    // ========================================

    private function queryTransaksi(
        ?string $tanggalMulai,
        ?string $tanggalSelesai
    ): Builder {
        return Transaksi::with(['barang', 'user'])
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                $query->whereDate('tanggal', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai, function ($query) use ($tanggalSelesai) {
                $query->whereDate('tanggal', '<=', $tanggalSelesai);
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id');
    }

    // ========================================
    // VALIDASI FILTER TANGGAL
    // ========================================

    private function validasiTanggal(Request $request): array
    {
        return $request->validate([
            'tanggal_mulai' => [
                'nullable',
                'date',
            ],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);
    }

    // ========================================
    // HALAMAN LAPORAN GUDANG
    // ========================================

    public function index(Request $request)
    {
        $validated = $this->validasiTanggal($request);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalSelesai = $validated['tanggal_selesai'] ?? null;

        // Mengambil transaksi berdasarkan filter tanggal.
        $transaksis = $this->queryTransaksi(
            $tanggalMulai,
            $tanggalSelesai
        )->get();

        // Mengambil seluruh data barang dan stok saat ini.
        $barangs = Barang::orderBy('nama_barang')->get();

        // Menghitung total barang masuk.
        $totalMasuk = $transaksis
            ->where('jenis', 'masuk')
            ->sum('jumlah');

        // Menghitung total barang keluar.
        $totalKeluar = $transaksis
            ->where('jenis', 'keluar')
            ->sum('jumlah');

        // Menghitung jumlah transaksi.
        $jumlahTransaksi = $transaksis->count();

        return view('admin.laporan.index', compact(
            'transaksis',
            'barangs',
            'totalMasuk',
            'totalKeluar',
            'jumlahTransaksi',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }

    // ========================================
    // EXPORT LAPORAN PDF
    // ========================================

    public function exportPdf(Request $request)
    {
        $validated = $this->validasiTanggal($request);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalSelesai = $validated['tanggal_selesai'] ?? null;

        $transaksis = $this->queryTransaksi(
            $tanggalMulai,
            $tanggalSelesai
        )->get();

        $barangs = Barang::orderBy('nama_barang')->get();

        $totalMasuk = $transaksis
            ->where('jenis', 'masuk')
            ->sum('jumlah');

        $totalKeluar = $transaksis
            ->where('jenis', 'keluar')
            ->sum('jumlah');

        $jumlahTransaksi = $transaksis->count();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'transaksis',
            'barangs',
            'totalMasuk',
            'totalKeluar',
            'jumlahTransaksi',
            'tanggalMulai',
            'tanggalSelesai'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-gudang-wuling.pdf');
    }

    // ========================================
    // EXPORT LAPORAN EXCEL
    // ========================================

    public function exportExcel(Request $request)
    {
        $validated = $this->validasiTanggal($request);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalSelesai = $validated['tanggal_selesai'] ?? null;

        return Excel::download(
            new LaporanGudangExport(
                $tanggalMulai,
                $tanggalSelesai
            ),
            'laporan-gudang-wuling.xlsx'
        );
    }
}
