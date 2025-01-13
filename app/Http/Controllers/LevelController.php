<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;
use Carbon\Carbon;
use App\Models\Level;

class LevelController extends Controller
{
    //

	public function index(){
		if(Session::get('_LEVEL') > 0){
			$select = array('tbl_level.*', 'tbl_satuankerja.*');
			$tbl_level = DB::table('tbl_level')->select($select)->where('tbl_level.deleted_at', null)->leftJoin('tbl_satuankerja', 'tbl_level.kode_satker', '=', 'tbl_satuankerja.id_satker')->get();
			return view('level',['level' => $tbl_level]);
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}

	public function add($id=0){
		$tbl_level = '';
		$satker = DB::table('tbl_satuankerja')->select(array('id_satker','kode_satker', 'nama_satker'))->where('deleted_at', null)->get();
		if($id > 0){
			$tbl_level = DB::table('tbl_level')->where('tbl_level.id', $id)->first();
		}

		return view('level_frm',['level' => $tbl_level, 'satuankerja' => $satker]);
  	}

	public function simpan(Request $request){

		$id_level = !empty($request->id_level) ? (int)$request->id_level : 0;
		$nama_level = !empty($request->nama_level) ? $request->nama_level : '';
		$kode_satker = !empty($request->kode_satker) ? $request->kode_satker : '';
		$id_satker = !empty($request->kode_satker) ? $request->kode_satker : '';
		$user = !empty($request->user) ? 1 : 0;
		$level = !empty($request->level) ? 1 : 0;
		$area = !empty($request->area) ? 1 : 0;
		$jp = !empty($request->jp) ? 1 : 0;
		$pelanggan = !empty($request->pelanggan) ? 1 : 0;
		$lab = !empty($request->lab) ? 1 : 0;
		$param = !empty($request->param) ? 1 : 0;
		$tarif_kemenkeu = !empty($request->tarif_kemenkeu) ? 1 : 0;
		$satker = !empty($request->satker) ? 1 : 0;
		$layanan = !empty($request->layanan) ? 1 : 0;
		$survey = !empty($request->survey) ? 1 : 0;
		$km = !empty($request->km) ? 1 : 0;
		$kat_km = !empty($request->kat_km) ? 1 : 0;
		$jns_uji = !empty($request->jns_uji) ? 1 : 0;
		$data_pengujian = !empty($request->data_pengujian) ? 1 : 0;
		$data_pengajuan = !empty($request->data_pengajuan)? 1 : 0;

		$input_hasil = !empty($request->input_hasil)? 1 : 0;
		$biaya_lain = !empty($request->biaya_lain)? 1 : 0;
		$uji_parameter = !empty($request->uji_parameter)? 1 : 0;

		$wlhu = !empty($request->wlhu) ? 1 : 0;
		$wfterima = !empty($request->wfterima) ? 1 : 0;
		$wbayar = !empty($request->wbayar) ? 1 : 0;
		$target = !empty($request->target) ? 1 : 0;
		$no_berita_acara = !empty($request->no_berita_acara) ? 1 : 0;

		$data = array();
		$data = array(
			'nama_level'		=> $nama_level,
			'kode_satker'		=> $kode_satker,
			'id_satker'			=> $id_satker,
			'users'				=> $user,
			'level'				=> $level,
			'area'				=> $area,
			'jp'				=> $jp,
			'pelanggan'			=> $pelanggan,
			'lab'				=> $lab,
			'param'				=> $param,
			'tarif_kemenkeu'	=> $tarif_kemenkeu,
			'satker'			=> $satker,
			'layanan'			=> $layanan,
			'survey'			=> $survey,
			'km'				=> $km,
			'jns_uji'			=> $jns_uji,
			'data_pengujian'	=> $data_pengujian,
			'data_pengajuan'	=> $data_pengajuan,
			'kat_km'			=> $kat_km,
			'input_hasil'		=> $input_hasil,
			'biaya_lain'		=> $biaya_lain,
			'uji_parameter'			=> $uji_parameter,
			'wlhu'		=> $wlhu,
			'target'		=> $target,
			'wfterima'		=> $wfterima,
			'no_berita_acara'		=> $no_berita_acara,
			'wbayar'		=> $wbayar,



		);

		$save = 0;
		if($id_level > 0){
			DB::table('tbl_level')->where('id',$id_level)->update($data);
			$save = $id_level;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'));
			$save = DB::table('tbl_level')->insert($data);
		}
		echo $save;
	}

	public function del(Request $request){
        $id_tbl_level = !empty($request->id_level) ? (int)$request->id_level : 0;
        Level::find($request->id_level)->delete();
		$data = array(
            'deleted_at' => date('Y-m-d H:i:s')
            //'deleted_at'	=> Carbon::now()->toDateTimeString()
            //'deleted_at'	=> date('Y-m-d')
        );

		echo DB::table('tbl_level')->where('id',$id_level)->update($data);
	}
}
