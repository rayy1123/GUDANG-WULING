<?php

namespace App\Exports;

use App\Models\Barang;
use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaporanGudangExport implements FromArray, WithStyles, ShouldAutoSize, WithEvents
{
    protected ?string $tanggalMulai;
    protected ?string $tanggalSelesai;

    protected $transaksis;
    protected $barangs;

    protected int $totalMasuk = 0;
    protected int $totalKeluar = 0;

    protected int $barisHeaderTransaksi;

    public function __construct(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ) {
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalSelesai = $tanggalSelesai;

        // Mengambil seluruh data persediaan barang
        $this->barangs = Barang::orderBy('nama_barang')->get();

        // Mengambil transaksi sesuai periode
        $this->transaksis = Transaksi::with(['barang', 'user'])
            ->when($this->tanggalMulai, function ($query) {
                $query->whereDate('tanggal', '>=', $this->tanggalMulai);
            })
            ->when($this->tanggalSelesai, function ($query) {
                $query->whereDate('tanggal', '<=', $this->tanggalSelesai);
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $this->totalMasuk = (int) $this->transaksis
            ->where('jenis', 'masuk')
            ->sum('jumlah');

        $this->totalKeluar = (int) $this->transaksis
            ->where('jenis', 'keluar')
            ->sum('jumlah');

        // Posisi header transaksi menyesuaikan jumlah barang
        $jumlahBarisPersediaan = max(1, $this->barangs->count());

        $this->barisHeaderTransaksi = 15 + $jumlahBarisPersediaan;
    }

    public function array(): array
    {
        $periodeMulai = $this->tanggalMulai
            ? \Carbon\Carbon::parse($this->tanggalMulai)->format('d-m-Y')
            : 'Semua tanggal';

        $periodeSelesai = $this->tanggalSelesai
            ? \Carbon\Carbon::parse($this->tanggalSelesai)->format('d-m-Y')
            : 'Sekarang';

        $rows = [
            ['WULING MOTORS'],
            ['LAPORAN PERSEDIAAN DAN TRANSAKSI GUDANG'],
            ['Periode: ' . $periodeMulai . ' sampai ' . $periodeSelesai],
            ['Dicetak pada: ' . now()->format('d-m-Y H:i')],
            [],
            ['RINGKASAN LAPORAN'],
            ['Total Jenis Barang', $this->barangs->count()],
            ['Total Stok Saat Ini', $this->barangs->sum('stok')],
            ['Total Transaksi', $this->transaksis->count()],
            ['Total Barang Masuk', $this->totalMasuk],
            ['Total Barang Keluar', $this->totalKeluar],
            [],
            ['DATA PERSEDIAAN BARANG'],
            [
                'No',
                'Kode Barang',
                'Nama Barang',
                'Kategori',
                'Stok',
                'Satuan',
                'Lokasi',
                'Status',
            ],
        ];

        // Data persediaan barang
        if ($this->barangs->isEmpty()) {
            $rows[] = ['Belum ada data barang'];
        } else {
            foreach ($this->barangs as $index => $barang) {
                $rows[] = [
                    $index + 1,
                    $barang->kode_barang,
                    $barang->nama_barang,
                    $barang->kategori,
                    $barang->stok,
                    $barang->satuan,
                    $barang->lokasi ?? '-',
                    $barang->stok > 0 ? 'Tersedia' : 'Stok Habis',
                ];
            }
        }

        // Judul dan header riwayat transaksi
        $rows[] = [];

        $rows[] = ['RIWAYAT TRANSAKSI GUDANG'];

        $rows[] = [
            'ID Transaksi',
            'Tanggal',
            'Kode Barang',
            'Nama Barang',
            'Jenis Transaksi',
            'Jumlah',
            'Admin',
            'Keterangan',
        ];

        // Data transaksi
        if ($this->transaksis->isEmpty()) {
            $rows[] = ['Belum ada transaksi pada periode ini'];
        } else {
            foreach ($this->transaksis as $transaksi) {
                $rows[] = [
                    $transaksi->id,
                    $transaksi->tanggal
                        ? $transaksi->tanggal->format('d-m-Y')
                        : '-',
                    $transaksi->barang?->kode_barang ?? '-',
                    $transaksi->barang?->nama_barang ?? '-',
                    ucfirst($transaksi->jenis),
                    $transaksi->jumlah,
                    $transaksi->user?->name ?? '-',
                    $transaksi->keterangan ?? '-',
                ];
            }
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 18,
                    'color' => ['rgb' => 'DF1E26'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],

            2 => [
                'font' => [
                    'bold' => true,
                    'size' => 13,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],

            6 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '222222'],
                ],
            ],

            13 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'DF1E26'],
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $jumlahBarang = $this->barangs->count();
                $jumlahBarisPersediaan = max(1, $jumlahBarang);

                $barisHeaderPersediaan = 14;
                $barisAwalPersediaan = 15;
                $barisAkhirPersediaan = 14 + $jumlahBarisPersediaan;

                $barisJudulTransaksi = $this->barisHeaderTransaksi - 1;
                $barisAwalTransaksi = $this->barisHeaderTransaksi + 1;
                $barisAkhir = $sheet->getHighestRow();

                // Menggabungkan judul laporan
                $sheet->mergeCells('A1:H1');
                $sheet->mergeCells('A2:H2');
                $sheet->mergeCells('A3:H3');
                $sheet->mergeCells('A4:H4');
                $sheet->mergeCells('A6:H6');

                // Menggabungkan judul bagian
                $sheet->mergeCells('A13:H13');
                $sheet->mergeCells(
                    'A' . $barisJudulTransaksi . ':H' . $barisJudulTransaksi
                );

                // Judul bagian
                foreach ([13, $barisJudulTransaksi] as $row) {
                    $sheet->getStyle('A' . $row . ':H' . $row)
                        ->getFont()
                        ->setBold(true)
                        ->getColor()
                        ->setRGB('FFFFFF');

                    $sheet->getStyle('A' . $row . ':H' . $row)
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('222222');
                }

                // Header persediaan dan transaksi
                foreach ([$barisHeaderPersediaan, $this->barisHeaderTransaksi] as $row) {
                    $sheet->getStyle('A' . $row . ':H' . $row)
                        ->getFont()
                        ->setBold(true)
                        ->getColor()
                        ->setRGB('FFFFFF');

                    $sheet->getStyle('A' . $row . ':H' . $row)
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('DF1E26');

                    $sheet->getStyle('A' . $row . ':H' . $row)
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                        ->setVertical(Alignment::VERTICAL_CENTER)
                        ->setWrapText(true);
                }

                // Rata tengah judul
                $sheet->getStyle('A1:H4')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Ringkasan
                $sheet->getStyle('A7:B11')->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setRGB('CCCCCC');

                $sheet->getStyle('A7:A11')->getFont()->setBold(true);

                // Border tabel persediaan
                $sheet->getStyle(
                    'A' . $barisHeaderPersediaan . ':H' . $barisAkhirPersediaan
                )->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()->setRGB('CCCCCC');

                // Border tabel transaksi
                $sheet->getStyle(
                    'A' . $this->barisHeaderTransaksi . ':H' . $barisAkhir
                )->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()->setRGB('CCCCCC');

                // Format angka stok
                if ($jumlahBarang > 0) {
                    $sheet->getStyle(
                        'E' . $barisAwalPersediaan . ':E' . $barisAkhirPersediaan
                    )->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                }

                // Format angka jumlah transaksi
                if ($barisAwalTransaksi <= $barisAkhir) {
                    $sheet->getStyle(
                        'F' . $barisAwalTransaksi . ':F' . $barisAkhir
                    )->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                }

                // Rata tengah kolom tertentu
                $sheet->getStyle(
                    'A' . $barisHeaderPersediaan . ':A' . $barisAkhirPersediaan
                )->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Tinggi baris
                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension($barisHeaderPersediaan)->setRowHeight(25);
                $sheet->getRowDimension($this->barisHeaderTransaksi)->setRowHeight(25);

                // Pengaturan cetak
                $sheet->freezePane('A15');

                $sheet->getPageSetup()
                    ->setOrientation(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                    );

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setFitToPage(true);
            },
        ];
    }
}
