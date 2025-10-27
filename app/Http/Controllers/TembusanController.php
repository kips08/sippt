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

class TembusanController extends Controller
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
			$tembusan = DB::table('tbl_tembusan')
			->leftJoin('tbl_satuankerja', 'tbl_tembusan.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_tembusan.deleted_at', null)
			->where('tbl_tembusan.id_satker', $idsatker)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();

			return view('tembusan',['tembusan' => $tembusan, 'satker' => $satker]);
		}
		else
		{
			$tembusan = DB::table('tbl_tembusan')
			->leftJoin('tbl_satuankerja', 'tbl_tembusan.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_tembusan.deleted_at', null)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();

			return view('tembusan',['tembusan' => $tembusan, 'satker' => $satker]);
		}

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? $request->id_satker : '';
		$tembusan_1 		= !empty($request->tembusan_1) ? $request->tembusan_1 : '';
		$tembusan_2 		= !empty($request->tembusan_2) ? $request->tembusan_2 : '';
		$save = '';

		$cek_tembusan = DB::table('tbl_tembusan')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_tembusan) ? $cek_tembusan->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			
			
				$data = array(
					'nama'		=> $nama,
					'tembusan_1'			=> $tembusan_1,
					'tembusan_2'			=> $tembusan_2,
					'id_satker'		=> $id_satker,
				);
			

			if($id > 0){
				DB::table('tbl_tembusan')->where('id',$id)->update($data);
				$save = $id;

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management tembusan surat",
                    'tembusanerangan' => "update tembusan surat dengan id ".$id." : - ".$nama
                ];
                LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_tembusan')->insert($data);

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management tembusan surat",
                    'tembusanerangan' => "menambah tembusan surat : - ".$nama
                ];
                LogModel::create($data);

			}
		}

		// return redirect('tembusan');	
		echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $tembusan_surat = DB::table('tbl_tembusan')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management tembusan surat",
            'tembusanerangan' => "menghapus tembusan surat dengan id : ".$id." - ".$tembusan_surat->nama
        ];
		
		$delete = DB::table('tbl_tembusan')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}

	

	public function getList(Request $request)
	{
		$idsatker = Session::get('_ID_SATKER');
		$data = DB::table('tbl_tembusan');

		$data->where('id_satker', $idsatker);

		$data = $data->get();

		return response()->json(['data' => $data]);
	}

}
