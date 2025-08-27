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
        $valueSheet[6] =  [
            "No", // 1
            "Nama Satker", // 3
            "Tanggal Daftar", // 4
            "Kode Pelanggan", // 2
            "Nama Lengkap", // 5
            "Kategori", // 6
            "No NIK/NPWP/KTM", // 7
            "No Handphone", // 8
            "Negara", // 9
            "Provinsi", // 10
            "Kabupaten/Kota", // 11
            "Alamat", // 12
            // "Berkas KTP/NPWP/KTM (Link dokumen download)", // 13
            "Nama Narahubung", // 14
            "No Handphone Narahubung", // 15
            "Email", // 16
            "Latitude", // 17
            "Longtitude", // 18
            // "Password Akun", // 19
            "Status Akun", // 20
            "Total Pengajuan", // 21
            "Draft", // 22
            "Order", // 23
            "Reject", // 24
            "Proses", // 25
            "Selesai", // 26
            "Cancel" // 27
        ];
        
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
                [   $nomer, // 1
                    $trasaksi->nama_satker ?? '', // 3
                    $trasaksi->tgl_daftar, // 4
                    $trasaksi->kode_pelanggan, // 2
                    $trasaksi->nama_pelanggan, // 5
                    $type, // 6
                    $trasaksi->NIK.' ', // 7
                    $trasaksi->hp.' ',  // 8
                    $negara->nama_negara, // 9
                    $provinsi->nama_provinsi, // 10
                    $kabupaten->nama_kabupaten, // 11
                    $trasaksi->alamat, // 12
                    // $trasaksi->file_ktp, // 13
                    $trasaksi->kontak_person, // 14
                    $trasaksi->hp_kontak_person.' ', // 15
                    $trasaksi->emails, // 16
                    $trasaksi->lat.' ', // 17
                    $trasaksi->lot.' ', // 18
                    // '', // 19
                    $status, // 20
                    $trasaksi->total_pengajuan.' ' ??  0, // 21
                    $trasaksi->draft.' ' ??  0, // 22
                    $trasaksi->order.' ' ??  0, // 23
                    $trasaksi->reject.' ' ??  0, // 24
                    $trasaksi->proses.' ' ??  0, // 25
                    $trasaksi->selesai.' ' ??  0, // 26
                    $trasaksi->cancel.' ' ??  0, // 27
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

           
                        $stylest="B1:Z1";

                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        
                $mergeCells="B1:Z1";
        

        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];

                $sheet->getStyle('B7:Z'.$this->rowAkhir)->applyFromArray($styleArray);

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
