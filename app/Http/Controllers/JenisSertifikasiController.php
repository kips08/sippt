<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;

class JenisSertifikasiController extends Controller
{
    //
	
	public function index(){			
		if(Session::get('_JP') > 0){			
			$jns_pelanggan = DB::table('tbl_jenis_pelanggan')->where('deleted_at', null)->get();			
			return view('jnis_sertifikasi',['jns_pelanggan' => $jns_pelanggan]);
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}
	
	public function add($id=0){
		$level = '';
		if($id > 0){
			$level = DB::table('level')->where('level.id', $id)->first();
		}		
		return view('level_frm',['level' => $level]);
       
  	}
	
	public function simpan(Request $request){		
		$id_jp = !empty($request->id_jp) ? (int)$request->id_jp : 0;
		$nama_jp = !empty($request->jp) ? $request->jp : '';
		$kode_jp = !empty($request->kjp) ? strtoupper($request->kjp) : '';
		$diskon = !empty($request->diskon) ? strtoupper($request->diskon) : '';
		$save = 0;
		$cek_jp = DB::table('tbl_jenis_pelanggan')
			->where('deleted_at', '=', null)
			->where('kode_jp', '=', $kode_jp)
			->first();
		$_id_jp = !empty($cek_jp) ? $cek_jp->id_jp : 0;	
		$data = array();
		if((int)$_id_jp > 0 && (int) $id_jp != $_id_jp){
			$save = 'taken';
		}else{	
			$data = array(			
				'id_jp'		=> $id_jp,
				'nama_jp'	=> $nama_jp,
				'diskon'	=> $diskon,				
				'kode_jp'	=> $kode_jp			
			);			
			if($id_jp > 0){
				DB::table('tbl_jenis_pelanggan')->where('id_jp',$id_jp)->update($data);
				$save = $id_jp;
			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_jenis_pelanggan')->insert($data);
			}
		}
		echo $save;
	}
	
	public function del(Request $request){	
		$id_jp = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(			
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_jenis_pelanggan')->where('id_jp',$id_jp)->update($data);		
	}	
}
