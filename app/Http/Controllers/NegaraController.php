<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;

class NegaraController extends Controller
{
    //

	public function index(){
		// if(Session::get('_AREA') > 0){
			$negara = DB::table('tbl_negara')->where('deleted_at', null)->get();
			return view('negara',['negara' => $negara]);
		// }else{
		// 	// return response()->json(['error' => 'Unauthenticated.'], 401);
		// 	return abort(401);
		// }
	}

	public function indexs(){
		if(Session::get('_AREA') > 0){

			$users = DB::table('nama_negara')->select('')->where('nama_negara.deleted_at', null)->join('level', 'users.level', '=', 'level.id')->get();
			$level = DB::table('level')->where('level.deleted_at', null)->get();
			return view('user',['users' => $users,'level' => $level]);
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}

	public function simpan(Request $request){
		$id_negara = !empty($request->id_negara) ? (int)$request->id_negara : 0;
		$kode_negara = !empty($request->kode_negara) ? strtoupper($request->kode_negara) : '';
		$nama_negara = !empty($request->negara) ? $request->negara : '';
		$save = '';

		$cek_negara = DB::table('tbl_negara')
			->where('deleted_at', '=', null)
			->where('ID', '=', $kode_negara)
			->first();
		$_id_negara = !empty($cek_negara) ? $cek_negara->ID : 0;
		if((int)$_id_negara > 0 && (int) $id_negara != $_id_negara){
			$save = 'taken';
		}else{

			$data = array();
			$data = array(
				'ID'		=> strtoupper($kode_negara),
				'nama_negara'		=> $nama_negara
			);

			if($id_negara > 0){
				DB::table('tbl_negara')->where('ID',$id_negara)->update($data);
				$save = $id_negara;
			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_negara')->insert($data);
			}
		}

		echo $save;
	}

	public function del(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_negara')->where('ID',$id_user)->update($data);
	}

	public function provinsi($id=0){
		$provinsi = '';
		$negara = '';
		// if(Session::get('_AREA') > 0){
			// if($id > 0){
				$provinsi = DB::table('tbl_provinsi')->where([['deleted_at', null],['id_negara', 62],])->get();
				$negara = DB::table('tbl_negara')->where([['deleted_at', null],['ID', 62],])->first();
			// }
			return view('provinsi',['provinsi' => $provinsi,'negara'=>$negara]);
		// }else{
		// 	return abort(401);
		// }
  	}

	public function simpan_provinsi(Request $request){
		$id_provinsi = !empty($request->id_provinsi) ? (int)$request->id_provinsi : 0;
		$id_negara = !empty($request->id_negara) ? (int)$request->id_negara : 0;
		$kode_provinsi = !empty($request->kode_provinsi) ? strtoupper($request->kode_provinsi) : '';
		$nama_provinsi = !empty($request->provinsi) ? $request->provinsi : '';
		$save = 0;
		$cek_provinsi = DB::table('tbl_provinsi')
			->where('deleted_at', '=', null)
			->where('kode_provinsi', '=', $kode_provinsi)
			->first();
        $_id_provinsi = !empty($cek_provinsi) ? $cek_provinsi->id_provinsi : 0;
		if((int)$_id_provinsi > 0 && (int) $id_provinsi != $_id_provinsi){
			$save = 'taken';
		}else{
			$data = array();
			$data = array(
				'kode_provinsi'		=> strtoupper($kode_provinsi),
				'nama_provinsi'		=> $nama_provinsi
			);
			if($id_provinsi > 0){
				DB::table('tbl_provinsi')->where('ID',$id_provinsi)->update($data);
				$save = $id_provinsi;
			}else{
				$data += array('id_negara'=>$id_negara,'created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_provinsi')->insert($data);
			}
		}
		echo $save;
	}

	public function del_provinsi(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_provinsi')->where('ID',$id_user)->update($data);
	}

	public function kab($id=0){
		$provinsi = '';
		$kabupaten = '';
		$negara = '';

		// if(Session::get('_AREA') > 0){
			// if($id > 0){
				$provinsi = DB::table('tbl_provinsi')->where([['deleted_at', null]])->first();
				//dd($id);
				//dd($provinsi->id_negara);
				$negara = DB::table('tbl_negara')->where([['deleted_at', null]])->first();
				$kabupaten = DB::table('tbl_kabupaten')->leftJoin('tbl_provinsi','tbl_kabupaten.id_provinsi','=','tbl_provinsi.kode_provinsi')->where([['tbl_kabupaten.deleted_at', null]])->get();
			// }
			return view('kabupaten',['provinsi' => $provinsi,'kabupaten'=>$kabupaten,'negara'=>$negara]);
		// }else{
		// 	return abort(401);
		// }
  	}

	public function simpan_kabupaten(Request $request){
		$id_provinsi = !empty($request->id_provinsi) ? (int)$request->id_provinsi : 0;
		$id_kabupaten = !empty($request->id_kabupaten) ? (int)$request->id_kabupaten : 0;
		$kode_kabupaten = !empty($request->kode_kabupaten) ? strtoupper($request->kode_kabupaten) : '';
		$nama_kabupaten= !empty($request->kabupaten) ? $request->kabupaten : '';
		$lat = !empty($request->lat) ? strtoupper($request->lat) : '';
		$long= !empty($request->long) ? $request->long : '';
		$save = 0;
		$cek_kabupaten = DB::table('tbl_kabupaten')
			->where('deleted_at', '=', null)
			->where('kode_kabupaten', '=', $kode_kabupaten)
			->first();
		$_id_kabupaten = !empty($cek_kabupaten) ? $cek_kabupaten->id_kabupaten : 0;
		if((int)$_id_kabupaten > 0 && (int) $id_kabupaten != $_id_kabupaten){
			$save = 'taken';
		}else{
			$data = array();
			$data = array(
				'kode_kabupaten'		=> strtoupper($kode_kabupaten),
				'nama_kabupaten'		=> $nama_kabupaten,
				'lat'					=> $lat,
				'long'					=> $long
			);
			if($id_kabupaten > 0){
				DB::table('tbl_kabupaten')->where('ID',$id_kabupaten)->update($data);
				$save = $id_kabupaten;
			}else{
				$data += array('id_provinsi'=>$id_provinsi,'created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_kabupaten')->insert($data);
			}
			echo $save;
		}
	}

	public function del_kabupaten(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_kabupaten')->where('ID',$id_user)->update($data);
	}

}
