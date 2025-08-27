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

class PaketParamController extends Controller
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
			$paket = DB::table('tbl_paket_param')
			->select('tbl_paket_param.*','tbl_satuankerja.nama_satker')
    		->selectRaw("
				case when tbl_paket_param.jns_tarif = 'PNBP' 
				THEN 
					(SELECT GROUP_CONCAT(ALIAS SEPARATOR ', ') 
					FROM tbl_paket_param_detail
					LEFT JOIN t_simponi ON t_simponi.kdtarif = tbl_paket_param_detail.kode_param 
						AND t_simponi.kode_peraturan = tbl_paket_param_detail.kode_peraturan					
					WHERE tbl_paket_param.id = tbl_paket_param_detail.id_paket
					)
				ELSE
					(SELECT GROUP_CONCAT(ALIAS SEPARATOR ', ') 
					FROM tbl_paket_param_detail
					LEFT JOIN t_tarif ON t_tarif.KDTARIF = tbl_paket_param_detail.kode_param 
						AND t_tarif.KODE_PP = tbl_paket_param_detail.kode_peraturan					
					WHERE tbl_paket_param.id = tbl_paket_param_detail.id_paket
					)
				END AS params
			")
			->leftJoin('tbl_satuankerja', 'tbl_paket_param.id_satker', '=', 'tbl_satuankerja.id_satker')			
			->where('tbl_paket_param.deleted_at', null)
			->where('tbl_paket_param.id_satker', $idsatker)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->where('id_satker',$idsatker)->get();
			$kategori_peraturan = DB::table('t_simponi')
									->selectRaw('DISTINCT kode_peraturan,no_peraturan')
									->get();
			

			return view('paket_param',['paket' => $paket, 'satker' => $satker,'kategori_peraturan' => $kategori_peraturan]);
		}
		else
		{
			$paket = DB::table('tbl_paket_param')
			->select('tbl_paket_param.*','tbl_satuankerja.nama_satker')
			->leftJoin('tbl_satuankerja', 'tbl_paket_param.id_satker', '=', 'tbl_satuankerja.id_satker')			
			->where('tbl_paket_param.deleted_at', null)
			->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at',null)->get();
			$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->get();

			return view('paket_param',['paket' => $paket, 'satker' => $satker,'kategori_peraturan' => $kategori_peraturan]);
		}

	}

	public function simpanPaket(Request $request){
		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$nama 	= !empty($request->nama) ? $request->nama : '';
		$id_satker 	= !empty($request->id_satker) ? $request->id_satker : '';
		// $idsatker = Session::get('_KODESATKER');
		$satker = DB::table('tbl_satuankerja')
			->select('tbl_satuankerja.*')
			->where('tbl_satuankerja.deleted_at', null)
			->where('tbl_satuankerja.id_satker', $id_satker)
			->first();
		$save = '';
		$tampung = explode("##",$param);
		// array_pop($tampung);
		foreach ($tampung as $key => $value) {
			$tampung[$key] = explode("Þ",$value)[0];
		}
		
		$cek_paket = DB::table('tbl_paket_param')
			->where('id', '=', $id)
			->first();
		$_id = !empty($cek_paket) ? $cek_paket->id : 0;
		if((int)$_id > 0 && (int) $id != $_id){
			$save = 'taken';
		}else{

			$data = array();
			
			
				$data = array(
					'nama'			=> $nama,
					'id_satker'		=> $id_satker,
					'jns_tarif'  	=> $satker->keuangan
				);
			

			if($id > 0){
				DB::table('tbl_paket_param')->where('id',$id)->update($data);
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
				$save = DB::table('tbl_paket_param')->insert($data);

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

		return redirect()->back()->with('success', 'Paket parameter berhasil disimpan.');
			
	}

	public function show($id){
		$idsatker = Session::get('_KODESATKER');
		$satker = DB::table('tbl_satuankerja')
			->select('tbl_satuankerja.*')
			->where('tbl_satuankerja.deleted_at', null)
			->where('tbl_satuankerja.id_satker', $idsatker)
			->first();


		$paket = DB::table('tbl_paket_param')
			->select('tbl_paket_param.*')		
			->where('tbl_paket_param.deleted_at', null)
			->where('tbl_paket_param.id', $id)
			->first();
		
		if($satker->keuangan == 'PNBP'){
			$detail = DB::table('tbl_paket_param_detail')
				->select('tbl_paket_param_detail.id','t_simponi.ALIAS','t_simponi.kode_peraturan','t_simponi.kdtarif', 't_simponi.tarif as harga')
				->join('t_simponi', function ($join) {
					$join->on('t_simponi.kdtarif', '=', 'tbl_paket_param_detail.kode_param')
						->whereColumn('t_simponi.kode_peraturan', 'tbl_paket_param_detail.kode_peraturan');
				})
				->where('tbl_paket_param_detail.id_paket', $id)
				->get();
			$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->get();
		}else{
			$detail = DB::table('tbl_paket_param_detail')
				->select('tbl_paket_param_detail.id','t_tarif.ALIAS','t_tarif.KODE_PP as kode_peraturan','t_tarif.KDTARIF as kdtarif', 't_tarif.JMLTARIF as harga')
				->join('t_tarif', function ($join) {
					$join->on('t_tarif.KDTARIF', '=', 'tbl_paket_param_detail.kode_param')
						->whereColumn('t_tarif.KODE_PP', 'tbl_paket_param_detail.kode_peraturan');
				})
				->where('tbl_paket_param_detail.id_paket', $id)
				->get();
			$kategori_peraturan = DB::table('t_tarif')
				->selectRaw('DISTINCT KODE_PP as kode_peraturan, "-" as no_peraturan ')
				->where('id_satker', $idsatker)
				->get();
		}
		return view('paket_param_show', ['paket' => $paket, 'detail' => $detail, 'kategori_peraturan' => $kategori_peraturan]);
	}

	public function simpan(Request $request){
		$parameter 		= !empty($request->parameter) ? $request->parameter : '';
		$kode_peraturan 		= !empty($request->kode_peraturan) ? $request->kode_peraturan : '';
		$id_paket 		= !empty($request->id_paket) ? $request->id_paket : '';
		
		for ($i=0; $i < count($parameter); $i++) {
			$val 	= explode('Þ', $parameter[$i]);
			$id_param = $val[0];
			$kriteria_uji = $val[1];
			$tarif_kriteria = $val[2];
			$kode_param = $val[3];
			$kode_PP = $val[4];
	
			$data = array();	
			$data = array(
				'kode_param'			=> $kode_param,
				'kode_peraturan'		=> $kode_PP,
				'id_paket'				=> $id_paket,
				'created_by'			=> Auth::user()->id
			);
		
			$save = DB::table('tbl_paket_param_detail')->insert($data);			
		}
		//buat log
		$user = Auth::user();
		$idsatker = Session::get('_ID_SATKER');
		$data = [
			'user_name' => $user->username,
			'id_satker' => $idsatker,
			'tanggal' => date("Y-m-d H:i:s"),
			'activity' => "Management paket param detail",
			'keterangan' => "menambah paket param detail : - ".$kode_param." - ".$kode_peraturan
		];
		LogModel::create($data);

		return redirect()->back()->with('success', 'Paket parameter berhasil disimpan.');
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $paket = DB::table('tbl_paket_param')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management paket param",
            'keterangan' => "menghapus paket param dengan id : ".$id." - ".$paket->nama
        ];
		
		$delete = DB::table('tbl_paket_param')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}

	public function del_param(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;

        $paket = DB::table('tbl_paket_param_detail')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management paket param",
            'keterangan' => "menghapus paket param dengan id : ".$id." - ".$paket->nama
        ];
		
		$delete = DB::table('tbl_paket_param_detail')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}

	public function getPaket(Request $request){
		$id = !empty($request->id) ? (int)$request->id : 0;
		$paket = DB::table('tbl_paket_param')->select('param')->where('id',$id)->first();
		$deco = json_decode($paket->param);

		$param = [];
		for ($i=0; $i < count($deco); $i++){
			$simponi = DB::table('t_simponi')->where('id',$deco[$i])->first();
			$param[$i]['id'] = $deco[$i];
			$param[$i]['alias'] = $simponi->ALIAS;
			$param[$i]['kode_peraturan'] = $simponi->kode_peraturan;
		}
		
		echo json_encode($param);
	}

}
