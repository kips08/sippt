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

class LaporanPersediaanAlat implements FromArray,WithCustomStartCell,ShouldAutoSize,WithTitle,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     //
    // }

    public $listPersediaan = [];
    public $namaPembuat = "";
    public $rowAkhir= 0;

    public function __construct($listPersediaan,$namaPembuat){
        $this->listPersediaan = $listPersediaan;
        $this->namaPembuat = $namaPembuat;
    }

    public function array() : array{

        $valueSheet = [];

        $valueSheet[0] =  ["","","Laporan Pemakaian Alat","","",""];
        $valueSheet[1] =  ["","","","","",""];
        $valueSheet[2] =  ["Dibuat oleh : ",$this->namaPembuat,"","","",""];
        $valueSheet[3] =  ["Tanggal : ",date('d-m-Y'),"","","",""];
        $valueSheet[4] =  ["","","","","",""];
        $valueSheet[5] =  ["No","Nama","Fungsi","Merek","Tahun Pembuatan","Tahun Pembelian","Lokasi Mesin Atau Peralatan","Kalibrasi Awal","Kalibrasi Akhir","Kondisi","Tanggal Pemakaian","Tanggal Pengembalian"];
        $x=6;

        $nomer = 1;
        foreach($this->listPersediaan as $alat){

            if($alat->daftar_tanggal_transaksi != null){
                foreach($alat->daftar_tanggal_transaksi as $tr){
                    $valueSheet[$x] =  [$nomer,$alat->persediaan->nama,$alat->persediaan->fungsi,$alat->persediaan->merek,$alat->persediaan->tahun_pembuatan,
                    $alat->persediaan->tahun_pembelian,$alat->persediaan->lokasi_mesin_atau_peralatan,$alat->persediaan->kalibrasi_awal,
                    $alat->persediaan->kalibrasi_akhir,$alat->persediaan->kondisi,$tr->tanggal_pemakaian,$tr->tanggal_pengembalian];
                    $nomer++;
                    $x++;
                }
            }else{
                $valueSheet[$x] =  [$nomer,$alat->persediaan->nama,$alat->persediaan->fungsi,$alat->persediaan->merek,$alat->persediaan->tahun_pembuatan,
                $alat->persediaan->tahun_pembelian,$alat->persediaan->lokasi_mesin_atau_peralatan,$alat->persediaan->kalibrasi_awal,
                $alat->persediaan->kalibrasi_akhir,$alat->persediaan->kondisi,"",""];
                $nomer++;
                $x++;
            }
        }
        $this->rowAkhir = $x + 2;

        return $valueSheet;
    }

    public function startCell(): string
    {
        return 'B3';
    }

    public function title(): string
    {
        $newDate = date('d-m-Y');
        return "$newDate";
    }

    public function styles(Worksheet $sheet)
    {
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    // 'color' => ['argb' => 'FFFF0000'],
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];

        $sheet->getStyle('B8:M'.$this->rowAkhir)->applyFromArray($styleArray);

        return [
            // Style the first row as bold text.
            3    => ['font' => ['bold' => true,'size' => 16]],
            5    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            6    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            7    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            8    => ['font' => ['bold' => true,'size' => 12]],
        ];
    }
}
