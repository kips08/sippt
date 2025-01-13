<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use PDF;
use Session;

class GeneratePdfController extends Controller
{
    public function index($form_type, $id){
	//	dd('demo');
		
        $satker     = Session::get('_ID_SATKER');
        $pengajuan  = DB::table('tbl_uji_kalibrasi')->where('tbl_uji_kalibrasi.id_pengajuan', $id)->leftJoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker')->first();
        $biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();

		//dd($pengajuan);

        $pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

        if (!empty($pengajuan)) {
            $select = array('tbl_uji_parameter.*', 'uji_parameter.metode_uji', 'uji_parameter.*','tbl_uji_sample.*');
            $parameter = DB::table('tbl_uji_parameter')->select($select)->join('uji_parameter', 'tbl_uji_parameter.id_parameter_uji', '=', 'uji_parameter.id')->join('tbl_uji_sample', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')->whereNull('tbl_uji_parameter.deleted_at')->where('tbl_uji_parameter.id_pengajuan', $pengajuan->id_pengajuan)->get();

			$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan','=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $pengajuan->id_pengajuan)->get();
			//dd($parameter);
            $form = '';
            switch ($form_type) {
                case 'hasil_uji':
                    $form = 'laporan_hasil_uji';
                    break;
				case 'hasil_uji2':
                    $form = 'laporan_hasil_uji';
                    break;
                case 'penerimaan':
                    $form = 'penerimaan';
                    break;
            }
            $pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya, 'pelanggan'=>$pelanggan,'sample'=>$sample]);
            $pdf->setPaper('A4');
            $filename = $form.'.pdf';
            return $pdf->download($filename);
        }
    }

	public function genPDF($form_type, $id,$kode){


        $satker     = Session::get('_ID_SATKER');
        $pengajuan  = DB::table('tbl_uji_kalibrasi')->where('tbl_uji_kalibrasi.id_pengajuan', $id)->leftJoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker')->first();
        $biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();
		$user = $pengajuan->id_kontak_pengusul;

		//dd($pengajuan);
        $pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

        if (!empty($pengajuan)) {
             $select = array('tbl_uji_parameter.*', 'uji_parameter.metode_uji', 'uji_parameter.*','tbl_uji_sample.*');
            $parameter = DB::table('tbl_uji_parameter')->select($select)->join('uji_parameter', 'tbl_uji_parameter.id_parameter_uji', '=', 'uji_parameter.id')->join('tbl_uji_sample', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')->whereNull('tbl_uji_parameter.deleted_at')->where('tbl_uji_parameter.id_sample', $kode)->get();
			
			$slt = array('tbl_uji_parameter.*','tbl_uji_sample.*');
			$param = DB::table('tbl_uji_parameter')->select($slt)->join('tbl_uji_sample', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')->whereNull('tbl_uji_parameter.deleted_at')->where('tbl_uji_parameter.id_sample', $kode)->get();
			
			$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan','=', 'tbl_uji_sample.id_paket')->where('id_sample', $kode)->get();

            $form = '';
            switch ($form_type) {
                case 'hasil_uji':
                    $form = 'laporan_hasil_uji';
                    break;
				case 'hasil_uji2':
                    $form = 'laporan_hasil_uji';
                    break;
                case 'penerimaan':
                    $form = 'penerimaan';
                    break;
            }

			//dd($parameter);
            $pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter,'prm'=>$param, 'biaya'=>$biaya, 'pelanggan'=>$pelanggan,'sample'=>$sample]);
            $pdf->setPaper('A4');
            $filename = $form.'.pdf';
            return $pdf->download($filename);
        }
    }

    public function generatePDF(){



		//dd('3');



    }
}
