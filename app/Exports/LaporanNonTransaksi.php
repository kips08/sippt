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

class LaporanNonTransaksi implements FromArray,WithCustomStartCell,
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
    public $jenisPengujian = "";
    public $rowAkhir = 0;

    public function __construct($namaPembuat,$tanggalAwal,$tanggalAkhir,$listTransaksi,$jenisPengujian){
        $this->namaPembuat = $namaPembuat;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->listTransaksi = $listTransaksi;
        $this->jenisPengujian = $jenisPengujian;
    }

    public function array(): array{

        $valueSheet = [];
        switch ($this->jenisPengujian) {
            case '01': //pengujian
                $valueSheet[0] =  ["Laporan Transaksi pengujian"];
                break;
            case '02': //sampling dan pengujian
                $valueSheet[0] =  ["Laporan Transaksi sampling dan pengujian"];
                break;
            case '03': //kalibrasi
                $valueSheet[0] =  ["Laporan Transaksi kalibrasi"];
                break;
            case '04': //kalibrasi dan sampling
                $valueSheet[0] =  ["Laporan Transaksi kalibrasi dan sampling"];
                break;
            case '05': //sertifikasi
                $valueSheet[0] =  ["Laporan Transaksi sertifikasi"];
                break;
            case '06': //pelatihan
                $valueSheet[0] =  ["Laporan Transaksi pelatihan"];
                break;
		    case '07': //inspeksi teknis
                $valueSheet[0] =  ["Laporan Transaksi inspeksi teknis"];
                break;
		    case '08': //teknologi proses dan mesin
                $valueSheet[0] =  ["Laporan Transaksi teknologi proses dan mesin"];
                break;
		    case '09': //konsultasi
                $valueSheet[0] =  ["Laporan Transaksi konsultasi"];
                break;
		    case '10': //inkubator bisnis
                $valueSheet[0] =  ["Laporan Transaksi inkubator bisnis"];
                break;
		    case '11': //teknologi informasi
                $valueSheet[0] =  ["Laporan Transaksi teknologi informasi"];
                break;
		    case '12': //jasa lainnya
                $valueSheet[0] =  ["Laporan Transaksi jasa lainnya"];
                break;
		    case '13': //Pelaksanaan Litbangyasa
                 $valueSheet[0] =  ["Laporan Transaksi Pelaksanaan Litbangyasa"];
                break;
		    case '14': //Alih Teknologi dan RBPI
                $valueSheet[0] =  ["Laporan Transaksi Alih Teknologi dan RBPI"];
                break;
		    case '15': //rancang bangun
                $valueSheet[0] =  ["Laporan Transaksi rancang bangun"];
                break;
            default: //based on CS
                $valueSheet[0] =  ["Laporan Transaksi based on CS"];
            break;
        }
        
        $valueSheet[1] =  ["","","","","",""];
        $valueSheet[2] =  ["Dibuat oleh : ",$this->namaPembuat];
        $valueSheet[3] =  ["Tanggal : ",date('d-m-Y')];
        $valueSheet[4] =  ["Periode : ",$this->tanggalAwal ."  hingga  ".$this->tanggalAkhir,"","","",""];
        $valueSheet[5] =  ["","","","","",""];

        switch ($this->jenisPengujian) {
            case '01': //pengujian
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Pengujian","Uraian","Keterangan Lainnya","Total Bayar","Jumlah Sample"];
                break;
            case '02': //sampling dan pengujian
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Pengujian","Uraian","Keterangan Lainnya","Total Bayar","Jumlah Sample"];
                break;
            case '03': //kalibrasi
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Kalibrasi","Uraian","Keterangan Lainnya","Total Bayar","Jumlah Alat"];
                break;
            case '04': //kalibrasi dan sampling
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Kalibrasi","Uraian","Keterangan Lainnya","Total Bayar","Jumlah Alat"];
                break;
            case '05': //sertifikasi
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Jenis Sertifikasi","Keterangan Sertifikasi","Uraian","Keterangan Lainnya","Total Bayar","Jumlah Sertifikat Yang Diterbitkan"];
                break;
            case '06': //pelatihan
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Pelatihan","Uraian","Total Bayar","Jumlah Peserta"];
                break;
		    case '07': //inspeksi teknis
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Inspeksi","Uraian","Total Bayar","Jumlah Titik"];
                break;
		    case '08': //teknologi proses dan mesin
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Teknologi Proses & Mesin","Uraian","Total Bayar","Jumlah Produk"];
                break;
		    case '09': //konsultasi
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Konsultasi","Uraian","Total Bayar"];
                break;
		    case '10': //inkubator bisnis
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Inkubasi","Uraian","Total Bayar"];
                break;
		    case '11': //teknologi informasi
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan TI","Uraian","Total Bayar"];
                break;
		    case '12': //jasa lainnya
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Jasa Lainnya","Uraian","Total Bayar"];
                break;
		    case '13': //Pelaksanaan Litbangyasa
                 $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Pelaksanaan Litbangyasa","Uraian","Total Bayar"];
                break;
		    case '14': //Alih Teknologi dan RBPI
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Alih Teknologi RBPI","Uraian","Total Bayar"];
                break;
		    case '15': //rancang bangun
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan RBPI","Uraian","Total Bayar","Jumlah Produk"];
                break;
            case '16': //uji profisiensi
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Pengujian","Uraian","Keterangan Lainnya","Total Bayar","Jumlah Sample"];
                break;
            case '17': //produsen bahan acuan
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Keterangan Pengujian","Uraian","Keterangan Lainnya","Total Bayar","Jumlah Sample"];
                break;
            case '18': //verifikasi
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Jenis Sertifikasi","Keterangan Sertifikasi","Uraian","Keterangan Lainnya","Total Bayar","Jumlah Verifikasi Yang Diterbitkan"];
                break;
            case '19': //halal
                $valueSheet[6] =  ["No","Nomor Order","Tanggal Order","Tanggal Selesai","Satker","Nama Pelanggan","Jenis Pelanggan","Jenis Sertifikasi","Keterangan Sertifikasi","Uraian","Keterangan Lainnya","Total Bayar"];
                break;
            default: //based on CS
                $valueSheet[6] =  ["No","Nomor Order","Nama Pelanggan","Tanggal Order","Tanggal Selesai","Satker","Keterangan Pengujian","Uraian","Keterangan Lainya",'Nilai'];
            break;
        }

        

        $x=7;
        $nomer =1;
        foreach($this->listTransaksi as $trasaksi){
            // $trasaksi->jml_sample // sample = DB::table('tbl_uji_parameter')
            // ->where('tbl_uji_parameter.id_pengajuan', $trasaksi->id_pengajuan)	
            // ->count();

            switch ($this->jenisPengujian) {           
                case '01': //pengujian
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //Lainnya
                        $trasaksi->ket_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '02': //sampling dan pengujian
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //Lainnya
                        $trasaksi->ket_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '03': //kalibrasi
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //Lainnya
                        $trasaksi->ket_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '04': //kalibrasi dan sampling
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //Lainnya
                        $trasaksi->ket_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '05': //sertifikasi
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->jenis_sertifikasi, //jenis sertifikat
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->ket_pengujian, //Lainnya
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '06': //pelatihan
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '07': //inspeksi teknis
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '08': //teknologi proses dan mesin
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '09': //konsultasi
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar // nilai
                    ];
                    break;
                case '10': //inkubator bisnis
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar // nilai
                    ];
                    break;
                case '11': //teknologi informasi
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar // nilai
                    ];
                    break;
                case '12': //jasa lainnya
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar // nilai
                    ];
                    break;
                case '13': //Pelaksanaan Litbangyasa
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar // nilai
                    ];
                    break;
                case '14': //Alih Teknologi dan RBPI
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar // nilai
                    ];
                    break;
                case '15': //rancang bangun
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;    
                case '16': //uji profisiensi
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //Lainnya
                        $trasaksi->ket_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '17': //produsen bahan acuan
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //Lainnya
                        $trasaksi->ket_pengujian, //uraian
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '18': //verifikasi
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->jenis_sertifikasi, //jenis sertifikat
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->ket_pengujian, //Lainnya
                        $trasaksi->total_bayar, // nilai
                        $trasaksi->jml_sample // sample
                    ];
                    break;
                case '19': //halal
                    $valueSheet[$x] =  [$nomer, //no
                        $trasaksi->no_berita_acara, //nomor order
                        date_format(date_create($trasaksi->tanggal),'d-m-Y'), //tanggal order
                        date_format(date_create($trasaksi->tanggal_selesai),'d-m-Y'), //tanggal selesai
                        $trasaksi->nama_satker, //satker
                        $trasaksi->nama_pelanggan, //nama
                        $trasaksi->jenis_pelanggan, //jenis pelanggan
                        $trasaksi->merek_sample, // keterangan 
                        $trasaksi->uraian_pengujian, //uraian
                        $trasaksi->ket_pengujian, //Lainnya
                        $trasaksi->total_bayar, // nilai
                    ];
                    break;
                default: //based on CS
                    $valueSheet[$x] =  [$nomer,
                    $trasaksi->no_berita_acara,
                    $trasaksi->nama_kontak_pengusul,
                    date_format(date_create($trasaksi->created_at_kalibrasi),'d-m-Y'), //tanggal order
                    date_format(date_create($trasaksi->tgl_ttd),'d-m-Y'), //tanggal selesai
                    $trasaksi->nama_satker,
                    $trasaksi->merek_sample,
                    $trasaksi->uraian_pengujian,
                    $trasaksi->ket_pengujian,
                    $trasaksi->total_bayar];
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
            'E' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'F' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
   
                $event->sheet->getDelegate()->getStyle('B1:N1')
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
   
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('B1:N1');
        

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ],
        ];

        $sheet->getStyle('B7:N'.$this->rowAkhir)->applyFromArray($styleArray);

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
