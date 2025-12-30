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

class LogoController extends Controller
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
			$logo = DB::table('tbl_logo')
			->leftJoin('tbl_satuankerja', 'tbl_logo.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_logo.deleted_at', null)
			->where('tbl_logo.id_satker',$idsatker)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();

			return view('logo',['logo' => $logo, 'satker' => $satker]);
		}
		else
		{
			$logo = DB::table('tbl_logo')
			->leftJoin('tbl_satuankerja', 'tbl_logo.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_logo.deleted_at', null)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();

			return view('logo',['logo' => $logo, 'satker' => $satker]);
		}

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? (int)$request->id_satker : '';
		$logo 		= !empty($request->logo) ? $request->logo : '';
		$save = '';

		$cek_logo = DB::table('tbl_logo')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_logo) ? $cek_logo->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			

			$uploadedFile = $request->file('logo');
			if($uploadedFile){

				// $destinationPath = 'public/logo';
                $destinationPath = 'logo';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$filename = time().$id_pengajuan.'.'.$ext;
				$uploadedFile->move($destinationPath,$filename);

				$data = array(
					'nama'		=> $nama,
					'logo'			=> $filename,
					'id_satker'		=> $id_satker,
				);
			}else{
				$data = array(
					'nama'		=> $nama,
					'id_satker'		=> $id_satker,
				);
			}

			if($id > 0){
				DB::table('tbl_logo')->where('id',$id)->update($data);
				$save = $id;

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management logo surat",
                    'logoerangan' => "update logo surat dengan id ".$id." : - ".$nama
                ];
                LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_logo')->insert($data);

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management logo surat",
                    'logoerangan' => "menambah logo surat : - ".$nama
                ];
                LogModel::create($data);

			}
		}

		return redirect('logos');	
		// echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $logo = DB::table('tbl_logo')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management logo surat",
            'logoerangan' => "menghapus logo surat dengan id : ".$id." - ".$logo->nama
        ];
		
		$delete = DB::table('tbl_logo')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}



}
