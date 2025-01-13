<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;
use Illuminate\Support\Facades\Log;

class LayananController extends Controller
{
    //
	
	public function index(){
		
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
		 $satker = Session::get('_KODESATKER');
		
		 // Log::info($satker);
		 // Log::info("sarwojowo1");	
		 // Log::info($level);
		 // Log::info("sarwojowo2");	
		 // Log::info($akses);
		 // Log::info("sarwojowo3");
		 
		
		$kondisi = ['tbl_layanan.deleted_at' => null, 'tbl_layanan.id_satker' => $satker];
		$kondisi2 = ['tbl_satuankerja.deleted_at' => null, 'tbl_satuankerja.id_satker' =>  $satker];
		if(Session::get('_LAYANAN') > 0){
			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
			{
			$select		= array('tbl_layanan.*','tbl_satuankerja.*', 'tbl_laboratorium.*');	
			$layanan 	= DB::table('tbl_layanan')->select($select)->where($kondisi)->leftJoin('tbl_satuankerja', 'tbl_layanan.id_satker', '=', 'tbl_satuankerja.id_satker')
			->leftJoin('tbl_laboratorium', 'tbl_layanan.id_lab', '=', 'tbl_laboratorium.id_lab')
			->get();
			$satker 	= DB::table('tbl_satuankerja')->where($kondisi2)->get();
			}
			else
			{
				
			$select		= array('tbl_layanan.*','tbl_satuankerja.*', 'tbl_laboratorium.*');	
			$layanan 	= DB::table('tbl_layanan')->select($select)->where('tbl_layanan.deleted_at', null)->leftJoin('tbl_satuankerja', 'tbl_layanan.id_satker', '=', 'tbl_satuankerja.id_satker')->leftJoin('tbl_laboratorium', 'tbl_layanan.id_lab', '=', 'tbl_laboratorium.id_lab')
			->get();
			$satker 	= DB::table('tbl_satuankerja')->where('deleted_at', null)->get();
	
			}	
			return view('layanan', ['layanan' => $layanan, 'satker' => $satker]);;		
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}
	
	
	public function simpan(Request $request){
		$id_layanan 	= !empty($request->id_layanan) ? (int)$request->id_layanan : 0;
		$nama_layanan 	= !empty($request->nama_layanan) ? $request->nama_layanan : '';
		$kode_layanan 	= !empty($request->kode_layanan) ? strtoupper($request->kode_layanan) : '';
		$id_satker		= !empty($request->id_satker) ? (int)$request->id_satker : 0;
		$id_lab			= !empty($request->lab) ? (int)$request->lab : 0;
		
		$save = 0;
		$cek_ly = DB::table('tbl_layanan')
			->where('kode_layanan', '=', $kode_layanan)
			->first();
		$_id_ly = !empty($cek_ly) ? $cek_ly->id_layanan : 0;	
		$data = array();
		if((int)$_id_ly > 0 && (int) $id_layanan != $_id_ly){
			$save = 'taken';
		}else{	
			$data = array(			
				'id_layanan'	=> $id_layanan,
				'nama_layanan'	=> $nama_layanan,			
				'kode_layanan'	=> $kode_layanan,
				'id_satker'		=> $id_satker,
				'id_lab'		=> $id_lab,			
			);			
			if($id_layanan > 0){
				DB::table('tbl_layanan')->where('id_layanan',$id_layanan)->update($data);
				$save = $id_layanan;
			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_layanan')->insert($data);
			}
		}
		echo $save;

	}
	
	public function del(Request $request){	
		$id_layanan = !empty($request->id_layanan) ? (int)$request->id_layanan : 0;
		$data = array(			
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_layanan')->where('id_layanan',$id_layanan)->update($data);		
	}

	public function fetchLab(Request $request){
		$id_satker = $request->get('id_satker');
		$dependent = $request->get('dependent');
		$output		= '';
		$lab = DB::table('tbl_laboratorium')->where('id_satker', $id_satker)->whereNull('deleted_at')->get();
		if (!empty($lab)) {
			$output = '<option value="" disabled selected>--Pilih Laboratorium--</option>';
			foreach ($lab as $key => $value) {
				$output .= '<option value="'.$value->id_lab.'">'.$value->nama_lab.'</option>';
			}
		}
		echo "$output";
		
	}	
	
	
	
}
