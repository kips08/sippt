<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;

class PelangganController extends Controller
{
    //

	public function index(){
		if(Session::get('_PELANGGAN') > 0){
			$pelanggan = DB::table('tbl_pelanggan')->where('deleted_at','=', null)->orderBy('id_pelanggan', 'ASC')->get();
			$jns_pelanggan = DB::table('tbl_jenis_pelanggan')->where('deleted_at', null)->get();
			return view('pelanggan',['pelanggan' => $pelanggan,'jns_pelanggan'=>$jns_pelanggan]);
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}


	public function simpan(Request $request){
		$id_pelanggan = !empty($request->id_pelanggan) ? (int)$request->id_pelanggan : 0;
		$kode_pelanggan = !empty($request->kp) ? strtoupper($request->kp) : '';
		$nama_pelanggan = !empty($request->nama_pelanggan) ? $request->nama_pelanggan : '';
		$email = !empty($request->email) ? $request->email : '';
		$hp = !empty($request->hp) ? $request->hp : '';
		$alamat = !empty($request->alamat) ? $request->alamat : '';
		$jp = !empty($request->jp) ? $request->jp : '';
		$save = '';

		$cek_pelanggan = DB::table('tbl_pelanggan')
			->where('deleted_at', '=', null)
			->where('kode_pelanggan', '=', $kode_pelanggan)
			->first();
		$_id_pelanggan = !empty($cek_pelanggan) ? $cek_pelanggan->id_pelanggan : 0;
		if((int)$_id_pelanggan > 0 && (int) $id_pelanggan != $_id_pelanggan){
			$save = 'taken';
		}else{

			$data = array();
			$data = array(
				'kode_pelanggan'	=> strtoupper($kode_pelanggan),
				'nama_pelanggan'	=> $nama_pelanggan,
				'emails'			=> $email,
				'hp'				=> $hp,
				'alamat'			=> $alamat,
				'jp'				=> $jp
			);

			if($id_pelanggan > 0){
				DB::table('tbl_pelanggan')->where('id_pelanggan',$id_pelanggan)->update($data);
				$save = $id_pelanggan;
			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_pelanggan')->insert($data);
			}
		}

		echo $save;
	}

	public function del(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_pelanggan')->where('id_pelanggan',$id_user)->update($data);
	}



}
