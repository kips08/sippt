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

class SimbolController extends Controller
{
    //
	public function __construct(){
        $this->middleware('auth');
    }
	public function index(){

		 $level = Session::get('_LEVEL_NAME');
		 $akses = Session::get('_AKSES');

		 $idsatker = Session::get('_KODESATKER');
		
		$simbol = DB::table('tbl_simbol')
		->where('tbl_simbol.deleted_at', null)
		->get();
		$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();

		return view('simbol',['simbol' => $simbol, 'satker' => $satker]);
		

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$simbol 		= !empty($request->simbol) ? $request->simbol : '';
		$save = '';

		$cek_simbol = DB::table('tbl_simbol')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_simbol) ? $cek_simbol->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			
			
				$data = array(
					'nama'		=> $nama,
					'simbol'			=> $simbol,
				);
			

			if($id > 0){
				DB::table('tbl_simbol')->where('id',$id)->update($data);
				$save = $id;

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management simbol surat",
                    'simbolerangan' => "update simbol surat dengan id ".$id." : - ".$nama
                ];
                LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_simbol')->insert($data);

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management simbol surat",
                    'simbolerangan' => "menambah simbol surat : - ".$nama
                ];
                LogModel::create($data);

			}
		}

		// return redirect('simbol');	
		echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $simbol = DB::table('tbl_simbol')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management simbol ",
            'simbolerangan' => "menghapus simbol  dengan id : ".$id." - ".$simbol->nama
        ];
		
		$delete = DB::table('tbl_simbol')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}



}
