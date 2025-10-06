<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Auth;
use Illuminate\Support\Str;

class LaporanCSRekap implements FromArray,WithCustomStartCell,
ShouldAutoSize,WithTitle,WithStyles,WithColumnFormatting,WithEvents
{
    public $namaPembuat = "";
    public $tanggalAwal = "";
    public $tanggalAkhir = "";
    public $listTransaksi = "";
    public $listDraft = array();
    public $jnsRpt = "";
    public $rowAkhir = 0;
    public $grandTotalBayar = 0;

    protected $internalNumberMap = [];

    public function __construct($namaPembuat,$tanggalAwal,$tanggalAkhir,$listTransaksi,$jnsRpt,$listDraft){
        $this->namaPembuat = $namaPembuat;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
        $this->jnsRpt =$jnsRpt;
        $this->listDraft = $listDraft;
        
        $datesToQuery = collect($listTransaksi)->pluck('tgl_order')->map(fn($date) => Carbon::parse($date)->toDateString())->unique()->toArray();

        $this->grandTotalBayar = collect($listTransaksi)->sum('total_bayar');
        
        $this->internalNumberMap = $this->preFetchInternalNumbers($datesToQuery, $listTransaksi);
    }

    private function preFetchInternalNumbers(array $datesToQuery, $listTransaksi)
    {
        $internalNumberMap = [];
        
        $allIds = DB::table('tbl_uji_kalibrasi')
            ->select('id_pengajuan', DB::raw("DATE(created_at) as created_date"))
            ->whereIn(DB::raw("DATE(created_at)"), $datesToQuery)
            ->orderBy('created_date')
            ->orderBy('id_pengajuan')
            ->get();

        $groupedIds = $allIds->groupBy('created_date');

        foreach ($listTransaksi as $trx) {
            $tglKalibrasi = Carbon::parse($trx->tgl_order)->toDateString();
            $idsPengajuanHariIni = $groupedIds[$tglKalibrasi] ?? collect();
            
            if ($idsPengajuanHariIni->isEmpty()) continue;
            
            $idsArray = $idsPengajuanHariIni->pluck('id_pengajuan')->toArray();
            $urutan = array_search($trx->id_pengajuan, $idsArray);

            if ($urutan !== false) {
                $urutan += 1; 
                $increment = str_pad($urutan, 4, '0', STR_PAD_LEFT);
                
                $bln = date("m", strtotime($tglKalibrasi));
                $tgl = date("d", strtotime($tglKalibrasi));
                
                $tanpa_increment_ba = substr($trx->no_berita_acara,0,14); 
                $tanpaHurufDepan = substr($tanpa_increment_ba, 2); 

                $internalNumber = $trx->no_berita_acara
                    ? "IN{$tanpaHurufDepan}{$bln}{$tgl}{$increment}"
                    : '';
                
                $internalNumberMap[$trx->id_pengajuan] = $internalNumber;
            }
        }
        
        return $internalNumberMap;
    }

    private function getNomorInternal($pengajuan)
    {
        return $this->internalNumberMap[$pengajuan->id_pengajuan] ?? '';
    }

    public function array(): array{
        $valueSheet = [];
        $valueSheet[0] = ["Laporan Transaksi Pengujian"];
        $valueSheet[1] = ["","","","","",""];
        $valueSheet[2] = ["Dibuat oleh : ",$this->namaPembuat];
        $valueSheet[3] = ["Tanggal : ",date('d-m-Y')];
        $valueSheet[4] = ["Periode : ",$this->tanggalAwal ." hingga ".$this->tanggalAkhir,"","","",""];
        $valueSheet[5] = ["","","","","",""];
        $valueSheet[6] = ["No","Nomor Order", "Nomor Internal", "Nama Perusahaan","Jenis Pengajuan","Jenis Pembayaran","Tanggal Order","Jumlah Order","Jumlah Sample","Tanggal Bayar","Tanggal Approval Uji","Status Terakhir","Nominal Order"];

        $x=7;
        $nomer =1;
        
        foreach($this->listTransaksi as $trasaksi){
            if ($trasaksi->status == 4) {
                $status = "Selesai";
            } else if ($trasaksi->status == 0) {
                $status = "Draft";
            } else {   
                $status = $trasaksi->aktivitas;
            }
            
            $nomor_internal = $this->getNomorInternal($trasaksi); 
            
            // **PENTING:** Mengirim nilai numerik mentah
            $nominal_order_raw = (float) $trasaksi->total_bayar; 
            
            $valueSheet[$x] = 
                [ $nomer,
                    $trasaksi->no_berita_acara,
                    $nomor_internal,
                    $trasaksi->nama_kontak_pengusul,
                    $trasaksi->pengajuan,
                    $trasaksi->nama_bayar,
                    $trasaksi->tgl_order,
                    ' '.$trasaksi->jumlah_order,
                    ' '.$trasaksi->jumlah_sample,
                    $trasaksi->tgl_bayar,
                    $trasaksi->tgl_ttd,
                    $status,
                    $nominal_order_raw // Kirim nilai numerik mentah
                ];

            $x++;
            $nomer++;
        }
        
        // **Baris Total Keseluruhan**
        // Isi array 13 kolom (B-N)
        $totalRow = array_fill(0, 13, '');
        
        // Label di Kolom K (Index 10)
        $totalRow[11] = 'TOTAL KESELURUHAN:'; 
        
        // Nominal di Kolom M (Index 12)
        $totalRow[12] = $this->grandTotalBayar; // Kirim nilai numerik mentah
        
        $valueSheet[$x] = $totalRow;
        $x++;
        
        $this->rowAkhir = $x;

        return $valueSheet;
    }

    public function startCell(): string
    {
        return 'B1';
    }

    public function title(): string
    {
        $newDate = date('d-m-Y');
        return "Lap-Pengujian-$newDate";
    }

    public function columnFormats(): array
    {
        // Kolom M adalah Nominal Order (Kolom ke-13)
        // Format #.##0 atau #,##0_ digunakan untuk menampilkan nominal tanpa desimal 
        // dengan pemisah ribuan yang benar sesuai locale Excel (umumnya titik di ID).
        $formatRibuanTanpaDesimal = '#,##0'; 
        
        return [
            // Kolom M (Nominal Order) diformat sebagai angka ribuan tanpa desimal
            'N' => $formatRibuanTanpaDesimal, 
            
            // Kolom Q dan R dipertahankan jika digunakan di bagian lain
            'Q' => NumberFormat::FORMAT_TEXT, 
            'R' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $stylest="B1:N1";
                
                $sheet->getStyle($stylest)
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                
                // **Style untuk Baris Total Keseluruhan**
                $totalRowIndex = $this->rowAkhir;
                
                // Merge cells dari B hingga L (Total 11 kolom) untuk label
                // $sheet->mergeCells("B{$totalRowIndex}:L{$totalRowIndex}"); 
                
                $sheet->getStyle("M{$totalRowIndex}:N{$totalRowIndex}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['argb' => 'FFFFFF00'], 
                    ],
                    'alignment' => [
                         // Rata kanan untuk label TOTAL KESELURUHAN
                         'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT, 
                    ],
                    'borders' => [
                         'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {

        $mergeCells="B1:N1";
        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];
        
        // Terapkan style border hingga baris total (Kolom N)
        $sheet->getStyle('B7:N'.$this->rowAkhir)->applyFromArray($styleArray);
            
        return [
            1 => ['font' => ['bold' => true,'size' => 16]],
            3 => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            4 => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            5 => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            7 => ['font' => ['bold' => true,'size' => 12]],
        ];
    }

}