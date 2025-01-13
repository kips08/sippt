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

class LaporanTransaksiPengujian implements FromArray,WithCustomStartCell,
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
        switch ($this->jnsRpt) {
            case 'pengguna':
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Pengajuan","Jenis Pengajuan","Keterangan Uji","Jenis Tarif","Status Pengajuan"];
                break;
            case 'koorlab':
                $valueSheet[6] =  ["No","Kode Sample","Nama Sample","Parameter","Tanggal Masuk","Tanggal Terbit LHU"];
                break;
            case 'ppc':
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Pengajuan","Keterangan Uji","Tanggal Mulai","Status Akhir","SLA/Waktu Selesai"];
                break;
            case 'gudang':
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Pengajuan","Keterangan Uji","Status Akhir"];
                break;
            case 'analis':
                $valueSheet[6] =  ["No","Kode Sample","Nama Sample","Jenis Sample","Parameter","Hasil Uji","Metode Uji","Tanggal Masuk","Tangal Keluar"];
                break;
            case 'kasiu':
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Pengajuan","Jenis Pengajuan","Keterangan Uji","Tanggal Mulai","Status Akhir","SLA/Waktu Selesai"];
                break;
		    case 'bendahara':
                $valueSheet[6] =  ["No","Nama Perusahaan","Tanggal Bayar","Total Bayar","No Order","No.LHU","Tgl.LHU","NTPN"];
                break;
            default: //based on CS
                $valueSheet[6] =  ["No","Nomor Order","Nama Perusahaan","No Sertifikat","Kode Contoh","Tanggal Keluar","Tanggal Masuk","Tanggal Pengujian","Nama Sample","Jumlah Parameter"];
                break;
        }
        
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
        foreach($this->listTransaksi as $trasaksi){
					
            $date1 = strtotime($trasaksi->start);
            if ($trasaksi->stat == 1) {
                $sekarang = date('Y-m-d H:i:s');
            } else {
                $sekarang = $trasaksi->end;
            }
			$perusahaan = $trasaksi->nama_kontak_pengusul;
			$total_bayar = $trasaksi->total_bayar;
			if($trasaksi->ntpn == 1){
			$ntpn = '';
			}else
			{
			$ntpn = $trasaksi->ntpn;	
			}
            $tglbayar  = DB::table('tbl_bayar')->where('no_billing', $trasaksi-> no_billing)->first();
		    if (is_null($tglbayar->tgl_bayar)){
			$tbl_bayar = "-";	
			}else{
			$tbl_bayar = date_format(date_create($tglbayar->tgl_bayar),'d-m-Y h:i:s');
		    }
			$parameter = DB::table('tbl_uji_parameter')
            ->where('tbl_uji_parameter.id_pengajuan', $trasaksi->id_pengajuan)	
            ->get();
            $nosertificate = DB::table('tbl_uji_sample')
            ->where('tbl_uji_sample.id_pengajuan', $trasaksi->id_pengajuan)	
            ->get();
			$jml_param = DB::table('tbl_uji_parameter')
            ->where('tbl_uji_parameter.id_pengajuan', $trasaksi->id_pengajuan)	
            ->count();
			$param = '';
            foreach($parameter as $Th){
                if($trasaksi->tarif_baru == 'tidak'){
                    $param2 = explode('->', $Th->kriteria_uji);
                }else{

                    $param2 = explode('|', $Th->kriteria_uji);
                }
				$jml = count($param2);
				if($jml == 4){
                    $param = $param2[2].'->'.$param2[3];
                }elseif($jml == 3){
                    $param = $param2[1].'->'.$param2[2];
                }elseif($jml == 2)
                {
                    $param = $param2[0].'->'.$param2[1];	
                }else{
                    $param = $param2[3].'->'.$param2[4];
                }			  		   
             }
			// $param = substr($param, 2);
			
            $sertificate = '';	
			$kode_lhu = '';
			$kode_sample = '';
			$jenis_sample = '';
			$nama_sample = '';
             foreach($nosertificate as $ph){
               $sertificate = $sertificate.','.PHP_EOL.''.$ph->kode_lhu;
			   $kode_lhu = $kode_lhu.''.PHP_EOL.''.$ph->kode_lhu;
			   $nama_sample = $nama_sample.','.PHP_EOL.''.$ph->ket_sample;
			   $kode_sample = $kode_sample.','.PHP_EOL.''.$ph->kode_sample;
			   $jenis_sample = $jenis_sample.','.PHP_EOL.''.$ph->nama_bahan;			   
             }
            $sertificate = "" .substr($sertificate, 2);
			$kode_lhu = "" .substr($kode_lhu, 2);
			$nama_sample = "" .substr($nama_sample, 2);
			$kode_sample = "" .substr($kode_sample, 2);
			$jenis_sample = "" .substr($kode_sample, 2);
			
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
            
            if ($trasaksi->status == 4) {
                $status = "Sudah Selesai";
            } else if ($trasaksi->status == 0) {
                $status = "Draft";
            } else {
                $status = $trasaksi->aktivitas;
            }
           //dd($this->jnsRpt);
            switch ($this->jnsRpt) {
                case 'pengguna':
                    if ($trasaksi->state == 4) {
                        $status = "Sudah Selesai";
                    } else {
                        $status = $trasaksi->output;
                    }
                    $valueSheet[$x] =  
                        [   $nomer,
                            $trasaksi->no_berita_acara,
                            $trasaksi->created_at,
                            $trasaksi->jns_pengujian,
                            $trasaksi->uraian_pengujian,
                            $status
                        ];
                    break;
                case 'koorlab':
                    $valueSheet[$x] =  
                        [   $nomer,
                            $kode_sample,
                            $nama_sample,
                            $param,
							$trasaksi->start,
                            ''
                        ];
                    break;
                case 'ppc':
                    $valueSheet[$x] =  
                        [   $nomer,
                            $trasaksi->no_berita_acara,
                            $trasaksi->created_at_kalibrasi,
                            $trasaksi->uraian_pengujian,
                            $trasaksi->start,
                            $status,
                            $st
                        ];
                    break;
				case 'bendahara':
                    $valueSheet[$x] =  
                        [   $nomer,
                            $perusahaan,
                            $tbl_bayar,
                            $total_bayar,
                            $trasaksi->no_berita_acara,
							$kode_lhu,
                            '',
                            $ntpn
                        ];
                    break;	
                case 'gudang':
                    $valueSheet[$x] =  
                        [   $nomer,
                            $trasaksi->no_berita_acara,
                            $trasaksi->created_at_kalibrasi,
                            $trasaksi->uraian_pengujian,
                            $status
                        ];
                    break;
                case 'analis':                                       
                     $valueSheet[$x] =
					   [   
						    $nomer,
                            $kode_sample,
                            $nama_sample,
                            $jenis_sample,
                            $param,
							'',
                            $trasaksi->start,
                           $trasaksi->end
                        ];
                    break;
                case 'kasiu':
                    $valueSheet[$x] =  
                        [   $nomer,
                            $trasaksi->no_berita_acara,
                            $trasaksi->created_at_kalibrasi,
                            $trasaksi->jns_pengujian,
                            $trasaksi->uraian_pengujian,
                            $trasaksi->start,
                            $status,
                            $st
                        ];
                    break;
                default: //based on CS
				    $perusahaan = $trasaksi->nama_kontak_pengusul;
					//$sertificate = $trasaksi->nama_kontak_pengusul;				
				  
                    $valueSheet[$x] =  
                        [   $nomer,
                            $trasaksi->no_berita_acara,
							$perusahaan,
                            $sertificate,
                            $kode_lhu,
                            $trasaksi->end,
                            $trasaksi->start,
                            $trasaksi->created_at_kalibrasi,
                            $nama_sample,
                            $jml_param
                        ];
                    break;
            }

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

                switch ($this->jnsRpt) {
                    case 'pengguna':
                        $stylest="B1:H1";
                        break;
                    case 'koorlab':
                        $stylest="B1:G1";
                        break;
                    case 'ppc':
                        $stylest="B1:H1";
                        break;
                    case 'gudang':
                        $stylest="B1:F1";
                        break;
                    case 'analis':
                        $stylest="B1:J1";
                        break;
                    case 'kasiu':
                        $stylest="B1:I1";
                        break;
                    default: //based on CS
                        $stylest="B1:K1";
                        break;
                }

                
                $event->sheet->getDelegate()->getStyle($stylest)
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        
        switch ($this->jnsRpt) {
            case 'pengguna':
                $mergeCells="B1:H1";
                break;
            case 'koorlab':
                $mergeCells="B1:G1";
                break;
            case 'ppc':
                $mergeCells="B1:H1";
                break;
            case 'gudang':
                $mergeCells="B1:F1";
                break;
            case 'analis':
                $mergeCells="B1:J1";
                break;
            case 'kasiu':
                $mergeCells="B1:I1";
                break;
		    case 'bendahara':
                $mergeCells="B1:I1";
                break;
            default: //based on CS
                $mergeCells="B1:K1";
                break;
        }

        $sheet->mergeCells($mergeCells);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];

        switch ($this->jnsRpt) {
            case 'pengguna':
                $sheet->getStyle('B7:H'.$this->rowAkhir)->applyFromArray($styleArray);
                break;
            case 'koorlab':
                $sheet->getStyle('B7:G'.$this->rowAkhir)->applyFromArray($styleArray);
                break;
            case 'ppc':
                $sheet->getStyle('B7:H'.$this->rowAkhir)->applyFromArray($styleArray);
                break;
            case 'gudang':
                $sheet->getStyle('B7:F'.$this->rowAkhir)->applyFromArray($styleArray);
                break;
            case 'analis':
                $sheet->getStyle('B7:J'.$this->rowAkhir)->applyFromArray($styleArray);
				$sheet->getStyle('E7')->getAlignment() ->setWrapText(true);
				$sheet->getStyle('F7')->getAlignment() ->setWrapText(true);
                break;
            case 'kasiu':
                $sheet->getStyle('B7:I'.$this->rowAkhir)->applyFromArray($styleArray);
                break;
		    case 'bendahara':
                $sheet->getStyle('B7:I'.$this->rowAkhir)->applyFromArray($styleArray);
                break;
            default: //based on CS
                $sheet->getStyle('B7:K'.$this->rowAkhir)->applyFromArray($styleArray);
				//$sheet->getStyle('C7:C')->getAlignment()->setWrapText(true);
				//$sheet->getStyle('D1:D')->getAlignment()->setWrapText(true);
				//$sheet->getStyle('E7:E')->getAlignment()->setWrapText(true);
				//$sheet->getStyle('D7:D')->getAlignment()->setWrapText(true);
                break;
        }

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
