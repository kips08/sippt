<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;


class Sample2Controller extends Controller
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
		//dd('demo');
		$id_pengajuan = $id;
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->first();
		$opsi 			= !empty($pengajuan->opsi_paket)? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker)? $pengajuan->id_satker : '';
		$simbol = DB::table('tbl_simbol')->get();
		$acuan = DB::table('tbl_acuan')->where('tbl_acuan.id_satker', $id_satker)->get();

		$selected_param = DB::table('tbl_uji_kalibrasi')->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan','=', 'tbl_uji_sample.id_pengajuan')->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)->get();

        //dd($pengajuan);sample/view_koorlab		
		return view('kalibrasi/sampleUji', ['param'=>$selected_param, 'id_pengajuan'=>$id_pengajuan,'pengajuan'=>$pengajuan,'satker'=>$id_satker,'simbol' => $simbol, 'acuan' => $acuan]);
	}
	public function storeSelectedParam(Request $request){
		$data 			= array();
		$id_pengajuan 	= $request->input('id_pengajuan');
		$nama_bahan 	= $request->input('nama_bahan');
		$ket_sample 	= $request->input('ket_sample');
		$sample_satker 	= $request->input('sample_satker');
		$satuan 		= $request->input('satuan');
		$qty 		 	= $request->input('qty');
		$lokasi 		= $request->input('lokasi');
		$latlot 		= $request->input('latlot');
		$id_jenis 		= $request->input('id_jenis');
		
		$kl_pabrik 		= $request->input('kl_pabrik');
		$kl_tipe 		= $request->input('kl_tipe');
		$kl_seri 		= $request->input('kl_seri');
		$kl_kapasitas 	= $request->input('kl_kapasitas');
		$kl_resolusi 	= $request->input('kl_resolusi');
		$kl_titik 	= $request->input('kl_titik');
		$kl_name_metode 	= $request->input('kl_name_metode');
		$acuan 		    = $request->input('txtacuan');	
		$tempat_kalibrasi 	= $request->input('tempat_kalibrasi');
		$keterangan 	= $request->input('keterangan');

		$save 			= 0;
	    
		if(empty($satuan))
		$satuan = "-";
	
	    //dd($id_jenis);
	     
		if($id_jenis == 03)
        {
		$qty 		 	= 1;
		$lokasi 		= "-";
		$latlot 		= "-";
		}else
        {
		$qty 		 	= $request->input('qty');
		$lokasi 		= $request->input('lokasi');
		$latlot 		= $request->input('latlot');
		}		
	     
	
		$data = array(
			'id_pengajuan'			=> $id_pengajuan,
			'nama_bahan'	    	=> $nama_bahan,
			'ket_sample'	    	=> $ket_sample,
			'sample_satker'	    	=> $sample_satker,
			'qty'					=> $qty,
			'lokasi'				=> $lokasi,	
			'latlot'				=> $latlot,				
			'created_at' 			=> date('Y-m-d H:i:s'),
			'created_by'			=> Auth::user()->id,
			'kl_pabrik'				=> $kl_pabrik,
			'kl_tipe'				=> $kl_tipe,
			'kl_seri'				=> $kl_seri,
			'kl_kapasitas'			=> $kl_kapasitas,
			'kl_titik'			=> $kl_titik,
			'kl_name_metode'			=> $kl_name_metode,
			'kl_resolusi'			=> $kl_resolusi,
			'kl_val_metode'				    => $acuan,
			'tempat_kalibrasi'			=> $tempat_kalibrasi,
			'keterangan'			=> $keterangan,
		);

		$save = DB::table('tbl_uji_sample')->insert($data);
	  
	  //update ke tabel uji kalibrasi
		$upd_pengajuan 	= array(
				'st_sample' 	=> 1,
		);				
		DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($upd_pengajuan);

	}
	public function editsample(Request $request){
		
		$data 			= array();
		$id_sample 	= $request->input('id_sample');
		$nama_bahan 	= $request->input('nama_bahan');
		$ket_sample 	= $request->input('ket_sample');
		$kl_name_metode 	= $request->input('kl_name_metode');
		$kl_titik 	= $request->input('kl_titik');
		$kl_kapasitas 	= $request->input('kl_kapasitas');
		$acuan 		    = $request->input('acuan');	
		$kl_nomor 		    = $request->input('kl_nomor2');	
		$tempat_kalibrasi 		    = $request->input('tempat_kalibrasi');	
		$keterangan 		    = $request->input('keterangan');	
		//dd($id_sample);
		$save 			= 0;  	
		$data = array(
		
							'nama_bahan'	    	=> $nama_bahan,
							'ket_sample'	    	=> $ket_sample,
							'kl_titik'			    => $kl_titik,
							'kl_kapasitas'			    => $kl_kapasitas,
							'kl_name_metode'			=> $kl_name_metode,
							'kl_val_metode'				    => $acuan,
							'kl_nomor'				    => $kl_nomor,
							'tempat_kalibrasi'			=> $tempat_kalibrasi,
							'keterangan'			=> $keterangan,
		);
		$save = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update($data); 
		echo $save;
	}
	
	public function editSelectedParam2(Request $request){
		
		$data 			= array();
		$id_param 	= $request->input('id_param');		
		$jenis 	= $request->input('jenis');
		//dd($jenis);
		$save 			= 0;  	
		$data = array(			
			'jenis'			=> $jenis,
		);
		$save = DB::table('tbl_uji_parameter')->where('id', $id_param)->update($data); 
		echo $save;
	}
	
	public function editSelectedParam(Request $request){
		
		$data 			= array();
		$id_sample 	= $request->input('id_sample2');
		$nama_bahan 	= $request->input('nama_bahan');
		$ket_sample 	= $request->input('ket_sample');
		$sample_satker 	= $request->input('sample_satker');		
		$id_jenis 		= $request->input('id_jenis');		
		$kl_pabrik 		= $request->input('kl_pabrik');
		$kl_tipe 		= $request->input('kl_tipe');
		$kl_seri 		= $request->input('kl_seri');
		$kl_kapasitas 	= $request->input('kl_kapasitas');
		$kl_resolusi 	= $request->input('kl_resolusi');
		$kl_titik 	= $request->input('kl_titik');
		//dd($id_sample);
		$save 			= 0;  	
		$data = array(
		
							'nama_bahan'	    	=> $nama_bahan,
							'ket_sample'	    	=> $ket_sample,
							// 'sample_satker'	    	=> $sample_satker,		
							'kl_pabrik'				=> $kl_pabrik,
							'kl_tipe'				=> $kl_tipe,
							'kl_seri'				=> $kl_seri,
							'kl_kapasitas'			=> $kl_kapasitas,
							'kl_titik'			    => $kl_titik,
							'kl_resolusi'			=> $kl_resolusi,
		);
		$save = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update($data); 
		echo $save;
	}
	
	public function editSelectedParamKalibrasi(Request $request){
		
		$data 			= array();
		$id_sample 	= $request->input('id_sample2');
		$nama_bahan 	= $request->input('nama_bahan');
		$ket_sample 	= $request->input('ket_sample');
		$sample_satker 	= $request->input('sample_satker');		
		$id_jenis 		= $request->input('id_jenis');		
		$kl_pabrik 		= $request->input('kl_pabrik');
		$kl_tipe 		= $request->input('kl_tipe');
		$kl_seri 		= $request->input('kl_seri');
		$kl_kapasitas 	= $request->input('kl_kapasitas');
		$kl_resolusi 	= $request->input('kl_resolusi');
		$kl_titik 	= $request->input('kl_titik');
		$kl_name_metode 	= $request->input('kl_name_metode');
		//dd($id_sample);
		$save 			= 0;  	
		$data = array(
		
							'nama_bahan'	    	=> $nama_bahan,
							'ket_sample'	    	=> $ket_sample,
							// 'sample_satker'	    	=> $sample_satker,		
							'kl_pabrik'				=> $kl_pabrik,
							'kl_tipe'				=> $kl_tipe,
							'kl_seri'				=> $kl_seri,
							'kl_kapasitas'			=> $kl_kapasitas,
							'kl_titik'			    => $kl_titik,
							'kl_resolusi'			=> $kl_resolusi,
							'kl_name_metode'			=> $kl_name_metode,
		);
		$save = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update($data); 
		echo $save;
	}

	public function delSelectedParam(Request $request){
		$data 				= array();
		$id_param_selected 	= $request->input('id_param');
		//$data 	= array('deleted_at'=>date('Y-m-d H:i:s'));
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
	
	public function submitPengajuan(Request $request){
		$id_pengajuan = !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$data 	= array(
		 'st_sample' => 2,
		);		
		$save = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($data);
		echo $save;
	}

}
?>