<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;
//use DB;

class ParameterUjisController extends Controller
{

	public function index()
	{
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
			$save = DB::table('uji_parameter')->insertGetId($data);
		}
		echo $save;
	}
	public function delete(Request $request){
		$id_parameter 	= $request->input('id_del');
		$delete = DB::table('uji_parameter')->where('id',$id_parameter)->delete();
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
				$id = $value->id.'Þ'.$value->kriteria_uji.'Þ'.$value->tarif_kriteria_uji;
				$available += array($i=>$id);
				$i++;
			}
		}

		return json_encode($available);
	}
	public function chooseParam(){
		$idsatker = Session::get('_ID_SATKER');
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
		->where('email_pengusul', 'demotarif@gmail.com')
		->where('id_satker', $idsatker)
		->where('status', 0)
		->first();
		$id_pengajuan 	= $pengajuan ->id_pengajuan;
			
		$opsi 			= !empty($pengajuan->opsi_paket)? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker)? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji)? $pengajuan->kode_uji : 0;


        if($type_bayar == 07){
    	$select = array('tbl_tarif.*');
		$layanan = DB::table('tbl_tarif')
		->where('status', 2)
		->get();
		}else
		{
		$select = array('tbl_tarif.*');
		$layanan = DB::table('tbl_tarif')
		->where('status', 0)
		->get();	
		}	
		
		

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan','=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$kategori = DB::table('tbl_jenis_tarif')->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan','=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

	    $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*','tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan','=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=', 'tbl_uji_parameter.id_sample')
		 ->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
		 ->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

        $id_sample = 0;
		$id_kat = 0;

		if($jenis_aju == 01)
		{
		$parameterUji = 'parameterUji2s';
		}else
		{
		$parameterUji = 'parameterUjis';
		}

		return view($parameterUji, ['layanan'=>$layanan,'id_kat'=>$id_kat,'id_sample'=>$id_sample, 'satker'=>$id_satker,'sample'=>$sample,'param'=>$selected_param,'kategori'=>$kategori, 'id_pengajuan'=>$id_pengajuan, 'opsi_paket'=>$opsi, 'total_bayar'=>$total_bayar]);

	}

	public function chooseParam2($id,$kat,$sample){

		$id_pengajuan 	= $id;
		$id_sample = $sample;
		$id_kat = $kat;

	    $idsatker = Session::get('_ID_SATKER');
		$id_pengajuan 	= $id;
		$pengajuan 		= DB::table('tbl_uji_kalibrasi')
		->where('email_pengusul', 'demotarif@gmail.com')
		->where('id_satker', $idsatker)
		->where('status', 0)
		->first();	
		
		$opsi 			= !empty($pengajuan->opsi_paket)? $pengajuan->opsi_paket : '';
		$id_satker 		= !empty($pengajuan->id_satker)? $pengajuan->id_satker : '';
		$jenis_aju 		= !empty($pengajuan->kode_uji)? $pengajuan->kode_uji : 0;

		$type_bayar 	= !empty($pengajuan->type_bayar)? $pengajuan->type_bayar : 0;
        //dd($type_bayar );
        if($type_bayar == 07){
    	$select = array('tbl_tarif.*');
		$layanan = DB::table('tbl_tarif')
		//->Where('id_kode_parameter_uji', 'like', '%'.$id_kat.'%')
		->where('status', 2)
        ->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat,0,4))
		->get();	
		}else
		{
    	$select = array('tbl_tarif.*');
		$layanan = DB::table('tbl_tarif')
		//->Where('id_kode_parameter_uji', 'like', '%'.$id_kat.'%')
        ->where(DB::raw('substr(id_kode_parameter_uji,1,4)'), substr($id_kat,0,4))
		->get();	
		}
		
		
		

		$sample = DB::table('tbl_uji_sample')->leftjoin('tbl_layanan', 'tbl_layanan.id_layanan','=', 'tbl_uji_sample.id_paket')
		->where('id_pengajuan', $id_pengajuan)->get();

		$kategori = DB::table('tbl_jenis_tarif')->get();

		$samplein = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan','=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

	    $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*','tbl_uji_sample.*');

		$selected_param = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_uji_parameter', 'tbl_uji_kalibrasi.id_pengajuan','=', 'tbl_uji_parameter.id_pengajuan')->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=', 'tbl_uji_parameter.id_sample')
		 ->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
		 ->whereNull('tbl_uji_parameter.deleted_at')->orderBy('tbl_uji_parameter.id_sample', 'ASC')->get();

		if($jenis_aju == 01)
		{
		$parameterUji = 'parameterUji2s';
		}else
		{
		$parameterUji = 'parameterUjis';
		}

		return view($parameterUji, ['layanan'=>$layanan, 'satker'=>$id_satker,'id_kat'=>$id_kat,'id_sample'=>$id_sample,'sample'=>$sample,'param'=>$selected_param,'kategori'=>$kategori,'idkat'=>$kat,'id_pengajuan'=>$id_pengajuan, 'opsi_paket'=>$opsi, 'total_bayar'=>$total_bayar]);

	}

	public function storeSelectedParam(Request $request){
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
	public function delSelectedParam(Request $request){
		$data 				= array();
		$id_param_selected 	= $request->input('id_param');
		$id_pengajuan 		= $request->input('id_pengajuan');

		$data 	= array('deleted_at'=>date('Y-m-d H:i:s'));
		$delete = DB::table('tbl_uji_parameter')->where('id_pengajuan',$id_pengajuan )->delete();
		$param 	= DB::table('tbl_uji_parameter')->where('id_pengajuan',$id_pengajuan)->whereNull('deleted_at')->get();
		$total 	= 0;

		$pengajuan 		= DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->first();
		//$opsi_paket  	= $pengajuan->opsi_paket;


		echo $delete;

	}

    public function deleteParamByIdParam(Request $request){
        try{

            DB::table("tbl_uji_parameter")->where("id",$request->id)->delete();

            return response()->json(["status" => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }

	public function saveHasilUji(Request $request){
		$data = array();
		$save = '';
		$id_pengajuan = !empty($request->id_pengajuan)? $request->id_pengajuan : 0;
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
					$data = array('hasil_analisa'=>$hasil, 'updated_by'=>Auth::user()->id);
					$save = DB::table('tbl_uji_parameter')->where('id', $id)->update($data);
				}
			}
		}
		echo $save;
	}

	public function prosesHasilUji2(Request $request){

	   	$data = array();
		$save = '';
		$id_pengajuan = !empty($request->id_pengajuan)? $request->id_pengajuan : 0;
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
					$data = array('hasil_analisa'=>$hasil, 'updated_by'=>Auth::user()->id,'st'=>1);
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

}
?>
