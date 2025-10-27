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

class LaporanPenyeliaDetail implements FromArray,WithCustomStartCell,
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
        $valueSheet[6] =  ["No","No Order Internal","Kode Sample","Nama Sample","Jenis Sample","Nama Laboratorium","Kategori Pengujian","Nama Penyelia","Nama Analis","Parameter","Keterangan Parameter","Status Akreditasi","Status Subkon","Hasil Uji","Satuan","Acuan ","Metode Uji","Persyaratan / Baku Mutu","Tanggal Order ( Tanggal Input Dari Pelanggan )","Tanggal Mulai Uji ( Tanggal Bayar )","Tanggal Selesai Uji ( Approval MT )","Tangal Selesai LHU","SPM","SPM Real ( Hari Kerja) tgl selesai lhu - Tgl Bayar"];

        $x=7;
        $nomer =1;
		$role_id = Session::get('_ROLEID');
		$user_id = Auth::user()->id;
        foreach($this->listTransaksi as $trasaksi){
            $tgl_pengujian = date('d-m-Y', strtotime($trasaksi->tgl_order));
            $nomor = substr($trasaksi->no_berita_acara,2, 18);  
            $digit = substr($trasaksi->no_berita_acara,17, 3); 
            $digit2 = date("d",strtotime($tgl_pengujian));	   
            $nomor2 = "IN".$nomor.''.$digit2;
            $digit3 = substr($nomor2,20, 2);
            $nomor3 = substr($nomor2,0, -5);					   
            $digit4 = $digit3 + $digit;
            $nomor4 = $nomor3.''.$digit4;

            $approval = DB::table('tbl_approval')
                        ->join('tbl_level','tbl_level.id','=','tbl_approval.role_id')
                        ->where('tbl_approval.id_jns_uji',$trasaksi->id_jenis_pengujian)
                        ->where('tbl_level.nama_level','LIKE','%Penyelia%')
                        ->first();
            $inbox = DB::table('tbl_inbox')->where('role',$approval->role_id)->where('id_pengajuan',$trasaksi->id_pengajuan)->first();
            $user = DB::table('users')->where('id',$user_id)->first();
            $jadwal = DB::table('tbl_jadwalkomite')->where('id_param',$trasaksi->id_param)->first();
            $user_analis = DB::table('users')->where('id',$inbox->approval_by)->first();
            $generate_lhu = DB::table('tbl_uji_sample')->where('id_pengajuan',$trasaksi->id_pengajuan)->orderBy('id_sample','DESC')->first();

            $date1 = new DateTime($generate_lhu->tgl_generate_lhu);
            $date2 = new DateTime($trasaksi->tgl_bayar);
            $interval = $date2->diff($date1);
            $tgl =  $interval->y . " Tahun, " . $interval->m." Bulan, ".$interval->d." Hari";

            $valueSheet[$x] =  
                [   $nomer,
                    $nomor4,
                    $trasaksi->kode_sample,
                    $trasaksi->ket_sample,
                    $trasaksi->nama_bahan,
                    $trasaksi->nama_lab,
                    $trasaksi->pengajuan,
                    $user->name,
                    $user_analis->name,
                    $trasaksi->kriteria_uji,
                    $jadwal->catatan_analis,
                    $trasaksi->akreditasi,
                    $trasaksi->subkon,
                    $jadwal->hasil_analisa,
                    $jadwal->satuan,
                    $jadwal->metode_uji,
                    $jadwal->metode_uji,
                    $jadwal->standart.' / '.$jadwal->bakumutu,
                    $trasaksi->tgl_order, //19
                    $trasaksi->tgl_bayar, //20
                    $generate_lhu->tgl_generate_lhu, //21
                    $trasaksi->tgl_generate_lhu, //22
                    $trasaksi->spm, //23
                    $tgl //24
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

                $stylest="B1:Y1";
                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {

        $mergeCells="B1:Y1";
        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];
        
        $sheet->getStyle('B7:Y'.$this->rowAkhir)->applyFromArray($styleArray);
          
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
