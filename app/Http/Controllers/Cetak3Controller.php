<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use PDF;
use Session;

class Cetak3Controller extends Controller
{
    public function index($form_type, $id){
		//dd('01');		
		$pengajuan  = DB::table('tbl_uji_kalibrasi')
    	 ->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
		 ->groupBy('tbl_uji_sample.id_pengajuan')
		 ->where('tbl_uji_kalibrasi.id_pengajuan', $id)
		 ->first();
		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();
        
		//dd($id);
	   
		$select = array('a.*','b.*','c.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
		->where('a.id_pengajuan', $id)
		->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
		->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
		->get();

		$dinas      = DB::table('tbl_satuankerja')->where('id_satker', $satker)->whereNull('deleted_at')->first();
        $pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

        //penambahan pengambilan nama alat di table jenis alat
		$select = array('a.*','b.*','c.*','tbl_jenis_alat_dan_mesin.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
        ->where('a.id_pengajuan', $id)
        ->where('a.jenis_transaksi','pemakaian')
		->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
        ->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
        ->join('tbl_jenis_alat_dan_mesin','c.id_jenis_alat_dan_mesin','=','tbl_jenis_alat_dan_mesin.id')
		->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id)->first();
		    $total_bayar = $total_bayar->jml;

            $select = array('tbl_jadwalppc.*','users.*');
			$ppc = DB::table('tbl_jadwalppc')->select($select)
			->where('tbl_jadwalppc.id_pengajuan', $pengajuan->id_pengajuan)
			->LeftJoin('users', 'tbl_jadwalppc.id_ppc', '=', 'users.id')
			->get();

		$select = array('tbl_jadwal.*','users.*');
			$jdw = DB::table('tbl_jadwal')->select($select)
			->where('tbl_jadwal.id_pengajuan', $pengajuan->id_pengajuan)
			->LeftJoin('users', 'tbl_jadwal.id_koor', '=', 'users.id')
            ->Orderby('tbl_jadwal.id_jdw', 'desc')->limit(1)
			->first();
        
        //dd($form_type);		
        if (!empty($pengajuan)) {
            $select = array('tbl_uji_sample.ket_sample', 'tbl_uji_parameter.kriteria_uji','tbl_jadwalkomite.metode_uji','tbl_jadwalkomite.hasil_analisa','tbl_jadwalkomite.bakumutu');
			$parameter = DB::table('tbl_uji_parameter')->select($select)
   		    ->join('tbl_uji_sample', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')
			->Join('tbl_jadwalkomite', 'tbl_jadwalkomite.id_param', '=', 'tbl_uji_parameter.id')
			->whereNull('tbl_uji_parameter.deleted_at')->where('tbl_uji_parameter.id_pengajuan', $pengajuan->id_pengajuan)->get();
			$sample = DB::table('tbl_uji_sample')->where('id_pengajuan', $pengajuan->id_pengajuan)->get();
			
			//dd($parameter);			
            $form = '';
            switch ($form_type) {
                case 'hasil_uji':
                    $form = 'sertifikasi/laporan_hasil_uji2';
                    break;
				case 'hasil_uji2':
                    $form = 'sertifikasi/laporan_hasil_uji2';
                    break;
                case 'penerimaan':
				    if($pengajuan->kode_uji == 04){
                    $form = 'sertifikasi/penawaran';
					}else
					{
					$form = 'sertifikasi/penawaran';	
					}	
                    break;
            }
		if($form_type == "hasil_uji" || $form_type == "hasil_uji2"){
         $pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan,'listalat'=>$listalat, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker,'jdw'=>$jdw,'ppc'=>$ppc, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample]);
         $pdf->setPaper('A4');
         $filename = $form.'.pdf';
         return $pdf->download($filename);
		}else{
		 return view($form, ['pengajuan'=>$pengajuan,'listalat'=>$listalat, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker,'jdw'=>$jdw,'ppc'=>$ppc, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample]);
		}
        }
    }
	
	public function GENT($form_type, $id){
	  //  dd('02');
	    $pengajuan  = DB::table('tbl_uji_sample')
		->Join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', 'tbl_uji_sample.id_pengajuan')
		->where('tbl_uji_sample.id_sample', $id)
		->first();

		$satker     = $pengajuan->id_satker;
		$datasatker  = DB::table('tbl_satuankerja')->where('tbl_satuankerja.id_satker', $satker)->first();
		$biaya      = DB::table('tbl_biaya_lain')->where('id_satker', $satker)->whereNull('deleted_at')->get();
		$dinas      = DB::table('tbl_satuankerja')->where('id_satker', $satker)->whereNull('deleted_at')->first();

        $pelanggan  = DB::table('tbl_pelanggan')->where('id_pelanggan', $pengajuan->id_kontak_pengusul)->first();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id)->first();
		$total_bayar = $total_bayar->jml;
		
        //dd($pengajuan);
        if (!empty($pengajuan)) {
            $select = array('tbl_uji_sample.ket_sample', 'tbl_uji_parameter.kriteria_uji','tbl_jadwalkomite.metode_uji','tbl_jadwalkomite.hasil_analisa','tbl_jadwalkomite.bakumutu');
            //tbl_jadwalkomite
			$parameter = DB::table('tbl_uji_parameter')->select($select)
			->join('tbl_uji_sample', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')
			->Join('tbl_jadwalkomite', 'tbl_jadwalkomite.id_param', '=', 'tbl_uji_parameter.id')
			->whereNull('tbl_uji_parameter.deleted_at')			
			->where('tbl_uji_parameter.id_sample', $id)
			->get();

			$sample = DB::table('tbl_uji_sample')->where('id_sample', $id)->get();
			//dd($parameter);
            $form = '';
            switch ($form_type) {
                case 'hasil_uji':
                    $form = 'sertifikasi/laporan_hasil_uji2';
                    break;
				case 'hasil_uji2':
                    $form = 'sertifikasi/laporan_hasil_uji2';
                    break;
                case 'penerimaan':
				    if($pengajuan->kode_uji == 04){
                    $form = 'sertifikasi/penawaran';
					}else
					{
					$form = 'sertifikasi/penawaran';	
					}	
                 break;
	
            }
		//dd($form_type);
		if($form_type == "hasil_uji" || $form_type == "hasil_uji2"){
         $pdf = PDF::loadview($form, ['pengajuan'=>$pengajuan, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample]);
         $pdf->setPaper('A4');
         $filename = $form.'.pdf';
         return $pdf->download($filename);
		}else{
		 return view($form, ['pengajuan'=>$pengajuan,'listalat'=>$listalat, 'param'=>$parameter, 'biaya'=>$biaya,'datasatker'=>$datasatker, 'pelanggan'=>$pelanggan,'dinas'=>$dinas,'total_bayar'=>$total_bayar,'sample'=>$sample]);
		}
        }	
	}	
	public function cetak($id, $jml){

		$sample = DB::table('tbl_uji_sample')->where('id_sample', $id)->first();

		$kodesample = $sample->kode_sample;
		return view('sample/cetakkode', ['jml'=>$jml,'kodesample'=>$kodesample]);

	}


}
