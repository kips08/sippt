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

class TtdController extends Controller
{
    //
	public function __construct(){
        $this->middleware('auth');
    }
	public function index(){

		 $level = Session::get('_LEVEL_NAME');
		 $akses = Session::get('_AKSES');

		 $idsatker = Session::get('_KODESATKER');
		 if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
		 {
			$ttd = DB::table('tbl_ttd')
				->leftJoin('tbl_satuankerja', 'tbl_ttd.id_satker', '=', 'tbl_satuankerja.id_satker')
				->where('tbl_ttd.deleted_at', null)
				->where('tbl_ttd.id_satker', $idsatker)
				->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();
			$select		= array('users.*','tbl_level.nama_level','users.nik as niks');
			$users 	= DB::table('users')->select($select)->where('users.deleted_at', null)
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $idsatker)
				->whereRaw("SUBSTRING(nama_level,1,9) <> 'Pelanggan'")
				->get();

			return view('ttd',['ttd' => $ttd, 'satker' => $satker, 'users' => $users]);
		}
		else
		{
			$ttd = DB::table('tbl_ttd')
				->leftJoin('tbl_satuankerja', 'tbl_ttd.id_satker', '=', 'tbl_satuankerja.id_satker')
				->where('tbl_ttd.deleted_at', null)
				->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();
			$select		= array('users.*','tbl_level.nama_level','users.nik as niks');
			$users 	= DB::table('users')->select($select)->where('users.deleted_at', null)
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->whereRaw("SUBSTRING(nama_level,1,9) <> 'Pelanggan'")
				->get();

			return view('ttd',['ttd' => $ttd, 'satker' => $satker, 'users' => $users]);
		}

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		// $nip 	= !empty($request->nip) ? $request->nip : '';
		$id_satker 	= !empty($request->id_satker) ? $request->id_satker : '';
		$jabatan 	= !empty($request->jabatan) ? $request->jabatan : '';
		$jabatan_inggris 	= !empty($request->jabatan_inggris) ? $request->jabatan_inggris : '';
		$user_id 	= !empty($request->user_id) ? $request->user_id : '';
		
		$ttd_tampung 		= !empty($request->ttd) ? $request->ttd : '';
		$save = '';
		$ttd = str_replace("image/octet-stream","image/png",$ttd_tampung);

		$cek_ttd = DB::table('tbl_ttd')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_ttd) ? $cek_ttd->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			
			if($ttd_tampung){
				$data = array(
					'nama'		=> $nama,
					// 'nip'		=> $nip,
					'ttd'			=> $ttd,
					'id_satker'		=> $id_satker,
					'jabatan'		=> $jabatan,
					'jabatan_inggris'		=> $jabatan_inggris,
					'user_id'		=> $user_id,
				);
			}else{
				$data = array(
					'nama'		=> $nama,
					// 'nip'		=> $nip,
					'id_satker'		=> $id_satker,
					'jabatan'		=> $jabatan,
					'jabatan_inggris'		=> $jabatan_inggris,
					'user_id'		=> $user_id,
				);
			}

			if($id > 0){
				DB::table('tbl_ttd')->where('id',$id)->update($data);
				$save = $id;

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management ttd surat",
                    'ttderangan' => "update ttd surat dengan id ".$id." : - ".$nama
                ];
                LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_ttd')->insert($data);

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management ttd surat",
                    'ttderangan' => "menambah ttd surat : - ".$nama
                ];
                LogModel::create($data);

			}
		}

		// return redirect('ttd');	
		echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $ttd_surat = DB::table('tbl_ttd')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management ttd surat",
            'ttderangan' => "menghapus ttd surat dengan id : ".$id." - ".$ttd_surat->nama
        ];
		
		$delete = DB::table('tbl_ttd')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}

	

	public function getList(Request $request)
	{
		$idsatker = Session::get('_ID_SATKER');
		$data = DB::table('tbl_ttd');

		$data->where('id_satker', $idsatker);

		$data = $data->get();

		return response()->json(['data' => $data]);
	}

}
