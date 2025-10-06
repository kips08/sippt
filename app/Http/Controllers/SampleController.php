<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;


class SampleController extends Controller
{
	
	public function index()
	{		
		$select = array('uji_parameter.*', 'users.name as nama_analis', 'tbl_laboratorium.nama_lab');
		$parameter = DB::table('uji_parameter')->select($select)->whereNull('uji_parameter.deleted_at')->leftJoin('users', 'uji_parameter.id_analis', '=', 'users.id')->leftJoin('tbl_laboratorium', 'uji_parameter.id_lab', '=', 'tbl_laboratorium.id_lab')->get();
		
		$analis = DB::table('users')
						->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
						->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
						->whereNull('deleted_at')
						->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")->get();
		
		$layanan = DB::table('tbl_layanan')->whereNull('deleted_at')->get();

		$lab = DB::table('tbl_laboratorium')->whereNull('deleted_at')->get();
		return view('parameter_uji', ['parameter'=>$parameter, 'layanan'=>$layanan, 'analis'=>$analis, 'lab'=>$lab]);
		// return view('parameterUji');
	}
	
	public function store(Request $request){
		$id 			= !empty($request->input('id_parameter'))? $request->input('id_parameter'): 0;
		$id_lab			= !empty($request->input('id_lab'))? $request->input('id_lab') : 0;
		$kriteria_uji	= !empty($request->input('kriteria_uji'))? $request->input('kriteria_uji'): '';
		$satuan			= !empty($request->input('satuan'))? $request->input('satuan'): '';
		$baku_mutu		= !empty($request->input('baku_mutu'))? $request->input('baku_mutu'): '';
		$metode_uji		= !empty($request->input('metode_uji'))? $request->input('metode_uji'): '';
		$tarif_kriteria	= !empty($request->input('tarif_kriteria'))? $request->input('tarif_kriteria'): 0;
		$alat_uji		= !empty($request->input('alat_uji'))? $request->input('alat_uji') : '';
		$value2			= explode('Þ', $request->input('nama_analis'));
		$id_analis		= $value2[0];
		$wajib_sni		= !empty($request->input('wajib_sni'))? $request->input('wajib_sni'): '';
		$value			= explode('Þ', $request->input('layanan'));
		$id_layanan		= $value[0];
		$nama_layanan	= $value[1];
		$tarif_layanan	= !empty($request->input('tarif_layanan'))? $request->input('tarif_layanan'): 0;
		$save 			= 0;
		$data 			= array();
		// cek existing data
		$cek_data 		= DB::table('uji_parameter')->where('id', $id)->first();
		$_id_param		= !empty($cek_data)? $cek_data->id : 0;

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
		if ($_id_param>0) {
			$data += array('updated_by'	=> Auth::user()->id);
			DB::table('uji_parameter')->where('id', $id)->update($data);
			$save = $id;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id);
			$save = DB::table('tbl_parameter')->insertGetId($data);
		}
		echo $save;
	}
	public function delete(Request $request){
		$id_parameter 	= $request->input('id_del');
		$data 			= array('deleted_at' => date('Y-m-d H:i:s'));
		echo DB::table('uji_parameter')->where('id_sample', $id_parameter)->update($data);
	}

	public function fetchParam()
	{	
        //dd('demo'); 
		$select = array('tbl_uji_kalibrasi.*', 'tbl_jns_uji.jns_pengujian');
		$param = DB::table('tbl_uji_parameter')->whereNull('deleted_at')->get();
		$data = array();
		$selected = array();
		$available = array();
		
		if (!empty($param)) {
			$i = 0;
			foreach ($param as $key => $value) {
				$id = $value->id.'Þ'.$value->kriteria_uji.'Þ'.$value->tarif_kriteria_uji;
				$available += array($i=>$id);
				$i++;
			}
		}
		
		return json_encode($available);
	}
	public function chooseParam($id){
		//dd('01');
		$id_pengajuan = $id;
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->first();
		$opsi 			= !empty($pengajuan->opsi_paket)? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker)? $pengajuan->id_satker : '';
	    $select = array('tbl_uji_sample.*');
		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan','=', 'tbl_uji_sample.id_pengajuan')->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)->get();
		//	dd($selected_param);
       		
		return view('sample/sampleUji', ['param'=>$selected_param, 'id_pengajuan'=>$id_pengajuan,'pengajuan'=>$pengajuan,'satker'=>$id_satker]);
	}
	public function storeSelectedParam(Request $request){
		$data 			= array();
		$id_pengajuan 	= $request->input('id_pengajuan');
		$nama_bahan 	= $request->input('nama_bahan');
		$detail_nama_bahan 	= $request->input('detail_nama_bahan');
		$ket_sample 	= $request->input('ket_sample');
		$sample_satker 	= $request->input('sample_satker');
		$satuan 		= $request->input('satuan');
		$qty 		 	= $request->input('qty');
		$lokasi 		= $request->input('lokasi');
		$latlot 		= $request->input('latlot');
		$id_jenis 		= $request->input('id_jenis');
		$acuan 		    = $request->input('txtacuan');	
        $keterangan	    = $request->input('keterangan');
        $qty 			= !empty($pengajuan->qty)? $pengajuan->qty : '';
		$lokasi 			= !empty($request->input('lokasi'))? $request->input('lokasi') : '';
		$latlot 			= !empty($request->input('latlot'))? $request->input('latlot') : '';	
		$latlot2 			= !empty($request->input('latlot2'))? $request->input('latlot2'): '';
		$kl_name_metode 			= !empty($request->input('kl_name_metode'))? $request->input('kl_name_metode'): '';
		$bakumutu 			= !empty($request->input('bakumutu'))? $request->input('bakumutu'): '';

		$save 			= 0;	    
		if(empty($satuan))
		$satuan = "-";
        //dd($request->all());
		$data = array(			
							'id_pengajuan'			=> $id_pengajuan,
							'nama_bahan'	    	=> $nama_bahan,
							'detail_nama_bahan'	    	=> $detail_nama_bahan,
							'ket_sample'	    	=> $ket_sample,
							'sample_satker'	    	=> $sample_satker,
							'keterangan'			=> $keterangan,
							'qty'					=> 1,
							'lokasi'				=> $lokasi,	
							'acuan'				    => $acuan,
							'latlot'				=> $latlot,
							'latlot2'				=> $latlot2,	
							'kl_name_metode'				=> $kl_name_metode,	
							'bakumutu'				=> $bakumutu,	
							//'ket_standart'			=> $ket_standart,							
							'created_at' 			=> date('Y-m-d H:i:s'),
							'created_by'			=> Auth::user()->id,
							);

		$save = DB::table('tbl_uji_sample')->insert($data);
	  
	  //update ke tabel uji kalibrasi
		$upd_pengajuan 	= array(
				'st_sample' 	=> 1,
		);				
		DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($upd_pengajuan);

	}

	public function delSelectedParam(Request $request){
		// $data 				= array();
		$id_param_selected 	= $request->input('id_param');
		//$data 	= array('deleted_at'=>date('Y-m-d H:i:s'));
		$data =  DB::table("tbl_uji_parameter")->select("id")->where("id_sample",$id_param_selected)->get();
		
		foreach ($data as $value) {
			$del_jadwal = DB::table('tbl_jadwalkomite')->where('id_param',$value->id)->delete();
		}
		$del = DB::table('tbl_uji_parameter')->where('id_sample',$id_param_selected)->delete();
		$delete = DB::table('tbl_uji_sample')->where('id_sample',$id_param_selected)->delete();

		echo $delete;
		
	}

	public function getSelectedParam($id){
		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*');
		$selected_param = DB::table('tbl_uji_kalibrasi')
		->select($select)
		->leftJoin('tbl_uji_parameter','tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
		->where('tbl_uji_kalibrasi.id_pengajuan', $id)
		->where('tbl_uji_parameter.id_analis', Auth::user()->id)
		->whereNull('tbl_uji_parameter.updated_by')
		->whereNull('deleted_at')->get();	

		return view('InputHasilAnalisa', ['selected_param'=>$selected_param, 'id_pengajuan'=>$id]);	
		
	}
	public function saveHasilUji(Request $request){
		$data = array();
		$save = '';
		$id_pengajuan = !empty($request->id_pengajuan)? $request->id_pengajuan : 0;
		$req = $request->all();
		$selected_param = DB::table('tbl_uji_parameter')->where('id_pengajuan', $id_pengajuan)->where('id_analis', Auth::user()->id)->whereNull('updated_by')->whereNull('deleted_at')->get();
		
		//dd($selected_param);
		// Log::info('demoo');
		// Log::info($id_pengajuan);
		// Log::info($selected_param);
		
		
		if ($selected_param->isNotEmpty()) {
			foreach ($selected_param as $value) {
				$id = $value->id;
							
				$hasil = $req['hasil'][$id_pengajuan][$value->id];
		
				if ($hasil != 0 && $hasil != '') {
					
					$data = array('hasil_analisa'=>$hasil, 'updated_by'=>Auth::user()->id);
					$save = DB::table('tbl_uji_parameter')->where('id', $id)->update($data);
				}
			}
		}
		echo $save;
	}	
	public function editsample(Request $request){
		$id_sample = !empty($request->id_sample)? $request->id_sample:0;
		$acuan 	= $request->input('acuan');
		$ket_sample 	= $request->input('ket_sample');
		$keterangan 	= $request->input('keterangan');
		$lokasi 	= $request->input('lokasi');
		$latlot 	= $request->input('latlot');
		$latlot2 	= $request->input('latlot2');
		$kl_name_metode 	= $request->input('kl_name_metode');
		$bakumutu 	= $request->input('bakumutu');
		$nama_bahan 	= $request->input('nama_bahan');
		$detail_nama_bahan 	= $request->input('detail_nama_bahan');
		$data 	= array(
				'nama_bahan' => $nama_bahan,
				'detail_nama_bahan' => $detail_nama_bahan,
				'ket_sample' => $ket_sample,
				'acuan'	   => $acuan,
				'keterangan'	   => $keterangan,
				'lokasi'	   => $lokasi,
				'latlot'	   => $latlot,
				'latlot2'	   => $latlot2,
				'kl_name_metode'	   => $kl_name_metode,
				'bakumutu'	   => $bakumutu,
		);		
		$save = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update($data);
		echo $save;
	}
	
	public function editsample2(Request $request){
		$id_sample = !empty($request->id_sample2)? $request->id_sample2:0;
		$acuan 	= $request->input('acuan');
		$ket_sample 	= $request->input('ket_sample');
		$keterangan 	= $request->input('keterangan');
		$latlot 	= $request->input('latlot');
		$latlot2 	= $request->input('latlot2');
		$lokasi 	= $request->input('lokasi');
		$ket_standart 			= !empty($request->input('ket_standart'))? $request->input('ket_standart'): '';
		$kl_name_metode 			= !empty($request->input('kl_name_metode'))? $request->input('kl_name_metode'): '';
		$bakumutu 	= $request->input('bakumutu');
		$nama_bahan 	= $request->input('nama_bahan');
		$detail_nama_bahan 	= $request->input('detail_nama_bahan');
		//dd($id_sample);
		$data 	= array(
				'nama_bahan' => $nama_bahan,
				'detail_nama_bahan' => $detail_nama_bahan,
				'ket_sample' => $ket_sample,
				'acuan'	   => $acuan,
				'keterangan' => $keterangan,
				'latlot'	   => $latlot,
				'latlot2'	   => $latlot2,
				'lokasi'	   => $lokasi,
				'ket_standart'=> $ket_standart,
				'kl_name_metode'	   => $kl_name_metode,
				'bakumutu'	   => $bakumutu
		);		
		$save = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update($data);
		echo $save;
	}
	
	
	public function editSelectedParam2(Request $request){
		
		$data 			= array();
		$id_param 	= $request->input('id_param');		
		$jenis 	= $request->input('jenis');
		//dd($id_param);
		$save 			= 0;  	
		$data = array(			
			'jenis'			=> $jenis,
		);
		$save = DB::table('tbl_uji_parameter')->where('id', $id_param)->update($data); 
		echo $save;
	}
	
	public function submitPengajuan(Request $request){
		$id_pengajuan = !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$data 	= array(
				'st_sample' 	=> 2,
		);		
		$save = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($data);
		echo $save;
	}

}
?>