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

class JudulController extends Controller
{
	public function __construct(){
        $this->middleware('auth');
    }
	public function index(){

		 $level = Session::get('_LEVEL_NAME');
		 $akses = Session::get('_AKSES');
		 $idsatker = Session::get('_KODESATKER');
		 if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' )
		 {
			$judul = DB::table('tbl_judul')
			->leftJoin('tbl_satuankerja', 'tbl_judul.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_judul.deleted_at', null)
			->where('tbl_judul.id_satker',$idsatker)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();
		
			return view('judul',['judul' => $judul, 'satker' => $satker]);
		}
		else
		{
			$judul = DB::table('tbl_judul')
			->leftJoin('tbl_satuankerja', 'tbl_judul.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_judul.deleted_at', null)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();

			return view('judul',['judul' => $judul, 'satker' => $satker]);
		}

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? (int)$request->id_satker : '';
		$judul 		= !empty($request->judul) ? $request->judul : '';
		$sub_judul 		= !empty($request->sub_judul) ? $request->sub_judul : '';
		$save = '';

		
		$cek_judul = DB::table('tbl_judul')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_judul) ? $cek_judul->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			
			$data = array(
				'nama'			=> $nama,
				'judul'			=> $judul,
				'sub_judul'		=> $sub_judul,
				'id_satker'		=> $id_satker,
			);
			
			if($id > 0){
				DB::table('tbl_judul')->where('id',$id)->update($data);
				$save = $id;

				//buat log
				$user = Auth::user();
				$idsatker = Session::get('_ID_SATKER');
				$data = [
					'user_name' => $user->username,
					'id_satker' => $idsatker,
					'tanggal' => date("Y-m-d H:i:s"),
					'activity' => "Management judul",
					'koperangan' => "update judul dengan id ".$id." : - ".$nama
				];
				LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_judul')->insert($data);

				//buat log
				$user = Auth::user();
				$idsatker = Session::get('_ID_SATKER');
				$data = [
					'user_name' => $user->username,
					'id_satker' => $idsatker,
					'tanggal' => date("Y-m-d H:i:s"),
					'activity' => "Management judul",
					'koperangan' => "menambah judul : - ".$nama
				];
				LogModel::create($data);

			}
		}
		

		return redirect('judul');	
		// echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $judul = DB::table('tbl_judul')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management judul",
            'koperangan' => "menghapus judul dengan id : ".$id." - ".$judul->nama
        ];
		
		$delete = DB::table('tbl_judul')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}



}
