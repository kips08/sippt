<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;
//use DB;

class ParameterUjiController extends Controller
{

	public function index()
	{
		// $this->middleware('auth');

		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
		$satker = Session::get('_ID_SATKER');
		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
			//dd('adminsatker');
			$select = array('uji_parameter.*', 'users.name as nama_analis', 'tbl_laboratorium.nama_lab');
			$parameter = DB::table('uji_parameter')->select($select)
				->leftJoin('users', 'uji_parameter.id_analis', '=', 'users.id')
				->leftJoin('tbl_laboratorium', 'uji_parameter.id_lab', '=', 'tbl_laboratorium.id_lab')
				->whereNull('uji_parameter.deleted_at')
				->where('tbl_laboratorium.id_satker', $satker)
				->get();

			$analis = DB::table('users')
						->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
						->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
						->whereNull('deleted_at')
						->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")->get();

			$layanan = DB::table('tbl_layanan')
				->where('id_satker', $satker)
				->whereNull('deleted_at')->get();

			$lab = DB::table('tbl_laboratorium')
				->where('id_satker', $satker)
				->whereNull('deleted_at')->get();
		} else {
			$select = array('uji_parameter.*', 'users.name as nama_analis', 'tbl_laboratorium.nama_lab');
			$parameter = DB::table('uji_parameter')->select($select)->whereNull('uji_parameter.deleted_at')->leftJoin('users', 'uji_parameter.id_analis', '=', 'users.id')->leftJoin('tbl_laboratorium', 'uji_parameter.id_lab', '=', 'tbl_laboratorium.id_lab')->get();
			$analis = DB::table('users')
						->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
						->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
						->whereNull('deleted_at')
						->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")->get();
			$layanan = DB::table('tbl_layanan')->whereNull('deleted_at')->get();
			$lab = DB::table('tbl_laboratorium')->whereNull('deleted_at')->get();
		}
		return view('parameter_uji', ['parameter' => $parameter, 'layanan' => $layanan, 'analis' => $analis, 'lab' => $lab]);
		// return view('parameterUji');
	}

	public function store(Request $request)
	{
		$id 			= !empty($request->input('id_parameter')) ? $request->input('id_parameter') : 0;
		$id_lab			= !empty($request->input('id_lab')) ? $request->input('id_lab') : 0;
		$kriteria_uji	= !empty($request->input('kriteria_uji')) ? $request->input('kriteria_uji') : '';
		$satuan			= !empty($request->input('satuan')) ? $request->input('satuan') : '';
		$baku_mutu		= !empty($request->input('baku_mutu')) ? $request->input('baku_mutu') : '';
		$metode_uji		= !empty($request->input('metode_uji')) ? $request->input('metode_uji') : '';
		$tarif_kriteria	= !empty($request->input('tarif_kriteria')) ? $request->input('tarif_kriteria') : 0;
		$alat_uji		= !empty($request->input('alat_uji')) ? $request->input('alat_uji') : '';
		$value2			= explode('Þ', $request->input('nama_analis'));
		$id_analis		= $value2[0];
		$wajib_sni		= !empty($request->input('wajib_sni')) ? $request->input('wajib_sni') : '';
		$value			= explode('Þ', $request->input('layanan'));
		$id_layanan		= $value[0];
		$nama_layanan	= $value[1];
		$tarif_layanan	= !empty($request->input('tarif_layanan')) ? $request->input('tarif_layanan') : 0;
		$save 			= 0;
		$data 			= array();
		// cek existing data
		$cek_data 		= DB::table('uji_parameter')->where('id', $id)->first();
		$_id_param		= !empty($cek_data) ? $cek_data->id : 0;
		$data 			= array(
			'id' 			=> $id,
			'id_lab'		=> $id_lab,
			'kriteria_uji' 	=> $kriteria_uji,
			'satuan'		=> $satuan,
			'baku_mutu'		=> $baku_mutu,
			'metode_uji'	=> $metode_uji,
			'tarif_kriteria_uji' 	=> $tarif_kriteria,
			'alat_uji_utama'		=> $alat_uji,
			'id_analis'		=> $id_analis,
			'wajib_sni'		=> $wajib_sni,
			'id_layanan'	=> $id_layanan,
			'nama_layanan'	=> $nama_layanan,
			'tarif_layanan' => $tarif_layanan,
		);
		if ($_id_param > 0) {
			$data += array('updated_by'	=> Auth::user()->id);
			DB::table('uji_parameter')->where('id', $id)->update($data);
			$save = $id;
		} else {
			$data += array('created_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id);
			$save = DB::table('uji_parameter')->insertGetId($data);
		}
		echo $save;
	}
	public function delete(Request $request)
	{
		$id_parameter 	= $request->input('id_del');
		$delete = DB::table('uji_parameter')->where('id', $id_parameter)->delete();
		echo $delete;
	}

	public function fetchParam()
	{

		$select = array('tbl_uji_kalibrasi.*', 'tbl_jns_uji.jns_pengujian');
		$param = DB::table('uji_parameter')->whereNull('deleted_at')->get();
		$data = array();
		$selected = array();
		$available = array();

		if (!empty($param)) {
			$i = 0;
			foreach ($param as $key => $value) {
				$id = $value->id . 'Þ' . $value->kriteria_uji . 'Þ' . $value->tarif_kriteria_uji;
				$available += array($i => $id);
				$i++;
			}
		}

		return json_encode($available);
	}


	public function chooseParam($id)
	{
		//dd('dev');
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->first();
		// dd($id);
		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), 2) //2 kode pengujian
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), 2) // 2 kode pengujuan
		// 		->get();
		// }

		// $layanan = DB::table('t_simponi')->get();

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		
		$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->where(function ($query) {
									$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'I. JASA PELAYANAN TEKNIS PENGUJIAN' ")
									->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'II. JASA PELAYANAN TEKNIS PENGUJIAN' ")
									// ->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'JASA PELAYANAN PENYELENGGARAAN PENDIDIKAN' ")
									->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'JASA PEMERIKSAAN PRODUK HALAL' ");
								})
								->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)
			->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
			->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')
			->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		$id_kat = '000002';
		if ($jenis_aju == 01) {
			$parameterUji = 'pengujian/parameterUji2';
			$paket_param = DB::table('tbl_paket_param')->get();
			//$parameterUji = 'parameterUji2';
		} else {
			$parameterUji = 'pengujian/parameterUji2';
			$paket_param = DB::table('tbl_paket_param')->where('id_satker', $idsatker)->get();
		}
		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar, 'paket_param' => $paket_param]);
	}

	public function chooseParamedit($id)
	{
		//dd('dev');
		$id_pengajuan 	= $id;
		$id_satker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->first();
		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		//$id_satker 		= !empty($pengajuan->id_satker)? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), 2) //2 kode pengujian
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), 2) // 2 kode pengujuan
		// 		->get();
		// }

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		
		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), 2)
		// 	->get();

		$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->where(function ($query) {
									$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'I. JASA PELAYANAN TEKNIS PENGUJIAN' ")
									->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'II. JASA PELAYANAN TEKNIS PENGUJIAN' ")
									// ->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'JASA PELAYANAN PENYELENGGARAAN PENDIDIKAN' ")
									->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'JASA PEMERIKSAAN PRODUK HALAL' ");
								})
								->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		$id_kat = 2;

		$parameterUji = 'pengujian/parameterUji2';
		//dd($id_satker);
		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam2($id, $kat, $sample)
	{
		//dd('demo');
		$id_pengajuan 	= $id;
		$id_sample = $sample;
		$id_kat = $kat;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			//->where('id_satker', $idsatker)
			->where('status', 0)
			->where('id_pengajuan', $id_pengajuan)
			->first();
		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;

		//->where('id_kode_parameter_uji', $kat)
		//->get();

		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		if ($type_bayar == 07) {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				//->Where('id_kode_parameter_uji', 'like', '%'.$id_kat.'%')
				->where('status', 2)
				->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat, 0, 4))
				->get();
		} else {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				//->Where('id_kode_parameter_uji', 'like', '%'.$id_kat.'%')
				->where('status', 1)
				->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat, 0, 4))
				->get();
		}

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')
			->where('id_pengajuan', $id_pengajuan)->get();

		$kategori = DB::table('tbl_jenis_tarif')->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		if ($jenis_aju == 01) {
			$parameterUji = 'parameterUji2';
		} else {
			$parameterUji = 'parameterUji';
		}
		//dd($parameterUji);
		return view($parameterUji, ['layanan' => $layanan, 'satker' => $id_satker, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'sample' => $sample, 'param' => $selected_param, 'kategori' => $kategori, 'idkat' => $kat, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam3($id)
	{
		//kalibrasi
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 	= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		=  Session::get('_ID_SATKER');
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 3;
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// }

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
		// 	->get();
		$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->where(function ($query) {
									$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'II. JASA PELAYANAN TEKNIS KALIBRASI' ")
									->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'III. JASA PELAYANAN TEKNIS KALIBRASI' ");
								})
								->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;

		if ($jenis_aju == 03) {
			//dd('01');	
			$parameterUji = 'kalibrasi/parameterUji2';
		} else {
			$parameterUji = 'kalibrasi/parameterUji2';
			// $parameterUji = 'kalibrasi/parameterUji';
		}
		//dd($parameterUji);
		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam3v1($id)
	{
		//kalibrasi
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		=  Session::get('_ID_SATKER');
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 3;
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// }

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
		// 	->get();

		$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->where(function ($query) {
									$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'II. JASA PELAYANAN TEKNIS KALIBRASI' ")
									->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'III. JASA PELAYANAN TEKNIS KALIBRASI' ");
								})
								->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		$parameterUji = 'kalibrasi/parameterUji2';
		// $parameterUji = 'kalibrasi/parameterUji3';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam4($id, $kat, $sample)
	{
		//kalibrasi 2
		$id_pengajuan 	= $id;
		$id_sample = $sample;
		$id_kat = $kat;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			//->where('id_satker', $idsatker)
			->where('status', 0)
			->where('id_pengajuan', $id_pengajuan)
			->first();
		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= Session::get('_ID_SATKER');
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;

		//->where('id_kode_parameter_uji', $kat)
		//->get();

		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		if ($type_bayar == 07) {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				//->Where('id_kode_parameter_uji', 'like', '%'.$id_kat.'%')
				->where('status', 2)
				->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat, 0, 4))
				->get();
		} else {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				//->Where('id_kode_parameter_uji', 'like', '%'.$id_kat.'%')
				->where('status', 1)
				->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat, 0, 4))
				->get();
		}
		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')
			->where('id_pengajuan', $id_pengajuan)->get();
		$kategori = DB::table('tbl_jenis_tarif')->get();
		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)
			->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
			->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		if ($jenis_aju == 01) {
			$parameterUji = 'sertifikasi/parameterUji2';
		} else {
			$parameterUji = 'sertifikasi/parameterUji2';
		}
		//dd($parameterUji);
		return view($parameterUji, ['layanan' => $layanan, 'satker' => $id_satker, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'sample' => $sample, 'param' => $selected_param, 'kategori' => $kategori, 'idkat' => $kat, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam4v1($id, $kat, $sample)
	{
		//kalibrasi 2
		$id_pengajuan 	= $id;
		$id_sample = $sample;
		$id_kat = $kat;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			//->where('id_satker', $idsatker)
			->where('status', 0)
			->where('id_pengajuan', $id_pengajuan)
			->first();
		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= Session::get('_ID_SATKER');
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;

		//->where('id_kode_parameter_uji', $kat)
		//->get();

		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		if ($type_bayar == 07) {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				//->Where('id_kode_parameter_uji', 'like', '%'.$id_kat.'%')
				->where('status', 2)
				->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat, 0, 4))
				->get();
		} else {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				//->Where('id_kode_parameter_uji', 'like', '%'.$id_kat.'%')
				->where('status', 1)
				->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat, 0, 4))
				->get();
		}
		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')
			->where('id_pengajuan', $id_pengajuan)->get();
		$kategori = DB::table('tbl_jenis_tarif')->get();
		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)
			->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
			->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$parameterUji = 'sertifikasi/parameterUji3';
		//dd($parameterUji);
		return view($parameterUji, ['layanan' => $layanan, 'satker' => $id_satker, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'sample' => $sample, 'param' => $selected_param, 'kategori' => $kategori, 'idkat' => $kat, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}
	public function chooseParam5($id)
	{
		//dd('sertifikasi');		
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 7; 
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// }

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		//$kategori = DB::table('tbl_jenis_tarif')->get();
		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
		// 	->get();

		$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->where(function ($query) {
									$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'VII. JASA PELAYANAN TEKNIS SERTIFIKASI' ");
								})
								->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		$parameterUji = 'sertifikasi/parameterUji2';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}
	public function chooseParam5v1($id)
	{
		//dd('01');	sertifikasi	
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 7; //4. JASA PELAYANAN PELATIHAN TEKNIS
		if ($type_bayar == 07) {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 2)
				->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
				->get();
		} else {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 1)
				->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
				->get();
		}

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		//$kategori = DB::table('tbl_jenis_tarif')->get();
		$kategori = DB::table('tbl_jenis_tarif')
			->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
			->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;

		$parameterUji = 'sertifikasi/parameterUji3';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori' => $kategori, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}
	public function chooseParam6($id)
	{
		//Pelatihan		
		//dd('pelatihan');
		$id_pengajuan 	= $id;
		$id_satker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		// $id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 4; //5. JASA PELAYANAN INSPEKSI TEKNIK
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// }

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		//$kategori = DB::table('tbl_jenis_tarif')->get();
		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
		// 	->get();
		$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->where(function ($query) {
									$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'III. JASA PELAYANAN PELATIHAN TEKNIS' ")
									->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'IV. JASA PELAYANAN PELATIHAN TEKNIS' ");
								})
								->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		//$id_kat = 0;					
		$parameterUji = 'pelatihan/parameterUji2';
		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam6v1($id)
	{
		//Pelatihan		
		//dd('pelatihan');
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 4; //5. JASA PELAYANAN INSPEKSI TEKNIK
		if ($type_bayar == 07) {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 2)
				->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
				->get();
		} else {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 1)
				->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
				->get();
		}

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		//$kategori = DB::table('tbl_jenis_tarif')->get();
		$kategori = DB::table('tbl_jenis_tarif')
			->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
			->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		//$id_kat = 0;					
		$parameterUji = 'pelatihan/parameterUji3';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori' => $kategori, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}


	public function chooseParam7($id)
	{
		//Pelatihan	
		//dd('inspeksi');		
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 5; //6. JASA PELAYANAN TEKNIS TEKNOLOGI PROSES DAN MESIN
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// }

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
		// 	->get();
		$kategori_peraturan = DB::table('t_simponi')
								->selectRaw('DISTINCT kode_peraturan,no_peraturan')
								->where(function ($query) {
									$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'IV. JASA PELAYANAN INSPEKSI TEKNIK' ")
									->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'V. JASA PELAYANAN INSPEKSI TEKNIS' ");
								})
								->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;

		$parameterUji = 'inspeksi/parameterUji2';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam8($id)
	{
		//rekayasa		
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 6; //Rekayasa
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// }

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		//$kategori = DB::table('tbl_jenis_tarif')->get();
		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
		// 	->get();
			$kategori_peraturan = DB::table('t_simponi')
									->selectRaw('DISTINCT kode_peraturan,no_peraturan')
									->where(function ($query) {
										$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'V. JASA PELAYANAN TEKNIS TEKNOLOGI PROSES DAN MESIN' ")
										->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'VI. JASA PELAYANAN TEKNIS TEKNOLOGI PROSES DAN MESIN' ");
									})
									->get();


		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;

		$parameterUji = 'rekayasa/parameterUji2';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam9($id)
	{
		//konsultasi	
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();
		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 8;
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
		// 		->get();
		// }

		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
		// 	->get();
		
		$kategori_peraturan = DB::table('t_simponi')
		->selectRaw('DISTINCT kode_peraturan,no_peraturan')
		->where(function ($query) {
			$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'VIII. JASA PELAYANAN TEKNIS KONSULTANSI' ");
		})
		->get();

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		//$kategori = DB::table('tbl_jenis_tarif')->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;

		$parameterUji = 'konsultasi/parameterUji2';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}


	public function chooseParam10($id)
	{
		//INKUTOR
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 6; //6. JASA TEKNOLOGI INFORMASI
		if ($type_bayar == 07) {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 2)
				->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
				->get();
		} else {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 1)
				->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
				->get();
		}


		$kategori = DB::table('tbl_jenis_tarif')
			->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
			->get();

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;

		$parameterUji = 'inkubator/parameterUji2';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori' => $kategori, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}
	public function chooseParam11($id)
	{
		//ti	
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();

		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		$id_kat = 8; //9. ti	
		if ($type_bayar == 07) {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 2)
				->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
				->get();
		} else {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 1)
				->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), $id_kat)
				->get();
		}


		$kategori = DB::table('tbl_jenis_tarif')
			->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
			->get();

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		$parameterUji = 'teknologi/parameterUji2';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori' => $kategori, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}

	public function chooseParam12($id)
	{
		//jasa lainya	
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();
		$id_kat = 9; //9. ti			
		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		// if ($type_bayar == 07) {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 2)
		// 		->get();
		// } else {
		// 	$select = array('tbl_tarif.*');
		// 	$layanan = DB::table('tbl_tarif')
		// 		->where('status', 1)
		// 		->get();
		// }

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		// $kategori = DB::table('tbl_jenis_tarif')
		// 	->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
		// 	->get();
			$kategori_peraturan = DB::table('t_simponi')
			->selectRaw('DISTINCT kode_peraturan,no_peraturan')
			->where(function ($query) {
				$query->whereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'VI. HASIL KEGIATAN PRAKTEK PENDIDIKAN VOKASI' ")
				->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'I. JASA PELAYANAN TEKNIS PENGUJIAN' ")
				->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'III. JASA PELAYANAN PELATIHAN TEKNIS' ")
				->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'JASA PELAYANAN PENYELENGGARAAN PENDIDIKAN' ")
				->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'I. JASA PELAYANAN PENYELENGGARAAN PENDIDIKAN' ")
				->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'IX. JASA PENGGUNAAN SARANA DAN PRASARANA SESUAI TUGAS DAN FUNGSI' ")
				->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'X. DENDA ADMINISTRATIF SISTEM INFORMASI INDUSTRI NASIONAL' ")
				->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'XI. JASA PELAYANAN YANG BERASAL DARI KERJASAMA DENGAN PIHAK LAIN' ")
				->orWhereRaw("SUBSTRING_INDEX(ALIAS,'|',1) = 'XII. DENDA ADMINISTRATIF UNTUK PELANGGARAN' ");
			})
			->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;
		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');
		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		//$id_kat = 0;					
		$parameterUji = 'lainya/parameterUji2';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori_peraturan' => $kategori_peraturan, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}
	public function chooseParam13($id)
	{
		//jasa lainya	
		$id_pengajuan 	= $id;
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
			->where('id_pengajuan', $id_pengajuan)
			->where('status', 0)
			->first();
		$id_kat = 6; //9. ti			
		$opsi 			= !empty($pengajuan->opsi_paket) ? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker) ? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		//dd($type_bayar );
		if ($type_bayar == 07) {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 2)
				->get();
		} else {
			$select = array('tbl_tarif.*');
			$layanan = DB::table('tbl_tarif')
				->where('status', 1)
				->get();
		}

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		$kategori = DB::table('tbl_jenis_tarif')
			->where(DB::raw('substr(id_kode_kategori_uji,1,1)'), $id_kat)
			->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;
		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*', 'tbl_uji_sample.*');
		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		$id_sample = 0;
		//$id_kat = 0;					
		$parameterUji = 'rancangbangun/parameterUji2';

		return view($parameterUji, ['layanan' => $layanan, 'id_kat' => $id_kat, 'id_sample' => $id_sample, 'satker' => $id_satker, 'sample' => $sample, 'param' => $selected_param, 'kategori' => $kategori, 'id_pengajuan' => $id_pengajuan, 'opsi_paket' => $opsi, 'total_bayar' => $total_bayar]);
	}
	public function storeSelectedParam(Request $request)
	{
		$data 			= array();
		$id_pengajuan 	= $request->id_pengajuan;
		$id_layanan 	= $request->id_layanan;
		$satker 	    = $request->sample_satker;
		$id_sample 	    = $request->sample;
		$id_parameter 	= $request->param;
		$paket 			= json_decode($request->paket);

		//extract multiple sample
		$multisample = explode (',',$id_sample);
		// if(count($multisample)>1)
		// {

			for($a=0; $a<count($multisample); $a++)
			{
				$sampleid = $multisample[$a];
				$param = explode ('#',$id_parameter);
				$cek = DB::table('tbl_uji_parameter')
								->join('tbl_uji_kalibrasi', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
								->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
								->where('tbl_uji_parameter.id_pengajuan',$id_pengajuan)
								->whereNull('tbl_uji_parameter.deleted_at')->get()->count();
				$jumlah = (int)count($param) + (int)$cek;

				if($jumlah < 126){
					if($paket != ''){
						for ( $i = 0; $i < count($paket); $i++ ) {
							$data_tarif = DB::table('t_simponi')->where('id', $paket[$i])->first();

							$data = array(
								'id_pengajuan'			=> $id_pengajuan,
								'id_parameter_uji'		=> $paket[$i],
								'id_sample'		        => $sampleid,
								'param_satker'		    => $satker,
								'kriteria_uji'			=> $data_tarif->ALIAS,
								'tarif_kriteria_uji'	=> $data_tarif->tarif,
								'KODE_PARAM'			=> $data_tarif->kdtarif,
								'KODE_PP'				=> $data_tarif->kode_peraturan,
								'created_at' 			=> date('Y-m-d H:i:s'),
								'created_by'			=> Auth::user()->id,
								);
							$save = DB::table('tbl_uji_parameter')->insert($data);
						}
					}else{
						for ( $i = 0; $i < count($param); $i++ ) {
							$parame = $param[$i];
							//Log::info($parame);
							$val 	= explode('Þ', $parame);
							$id_param = $val[0];
							$kriteria_uji = $val[1];
							$tarif_kriteria = $val[2];
							$kode_param = $val[3];
							// if($val[4] == '2022108'){
							// 	$kode_PP = '2021019';
							// }else{
								$kode_PP = $val[4];
							// }
							Log::info($tarif_kriteria);
							//dd($tarif_kriteria); 2021019
							$data = array(
										'id_pengajuan'			=> $id_pengajuan,
										'id_parameter_uji'		=> $id_param,
										'id_sample'		        => $sampleid,
										'param_satker'		    => $satker,
										'kriteria_uji'			=> $kriteria_uji,
										'tarif_kriteria_uji'	=> $tarif_kriteria,
										'KODE_PARAM'	=> $kode_param,
										'KODE_PP'	=> $kode_PP,
										'created_at' 			=> date('Y-m-d H:i:s'),
										'created_by'			=> Auth::user()->id,
										);
							$save = DB::table('tbl_uji_parameter')->insert($data);
						}					
					}
					
				}else{
					return response()->json("gagal");
				}
			}
			return response()->json("berhasil");
	}
	
	public function storekontrak(Request $request)
	{
		$data 			= array();
		$id_pengajuan 	= $request->id_pengajuan;
		$id_layanan 	= $request->id_layanan;
		$satker 	    = $request->sample_satker;
		$id_sample 	    = $request->sample;
		$id_parameter 	= $request->param;

		//extract multiple sample
		$multisample = explode (',',$id_sample);
		// if(count($multisample)>1)
		// {

			for($a=0; $a<count($multisample); $a++)
			{
				$sampleid = $multisample[$a];
				$param = explode ('#',$id_parameter);
				for ( $i = 0; $i < count($param); $i++ ) {
					$parame = $param[$i];
					//Log::info($parame);
					$val 	= explode('Þ', $parame);
					$id_param = $val[0];
					$kriteria_uji = $val[1];
					$tarif_kriteria = $val[2];
					Log::info($tarif_kriteria);
                    //dd($tarif_kriteria);
					$data = array(
								'id_pengajuan'			=> $id_pengajuan,
								'id_parameter_uji'		=> $id_param,
								'id_sample'		        => $sampleid,
								'param_satker'		    => $satker,
								'kriteria_uji'			=> $kriteria_uji,
								'tarif_kriteria_uji'	=> $tarif_kriteria,
								'created_at' 			=> date('Y-m-d H:i:s'),
								'created_by'			=> Auth::user()->id,
								);
					$save = DB::table('tbl_uji_parameter')->insert($data);
				}
			}
	}
	public function delSelectedParam(Request $request)
	{
		$data 				= array();
		$id_param_selected 	= $request->input('id_param');
		$id_pengajuan 		= $request->input('id_pengajuan');

		$data 	= array('deleted_at' => date('Y-m-d H:i:s'));
		$delete = DB::table('tbl_uji_parameter')->where('id_pengajuan', $id_pengajuan)->delete();
		$param 	= DB::table('tbl_uji_parameter')->where('id_pengajuan', $id_pengajuan)->whereNull('deleted_at')->get();
		$total 	= 0;

		$pengajuan 		= DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->first();
		//$opsi_paket  	= $pengajuan->opsi_paket;


		echo $delete;
	}

	public function deleteParamByIdParam(Request $request)
	{
		//dd($request->id);
		try {

			DB::table("tbl_uji_parameter")->where("id", $request->id)->delete();

			return response()->json(["status" => "200", "pesan" => "Berhasil"]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}

	public function volumeParamByIdParam(Request $request)
	{
		$id = $request->id_param;
		$jumlah = $request->jumlah;
		try {
			$data = DB::table("tbl_uji_parameter")->where("id", $id)->first();
				
			$data = array(
					'id_pengajuan'			=> $data->id_pengajuan,
					'id_parameter_uji'		=> $data->id_parameter_uji,
					'id_sample'		        => $data->id_sample,
					'param_satker'		    => $data->param_satker,
					'kriteria_uji'			=> $data->kriteria_uji,
					'tarif_kriteria_uji'	=> $data->tarif_kriteria_uji,
					'KODE_PARAM'			=> $data->KODE_PARAM,
					'KODE_PP'				=> $data->KODE_PP,
					'created_at' 			=> date('Y-m-d H:i:s'),
					'created_by'			=> Auth::user()->id,
				);
			for ($i=0; $i < $jumlah; $i++) { 
				$save = DB::table('tbl_uji_parameter')->insert($data);
			}	

			return response()->json(["status" => "200", "pesan" => "Berhasil"]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}

	public function delanalis(Request $request)
	{
		try {

			$id = json_decode($request->id);
			if(is_array($id)){
				for($i=0; $i < count($id); $i++){
					DB::table("tbl_jadwalkomite")->where("id_tr", $id[$i])->delete();			
				}			
				return response()->json(["status" => "200", "pesan" => "Berhasil"]);
			}else{
				DB::table("tbl_jadwalkomite")->where("id_tr", $request->id)->delete();			
				return response()->json(["status" => "200", "pesan" => "Berhasil"]);
			}

		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}

	public function akreditasi(Request $request)
	{
		//dd($request->id);
        $st = $request->st;
		try {
           $data = array('akreditasi' => $st);
		    DB::table('tbl_uji_parameter')->where('id', $request->id)->update($data);
		    DB::table('tbl_jadwalkomite')->where('id_param', $request->id)->update($data);
			return response()->json(["status" => "200", "pesan" => "Berhasil"]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}

	public function subkon(Request $request)
	{
		//dd($request->id);
		$st = str_replace("s-","",$request->st);
		try {
           $data = array('subkon' => $st);
		    DB::table('tbl_uji_parameter')->where('id', $request->id)->update($data);
		    DB::table('tbl_jadwalkomite')->where('id_param', $request->id)->update($data);
			return response()->json(["status" => "200", "pesan" => "Berhasil"]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}
	
	public function akreditasi_analis(Request $request)
	{
		//dd($request->id);
        $st = $request->st;
		try {
           $data = array('akreditasi' => $st);
		    DB::table('tbl_jadwalkomite')->where('id_tr', $request->id)->update($data);
			return response()->json(["status" => "200", "pesan" => "Berhasil"]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}

	public function subkon_analis(Request $request)
	{
		//dd($request->id);
		$st = str_replace("s-","",$request->st);
		try {
           $data = array('subkon' => $st);
		    DB::table('tbl_jadwalkomite')->where('id_tr', $request->id)->update($data);
			return response()->json(["status" => "200", "pesan" => "Berhasil"]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}

    public function delattach(Request $request)
	{
		//dd($request->id);
		try {

			DB::table("tbl_file_hasilkalibrasi")->where("id", $request->id)->delete();

			return response()->json(["status" => "200", "pesan" => "Berhasil"]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
		
	}
	public function getSelectedParam($id)
	{
		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*');
		$selected_param = DB::table('tbl_uji_kalibrasi')
			->select($select)
			->leftJoin('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id)
			->where('tbl_uji_parameter.id_analis', Auth::user()->id)
			->whereNull('tbl_uji_parameter.updated_by')
			->whereNull('deleted_at')->get();

		return view('InputHasilAnalisa', ['selected_param' => $selected_param, 'id_pengajuan' => $id]);
	}
	public function saveHasilUji(Request $request)
	{
		$data = array();
		$save = '';
		$id_pengajuan = !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$req = $request->all();

		$selected_param = DB::table('tbl_uji_parameter')
			->where('id_pengajuan', $id_pengajuan)
			->where('id_analis', Auth::user()->id)
			->get();

		//Log::info('sarwojowo');
		if ($selected_param->isNotEmpty()) {
			foreach ($selected_param as $value) {
				$id = $value->id;

				$hasil = $req['hasil'][$id_pengajuan][$value->id];

				if ($hasil != '') {
					$data = array('hasil_analisa' => $hasil, 'updated_by' => Auth::user()->id);
					$save = DB::table('tbl_uji_parameter')->where('id', $id)->update($data);
				}
			}
		}
		echo $save;
	}
	public function updateHasilUji(Request $request)
	{
		$data = array();
		$save = '';
		$id = !empty($request->id) ? $request->id : 0;
		$st = !empty($request->st) ? $request->st : 0;
		$id_analis = !empty($request->id) ? $request->id_analis : 0;
		$id_pengajuan = !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;

		$req = $request->all();

		if ($st == 3) {
			//reject
			$data2 = array('st' => 0);
			$save = DB::table('tbl_inbox')->where('approval_by', $id_analis)->where('id_pengajuan', $id_pengajuan)->update($data2);
		} else {
			$data = array('st' => 3);
			$save = DB::table('tbl_inbox')->where('approval_by', $id_analis)->where('id_pengajuan', $id_pengajuan)->update($data);
		}


		$data = array('st' => $st);

		$save = DB::table('tbl_uji_parameter')->where('id', $id)->update($data);

		echo $save;
	}

	public function updateHasilUji2(Request $request)
	{
		$data = array();
		$save = '';
		$id = !empty($request->id) ? $request->id : 0;
		$st = !empty($request->st) ? $request->st : 0;
		$id_analis = !empty($request->id_analis) ? $request->id_analis : 0;
		$id_pengajuan = !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;

		$req = $request->all();

		if ($st == 3) {
			//reject
			$data2 = array('status' => 1);
			$save = DB::table('tbl_inbox')->where('approval_by', $id_analis)->where('id_pengajuan', $id_pengajuan)->update($data2);
		} else {
			$data = array('status' => 3);
			$save = DB::table('tbl_inbox')->where('approval_by', $id_analis)->where('id_pengajuan', $id_pengajuan)->update($data);
		}


		$data = array('st' => $st);

		$save = DB::table('tbl_jadwalkomite')->where('id_tr', $id)->update($data);

		echo $save;
	}

	public function prosesHasilUji(Request $request)
	{
		$data = array();
		$save = '';
		$id = !empty($request->id) ? $request->id : 0;
		$hasil = !empty($request->hasil) ? $request->hasil : 0;
		//Log::info($hasil);

		$data = array('hasil_analisa' => $hasil, 'updated_by' => Auth::user()->id, 'st' => 1);
		$save = DB::table('tbl_uji_parameter')->where('id', $id)->update($data);
		echo $save;
	}

	public function updateanalis(Request $request)
	{
		$data = array();
		$save = '';
		$id = !empty($request->id) ? $request->id : 0;
		$id_analis = !empty($request->id_analis) ? $request->id_analis : 0;

		$data = array('id_analis' => $id_analis);
		$save = DB::table('tbl_uji_parameter')->where('id', $id)->update($data);
		Log::info($id);
		Log::info($id_analis);
		echo $save;
	}

	public function updateaudit(Request $request)
	{
		$tampung_tambahan = explode("Þ ",$request->tambahan);
		$tampung_id_analis = explode("Þ ",$request->id_analis);
		$data = array();
		$save = '';
		$id_pengajuan = !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$tambahan = !empty($request->tambahan) ? $request->tambahan : "-";
		$id = !empty($request->id) ? $request->id : 0;
		$id_analis = !empty($request->id_analis) ? $request->id_analis : 0;
		$file_surat_tugas = !empty($request->file_surat_tugas) ? $request->file_surat_tugas : "";
		$tipe = !empty($request->tipe) ? $request->tipe : "";

		$tampung = [];
		for ($i=0; $i < count($tampung_id_analis) ; $i++) { 
			$cek =  DB::table('tbl_jadwalkomite')->where('user_id',$tampung_id_analis[$i])->where('catatan_analis',isset($tampung_tambahan[$i])?$tampung_tambahan[$i]:'')->where('id_param',$id)->first();

			if($cek){
				$save = [];
				array_push($tampung,$save);
			}else{
				if($request->hasFile('file_surat_tugas')){
					$uploadedFile = $request->file('file_surat_tugas');
					// $destinationPath = 'public/surat_tugas';
                    $destinationPath = 'surat_tugas';
					$nama_file = $uploadedFile->getClientOriginalName();
					$ext = $uploadedFile->getClientOriginalExtension();
					$explode = explode($ext,$nama_file);
					$filename = time().'-'.$explode[0].''.$ext;
					$uploadedFile->move($destinationPath,$filename);			

					$data = array(
						'user_id' => $tampung_id_analis[$i],
						'id_pengajuan' => $id_pengajuan, 
						'id_param' => $id, 
						'catatan_analis' => isset($tampung_tambahan[$i])?str_replace("Þ","",$tampung_tambahan[$i]):'',
						'file_surat_tugas' => $filename,
						'tipe' => $tipe
					);
				}else{
					$data = array(
						'user_id' => $tampung_id_analis[$i],
						'id_pengajuan' => $id_pengajuan, 
						'id_param' => $id, 
						'catatan_analis' => isset($tampung_tambahan[$i])?str_replace("Þ","",$tampung_tambahan[$i]):'',
						'tipe' => $tipe
					);
				}
				
					$save = DB::table('tbl_jadwalkomite')->insert($data);
					array_push($tampung,$save);
			}
		}
		echo $save;
	}

	public function add_analis_param(Request $request)
	{
		$id_pengajuan = !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$tambahan = !empty($request->tambahan_analis) ? $request->tambahan_analis : "-";
		$id = !empty($request->id_param_analis) ? $request->id_param_analis : 0;
		$id_analis = !empty($request->analis) ? $request->analis : 0;

		$tampung = [];

		if($id != 0){
			for ($i=0; $i < count($id) ; $i++) { 
				$cek =  DB::table('tbl_jadwalkomite')->where('user_id',$id)
						->where('catatan_analis',isset($tambahan[$i])?$tambahan[$i]:'')
						->where('id_param',$id[$i])->first();
	
				if($cek){
					$save = [];
					array_push($tampung,$save);
				}else{
					$data = array(
						'user_id' => $id_analis,
						'id_pengajuan' => $id_pengajuan, 
						'id_param' => $id[$i], 
						'catatan_analis' => isset($tambahan[$i])?$tambahan[$i]:''
					);
						$save = DB::table('tbl_jadwalkomite')->insert($data);
						array_push($tampung,$save);
				}
			}
		}
		return redirect('DataPengajuan/view/' . $id_pengajuan);
	}
	
	public function prosesHasilUji2(Request $request)
	{

		$data = array();
		$save = '';
		$id_pengajuan = !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$req = $request->all();

		$selected_param = DB::table('tbl_uji_parameter')
			->where('id_pengajuan', $id_pengajuan)
			->where('id_analis', Auth::user()->id)
			->get();

		//Log::info('sarwojowo');
		if ($selected_param->isNotEmpty()) {
			foreach ($selected_param as $value) {
				$id = $value->id;

				$hasil = $req['hasil'][$id_pengajuan][$value->id];

				if ($hasil != '') {

					// Log::info($hasil);
					//DB::enableQueryLog();
					$data = array('hasil_analisa' => $hasil, 'updated_by' => Auth::user()->id, 'st' => 1);
					//Log::info($id);
					//Log::info($hasil);
					$save = DB::table('tbl_uji_parameter')->where('id', $id)->update($data);
					//dd(DB::getQueryLog());
				}
			}
		}


		// $data = array('st'=>1) ;
		// $save = DB::table('tbl_uji_parameter')->where('id_pengajuan', $id_pengajuan)->where('id_analis', Auth::user()->id)->whereNotNull('updated_by')->update($data);
		echo $save;
	}

	public function submitPengajuan(Request $request)
	{
		$id_pengajuan = !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$data = array('status' => 1);
		$save = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($data);
		echo $save;
	}
	public function getLayananb($id, $kat)
	{


	}
	public function getLayanan($id, $kat)
	{

		$id_pengajuan 	= $id;
		$id_kat = $kat;
		$idsatker = Session::get('_ID_SATKER');
		if (Session::get('_LEVEL') == 'cs') {
			$pengajuan 		= DB::table('tbl_uji_kalibrasi')
				//->where('status', 0)
				->where('id_pengajuan', $id_pengajuan)
				->first();
		} else {
			$pengajuan 		= DB::table('tbl_uji_kalibrasi')
				->where('status', 0)
				->where('id_pengajuan', $id_pengajuan)
				->first();
		}
		$jns_tarif = $pengajuan->jns_tarif;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;
		if ($type_bayar == '07') {
			$select = array('tbl_tarif.id', 'tbl_tarif.uraian', 'tbl_tarif.jns_tarif', 'tbl_tarif.harga_tarif', 'tbl_tarif.satuan','tbl_tarif.id_kode_parameter_uji','t_tarif.KDTARIF AS TRF','tbl_tarif.KODE_PARAM AS TRF2','t_tarif.TURAIAN AS TURAIAN','t_tarif.JMLTARIF');
			if (strlen($id_kat) > 1) {
				$layanan = DB::table('tbl_tarif')->select($select)
					->leftjoin("t_tarif", function ($join) {
					$join->on("t_tarif.KDTARIF", "=", "tbl_tarif.KODE_PARAM")
					->on("t_tarif.JMLTARIF", "=", "tbl_tarif.harga_tarif");
					// ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
					})  
					->where('status', 2)
					->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat, 0, 4))
					->where('jns_tarif', $jns_tarif)
					//->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), substr($id_kat,0,1)) //info mas sarwo kode 1 digit 23-12-2021
					->get();
			} else {
				$layanan = DB::table('tbl_tarif')->select($select)
					->leftjoin("t_tarif", function ($join) {
					$join->on("t_tarif.KDTARIF", "=", "tbl_tarif.KODE_PARAM")
					->on("t_tarif.JMLTARIF", "=", "tbl_tarif.harga_tarif");
					// ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
					})  
					->where('status', 2)
					//->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat,0,4)) 
					->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), substr($id_kat, 0, 1)) //info mas sarwo kode 1 digit 23-12-2021
					->where('jns_tarif', $jns_tarif)
					->get();
			}
		} else {
			$select = array('tbl_tarif.id', 'tbl_tarif.uraian', 'tbl_tarif.jns_tarif', 'tbl_tarif.harga_tarif', 'tbl_tarif.satuan','tbl_tarif.id_kode_parameter_uji','t_tarif.KDTARIF AS TRF','tbl_tarif.KODE_PARAM AS TRF2','t_tarif.TURAIAN AS TURAIAN','t_tarif.JMLTARIF');
			
			if (strlen($id_kat) > 1) {
				$layanan = DB::table('tbl_tarif')->select($select)
				->leftjoin("t_tarif", function ($join) {
				$join->on("t_tarif.KDTARIF", "=", "tbl_tarif.KODE_PARAM")
				->on("t_tarif.JMLTARIF", "=", "tbl_tarif.harga_tarif");
				// ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
				})  
					->where('tbl_tarif.status', 1)
					->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat, 0, 4))
					//->where(DB::raw('substr(id_kode_parameter_uji,1,1)'), substr($id_kat,0,1))->limit(1000) 
					->where('tbl_tarif.jns_tarif', $jns_tarif)
					->get();
				//	dd($jns_tarif);

			} else {
				$select = array('tbl_tarif.id', 'tbl_tarif.uraian', 'tbl_tarif.jns_tarif', 'tbl_tarif.harga_tarif', 'tbl_tarif.satuan','tbl_tarif.id_kode_parameter_uji','t_tarif.KDTARIF AS TRF','tbl_tarif.KODE_PARAM AS TRF2','t_tarif.TURAIAN AS TURAIAN','t_tarif.JMLTARIF');
						//dd('01');
				$layanan = DB::table('tbl_tarif')->select($select)
				->leftjoin("t_tarif", function ($join) {
				$join->on("t_tarif.KDTARIF", "=", "tbl_tarif.KODE_PARAM")
				->on("t_tarif.JMLTARIF", "=", "tbl_tarif.harga_tarif");
				// ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
				})  
				->where('tbl_tarif.status', 1)
				->where('tbl_tarif.jns_tarif', 'pnbp')
				->where(DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,1)'), substr($id_kat, 0, 1))
				//info mas sarwo kode 1 digit 23-12-2021
				->get();
				//	dd($layanan);
			}
		}
		// dd($layanan);
		//return response()->json(["layanan" => $jns_tarif]);
		return View('view-layanan', ["layanan" => $layanan]); //    compact('layanan'));
	}
	public function getLayanan2($id, $param)
	{
		$id_pengajuan 	= $id;
		$id = $param;
		$idsatker = Session::get('_ID_SATKER');
		$layanan = DB::table('tbl_jadwalkomite')->where('id_tr', $id)->first();
		//dd($layanan);
		return View('view-hasil', ['layanan' => $layanan,'id_pengajuan' => $id_pengajuan,'id_param' => $id]); //    compact('layanan'));
	}

	public function getLayanansimponi($id, $kat)
	{

		$id_pengajuan 	= $id ?? 0;
		
		$idsatker = Session::get('_ID_SATKER');
		if (Session::get('_LEVEL') == 'cs') {
			$pengajuan 		= DB::table('tbl_uji_kalibrasi')
				//->where('status', 0)
				->where('id_pengajuan', $id_pengajuan)
				->first();
		} else {
			$pengajuan 		= DB::table('tbl_uji_kalibrasi')
				->where('status', 0)
				->where('id_pengajuan', $id_pengajuan)
				->first();
		}
		$jns_tarif = $pengajuan->jns_tarif;
		$type_bayar 	= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : 0;

		$id_kat = DB::table('t_simponi')
					->select('ALIAS','kode_peraturan')
					->where('id',$kat)
					->first();
		
		$select = array('t_simponi.id', 't_simponi.ALIAS','t_simponi.tarif', 't_simponi.satuan','t_simponi.kdtarif','t_simponi.kode_peraturan');
		$layanan = DB::table('t_simponi')->select($select)
					->where('kode_peraturan',$id_kat->kode_peraturan)
					->where('tarif','>', 0)
					->whereRaw("SUBSTRING_INDEX(ALIAS,'|',2) = '".$id_kat->ALIAS."' ")
					->get();

		return View('view-layanan-simponi', ["layanan" => $layanan]); //    compact('layanan'));
	}

	public function getLayanansimponiPaket(Request $request)
	{
		
		$kat 	= !empty($request->kat)? $request->kat:'';
		$master 	= !empty($request->master)? $request->master:'';
		$idsatker = Session::get('_ID_SATKER');

		$id_kat = DB::table('t_simponi')
					->select('ALIAS','kode_peraturan')
					->where('id',$kat)
					->first();
		
		$select = array('t_simponi.id', 't_simponi.ALIAS','t_simponi.tarif', 't_simponi.satuan','t_simponi.kdtarif','t_simponi.kode_peraturan');
		$layanan = DB::table('t_simponi')->select($select)
					->where('kode_peraturan',$id_kat->kode_peraturan)
					->where('tarif','>', 0)
					->whereRaw("SUBSTRING_INDEX(ALIAS,'|',2) = '".$id_kat->ALIAS."' ")
					->get();

		$output = '<option value="" disabled selected>-Pilih Parameter-</option>';
		if($master == 'master'){
			foreach ($layanan as $key) {
				$output .= '<option value="'.$key->id.'">'.$key->ALIAS.' | Rp.'.number_format($key->tarif,2,',','.').'</option>';
			}
		}else{
			foreach ($layanan as $key) {
				$output .= '<option value="'.$key->id.'">'.$key->ALIAS.'</option>';
			}
		}

		echo "$output";
	}
	
	public function updateCS(Request $request) {
		$data = $request->all();
		// dd($data);
		DB::table('tbl_uji_parameter')->where('id', $data['id'])->update(['catatan_cs' => $data['catatan_cs']]);
		return redirect()->back();
	}

	public function getPaket(Request $request) {
		$data = $request->all();
		$paket = DB::table('t_simponi')->select('ALIAS','tarif')->whereIn('id', json_decode($data['paket']))->get();
		
		return response()->json(["paket" => $paket]);
	}

}
