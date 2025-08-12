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

class LaporanBendaharaRekap implements FromArray,WithCustomStartCell,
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
        $valueSheet[6] =  ["No","Nomor Order","Kode LHU","Nama Perusahaan","Jenis Pelanggan","Jenis Pengajuan","Jenis Pembayaran","No E-Billing","Tanggal E-Billing","Tanggal Kadaluarsa","Status","No NTPN","No NTB","Tanggal Pengajuan","Tanggal Upload E-Billing","Tanggal Bayar","Tanggal TTE", "Tanggal Survey","Total Order","Total E-Billing"];
        
        $x=7;
        $nomer =1;
		$role_id = Session::get('_ROLEID');
        foreach($this->listTransaksi as $trasaksi){
            $inbox = DB::table('tbl_inbox')->where('tbl_inbox.id_pengajuan',$trasaksi->id_pengajuan)->where('tbl_inbox.role', $role_id)->first();

            $valueSheet[$x] =  
                [   $nomer,
                    $trasaksi->no_berita_acara,
                    $trasaksi->kode_lhu,
                    $trasaksi->nama_kontak_pengusul,
                    $trasaksi->jenis_pelanggan,
                    $trasaksi->pengajuan,
                    $trasaksi->type_bayar,
                    ' '.$trasaksi->no_billing ?? '',
                    $trasaksi->tgl_billing,
                    $trasaksi->tgl_billing_exp,
                    $trasaksi->status,
                    $trasaksi->ntpn,
                    $trasaksi->ntb,
                    $trasaksi->tgl_pengajuan,
                    $inbox->created_at,
                    $trasaksi->tgl_bayar,
                    $trasaksi->tgl_tte,
                    $trasaksi->tgl_survey,
                    ' '.$trasaksi->total_bayar,
                    ' '.$trasaksi->total_bayar,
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

                $stylest="B1:U1";
                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {

        $mergeCells="B1:U1";
        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];
        
        $sheet->getStyle('B7:U'.$this->rowAkhir)->applyFromArray($styleArray);
          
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
