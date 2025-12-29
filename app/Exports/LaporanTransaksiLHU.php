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
use Carbon\Carbon;
use DateTime;

class LaporanTransaksiLHU implements FromArray,WithCustomStartCell,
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
        $valueSheet[0] =  ["Laporan Transaksi LHU"];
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
            default: //based on CS
                $valueSheet[6] =  ["No" //1
                    ,"No. LHU" //2
                    ,"Kode Pelanggan" //3
                    ,"Nama Perusahaan" //8
                    ,"Kode Contoh" //4
                    ,"Tanggal Pengajuan" //6
                    ,"Tanggal Pengujian" //7
                    ,"Tanggal Selesai LHU" //5
                    ,"Jenis Contoh" //9
                    ,"No Order" //10
                    ,"SPM" //11
                    ,"Lama Penyelesaian" //12
                    ,"Total Parameter" //13
                    // ,"Tanggal LHU Selesai TTD" //14
                    ,"Tanggal LHU Diterima Pelanggan" //15
                    ,"Tanggal Pembayaran" //16
                    ,"Tanggal Request TTE" //17
                    ,"Tanggal Selesai TTE" //18
                    ,"Tanggal Survey" //19
                ];
                break;
        } 
        $x=7;
        $nomer =1;

        // foreach($this->listDraft as $drat){

        //     switch ($this->jnsRpt) {
        //         case 'pengguna':
        //             $valueSheet[$x] =  
        //                 [   $nomer,
        //                     $drat->no_berita_acara,
        //                     $drat->created_at,
        //                     $drat->jns_pengujian,
        //                     $drat->uraian_pengujian,
        //                     "Draft",
        //                 ];
        //             break;
        //         default:        
            
        //         $valueSheet[$x] =  
        //             [   $nomer,
        //                 $drat->no_berita_acara,
        //                 $drat->created_at_kalibrasi,
        //                 $drat->uraian_pengujian,
        //                 $status
        //             ];
        //         break;
        //     }

        //     $x++;
        //     $nomer++;

        // }
        //dd($this->listTransaksi);
        foreach($this->listTransaksi as $trasaksi){
		
            $date1 = strtotime($trasaksi->start);
            if ($trasaksi->stat == 1) {
                $sekarang = date('Y-m-d H:i:s');
            } else {
                $sekarang = $trasaksi->end;
            }
			// $perusahaan = $trasaksi->nama_kontak_pengusul;
			// $total_bayar = $trasaksi->total_bayar;
			// if($trasaksi->ntpn == 1){
			// $ntpn = '';
			// }else
			// {
			// $ntpn = $trasaksi->ntpn;	
			// }
            $tglbayar  = DB::table('tbl_bayar')->where('no_billing', $trasaksi-> no_billing)->first();
		    if (is_null($tglbayar->tgl_bayar)){
			    $tbl_bayar = $trasaksi->tgl_bayar;	
			}else{
			    $tbl_bayar = date_format(date_create($tglbayar->tgl_bayar),'d-m-Y h:i:s');
		    }
			$parameter = DB::table('tbl_uji_parameter')
            ->where('tbl_uji_parameter.id_pengajuan', $trasaksi->id_pengajuan)	
            ->get();
            $nosertificate = DB::table('tbl_uji_sample')
            ->where('tbl_uji_sample.id_pengajuan', $trasaksi->id_pengajuan)	
            ->get();
			// $jml_param = DB::table('tbl_uji_parameter')
            // ->where('tbl_uji_parameter.id_pengajuan', $trasaksi->id_pengajuan)	
            // ->count();
            // $id_user 	= $trasaksi->created_by;
		    // $email = DB::table('users')->select('email')->where('id', $id_user )->first();
		    // $kode_pelanggan = DB::table('tbl_pelanggan')->select('kode_pelanggan')->where('emails', $email->email )->first();
			$param = '';
            foreach($parameter as $Th){
				$param2 = explode('->', $Th->kriteria_uji);
				$jml = count($param2);
				if($jml == 3){
				$param = $param2[1].'->'.$param2[2];
				}elseif($jml == 2)
				{
				$param = $param2[0].'->'.$param2[1];	
				}
				else{
				$param = $param2[2].'->'.$param2[3];
				}
                $param = $param.','.PHP_EOL.''.$param;			  		   
             }
			$param = "" .substr($param, 2);
			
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

            // $list_ketTar = DB::table('tbl_jadwalkomite')->select('catatan_analis')->where('id_pengajuan',$trasaksi->id_pengajuan)->get();
            // $kettar = '';
            // foreach ($list_ketTar as $row) {
            //     $kettar .= $row->catatan_analis.', ';
            // }

            if($trasaksi->file_lhu == 'TTE'){
                $tgl_lhu_db = DB::table('tbl_tte')->select('tgl_tte')
                                ->where('no_order', $trasaksi->no_berita_acara)
                                ->where('kode_sample', $trasaksi->kode_sample)
                                ->where('status', 'Berhasil')
                                ->orderBy('id', 'desc')
                                ->first();
                if ($tgl_lhu_db == null || $tgl_lhu_db->tgl_tte == null) {
                    $tgl_lhu = '';
                } else {
                    $tgl_lhu = date_format(date_create($tgl_lhu_db->tgl_tte), 'Y-m-d h:i:s');
                }
            }else{
                $tgl_lhu = $trasaksi->tgl_upload_lhu ? date_format(date_create($trasaksi->tgl_upload_lhu), 'Y-m-d h:i:s') : '';
            }
            // $tgl_lhu = $trasaksi->tgl_lhu ? date_format(date_create($trasaksi->tgl_lhu), 'Y-m-d h:i:s') : '';

            $tgl_start = DB::table('tbl_inbox')->select('created_at')
                                ->where('id_pengajuan', $trasaksi->id_pengajuan)
                                ->where('urutan', '1')
                                ->orderBy('id', 'asc')
                                ->first();
            $start = $tgl_start ? date_format(date_create($tgl_start->created_at), 'Y-m-d h:i:s') : '';

            $tgl_pengujian = DB::table('tbl_inbox')->select('created_at')
                                ->where('id_pengajuan', $trasaksi->id_pengajuan)
                                ->where('urutan', '9')
                                ->orderBy('id', 'asc')
                                ->first();
            $tanggal_pengujian = $tgl_pengujian ? date_format(date_create($tgl_pengujian->created_at), 'Y-m-d h:i:s') : '';

            if($trasaksi->status == 4){
                $tgl_terima_db = DB::table('tbl_inbox')->select('updated_at')
                                ->where('id_pengajuan', $trasaksi->id_pengajuan)
                                ->orderBy('id', 'desc')
                                ->first();
                if ($tgl_terima_db == null || $tgl_terima_db->updated_at == null) {
                    $tanggal_terima = '';
                } else {
                    $tanggal_terima = date_format(date_create($tgl_terima_db->updated_at), 'Y-m-d h:i:s');
                }

            }else{
                $tanggal_terima = '';
            }

            $survey = DB::table('tbl_survey_answer')->select('created_at')
                                                ->where('id_pengajuan', $trasaksi->id_pengajuan)->first();

            $tte = DB::table('tbl_tte')->select('tgl_tte')
                                ->where('no_order', $trasaksi->no_berita_acara)
                                ->where('kode_sample', $trasaksi->kode_sample)
                                ->where('status', 'Berhasil')
                                ->orderBy('id', 'desc')
                                ->first();
 
            if ($tte == null && $tte->tgl_tte == null) {
                $tgl_tte = '';
            } else {
                $tgl_tte = date_format(date_create($tte->tgl_tte), 'Y-m-d h:i:s');
            }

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
                            $trasaksi->tanggal_pengajuan,
                            $trasaksi->jns_pengujian,
                            $trasaksi->uraian_pengujian,
                            '',
                            $status
                        ];
                    break;
                
                default: //based on CS
					//$sertificate = $trasaksi->nama_kontak_pengusul;				
				  
                    $valueSheet[$x] =  
                        [   $nomer, //1
                            $trasaksi->kode_lhu, //2
                            $trasaksi->kode_pelanggan, //3
							$trasaksi->nama_kontak_pengusul, //8
							$trasaksi->kode_sample, //4
							$start, //6
							$tanggal_pengujian, //7
							$tgl_lhu, //5
							$trasaksi->ket_sample, //9
							$trasaksi->no_berita_acara, //10
							$trasaksi->spm, //11
							$st, //12
							$trasaksi->jumlah_param, //13
							// $trasaksi->tgl_generate_lhu, //14
							$tanggal_terima, //15
							$tbl_bayar, //16
							$trasaksi->tgl_cetak_lhu, //17
							$tgl_tte, //18
							$survey->created_at, //19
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
                    default: //based on CS
                        $stylest="B1:S1";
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
            default: //based on CS
                $mergeCells="B1:S1";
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
            default: //based on CS
                $sheet->getStyle('B7:S'.$this->rowAkhir)->applyFromArray($styleArray);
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
