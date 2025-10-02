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
    public $grandTotalBayar = 0; // **BARU: Untuk menyimpan total bayar**

    public function __construct($namaPembuat,$tanggalAwal,$tanggalAkhir,$listTransaksi,$jnsRpt,$listDraft){
        $this->namaPembuat = $namaPembuat;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
        $this->jnsRpt =$jnsRpt;
        $this->listDraft = $listDraft;
        
        $datesToQuery = collect($listTransaksi)->pluck('tgl_order')->map(fn($date) => Carbon::parse($date)->toDateString())->unique()->toArray();

        // **Efisien: Hitung Grand Total di constructor**
        $this->grandTotalBayar = collect($listTransaksi)->sum('total_bayar');
        
        $this->internalNumberMap = $this->preFetchInternalNumbers($datesToQuery, $listTransaksi);
    }

    private function preFetchInternalNumbers(array $datesToQuery, $listTransaksi)
    {
        $internalNumberMap = [];
        
        // Ambil semua ID pengajuan yang dibuat pada tanggal-tanggal tersebut
        $allIds = DB::table('tbl_uji_kalibrasi')
            ->select('id_pengajuan', DB::raw("DATE(created_at) as created_date"))
            ->whereIn(DB::raw("DATE(created_at)"), $datesToQuery)
            ->orderBy('created_date')
            ->orderBy('id_pengajuan')
            ->get();

        // Kelompokkan dan hitung urutan harian di PHP
        $groupedIds = $allIds->groupBy('created_date');

        foreach ($listTransaksi as $trx) {
            $tglKalibrasi = Carbon::parse($trx->tgl_order)->toDateString();
            $idsPengajuanHariIni = $groupedIds[$tglKalibrasi] ?? collect();
            
            if ($idsPengajuanHariIni->isEmpty()) continue;
            
            // Konversi ke array ID dan cari index urutan
            $idsArray = $idsPengajuanHariIni->pluck('id_pengajuan')->toArray();
            $urutan = array_search($trx->id_pengajuan, $idsArray);

            if ($urutan !== false) {
                $urutan += 1; // Index array dimulai dari 0, urutan dari 1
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


    // **REFACTOR: Menggunakan data yang sudah dihitung**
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
        $role_id = Session::get('_ROLEID');
        $user_id = Auth::user()->id;
        
        foreach($this->listTransaksi as $trasaksi){
            if ($trasaksi->status == 4) {
                $status = "Selesai";
            } else if ($trasaksi->status == 0) {
                $status = "Draft";
            } else {      
                $status = $trasaksi->aktivitas;
            }
            $nomor_internal = $this->getNomorInternal($trasaksi); 

            $raw_total_tarif = $trasaksi->total_bayar; 
            $total_tarif = number_format($raw_total_tarif, 0, ',', '.');
            $total_tarif = Str::replace('.', ',', $total_tarif);
            
            $valueSheet[$x] = 
                [  $nomer,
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
                    $total_tarif // Simpan nilai numerik agar bisa diformat nanti
                ];

            $x++;
            $nomer++;
        }
        
        // **BARU: Baris Total Keseluruhan**
        $totalRow = [
            '','','','','','','','','','','','', // 12 Kolom kosong
            number_format($this->grandTotalBayar, 0, ',', '.') // Kolom ke-13 (Nominal Order/Kolom L)
        ];
        $totalRow[count($totalRow) - 2] = 'TOTAL KESELURUHAN:'; // Label di kolom M (sebelum nominal)
        $valueSheet[$x] = $totalRow;
        $x++;
        // **AKHIR BARIS BARU**
    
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
        return [
            // Kolom L (Kolom ke-11) adalah Nominal Order, diformat sebagai mata uang
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, 
            
            // Kolom R dan Q Anda di sini tidak terdefinisi, mungkin sisa dari kode sebelumnya.
            'Q' => NumberFormat::FORMAT_TEXT, 
            'R' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class  => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $stylest="B1:N1";
                
                $sheet->getStyle($stylest)
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                
                // **BARU: Merge cells untuk label "TOTAL KESELURUHAN" dan beri style**
                $totalRowIndex = $this->rowAkhir;
                
                $sheet->getStyle("M{$totalRowIndex}:N{$totalRowIndex}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['argb' => 'FFFFFF00'], // Warna Kuning Muda
                    ],
                    'alignment' => [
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
        
        // Terapkan style border hingga baris total
        $sheet->getStyle('B7:N'.$this->rowAkhir)->applyFromArray($styleArray);
            
        return [
            // Style the first row as bold text.
            1  => ['font' => ['bold' => true,'size' => 16]],
            3  => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            4  => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            5  => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            7  => ['font' => ['bold' => true,'size' => 12]],
        ];
    }

}