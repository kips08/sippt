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
use Illuminate\Support\Facades\DB;

class LaporanOrder implements FromArray,WithCustomStartCell,ShouldAutoSize,WithTitle,WithStyles
{

    // public $pengajuan = [];
    public $kalibrasi = [];
    public $pelanggan = [];
    public $sample = [];
    public $row_akhir = 0;
    public $parameter = [];

    public $boldNomerSample = [];
    public $boldSubBiayaPengujian = [];


    //construktor

    public function __construct($kalibrasi, $pelanggan, $sample, $parameter){
        $this->kalibrasi = $kalibrasi;
        $this->pelanggan = $pelanggan;
        $this->sample = $sample;
        $this->parameter = $parameter;
    }


    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
    //     //
    // }

    public function array() : array {

        $row[0] = ["","Detail Order ".$this->kalibrasi->nama_kontak_pengusul,""];
        $row[1] = ["","",""];
        $row[2] = ["Kode Pelanggan :",$this->pelanggan->kode_pelanggan,""];
        $row[3] = ["Nama :",$this->kalibrasi->nama_kontak_pengusul,""];
        $row[4] = ["Alamat :",$this->kalibrasi->alamat_kontak_pengusul,""];
        $row[5] = ["Nomor Order :",$this->kalibrasi->no_berita_acara,""];
        $row[6] = ["","",""];
        $row[7] = ["No ","Uraian","","Harga"];

        $noSample = 1;
        $x = 8;
        $boldNomerSampleIndex = 0;
        $boldSubBiayaPengujianIndex = 0;

        $total_bayar = 0 ;

        //sample
        foreach($this->sample as $sample){
            $row[$x] = [$noSample, ucwords($sample->ket_sample),""];
            $this->boldNomerSample[$boldNomerSampleIndex] = $x + 3;
            $boldNomerSampleIndex++;
            $x++;

            //parameter
            foreach($this->parameter as $lsPrm){

                $y=0;
                foreach($lsPrm['parameter'] as $parameter){
                    if($sample->id_sample == $parameter->id_sample ){
                        //jika parameter yang pertama
                        if($y == 0){
							// $row[$x] = ["","Parameter Uji",$parameter->kriteria_uji];
                            $row[$x] = ["","Parameter Uji",$parameter->kriteria_uji,"Rp. ".number_format($parameter->tarif_kriteria_uji,0,',','.')];

                        //jika parameter yang kedua dsb
                        }else{
							// $row[$x] = ["","",$parameter->kriteria_uji];
                            $row[$x] = ["","",$parameter->kriteria_uji,"Rp. ".number_format($parameter->tarif_kriteria_uji,0,',','.')];
                        }
                        $x++;
                        $y++;
                    }
                }
            }

            //acuan peraturan
            $row[$x] = ["","Acuan Peraturan",$this->kalibrasi->acuan];
            $x++;

            //lokasi sampling
            $row[$x] = ["","Lokasi Sampling",$sample->lokasi];
            $x++;

            //Koordinat Sampling
            $row[$x] = ["","Koordinat Sampling",$sample->latlot];
            $x++;

            //Jumlah Titik
            $row[$x] = ["","Jumlah Titik",$sample->qty];
            $x++;

            $sub_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_sample', $sample->id_sample)->first();
	        $sub_bayar = $sub_bayar->jml * $sample->qty;

            //Sub Biaya Pengujian
            $row[$x] = ["","Sub Biaya Pengujian","","Rp. ".number_format($sub_bayar,0,',','.')];
            $this->boldSubBiayaPengujian[$boldSubBiayaPengujianIndex] = $x + 3 ; 
            $boldSubBiayaPengujianIndex++;

            $x++;

            $total_bayar = $total_bayar + $sub_bayar;

            $noSample++; 

            $row[$x] = ["","","",""];
            $x++;
        }

        $totalsampling = ((int)$this->kalibrasi->jml_hari *(int)$this->kalibrasi->qty_ppc * 530000);

        $row[$x] = ["Total Biaya Pengujian","","","Rp. ".number_format($total_bayar,0,',','.')];
        $this->posTBP = $x + 3;
        $x++;

        $row[$x] = ["Biaya Sampling","",$this->kalibrasi->qty_ppc." x ".$this->kalibrasi->jml_hari." OH","Rp. ".number_format($totalsampling,0,',','.')];
        $this->posBS = $x + 3;
        $x++;

        $row[$x] = ["Biaya Sertifikat","","","Rp. ".number_format($this->kalibrasi->bsert,0,',','.')];
        $this->posTBsert = $x +3;
        $x++;

        $total = $total_bayar + $totalsampling + $this->kalibrasi->bsert;
        $row[$x] = ["Total Biaya Keseluruhan","","","Rp. ".number_format($total,0,',','.')];
        $this->posTot = $x + 3;
        $x++;

        $this->row_akhir = $x + 2;

        return $row;
    }

