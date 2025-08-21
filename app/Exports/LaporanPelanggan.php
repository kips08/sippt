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

class LaporanPelanggan implements FromArray,WithCustomStartCell,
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

    public function __construct($namaPembuat,$listTransaksi){
        $this->namaPembuat = $namaPembuat;
        $this->listTransaksi = $listTransaksi;
    }

    public function array(): array{

        $valueSheet = [];
        $valueSheet[0] =  ["Laporan Pelanggan"];
        $valueSheet[1] =  ["","","","","",""];
        $valueSheet[2] =  ["Dibuat oleh : ",$this->namaPembuat];
        $valueSheet[3] =  ["Tanggal : ",date('d-m-Y')];
        $valueSheet[4] =  ["","","","","",""];
        $valueSheet[5] =  ["","","","","",""];
        $valueSheet[6] =  ["No","ID Pelanggan","Nama Satker","Tanggal Daftar","Nama Lengkap","Kategori","No NIK/NPWP/KTM","No Handphone","Negara","Provinsi","Kabupaten/Kota","Alamat","Berkas KTP/NPWP/KTM (Link dokumen download)","Nama Narahubung","No Handphone Narahubung","Email","Latitude","Longtitude","Password Akun","Status"];
        
        $x=7;
        $nomer =1;
        foreach($this->listTransaksi as $trasaksi){
            if($trasaksi->type == '01'){ $type = 'Industri'; } 
            elseif($trasaksi->type == '02'){ $type = 'Pemerintah'; } 
            elseif($trasaksi->type == '03'){ $type = 'WNI/Perorangan'; } 
            elseif($trasaksi->type == '04'){ $type = 'Mahasiswa'; } 
            else{ $type = 'Lain-lain'; }

            if($trasaksi->status == '1'){
                $status = 'Aktif';
            }else{
                $status = 'Tidak Aktif';
            }

            $negara = DB::table('tbl_negara')->select('nama_negara')->where('id',$trasaksi->id_negara)->first();
            $provinsi = DB::table('tbl_provinsi')->select('nama_provinsi')->where('kode_provinsi',$trasaksi->id_provinsi)->first();
            $kabupaten = DB::table('tbl_kabupaten')->select('nama_kabupaten')->where('kode_kabupaten',$trasaksi->id_kabupaten)->first();

            $list_ketTar = DB::table('tbl_jadwalkomite')->select('catatan_analis')->where('id_pengajuan',$trasaksi->id_pengajuan)->get();
            $kettar = '';
            foreach ($list_ketTar as $row) {
                $kettar .= $row->catatan_analis.', ';
            }

            $valueSheet[$x] =  
                [   $nomer,
                    $trasaksi->kode_pelanggan,
                    $trasaksi->nama_satker,
                    $trasaksi->tgl_daftar,
                    $trasaksi->nama_pelanggan,
                    $type,
                    $trasaksi->NIK.' ',
                    $trasaksi->hp.' ', 
                    $negara->nama_negara,
                    $provinsi->nama_provinsi,
                    $kabupaten->nama_kabupaten,
                    $trasaksi->alamat,
                    $trasaksi->file_ktp,
                    $trasaksi->kontak_person,
                    $trasaksi->hp_kontak_person,
                    $trasaksi->emails,
                    $trasaksi->lat,
                    $trasaksi->lot,
                    '',
                    $status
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

           
                        $stylest="B1:T1";

                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        
                $mergeCells="B1:T1";
        

        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];

                $sheet->getStyle('B7:T'.$this->rowAkhir)->applyFromArray($styleArray);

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
