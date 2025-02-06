<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;
use App\Models\Log as LogModel;

class LabController extends Controller
{
    //

	public function index(){

		 $level = Session::get('_LEVEL_NAME');
		 $akses = Session::get('_AKSES');

		 $satker = Session::get('_KODESATKER');


		if(Session::get('_LAB') > 0){
			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' )
			{
				$kondisi = ['tbl_laboratorium.deleted_at' => null, 'tbl_laboratorium.id_satker' => $satker];
				$kondisi2 = ['deleted_at' => null, 'id_satker' => $satker];
				$select = array('tbl_laboratorium.*', 'tbl_satuankerja.*', 'users.*');
				$lab = DB::table('tbl_laboratorium')->select($select)
				->where('tbl_laboratorium.deleted_at', null)
				->where($kondisi)
				//->Orwhere('tbl_laboratorium.id_satker', $satker)
				->leftJoin('tbl_satuankerja', 'tbl_laboratorium.id_satker', '=', 'tbl_satuankerja.id_satker')
				->leftJoin('users', 'tbl_laboratorium.id_koorlab', '=', 'users.id')
				->get();
				$koorlab = DB::table('users')
				->select('users.*','tbl_level.nama_level')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->whereRaw("
					(SUBSTRING(nama_level,1,8) = 'Penyelia' OR SUBSTRING(nama_level,1,30) = 'Manajer/Pengelola Laboratorium')
				")
				->where('tbl_level.id_satker', $satker)
				->get();
				//return $koorlab;
				$satker = DB::table('tbl_satuankerja')->where($kondisi2 )->get();

		    }
			else
			{
				$koorlab = DB::table('users')
				->select('users.*','tbl_level.nama_level')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->whereRaw("
					(SUBSTRING(nama_level,1,8) = 'Penyelia' OR SUBSTRING(nama_level,1,30) = 'Manajer/Pengelola Laboratorium')
				")->get();
				$select = array('tbl_laboratorium.*', 'tbl_satuankerja.*', 'users.*');
				$lab = DB::table('tbl_laboratorium')->select($select)
				->where('tbl_laboratorium.deleted_at', null)
				->leftJoin('tbl_satuankerja', 'tbl_laboratorium.id_satker', '=', 'tbl_satuankerja.id_satker')
				->join('users', 'tbl_laboratorium.id_koorlab', '=', 'users.id')
				->get();


				$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();
				//dd($lab);

			}


			return view('laboratorium',['lab' => $lab, 'satker' => $satker, 'koorlab'=>$koorlab]);
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}

	public function simpan(Request $request){
		$id_lab 	= !empty($request->id_lab) ? (int)$request->id_lab : 0;
		$kode_lab 	= !empty($request->kode_lab) ? strtoupper($request->kode_lab) : '';
		$nama_lab 	= !empty($request->nama_lab) ? $request->nama_lab : '';
		$id_satker 	= !empty($request->id_satker) ? (int)$request->id_satker : '';
		$koorlab 	= !empty($request->koorlab) ? (int)$request->koorlab : '';
		$ket 		= !empty($request->ket) ? $request->ket : '';
		$save = '';

		$cek_lab = DB::table('tbl_laboratorium')
			->where('kode_lab', '=', $kode_lab)
			->first();
		$_id_lab = !empty($cek_lab) ? $cek_lab->id_lab : 0;
		if((int)$_id_lab > 0 && (int) $id_lab != $_id_lab){
			$save = 'taken';
		}else{

			$data = array();
			$data = array(
				'kode_lab'		=> strtoupper($kode_lab),
				'nama_lab'		=> $nama_lab,
				'ket'			=> $ket,
				'id_satker'		=> $id_satker,
				'id_koorlab'	=> $koorlab,
			);

			if($id_lab > 0){
				DB::table('tbl_laboratorium')->where('id_lab',$id_lab)->update($data);
				$save = $id_lab;

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management Laboratorium",
                    'keterangan' => "update laboratorium dengan id ".$id_lab." : ".strtoupper($kode_lab)." - ".$nama_lab
                ];
                LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_laboratorium')->insert($data);

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management Laboratorium",
                    'keterangan' => "menambah laboratorium : ".strtoupper($kode_lab)." - ".$nama_lab
                ];
                LogModel::create($data);

			}
		}

		echo $save;
	}

	public function del(Request $request){

		$id_lab = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);

		$delete = DB::table('tbl_laboratorium')->where('id_lab',$id_lab)->update($data);

        //$laboratorium = DB::table('tbl_laboratorium')->where('id_lab',$id_lab)->first();
        //buat log

        $laboratorium = DB::table('tbl_laboratorium')->where('id_lab',$id_lab)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management Laboratorium",
            'keterangan' => "menghapus laboratorium dengan id : ".$id_lab." - ".$laboratorium->nama_lab
        ];
        LogModel::create($data);

        echo $delete;
	}



}
