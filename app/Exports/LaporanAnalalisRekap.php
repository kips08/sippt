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
use Session;
use Auth;
use DateTime;

class LaporanAnalalisRekap implements FromArray,WithCustomStartCell,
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
        $valueSheet[6] =  ["No" //1
            ,"Kode Sample" //2
            ,"Nama Laboratorium" //3
            ,"Kategori Pengujian" //4
            ,"Nama Penyelia" //5
            ,"Nama Analis" //6
            ,"Nama Sample" //7
            ,"Jenis Sample" //8
            ,"Parameter" //9
            ,"Keterangan Sample" //10
            ,"Hasil UJi" //11
            ,"Tanggal Order" //12
            ,"Tanggal Mulai Uji" //13
            ,"Tanggal Approve Analis" //14
            ,"Tanggal Selesai LHU" //15
            ,"SPM Real Hari Kerja" //16
        ];
        
        $x=7;
        $nomer =1;
		$role_id = Session::get('_ROLEID');
		$user_id = Auth::user()->id;
        foreach($this->listTransaksi as $trasaksi){
            $approval = DB::table('tbl_approval')
                        ->join('tbl_level','tbl_level.id','=','tbl_approval.role_id')
                        ->where('tbl_approval.id_jns_uji',$trasaksi->id_jenis_pengujian)
                        ->where('tbl_level.nama_level','LIKE','%Penyelia%')
                        ->first();
            $inbox = DB::table('tbl_inbox')->where('role',$approval->role_id)->where('id_pengajuan',$trasaksi->id_pengajuan)->first();
            $user = DB::table('users')->where('id',$inbox->approval_by)->first();
            $jadwal = DB::table('tbl_jadwalkomite')->where('id_param',$trasaksi->id_param)->first();
            $user_analis = DB::table('users')->where('id',$user_id)->first();
            // $generate_lhu = DB::table('tbl_uji_sample')->where('id_pengajuan',$trasaksi->id_pengajuan)->orderBy('id_sample','DESC')->first();
            $tgl_analisis = DB::table('tbl_history_pengajuan')->where('id_pengajuan',  $trasaksi->id_pengajuan)->where('urutan',10)->latest()->first();
            $tgl_mulai_pengujian = !empty($tgl_analisis->created_at)? date_format(date_create($tgl_analisis->created_at), 'Y-m-d H:i:s'): '';

            $date1 = new DateTime($generate_lhu->tgl_generate_lhu);
            $date2 = new DateTime($trasaksi->tgl_bayar);
            $interval = $date2->diff($date1);
            $tgl =  $interval->y . " Tahun, " . $interval->m." Bulan, ".$interval->d." Hari";

            $valueSheet[$x] =  
                [   $nomer, //1
                    $trasaksi->kode_sample, //2
                    $trasaksi->nama_lab, //3
                    $trasaksi->pengajuan, //4
                    $user->name, //5
                    $user_analis->name, //6
                    $trasaksi->ket_sample, //7
                    $trasaksi->nama_bahan, //8 
                    $trasaksi->kriteria_uji, //9
                    $trasaksi->keterangan, //10
                    $jadwal->hasil_analisa, //11
                    $trasaksi->tgl_order, //12
                    $trasaksi->tgl_bayar, //13
                    $tgl_mulai_pengujian, //14
                    $trasaksi->tgl_generate_lhu, //15
                    $tgl //16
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

                $stylest="B1:Q1";
                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {

        $mergeCells="B1:Q1";
        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];
        
        $sheet->getStyle('B7:Q'.$this->rowAkhir)->applyFromArray($styleArray);
          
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
