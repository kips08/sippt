<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;

class OrganisasiController extends Controller
{
    //
	
	public function index(){
		if(Session::get('_PELANGGAN') > 0){	
			$organisasi = DB::table('tbl_organisasi')->where('tbl_organisasi.deleted_at', null)->get();
			return view('organisasi',['organisasi' => $organisasi]);		
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}
	
	
	public function simpan(Request $request){		
		$id_organisasi = !empty($request->id_organisasi) ? (int)$request->id_organisasi : 0;
		$kode_organisasi = !empty($request->kode_organisasi) ? strtoupper($request->kode_organisasi) : '';
		$nama_organisasi = !empty($request->nama_organisasi) ? $request->nama_organisasi : '';		
		$save = '';		
		$cek_param = DB::table('tbl_organisasi')
			->where('deleted_at', '=', null)
			->where('kode_organisasi', '=', $kode_organisasi)
			->first();
		$_id_param = !empty($cek_param) ? $cek_param->id_organisasi : 0;
		if((int)$_id_param > 0 && (int) $id_organisasi != $_id_param){
			$save = 'taken';
		}else{
		
			$data = array();			
			$data = array(			
				'kode_organisasi'	=> strtoupper($kode_organisasi),
				'nama_organisasi'	=> $nama_organisasi
			);
			
			if($id_organisasi > 0){
				DB::table('tbl_organisasi')->where('id_organisasi',$id_organisasi)->update($data);
				$save = $id_organisasi;
			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_organisasi')->insert($data);
			}
		}
		
		echo $save;
	}
	
	public function del(Request $request){	
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(			
			'deleted_at'	=> date('Y-m-d H:i:s')		
		);
		echo DB::table('tbl_organisasi')->where('id_organisasi',$id_user)->update($data);		
	}	
	
	
	
}
