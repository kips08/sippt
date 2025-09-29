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

class IsiSuratController extends Controller
{
    //
	public function __construct(){
        $this->middleware('auth');
    }
	public function index(){

		 $level = Session::get('_LEVEL_NAME');
		 $akses = Session::get('_AKSES');

		 $idsatker = Session::get('_KODESATKER');
		 if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' )
		 {
			$isi = DB::table('tbl_isi_surat')
			->leftJoin('tbl_satuankerja', 'tbl_isi_surat.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_isi_surat.deleted_at', null)
			->where('tbl_isi_surat.id_satker',$idsatker)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();

			return view('isi_surat',['isi' => $isi, 'satker' => $satker]);
		}
		else
		{
			$isi = DB::table('tbl_isi_surat')
			->leftJoin('tbl_satuankerja', 'tbl_isi_surat.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_isi_surat.deleted_at', null)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();

			return view('isi_surat',['isi' => $isi, 'satker' => $satker]);
		}

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? (int)$request->id_satker : '';
		$isi 		= !empty($request->isi) ? $request->isi : '';
		$save = '';

		$cek_nama = DB::table('tbl_isi_surat')
				->where('nama', '=', $nama)
				->where('id_satker', '=', $id_satker)
				->first();
		if(empty($cek_isi)){
			$cek_isi = DB::table('tbl_isi_surat')
				->where('id', '=', $id)
				->first();
			$_id = !empty($cek_isi) ? $cek_isi->id : 0;
			if((int)$_id > 0 && (int) $id != $_id){
				$save = 'taken';
			}else{

				$data = array();
				

				$data = array(
						'nama'		=> $nama,
						'isi'			=> $isi,
						'id_satker'		=> $id_satker, 
					);

				if($id > 0){
					DB::table('tbl_isi_surat')->where('id',$id)->update($data);
					$save = $id;

					//buat log
					$user = Auth::user();
					$idsatker = Session::get('_ID_SATKER');
					$data = [
						'user_name' => $user->username,
						'id_satker' => $idsatker,
						'tanggal' => date("Y-m-d H:i:s"),
						'activity' => "Management isi surat",
						'isierangan' => "update isi surat dengan id ".$id." : - ".$nama
					];
					LogModel::create($data);

				}else{
					$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
					$save = DB::table('tbl_isi_surat')->insert($data);

					//buat log
					$user = Auth::user();
					$idsatker = Session::get('_ID_SATKER');
					$data = [
						'user_name' => $user->username,
						'id_satker' => $idsatker,
						'tanggal' => date("Y-m-d H:i:s"),
						'activity' => "Management isi surat",
						'isierangan' => "menambah isi surat : - ".$nama
					];
					LogModel::create($data);

				}
			}
		}

		return redirect('isi_surat');	
		// echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $isi_surat = DB::table('tbl_isi_surat')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management isi surat",
            'isierangan' => "menghapus isi surat dengan id : ".$id." - ".$isi_surat->nama
        ];
		
		$delete = DB::table('tbl_isi_surat')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}

	public function getList(Request $request)
	{
		$idsatker = Session::get('_ID_SATKER');
		$data = DB::table('tbl_isi_surat');

		$data->where('id_satker', $idsatker);

		$data = $data->get();

		return response()->json(['data' => $data]);
	}


}
