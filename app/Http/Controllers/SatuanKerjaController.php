<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;

class SatuanKerjaController extends Controller
{
    //

	public function index(){
		if(Session::get('_SATKER') > 0){
			$select = array('tbl_satuankerja.*');
			$satker = DB::table('tbl_satuankerja')->select($select)->where('tbl_satuankerja.deleted_at', null)->get();
			$negara = DB::table('tbl_negara')->where('deleted_at', null)->orderBy('created_at', 'ASC')->get();
			//dd($satker);
			return view('satuankerja',['satker' => $satker,'negara' => $negara]);
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}


	public function simpan(Request $request){
		$id_satker = !empty($request->id_satker) ? (int)$request->id_satker : 0;
        $nama_satker = !empty($request->nama_satker) ? $request->nama_satker : '';
		$alamat = !empty($request->alamat) ? $request->alamat : '';
        $singkatan = !empty($request->singkatan) ? $request->singkatan : '';
		$kode_satker = !empty($request->kode_satker) ? strtoupper($request->kode_satker) : '';
		$kan = !empty($request->kan) ? strtoupper($request->kan) : '';
		$negara = !empty($request->negara) ? strtoupper($request->negara) : '';
		$provinsi = !empty($request->provinsi) ? strtoupper($request->provinsi) : '';
		$kabupaten = !empty($request->kabupaten) ? strtoupper($request->kabupaten) : '';
		$survey = !empty($request->survey) ? strtoupper($request->survey) : '';
		$keuangan = !empty($request->keuangan) ? strtoupper($request->keuangan) : '';
		$save = 0;
		$data = array();

		$cek_satker = DB::table('tbl_satuankerja')
			->where('deleted_at', '=', null)
			->where('kode_satker', '=', $kode_satker)
			->first();
		$_id_satker = !empty($cek_satker) ? $cek_satker->id_satker : 0;
		if((int)$_id_satker > 0 && (int) $id_satker != $_id_satker){
			$save = 'taken';
		}else{
			$data = array(
				'id_satker'		=> $id_satker,
				'nama_satker'	=> $nama_satker,
				'alamat'	=> $alamat,
                'kode_satker'	=> $kode_satker,
                'singkatan'	=> $singkatan,
				'kan'	=> $kan,
				'id_negara'	=> $negara,
				'id_provinsi'	=> $provinsi,
				'id_kabupaten'	=> $kabupaten,
				'survey'	=> $survey,
				'keuangan'	=> $keuangan,
			);
			if($id_satker > 0){
				DB::table('tbl_satuankerja')->where('id_satker',$id_satker)->update($data);
				$save = $id_satker;
			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_satuankerja')->insert($data);
			}
		}
		echo $save;
	}

	public function update_survey(Request $request){
		$id_satker = Session::get('_ID_SATKER');
        $survey = !empty($request->survey) ? $request->survey : '';
		$save = 0;
		$data = array();
		
		$cek_satker = DB::table('tbl_satuankerja')
			->where('deleted_at', '=', null)
			->where('id_satker', '=', $id_satker)
			->first();
		$_id_satker = !empty($cek_satker) ? $cek_satker->id_satker : 0;
		if((int)$_id_satker > 0 && (int) $id_satker != $_id_satker){
			return redirect()->back();
		}else{
			$data = array(
				'survey'	=> $survey,
			);
			if($id_satker > 0){
				DB::table('tbl_satuankerja')->where('id_satker',$id_satker)->update($data);
				$save = $id_satker;
			}
		}
		return redirect()->back();
	}

	public function del(Request $request){
		$id_satker = !empty($request->id_satker) ? (int)$request->id_satker : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_satuankerja')->where('id_satker',$id_satker)->update($data);
	}



}