    public $posTBP = 0;
    public $posBS = 0;
    public $posTBsert = 0;
    public $posTot = 0;

    public function startCell(): string
    {
        return 'B3';
    }

    public function title(): string
    {
        // $newDate = date('d-m-Y');
        // return "$newDate";
        return "Order";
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

        //$sheet->getStyle('B8:M'.$this->rowAkhir)->applyFromArray($styleArray);
        $sheet->mergeCells('C3:D3');
        $sheet->getStyle('C3')->getAlignment()->applyFromArray(
            array('horizontal' => 'center')
        );
        $sheet->getStyle('B10:E'.$this->row_akhir)->applyFromArray($styleArray);
        $sheet->mergeCells('C10:D10');
        $sheet->getStyle('C10')->getAlignment()->applyFromArray(
            array('horizontal' => 'center')
        );
        $sheet->getStyle('E10')->getAlignment()->applyFromArray(
            array('horizontal' => 'center')
        );
        $sheet->getStyle('B10')->getAlignment()->applyFromArray(
            array('horizontal' => 'center')
        );

        $sheet->mergeCells("B".$this->posTBP.":D".$this->posTBP);
        $sheet->mergeCells("B".$this->posBS.":C".$this->posBS);
        $sheet->mergeCells("B".$this->posTBsert.":D".$this->posTBsert);
        $sheet->mergeCells("B".$this->posTot.":D".$this->posTot);

        $listBold = [
            // Style the first row as bold text.
            3    => ['font' => ['bold' => true,'size' => 16]],
            4    => ['font' => ['bold' => true,'size' => 12]],
            5    => ['font' => ['bold' => true,'size' => 12]],
            6    => ['font' => ['bold' => true,'size' => 12]],
            7    => ['font' => ['bold' => true,'size' => 12]],
            8    => ['font' => ['bold' => true,'size' => 12]],
            10    => ['font' => ['bold' => true,'size' => 12]],
            $this->posTBP => ['font' => ['bold' => true,'size' => 12]],
            $this->posBS => ['font' => ['bold' => true,'size' => 12]],
            $this->posTBsert => ['font' => ['bold' => true,'size' => 12]],
            $this->posTot => ['font' => ['bold' => true,'size' => 12]],
        ];

        
        $x = count($listBold);
        foreach($this->boldNomerSample as $no){
            // $listBold[$x] = (int)$no => ['font' => ['bold' => true,'size' => 12]];
            $listBold[$no] = ['font' => ['bold' => true,'size' => 12]];
            $sheet->getStyle('B'.$no)->getAlignment()->applyFromArray(
                array('horizontal' => 'center')
            );
            $sheet->mergeCells('C'.$no.':D'.$no);
            $x++;
        }

        foreach($this->boldSubBiayaPengujian as $no){
            //$listBold[$x] = (int)$no => ['font' => ['bold' => true,'size' => 12]];
            $listBold[$no] = ['font' => ['bold' => true,'size' => 12]];

            $rowJumlahTitik = $no - 1;
            $sheet->getStyle('D'.$rowJumlahTitik)->getAlignment()->applyFromArray(
                array('horizontal' => 'left')
            );

            $space = $no + 1;
            $sheet->mergeCells('B'.$space.':E'.$space);
            $x++;
        }

        return $listBold;
    }

}
