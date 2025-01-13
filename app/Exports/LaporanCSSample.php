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
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Auth;

class LaporanCSSample implements FromArray,WithCustomStartCell,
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
        $valueSheet[6] =  ["No","Jenis Pengajuan","Jumlah No Order","Jumlah No Sample","Jumlah Pelanggan","Jumlah LHU","Nominal Order"];

        $x=7;
        $nomer =1;
		$role_id = Session::get('_ROLEID');
		$user_id = Auth::user()->id;
        foreach($this->listTransaksi as $trasaksi){
            $order = DB::table('tbl_uji_kalibrasi')
                        ->selectRaw('count(tbl_uji_kalibrasi.id_pengajuan) as jumlah')
                        ->where('id_jenis_pengujian',$trasaksi->id_jenis_pengujian)
                        ->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($this->tanggalAwal)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($this->tanggalAkhir)))->endOfDay()]])->first();
            $sample = DB::table('tbl_uji_kalibrasi')
                        ->selectRaw('count(tbl_uji_sample.id_sample) as jumlah')
                        ->join('tbl_uji_sample','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')
                        ->where('id_jenis_pengujian',$trasaksi->id_jenis_pengujian)
                        ->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($this->tanggalAwal)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($this->tanggalAkhir)))->endOfDay()]])->first();
            $pelanggan = DB::table('tbl_uji_kalibrasi')
                        ->selectRaw('count(tbl_uji_kalibrasi.created_by) as jumlah')
                        ->where('id_jenis_pengujian',$trasaksi->id_jenis_pengujian)
                        ->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($this->tanggalAwal)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($this->tanggalAkhir)))->endOfDay()]])->first();
            $lhu = DB::table('tbl_uji_kalibrasi')
                        ->selectRaw('count(tbl_uji_sample.id_sample) as jumlah')
                        ->join('tbl_uji_sample','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')
                        ->where('id_jenis_pengujian',$trasaksi->id_jenis_pengujian)
                        ->whereNotNull('kode_lhu')
                        ->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($this->tanggalAwal)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($this->tanggalAkhir)))->endOfDay()]])->first();
            $nominal = DB::table('tbl_uji_kalibrasi')
                        ->selectRaw('sum(tbl_uji_kalibrasi.total_bayar) as jumlah')
                        ->where('id_jenis_pengujian',$trasaksi->id_jenis_pengujian)
                        ->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($this->tanggalAwal)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($this->tanggalAkhir)))->endOfDay()]])->first();
            $valueSheet[$x] =  
                [   $nomer,
                    $trasaksi->jns_pengujian,
                    ' '.$order->jumlah ?? '0',
                    ' '.$sample->jumlah ?? '0',
                    ' '.$pelanggan->jumlah ?? '0',
                    ' '.$lhu->jumlah ?? '0',
                    ' '.$nominal->jumlah ?? '0'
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
            'Q' => NumberFormat::FORMAT_TEXT,
            'R' => NumberFormat::FORMAT_TEXT,
            'L' => NumberFormat::FORMAT_TEXT,
            'M' => NumberFormat::FORMAT_TEXT,
         //   'H' => NumberFormat::FORMAT_DATE_DDMMYYYY,
        ];
    }

    public function registerEvents(): array
    {
        
        return [
            AfterSheet::class    => function(AfterSheet $event) {

                $stylest="B1:H1";
                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {

        $mergeCells="B1:H1";
        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];
        
        $sheet->getStyle('B7:H'.$this->rowAkhir)->applyFromArray($styleArray);
          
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
