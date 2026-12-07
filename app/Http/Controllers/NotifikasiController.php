<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    // ========================================
    // NOTIFIKASI ADMIN
    // ========================================

    public function index(): View
    {
        return $this->tampilkanNotifikasi('admin.notifikasi.index');
    }

    // ========================================
    // NOTIFIKASI CUSTOMER
    // ========================================

    public function customerIndex(): View
    {
        return $this->tampilkanNotifikasi('customer.notifikasi.index');
    }

    // ========================================
    // MENAMPILKAN NOTIFIKASI
    // ========================================

    private function tampilkanNotifikasi(string $view): View
    {
        $userId = auth()->id();

        $notifikasis = Notifikasi::with([
            'permintaanBarang.barang',
            'permintaanBarang.customer',
        ])
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);

        $totalBelumDibaca = Notifikasi::where('user_id', $userId)
            ->where('dibaca', false)
            ->count();

        return view($view, compact(
            'notifikasis',
            'totalBelumDibaca'
        ));
    }

    // ========================================
    // TANDAI SATU NOTIFIKASI SUDAH DIBACA
    // ========================================

    public function baca(Notifikasi $notifikasi): RedirectResponse
    {
        abort_unless(
            (int) $notifikasi->user_id === (int) auth()->id(),
            403
        );

        $notifikasi->update([
            'dibaca' => true,
        ]);

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca.'
        );
    }

    // ========================================
    // TANDAI SEMUA NOTIFIKASI SUDAH DIBACA
    // ========================================

    public function bacaSemua(): RedirectResponse
    {
        Notifikasi::where('user_id', auth()->id())
            ->where('dibaca', false)
            ->update([
                'dibaca' => true,
            ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil dibaca.'
        );
    }
}
