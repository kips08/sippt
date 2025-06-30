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

class LaporanTransaksiPengujianCS implements FromArray,WithCustomStartCell,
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
            default: //based on CS
                // $valueSheet[6] =  ["No","Nomor Order","Nomor Internal","ID Pelanggan","Nama Perusahaan","Jenis Pembayaran","Jenis Pelanggan","Jenis Pengajuan","Acuan Peraturan","Merek Contoh","Penerima Contoh","Lokasi","Lat","Lot","Ket. Lainnya","Jenis Sample","Kode Contoh","Keterangan Sample","Nama Labolatorium","No Sertifikat","Tanggal Masuk","Tanggal Bayar","Tanggal Pengujian","Tanggal Keluar","Tanggal Cetak Tanda Terima","Parameter","Keterangan Parameter","Jumlah Parameter","Tarif","Diskon","SPM","Status Terakhir","Keterangan Uji"];
                $valueSheet[6] =  ["No","Nomor Order","Nomor Internal","Nama Perusahaan", "No Hp", "Email", "Alamat","Jenis Pembayaran","Jenis Pelanggan","Jenis Pengajuan","Acuan Peraturan","Merek Contoh","Penerima Contoh","Lokasi","Lat","Lot","Ket. Lainnya","Jenis Sample","Kode Contoh","Keterangan Sample","Nama Labolatorium","No Sertifikat","Tanggal Masuk","Tanggal Bayar","Tanggal Pengujian","Tanggal Keluar","Tanggal Cetak Tanda Terima","Parameter","Keterangan Parameter","Jumlah Parameter","Tarif","Diskon","SPM","Status Terakhir","Keterangan Uji"];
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

			$tgl_order = date("Y-m-d",strtotime($trasaksi->created_at)); 
            $bln = date("m",strtotime($trasaksi->created_at_kalibrasi));  
            $tgl = date("d",strtotime($trasaksi->created_at_kalibrasi));  
            $increment = substr($trasaksi->no_berita_acara,14);		   

            $kode_ba = DB::table('tbl_uji_kalibrasi')
								  ->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
								  ->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
								  ->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
								  ->orderBy("id_pengajuan", "asc")
								  ->get();
								  
            $ids = array_column(json_decode(json_encode($kode_ba)), 'id_pengajuan');
            $index = array_search($trasaksi->id_pengajuan, $ids);

            $kode_ba_parse = $index + 1;
            $pjg = strlen($kode_ba_parse);

            if ($pjg == 1) {
                $inc = "000" . $kode_ba_parse;
            } else if ($pjg == 2) {
                $inc = "00" . $kode_ba_parse;
            } else if ($pjg == 3) {
                $inc = "0" . $kode_ba_parse;
            } else {
                $inc = $kode_ba_parse;
            }

            $tanpa_increment_ba = substr($trasaksi->no_berita_acara,0,14);		   
            $tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   

            if($trasaksi->no_berita_acara != null || $trasaksi->no_berita_acara != "") {
                $nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl.$inc;						
            }else{
                $nomor_final_internal = '';
            }
					
            $date1 = strtotime($trasaksi->start);
            if ($trasaksi->stat == 1) {
                $sekarang = date('Y-m-d H:i:s');
            } else {
                $sekarang = $trasaksi->end;
            }
			$perusahaan = $trasaksi->nama_kontak_pengusul;
			$total_bayar = $trasaksi->total_bayar;
			// if($trasaksi->ntpn == 1){
			//     $ntpn = '';
			// }else
			// {
			//     $ntpn = $trasaksi->ntpn;	
			// }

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

            $id_user 	= $trasaksi->created_by;
		    $email = DB::table('users')->select('email')->where('id', $id_user )->first();
		    $kode_pelanggan = DB::table('tbl_pelanggan')->select('kode_pelanggan')->where('emails', $email->email )->first();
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

            $list_ketTar = DB::table('tbl_jadwalkomite')->select('catatan_analis')->where('id_pengajuan',$trasaksi->id_pengajuan)->get();
            $kettar = '';
            foreach ($list_ketTar as $row) {
                $kettar .= $row->catatan_analis.', ';
            }

            $tgl_samp	= DB::table('tbl_inbox')->where('id_pengajuan',  $trasaksi->id_pengajuan)->where('urutan',9)->latest()->first();	
            $tgl_akh	= DB::table('tbl_inbox')->where('id_pengajuan',  $trasaksi->id_pengajuan)->where('urutan',13)->latest()->first();	
            
            if($tgl_samp == null){
                $tgl_sampe = '';
            }else{
                $tgl_sampe = date_format(date_create($tgl_samp->created_at), 'Y-m-d h:i:s');	
                // $tgl_sampe = App\Http\Controllers\DepanController::tglindo($tgl_sampe);	
            }
            if($tgl_akh == null){
				$tgl_akhir = '';
			}else{
				$tgl_akhir = date_format(date_create($tgl_akh->created_at), 'Y-m-d h:i:s');	
				// $tgl_akhir = ' - '.App\Http\Controllers\DepanController::tglindo($tgl_akhir);	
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
                
                default: //based on CS
					//$sertificate = $trasaksi->nama_kontak_pengusul;				
				  
                    $valueSheet[$x] =  
                        [   $nomer,
                            $trasaksi->no_berita_acara,
                            $nomor_final_internal,
                            // $kode_pelanggan->kode_pelanggan,
							$trasaksi->nama_kontak_pengusul,
							$trasaksi->hp_pengusul,
							$trasaksi->email_pengusul,
							$trasaksi->alamat_kontak_pengusul,
							$trasaksi->nama_bayar,
							$trasaksi->tipe,
							$trasaksi->jns_pengujian,
							$trasaksi->acuan,
							$trasaksi->merek_sample,
							$trasaksi->penerima_contoh,
							$trasaksi->lokasi,
							$trasaksi->lat,
							$trasaksi->lot,
							$trasaksi->keterangan,
							$trasaksi->jenis_sample,
							$trasaksi->kode_sample,
							$trasaksi->ket_sample,
							$trasaksi->nama_lab,
							$trasaksi->sertifikat,
							$trasaksi->created_at,
							$trasaksi->tgl_bayar,
							$tgl_sampe,
							$tgl_akhir,
							$trasaksi->tgl_ttd,
							$trasaksi->parameter,
                            $kettar,
							'1',
							$trasaksi->tarif_kriteria_uji,
							$trasaksi->diskon_all.' %',
							$trasaksi->spm,
                            $status,
                            $trasaksi->uraian_pengujian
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
                        $stylest="B1:AJ1";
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
                $mergeCells="B1:AJ1";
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
                $sheet->getStyle('B7:AJ'.$this->rowAkhir)->applyFromArray($styleArray);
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
