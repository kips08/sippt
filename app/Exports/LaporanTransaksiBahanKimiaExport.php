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



class LaporanTransaksiBahanKimiaExport implements FromArray,WithCustomStartCell,ShouldAutoSize,WithTitle,WithStyles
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
    public $rowAkhir = 0;

    public function __construct($namaPembuat,$tanggalAwal,$tanggalAkhir,$listTransaksi){
        $this->namaPembuat = $namaPembuat;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
    }

    public function array(): array{

        $valueSheet = [];
        $valueSheet[0] =  ["","","Laporan Transaksi Bahan Kimia","","",""];
        $valueSheet[1] =  ["","","","","",""];
        $valueSheet[2] =  ["Dibuat oleh : ",$this->namaPembuat,"","","",""];
        $valueSheet[3] =  ["Tanggal : ",date('d-m-Y'),"","","",""];
        $valueSheet[4] =  ["Periode : ",$this->tanggalAwal ."  hingga  ".$this->tanggalAkhir,"","","",""];
        $valueSheet[5] =  ["","","","","",""];
        $valueSheet[6] =  ["No","Tanggal","Nama Pentransaksi","Jenis Transaksi","Bahasa Pasar","Jumlah","Saldo Awal","Saldo","Satuan"];

        $x=7;
        $nomer =1;
        foreach($this->listTransaksi as $trasaksi){
            $valueSheet[$x] =  [$nomer,$trasaksi->tanggal,$trasaksi->name,$trasaksi->jenis_transaksi,
            $trasaksi->bahasa_pasar,$trasaksi->jumlah,($trasaksi->saldo_awal == 0 ? "0" : $trasaksi->saldo_awal),$trasaksi->saldo,$trasaksi->satuan];
            $x++;
            $nomer++;
        }

        $this->rowAkhir = $x + 2;

        return $valueSheet;
        // return [
        //             ["No","Tanggal","Jenis Transaksi","Jumlah","Saldo","Satuan"],
        //             ["1","2020","Penambahan","300","4000","ml"],
        //             ["2","2020","Penambahan","300","4000","ml"]
        //         ];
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

        $sheet->getStyle('B9:J'.$this->rowAkhir)->applyFromArray($styleArray);

        return [
            // Style the first row as bold text.
            3    => ['font' => ['bold' => true,'size' => 16]],
            5    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            6    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            7    => ['font' => ['bold' => true,'size' => 12,'italic' => true]],
            9    => ['font' => ['bold' => true,'size' => 12]],
            //2    => ['font' => ['size' => 14]],

            // Styling a specific cell by coordinate.
            // 'B2' => ['font' => ['italic' => true]],

            // // Styling an entire column.
            // 'C'  => ['font' => ['size' => 16]],
        ];
    }

}
