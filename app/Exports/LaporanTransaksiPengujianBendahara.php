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

class LaporanTransaksiPengujianBendahara implements FromArray,WithCustomStartCell,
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
            default: //based on Bendahara
                // $valueSheet[6] =  ["No","Nomor Order","Kode Sample","ID Pelanggan","Nama Perusahaan","Jenis Pelanggan","Jenis Pengajuan","Jenis Pembayaran","No E-Billing","Tanggal E-Billing","Tanggal Kadaluarsa","Status","No NTPN","No NTB","Tanggal Pengajuan","Tanggal Upload E-Billing","Upload E-Billing","Tanggal Bayar","Total Order","Total E-Billing","Total Bayar","Diskon","No LHU","Tanggal LHU"];
                $valueSheet[6] =  ["No","Nomor Order", "Kode LHU", "Nama Akun", "Nama Perusahaan","Jenis Pelanggan","Jenis Pengajuan","Jenis Pembayaran","No E-Billing","Tanggal E-Billing","Tanggal Kadaluarsa","Status","No NTPN","No NTB","Tanggal Pengajuan","Tanggal Upload E-Billing","Upload E-Billing","Tanggal Bayar", "Tanggal TTE", "Tanggal Survey", "Total Order","Total E-Billing","Total Bayar","Diskon"];
                break;
        }
        
        $x=7;
        $nomer =1;
        foreach($this->listTransaksi as $trasaksi){

            // $tglbayar  = DB::table('tbl_bayar')->where('no_billing', $trasaksi-> no_billing)->first();
		    // if (is_null($tglbayar->tgl_bayar)){
			//     $tbl_bayar = "-";	
			// }else{
			//     $tbl_bayar = date_format(date_create($tglbayar->tgl_bayar),'d-m-Y h:i:s');
		    // }	
            
            if ($trasaksi->lunas == 1) {
                $status = "Lunas";
            } else{
                $status = "Belum Dibayar";
            }

            // $urutan = DB::table('tbl_approval')->select('urutan')->where('id_jns_uji',$trasaksi->id_jenis_pengujian)->where('aktivitas','Upload & Penerbitan Laporan Hasil Uji (LHU)')->first();
            // $tgl_lhu = DB::table('tbl_inbox')->select('updated_at')->where('id_pengajuan',$trasaksi->id_pengajuan)->where('urutan',$urutan->urutan)->where('status','3')->orderBy('updated_at','DESC')->first();
            // $billing = DB::table('tbl_billing')->select('kode_billing')->where('kode_billing',$trasaksi->kode_billing)->get()->count();
            // $id_user 	= $trasaksi->created_by;
		    // $email = DB::table('users')->select('email')->where('id', $id_user )->first();
		    // $kode_pelanggan = DB::table('tbl_pelanggan')->select('kode_pelanggan')->where('emails', $email->email )->first();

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
                            $trasaksi->kode_lhu,
                            // $trasaksi->kode_sample,
                            // $kode_pelanggan->kode_pelanggan,
							$trasaksi->name,
							$trasaksi->nama_kontak_pengusul,
							$trasaksi->tipe,
							$trasaksi->jns_pengujian,
							$trasaksi->nama_bayar,
							$trasaksi->no_billing.' ',
							$trasaksi->tgl_jam_billing,
							$trasaksi->tgl_jam_expired_billing,
                            $status,
							$trasaksi->ntpn.' ',
							$trasaksi->ntb.' ',
							$trasaksi->created_at,
							$trasaksi->tgl_bayar,
							$trasaksi->generate_billing,
							$trasaksi->tgl_bayar,
							$trasaksi->tgl_tte,
							$trasaksi->tgl_survey,
							$trasaksi->total_bayar,
							$trasaksi->total_bayar,
							$trasaksi->total_bayar,
							$trasaksi->diskon.' %'
							// $trasaksi->kode_lhu,
                            // $tgl_lhu->updated_at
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

    // public function bindValue(Cell $cell, $value)
    // {
    //     if ($cell->getColumn() == 'I') {
    //         $cell->setValueExplicit($value, DataType::TYPE_STRING);

    //         return true;
    //     }

    //     // else return default behavior
    //     return bindValue($cell, $value);
    // }

    public function columnFormats(): array
    {
        return [
           'I' => NumberFormat::FORMAT_TEXT,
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
                        $stylest="B1:Y1";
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
                $mergeCells="B1:Y1";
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
                $sheet->getStyle('B7:Y'.$this->rowAkhir)->applyFromArray($styleArray);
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
