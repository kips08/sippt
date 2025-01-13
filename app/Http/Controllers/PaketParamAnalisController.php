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

class PaketParamAnalisController extends Controller
{
    //
	public function __construct(){
        $this->middleware('auth');
    }
	public function index(){

		 $level = Session::get('_LEVEL_NAME');
		 $akses = Session::get('_AKSES');

		 $idsatker = Session::get('_KODESATKER');
		 $simbol = DB::table('tbl_simbol')->get();
		 $kategori_peraturan = DB::table('t_simponi')
								 ->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								 ->get();
		 if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' )
		 {
			$paket = DB::table('tbl_paket_param_analis')
			->select('tbl_paket_param_analis.*','tbl_satuankerja.nama_satker','t_simponi.ALIAS','t_simponi.kode_peraturan')
			->leftJoin('tbl_satuankerja', 'tbl_paket_param_analis.id_satker', '=', 'tbl_satuankerja.id_satker')
			->leftJoin('t_simponi', 'tbl_paket_param_analis.param', '=', 't_simponi.id')
			->where('tbl_paket_param_analis.deleted_at', null)
			->where('tbl_paket_param_analis.id_satker', $idsatker)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();
			

			return view('paket_param_analis',['paket' => $paket, 'simbol' => $simbol, 'satker' => $satker,'kategori_peraturan' => $kategori_peraturan]);
		}
		else
		{
			$paket = DB::table('tbl_paket_param_analis')
			->select('tbl_paket_param_analis.*','tbl_satuankerja.nama_satker','t_simponi.ALIAS')
			->leftJoin('tbl_satuankerja', 'tbl_paket_param_analis.id_satker', '=', 'tbl_satuankerja.id_satker')
			->leftJoin('t_simponi', 'tbl_paket_param_analis.param', '=', 't_simponi.id')
			->where('tbl_paket_param_analis.deleted_at', null)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();

			return view('paket_param_analis',['paket' => $paket, 'simbol' => $simbol, 'satker' => $satker,'kategori_peraturan' => $kategori_peraturan]);
		}

	}

	public function simpan(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? $request->id_satker : '';
		$param 		= !empty($request->parameter) ? $request->parameter : '';
		$keterangan 		= !empty($request->keterangan) ? $request->keterangan : '';
		$save = '';

		$tampung = explode("Þ",$keterangan);
		array_pop($tampung);
		
		$cek_paket = DB::table('tbl_paket_param_analis')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_paket) ? $cek_paket->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			
			
				$data = array(
					'nama'			=> $nama,
					'param'			=> $param,
					'id_satker'		=> $id_satker,
					'keterangan'	=> json_encode($tampung)
				);
			

			if($id > 0){
				DB::table('tbl_paket_param_analis')->where('id',$id)->update($data);
				$save = $id;

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management paket param",
                    'keterangan' => "update paket param dengan id ".$id." : - ".$nama
                ];
                LogModel::create($data);

			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_paket_param_analis')->insert($data);

                //buat log
                $user = Auth::user();
                $idsatker = Session::get('_ID_SATKER');
                $data = [
                    'user_name' => $user->username,
                    'id_satker' => $idsatker,
                    'tanggal' => date("Y-m-d H:i:s"),
                    'activity' => "Management paket param",
                    'keterangan' => "menambah paket param : - ".$nama
                ];
                LogModel::create($data);

			}
		}

		// return redirect('footnote');	
		echo $save;
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $paket = DB::table('tbl_paket_param_analis')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management paket param",
            'keterangan' => "menghapus paket param dengan id : ".$id." - ".$paket->nama
        ];
		
		$delete = DB::table('tbl_paket_param_analis')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}



}
