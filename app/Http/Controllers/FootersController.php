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

class FootersController extends Controller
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
			$footer = DB::table('tbl_footer')
			->leftJoin('tbl_satuankerja', 'tbl_footer.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_footer.deleted_at', null)
			->where('tbl_footer.id_satker',$idsatker)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();

			return view('footer',['footers' => $footer, 'satker' => $satker]);
		}
		else
		{
			$footer = DB::table('tbl_footer')
			->leftJoin('tbl_satuankerja', 'tbl_footer.id_satker', '=', 'tbl_satuankerja.id_satker')
			->where('tbl_footer.deleted_at', null)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();

			return view('footer',['footers' => $footer, 'satker' => $satker]);
		}

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? (int)$request->id_satker : '';
		$footer 		= !empty($request->footer) ? $request->footer : '';
		$save = '';

		$cek_footer = DB::table('tbl_footer')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_footer) ? $cek_footer->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			

			$uploadedFile = $request->file('footer');
			if($uploadedFile){

				// $destinationPath = 'public/footer';
                $destinationPath = 'footer';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$filename = time().$id_pengajuan.'.'.$ext;
				$uploadedFile->move($destinationPath,$filename);

				$data = array(
					'nama'		=> $nama,
					'footer'			=> $filename,
					'id_satker'		=> $id_satker,
				);
			}else{
				$data = array(
					'nama'		=> $nama,
					'id_satker'		=> $id_satker,
				);
			}

			if($id > 0){
				DB::table('tbl_footer')->where('id',$id)->update($data);
				$save = $id;

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management footer surat",
                    'footererangan' => "update footer surat dengan id ".$id." : - ".$nama
                ];
                LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_footer')->insert($data);

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management footer surat",
                    'footererangan' => "menambah footer surat : - ".$nama
                ];
                LogModel::create($data);

			}
		}

		return redirect('footers');	
		// echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $footer = DB::table('tbl_footer')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management footer surat",
            'footererangan' => "menghapus footer surat dengan id : ".$id." - ".$footer->nama
        ];
		
		$delete = DB::table('tbl_footer')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}



}
