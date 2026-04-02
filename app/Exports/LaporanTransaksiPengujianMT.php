<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;

class LaporanTransaksiPengujianMT implements FromArray,WithCustomStartCell,
ShouldAutoSize,WithTitle,WithStyles,WithColumnFormatting,WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     //
    // }
    
    public $namaPembuat = "";
    public $tanggalAwal = "";
    public $tanggalAkhir = "";
    public $listTransaksi = "";
    public $listDraft = array();
    public $jnsRpt = "";
    public $rowAkhir = 0;

    public function __construct($namaPembuat,$tanggalAwal,$tanggalAkhir,$listTransaksi,$jnsRpt,$listDraft){
        $this->namaPembuat = $namaPembuat;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
        $this->jnsRpt =$jnsRpt;
        $this->listDraft = $listDraft;
    }

    public function array(): array{

        $valueSheet = [];
        $valueSheet[0] =  ["Laporan Transaksi Pengujian"];
        $valueSheet[1] =  ["","","","","",""];
        $valueSheet[2] =  ["Dibuat oleh : ",$this->namaPembuat];
        $valueSheet[3] =  ["Tanggal : ",date('d-m-Y')];
        $valueSheet[4] =  ["Periode : ",$this->tanggalAwal ."  hingga  ".$this->tanggalAkhir,"","","",""];
        $valueSheet[5] =  ["","","","","",""];
       // dd($this->jnsRpt);
        
        $valueSheet[6] =  [
            "No",
            "Nomor Internal",
            "Tanggal Pengajuan",
            "Tanggal Mulai",
            "Tanggal Selesai",
            "Kategori",
            "Nama Penyelia",
            "Nama Analis",
            "Kode Laboratorium",
            "Nama Laboratorium",
            "Nama Sample",
            "Acuan Peraturan",
            "Parameter Uji",
            "Keterangan",
            "Metode Uji",
            "Hasil Uji",
            "Satuan",
            "Baku Mutu",
            "Keterangan Uji",
            "Status Akhir",
            "SLA/Waktu Selesai",
            "SLA/Waktu Selesai (Hari)"
        ];

        
        $x=7;
        $nomer =1;

        foreach($this->listDraft as $drat){

            if ($drat->status == 4) {
                $status = "Sudah Selesai";
            } else if ($drat->status == 0) {
                $status = "Draft";
            } else {
                $status = $drat->output;
            }

            switch ($this->jnsRpt) {
                case 'pengguna':
                    $valueSheet[$x] =  
                        [   $nomer,
                            $drat->no_berita_acara,
                            $drat->created_at,
                            $drat->jns_pengujian,
                            $drat->uraian_pengujian,
                            "Draft",
                        ];
                    break;
                default:        
            //if ($this->jnsRpt == 'gudang'){
                $valueSheet[$x] =  
                    [   $nomer,
                        $drat->no_berita_acara,
                        $drat->created_at_kalibrasi,
                        $drat->uraian_pengujian,
                        $status
                    ];
                break;
            }

            $x++;
            $nomer++;

        }
        //dd($this->listTransaksi);
        // --- Ambil semua tanggal unik dulu ---
        $tanggalKalibrasi = $this->listTransaksi->pluck('created_at_kalibrasi')->map(fn($t) => date('Y-m-d', strtotime($t)))->unique();

        // --- Query semua data inc_no_order sekaligus ---
        $incNoOrders = DB::table('tbl_uji_kalibrasi')
            ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
            ->whereIn(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), $tanggalKalibrasi)
            ->orderBy('id_pengajuan', 'asc')
            ->get()
            ->groupBy('created'); // hasil per tanggal
        foreach($this->listTransaksi as $trasaksi){
					
            $date1 = strtotime($trasaksi->start);
            if ($trasaksi->stat == 1) {
                $sekarang = date('Y-m-d H:i:s');
            } else {
                $sekarang = $trasaksi->end;
            }
			
            $penyelia = DB::table('tbl_inbox')
            ->select('users.name')
            ->join('users','users.id','tbl_inbox.approval_by')
            ->join('tbl_level','tbl_level.id','tbl_inbox.role')
            ->where('tbl_inbox.id_pengajuan', $trasaksi->id_pengajuan)	
            ->whereRaw("SUBSTRING(tbl_level.nama_level,1,8) = 'Penyelia'")	
            ->first();
            $analis_all = DB::table('tbl_jadwalkomite')
            ->select('users.name')
            ->join('users','users.id','tbl_jadwalkomite.user_id')
            ->where('tbl_jadwalkomite.id_param', $trasaksi->id_uji_param)	
            ->get();
            $sample = DB::table('tbl_uji_sample')
            ->select('tbl_laboratorium.kode_lab','tbl_laboratorium.nama_lab','tbl_uji_sample.acuan')
            ->join('tbl_laboratorium','tbl_laboratorium.id_lab','tbl_uji_sample.id_lab')
            ->where('tbl_uji_sample.id_sample', $trasaksi->id_sample)	
            ->first();
            $analis = '';
            foreach ($analis_all as $row) {
                $analis .= $row->name.', ';
            }
			
            $date2 = strtotime($sekarang);
            $diff = abs($date2 - $date1);
            $years = floor($diff / (365 * 60 * 60 * 24));
            $months = floor(($diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
            $days = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24) / (60 * 60 * 24));
            $hours = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24 - $days * 60 * 60 * 24) / (60 * 60));
            $minutes = floor(($diff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 * 24 - $days * 60 * 60 * 24 - $hours * 60 * 60) / 60);
            $totalwaktu = $days * 60 * 24 + $hours * 60 + $minutes;
            $lamakerja = round($totalwaktu / 60, 2);

            $st = $trasaksi->waktu . "/" . $lamakerja . " -Jam";
            $lamakerja_hari = round($lamakerja / 24, 2);
            $st_hari = $trasaksi->waktu . "/" . $lamakerja_hari . " -Hari";
            
            if ($trasaksi->status == 4) {
                $status = "Sudah Selesai";
            } else if ($trasaksi->status == 0) {
                $status = "Draft";
            } else {
                $status = $trasaksi->aktivitas;
            }

            // --- Nomor Internal ---
            $tglOrder = \Carbon\Carbon::parse($trasaksi->created_at_kalibrasi);
            $tgl_order_str = $tglOrder->format('Y-m-d');
            $bln = $tglOrder->format('m');
            $tgl = $tglOrder->format('d');

            // Ambil data inc_no_order dari hasil query di atas
            $incSet = $incNoOrders->get($tgl_order_str, collect());
            $ids = $incSet->pluck('id_pengajuan')->toArray();
            $index = array_search($trasaksi->id_pengajuan, $ids);

            $inc = str_pad(($index !== false ? $index + 1 : 0), 4, '0', STR_PAD_LEFT);

            // Nomor internal final
            $nomor_final_internal = '';
            if (!empty($trasaksi->no_berita_acara)) {
                $tanpa_increment_ba = substr($trasaksi->no_berita_acara, 0, 14);
                $tanpa_huruf_depan = substr($tanpa_increment_ba, 2);
                $nomor_final_internal = "IN{$tanpa_huruf_depan}{$bln}{$tgl}{$inc}";
            }
           			
            $valueSheet[$x] =  
                [   $nomer,
                    $nomor_final_internal,
                    $trasaksi->created_at_kalibrasi,
                    $trasaksi->start,
                    $trasaksi->end,
                    $trasaksi->jns_pengujian,
                    $penyelia->name,
                    $analis,
                    $sample->kode_lab,
                    $sample->nama_lab,
                    $trasaksi->merek_sample,
                    $trasaksi->acuan,
                    $trasaksi->kriteria_uji,
                    $trasaksi->ket_pengujian,
                    $trasaksi->metode_uji,
                    $trasaksi->hasil_analisa,
                    $trasaksi->satuan,
                    $trasaksi->bakumutu,
                    $trasaksi->uraian_pengujian,
                    $status,
                    $st,
                    $st_hari
                ];
            

            $x++;
            $nomer++;
        }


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
         //   'D' => NumberFormat::FORMAT_DATE_DDMMYYYY,
         //   'H' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }

    public function registerEvents(): array
    {
        
        return [
            AfterSheet::class    => function(AfterSheet $event) {


                $stylest="B1:W1";

                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        
        
        $mergeCells="B1:W1";
        

        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];

     
        $sheet->getStyle('B7:W'.$this->rowAkhir)->applyFromArray($styleArray);
    
        

        return [
            // Style the first row as bold text.
            1    => ['font' => ['bold' => true,'size' => 16]],
            3    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            4    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            5    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            7    => ['font' => ['bold' => true,'size' => 12]],
        ];
    }

}
