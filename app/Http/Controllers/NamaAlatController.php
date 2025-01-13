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

class NamaAlatController extends Controller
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
			$nama_alat = DB::table('tbl_nama_alat')
			->leftJoin('tbl_satuankerja', 'tbl_nama_alat.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_nama_alat.deleted_at', null)
			->where('tbl_nama_alat.id_satker', $idsatker)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();

			return view('nama_alat',['nama_alat' => $nama_alat, 'satker' => $satker]);
		}
		else
		{
			$nama_alat = DB::table('tbl_nama_alat')
			->leftJoin('tbl_satuankerja', 'tbl_nama_alat.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_nama_alat.deleted_at', null)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();

			return view('nama_alat',['nama_alat' => $nama_alat, 'satker' => $satker]);
		}

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? $request->id_satker : '';
		$nama_alat 		= !empty($request->nama_alat) ? $request->nama_alat : '';
		$save = '';

		$cek_nama_alat = DB::table('tbl_nama_alat')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_nama_alat) ? $cek_nama_alat->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			
			
				$data = array(
					'nama'		=> $nama,
					'nama_alat'			=> $nama_alat,
					'id_satker'		=> $id_satker,
				);
			

			if($id > 0){
				DB::table('tbl_nama_alat')->where('id',$id)->update($data);
				$save = $id;

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management nama_alat",
                    'nama_alaterangan' => "update nama_alat dengan id ".$id." : - ".$nama
                ];
                LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_nama_alat')->insert($data);

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management nama_alat",
                    'nama_alaterangan' => "menambah nama_alat : - ".$nama
                ];
                LogModel::create($data);

			}
		}

		// return redirect('nama_alat');	
		echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $nama_alat = DB::table('tbl_nama_alat')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management nama_alat",
            'nama_alaterangan' => "menghapus nama_alat dengan id : ".$id." - ".$nama_alat->nama
        ];
		
		$delete = DB::table('tbl_nama_alat')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}



}
