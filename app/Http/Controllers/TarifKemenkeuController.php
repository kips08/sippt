<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;

class TarifKemenkeuController extends Controller
{
    //
	
	public function index(){
		if(Session::get('_PELANGGAN') > 0){	
			$tarif = DB::table('tbl_tarif_kemenkeu')->where('tbl_tarif_kemenkeu.deleted_at', null)->get();
			return view('tarif',['tarif' => $tarif]);		
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}
	
	
	public function simpan(Request $request){		
		$id_tarif = !empty($request->id_tarif) ? (int)$request->id_tarif : 0;
		$kode_level = !empty($request->kode_level) ? strtoupper($request->kode_level) : '';
		$satuan = !empty($request->satuan) ? $request->satuan : '';		
		$ket = !empty($request->ket) ? $request->ket : '';		
		$jml_tarif = !empty($request->jml_tarif) ? str_replace('.','',$request->jml_tarif) : '';		
		$save = '';		
		$data = array();			
		$data = array(			
			'kode_level'	=> $kode_level,
			'satuan'		=> $satuan,
			'jml_tarif'		=> $jml_tarif,
			'uraian'		=> $ket
		);
			
		if($id_tarif > 0){
			DB::table('tbl_tarif_kemenkeu')->where('id_tarif',$id_tarif)->update($data);
			$save = $id_tarif;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
			$save = DB::table('tbl_tarif_kemenkeu')->insert($data);
		}
		
		echo $save;
	}
	
	public function del(Request $request){	
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(			
			'deleted_at'	=> date('Y-m-d H:i:s')		
		);
		echo DB::table('tbl_tarif_kemenkeu')->where('id_tarif',$id_user)->update($data);		
	}	
	
	
	
}
