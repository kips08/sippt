<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanCSSample implements 
    FromArray,
    WithCustomStartCell,
    ShouldAutoSize,
    WithTitle,
    WithStyles,
    WithColumnFormatting,
    WithEvents
{
    use \Maatwebsite\Excel\Concerns\Exportable;

    protected string $namaPembuat;
    protected string $tanggalAwal;
    protected string $tanggalAkhir;
    protected array $listTransaksi;
    protected string $jnsRpt;
    protected int $rowAkhir = 0;

    public function __construct($namaPembuat, $tanggalAwal, $tanggalAkhir, $listTransaksi, $jnsRpt)
    {
        $this->namaPembuat = $namaPembuat;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
        $this->jnsRpt = $jnsRpt;
    }

    public function array(): array
    {
        $valueSheet = [
            ["Laporan Transaksi Pengujian"],
            [""],
            ["Dibuat oleh :", $this->namaPembuat],
            ["Tanggal :", date('d-m-Y')],
            ["Periode :", "{$this->tanggalAwal} hingga {$this->tanggalAkhir}"],
            [""],
            ["No", "Jenis Pengajuan", "Jumlah No Order", "Jumlah No Sample", "Jumlah Pelanggan", "Jumlah LHU", "Nominal Order"],
        ];

        $tglMulai = Carbon::parse($this->tanggalAwal)->startOfDay();
        $tglSelesai = Carbon::parse($this->tanggalAkhir)->endOfDay();

        // 🔹 Ambil semua agregat sekaligus
        $rekap = DB::table('tbl_uji_kalibrasi as k')
            ->leftJoin('tbl_uji_sample as s', 's.id_pengajuan', '=', 'k.id_pengajuan')
            ->select(
                'k.id_jenis_pengujian',
                DB::raw('COUNT(DISTINCT k.id_pengajuan) as jumlah_order'),
                DB::raw('COUNT(DISTINCT s.id_sample) as jumlah_sample'),
                DB::raw('COUNT(DISTINCT k.created_by) as jumlah_pelanggan'),
                DB::raw('COUNT(DISTINCT CASE WHEN s.kode_lhu IS NOT NULL THEN s.id_sample END) as jumlah_lhu'),
                DB::raw('SUM(k.total_bayar) as nominal')
            )
            ->whereBetween('k.created_at', [$tglMulai, $tglSelesai])
            ->groupBy('k.id_jenis_pengujian')
            ->get()
            ->keyBy('id_jenis_pengujian'); // hasil dikunci per jenis

        // 🔹 Total keseluruhan
        $totalOrder = $totalSample = $totalPelanggan = $totalLHU = $totalNominal = 0;

        $nomer = 1;
        foreach ($this->listTransaksi as $transaksi) {
            $data = $rekap[$transaksi->id_jenis_pengujian] ?? null;

            $jumlahOrder = $data->jumlah_order ?? 0;
            $jumlahSample = $data->jumlah_sample ?? 0;
            $jumlahPelanggan = $data->jumlah_pelanggan ?? 0;
            $jumlahLHU = $data->jumlah_lhu ?? 0;
            $nominal = $data->nominal ?? 0;

            $valueSheet[] = [
                $nomer++,
                $transaksi->jns_pengujian,
                ' ' . $jumlahOrder,
                ' ' . $jumlahSample,
                ' ' . $jumlahPelanggan,
                ' ' . $jumlahLHU,
                ' ' . number_format($nominal, 0, ',', '.'),
            ];

            // Tambah ke total
            $totalOrder += $jumlahOrder;
            $totalSample += $jumlahSample;
            $totalPelanggan += $jumlahPelanggan;
            $totalLHU += $jumlahLHU;
            $totalNominal += $nominal;
        }

        // 🔹 Tambahkan baris total di bawah
        $valueSheet[] = [
            '', 
            'TOTAL',
            ' ' . $totalOrder,
            ' ' . $totalSample,
            ' ' . $totalPelanggan,
            ' ' . $totalLHU,
            ' ' . number_format($totalNominal, 0, ',', '.'),
        ];

        $this->rowAkhir = count($valueSheet);
        return $valueSheet;
    }

    public function startCell(): string
    {
        return 'B1';
    }

    public function title(): string
    {
        return "Lap-Pengujian-" . date('d-m-Y');
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => fn(AfterSheet $event) =>
                $event->sheet->getStyle("B1:H1")
                    ->getAlignment()->setHorizontal('center'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('B1:H1');

        // 🔹 Tambahkan border semua data termasuk total
        $sheet->getStyle('B7:H' . $this->rowAkhir)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ]);

        // 🔹 Bold baris total
        $sheet->getStyle('B' . $this->rowAkhir . ':H' . $this->rowAkhir)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'color' => ['argb' => 'FFEFEFEF'],
            ],
        ]);

        return [
            1 => ['font' => ['bold' => true, 'size' => 16]],
            3 => ['font' => ['bold' => true, 'italic' => true]],
            4 => ['font' => ['bold' => true, 'italic' => true]],
            5 => ['font' => ['bold' => true, 'italic' => true]],
            7 => ['font' => ['bold' => true]],
        ];
    }
}
