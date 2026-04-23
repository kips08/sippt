<?php
namespace App\Http\Controllers;
use Validator;
use App\Models\Upload_file;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use App\Models\Log as LogModel;
use Auth;
use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class UploadController extends Controller
{
	public function __construct(){
        $this->middleware('auth');
    }
	 
    public function index(Request $request)
    {
	 //dd('dev');
	 $user_id = Auth::user()->id;
	 $id_pengajuan = $request->id;
	  return view('uploadfile',['id'=>$id_pengajuan]);
    }
	public function KTR(Request $request)
    {
	 $id_pengajuan = $request->id;
	 return view('uploadktr',['id'=>$id_pengajuan]);
    }
	public function photo(Request $request)
    {
	 $user_id = Auth::user()->id;
	 //dd($user_id);
	 return view('photo');
    }
	public function lhu(Request $request)
    {
	 $id_pengajuan = $request->id;
	 return view('uploadlhu',['id'=>$id_pengajuan]);
    }
	public function ttd(Request $request)
    {
	 $id_pengajuan = $request->id;
	 return view('uploadttd',['id'=>$id_pengajuan]);
    }
	public function lhu2(Request $request)
    {
	 $id_pengajuan = $request->id;
	 return view('uploadlhu2',['id'=>$id_pengajuan]);
    }
    public function lhu3(Request $request)
    {
	 $id_pengajuan = $request->id;
	 return view('uploadlhu3',['id'=>$id_pengajuan]);
    }
    public function bb(Request $request)
    {
	 $id_pengajuan = $request->id;
	  return view('uploadbb',['id'=>$id_pengajuan]);
    }
	public function adendum(Request $request)
    {
	 $id_pengajuan = $request->id;
	 return view('uploadadendum',['id'=>$id_pengajuan]);
    }
    public function StoreUploadFile(Request $request)
    {
	  
	 // dd('01');
	  $id_pengajuan = $request->id_pengajuan;
	  $no_billing = $request->no_billing;	
	  
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,png,jpg,pdf|max:20480', 'no_billing' => 'required',
	   
      ]);
     // dd($request->file('gambar2'));
      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/BA';
        $destinationPath = 'BA';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);
		
		$g_billing = DB::table('tbl_uji_kalibrasi')->select('generate_billing')->where('id_pengajuan', $id_pengajuan)->first();
		$plus_g_billing = (int)$g_billing->generate_billing + 1;
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('file_billing'=>$filename,'no_billing'=>$no_billing,'generate_billing'=>$plus_g_billing,'jenis_billing' => 'manual'));
		return response()->json(['success'=>'Berhasil']);		
       }	   
	   return response()->json(['error'=>$validator->errors()->all()]);
     
    }
	
	public function storekontrak(Request $request)
    {
	   $id_pengajuan = $request->id_pengajuan;
	   $sample = $request->sample;
       $param_satker  = $request->param_satker ;	  
	   $kriteria_uji  = $request->kriteria_uji ;	
       $uploadedFile = $request->file('gambar');
	   // $destinationPath2 = 'public/files';
       $destinationPath2 = 'files';
		if (!empty($uploadedFile)) {
			foreach ($uploadedFile as $uf) {
				$nama_file = $uf->getClientOriginalName();
				$ext = $uf->getClientOriginalExtension();
				$filename = time() . $nama_file;
				$uf->move($destinationPath2, $filename);
				$data_file2 = array('file' => $filename, 'file_name' => $nama_file, 'ext' => $ext, 'id_pengajuan' => $id_pengajuan, 'created_at' => date('Y-m-d H:i:s'));
				DB::table('tbl_file_ujikalibrasi')->insert($data_file2);
			}
		}
		
	   if($uploadedFile){
    	// $destinationPath = 'public/KK';
        $destinationPath = 'KK';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);
	   }else
		{ 
	   $filename = "";
		}
	   
	 $data_file = array('file_name' => $filename,'id_pengajuan'=>$id_pengajuan,'param_satker'=>$param_satker,'id_sample'=>$sample,'created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id,'kriteria_uji' => $kriteria_uji);
	 DB::table('tbl_uji_parameter')->insert($data_file);
	 
	
		$data_file = array();
		// $destinationPath = 'public/files';
        $destinationPath = 'files';
		if (!empty($uploadedFile) > 0) {
				foreach ($uploadedFile as $uf) {
					$nama_file = $uf->getClientOriginalName();
					$ext = $uf->getClientOriginalExtension();
					$filename = time() . $nama_file;
					$uf->move($destinationPath, $filename);
					$data_file = array('file' => $filename, 'file_name' => $nama_file, 'ext' => $ext, 'id_pengajuan' => $save, 'created_at' => date('Y-m-d H:i:s'));
					DB::table('tbl_file_ujikalibrasi')->insert($data_file);
		}
		}
		return response()->json(['success'=>'Berhasil']);	
	
    }
	public function StoreUploadFile21(Request $request)
    {
	  $id_pengajuan = $request->id_pengajuan;
	
	   $validator = Validator::make($request->all(), [
       // 'gambar' => 'required|mimes:jpeg,png,jpg,pdf,gif,svg|max:10240', 
       'gambar' => 'required|mimes:pdf|max:20480', 
	   
      ]);
	  
	  ///dd($validator->passes());

      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/LHU';
        $destinationPath = 'LHU';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);
				
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('file_lhu'=>$filename));
		return redirect('DataPengajuan3/view/'.$id_pengajuan);		
       }else
	   {
		return redirect('Upload2/lhu/'.$id_pengajuan);	   
	   }   
     
    }
	
	public function Checksimponi(Request $request)
    {
		$idsatker = Session::get('_ID_SATKER');
		$datasatker  = DB::table('tbl_satuankerja')->select('KDSATKER')->where('tbl_satuankerja.id_satker', $idsatker)->first();
		$Kodesatker = $datasatker->KDSATKER;
		
		$id_pengajuan = $request->id_pengajuan;
		$cekbill = DB::table('tbl_billing')->select('trx_id','kode_billing')->where('id_pengajuan',$id_pengajuan)->orderBy('id','DESC')->first();
		
		$simponi_url = config('app.simponi_url'); //env('SIMPONI_URL');
		$simponi_user = config('app.simponi_user'); //env('SIMPONI_USER');
		$bill = [
			$cekbill->trx_id,   //TR ID Kl
			$simponi_user,  //User ID
			"SIBskji47g55#%a", //Password
			$cekbill->kode_billing,  //kode billing 
			"019",   //kode KL
			"07",   //kode eselon
			$Kodesatker  //kode satker
		];
	
		$client = new \GuzzleHttp\Client();      
		$response = $client->post($simponi_url, [
			'form_params' => [
				'simponi_req' =>  '{"method": "inquirybilling_v2","data": '.json_encode($bill).'}',
				],
		]);	
		
		// $hasil = '{"method":"inquirybilling_v2","data":["2022051327495215","58280","SIBskji47g55#%a","820220513241495","019","07","247246"],"response":{"code":"00","message":"Sukses.","data":["2022051327505040","59649166769","60D291F085CC38CF","2022-05-13 14:06:32","520008000990","7014","2022-05-13 00:00:00"]}}';
	
		$hasil = $response->getBody();
		$array  = json_decode($hasil); 
		$kode = $array->code; 
		if($array->response->code == '00'){
			$update = DB::table('tbl_uji_kalibrasi')
						->where('id_pengajuan', $id_pengajuan)
						->update(array(
							'ntb' => $array->response->data[1],
							'ntpn'=>$array->response->data[2],
							'bank_persepsi'=>$array->response->data[4],
							'channel_pembayaran'=>$array->response->data[5],
							'metode_bayar'=>"Langsung Kas Negara",
							'tgl_bayar' => $array->response->data[3]
						));		  
			$data_file = array('no_billing' => $cekbill->kode_billing,'id_pengajuan'=>$id_pengajuan,'NTB'=>$array->response->data[1],'NTPN'=>$array->response->data[2],'tgl_bayar' => $array->response->data[3]);
			DB::table('tbl_bayar')->insert($data_file);
			return response()->json(['success'=>'Berhasil']);		  
		}else
		{
			return response()->json(['error'=>'Gagal']);
		} 

	}		
	public function Storesimponi(Request $request)
	{
		try {
			$id_pengajuan = $request->id_pengajuan;

			// Debug: unique request ID to trace duplicate calls
			$requestId = uniqid('simponi_', true);

			// Prevent duplicate requests - Cache::add is atomic (returns false if key already exists)
			// $lockKey = 'simponi_lock_' . $id_pengajuan;
			// if (!Cache::add($lockKey, true, 10)) {
			// 	return response()->json(['status' => 'success', 'message' => 'Request sedang diproses.']);
			// }

			$idsatker = Session::get('_ID_SATKER');

			// Debug log: trace function entry
			$user_login = Auth::user();
			LogModel::create([
				'user_name' => $user_login->username,
				'id_satker' => $idsatker,
				'tanggal' => date("Y-m-d H:i:s"),
				'activity' => "Generate Simponi - Entry",
				'keterangan' => "reqId: ".$requestId." | id_pengajuan: ".$id_pengajuan." | time: ".microtime(true)." | ip: ".$request->ip()." | user_agent: ".substr($request->userAgent(), 0, 100)
			]);

			$datasatker  = DB::table('tbl_satuankerja')->select('KDSATKER')->where('tbl_satuankerja.id_satker', $idsatker)->first();
			$datauser  = DB::table('tbl_uji_kalibrasi')->select('jenis_billing','tarif_baru','company_biaya','no_berita_acara','merek_sample')->where('tbl_uji_kalibrasi.id_pengajuan',$id_pengajuan)->first();

			// DB Lock mechanism (100% reliable without external Cache drivers)
			if ($datauser->jenis_billing == 'PROCESSING') {
				// Mencegah request kedua yang masuk saat request pertama belum selesai
				return response()->json(['status' => 'success', 'message' => 'Request sedang diproses.']);
			}
			DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(['jenis_billing' => 'PROCESSING']);

			if($datauser->tarif_baru == 'tidak'){
				$select = array('tbl_uji_parameter.id_pengajuan','tbl_uji_parameter.kriteria_uji','t_tarif.KDTARIF as kdtarif','tbl_uji_parameter.KODE_PP','t_tarif.KDAKUN as kdmak','t_tarif.KODE_PP as kode_peraturan','t_tarif.JMLTARIF as tarif','tbl_uji_parameter.tarif_kriteria_uji AS JMLTARIF','t_tarif.KDMU as kdmu','t_tarif.SATUAN as satuan','tbl_uji_sample.ket_sample');
				$selected_param = DB::table('tbl_uji_parameter')
				->select($select)
				->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=','tbl_uji_parameter.id_sample')
				->join("t_tarif", function ($join) {
					$join->on("t_tarif.KDTARIF", "=", "tbl_uji_parameter.KODE_PARAM")
						->on("t_tarif.JMLTARIF", "=", "tbl_uji_parameter.tarif_kriteria_uji");
				}) 
				->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)    
				->get();
			} else {
				$select = array('tbl_uji_parameter.id_pengajuan','tbl_uji_parameter.kriteria_uji','t_simponi.kdtarif','tbl_uji_parameter.KODE_PP','t_simponi.kdmak','t_simponi.kode_peraturan','t_simponi.tarif','tbl_uji_parameter.tarif_kriteria_uji AS JMLTARIF','t_simponi.kdmu','t_simponi.satuan','tbl_uji_sample.ket_sample');
				$selected_param = DB::table('tbl_uji_parameter')
				->select($select)
				->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=','tbl_uji_parameter.id_sample')
				->join("t_simponi", function ($join) {
					$join->on("t_simponi.kdtarif", "=", "tbl_uji_parameter.KODE_PARAM")
						->on("t_simponi.tarif", "=", "tbl_uji_parameter.tarif_kriteria_uji")
						->on("t_simponi.kode_peraturan", "=", "tbl_uji_parameter.KODE_PP");
				})
				->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)    
				->get();
			}

			// Proses detail
			$Kodesatker = $datasatker->KDSATKER;
			$namapelanggan = $datauser->company_biaya;    
			$namauser = substr($namapelanggan,0,50);   
			$nama_user_valid = preg_replace('/[^a-zA-Z\s]/', '', $namauser); 

			$keterangan = $namauser.' '.$datauser->no_berita_acara.' '.$datauser->merek_sample;
			$keterangan_batas = substr($keterangan,0,200); // Batasi panjang keterangan
			$keterangan_valid = preg_replace('/[^a-zA-Z0-9\s]/', '', $keterangan_batas); // Hapus karakter non-alfanumerik
			$tgl =  Carbon::now()->addDays(7)->format('Y-m-d h:i:s'); 
			$total = 0;
			$i = 0;    
			$req_detail = ''; // Initialize req_detail as empty string
			foreach($selected_param as $p) {
				$i++;    
				$req_detail .= '#'.
					$nama_user_valid.','. // nama_wajib_bayar
					$p->kdtarif.','. // kode_tarif_simponi
					$p->KODE_PP.','. // kode_PP_simponi
					$p->kdmak.','. // kode_akun
					$p->JMLTARIF.','. // nominal_tarif_pnbp
					$p->kdmu.','. // volume
					$p->satuan.','. // satuan_tarif
					$p->JMLTARIF.','. // total_tarif_per_record
					'01'.','. // kode lokasi
					'51'.','. //kode_kabkota
					$keterangan_valid; // keterangan
				$total += $p->JMLTARIF;
			}

			$ddd = substr($req_detail, 1);
			$ddd = explode("#", trim($ddd));
			$dd2 = [];
			foreach($ddd as $data) {
				$newdata = explode(",", trim($data));
				$dd2[] = $newdata;
			}  

			// Prepare request data
			$simponi_url = config('app.simponi_url'); //env('SIMPONI_URL');
			$simponi_user = config('app.simponi_user'); //env('SIMPONI_USER');
			$req_header = [
				$id_pengajuan, // TR ID Kl
				$simponi_user,  //User ID
				"SIBskji47g55#%a", //Password
				$tgl, //expire date
				"019",   //KDDEPT -> kode kl
				"07",   //KDUNIT -> kode eselon 1
				$Kodesatker.'',  //KDSATKER
				"F", //pnbp fungsional
				"1", //1 -> idr
				$total, //nominal billing
				$nama_user_valid, //nama_wajib_bayar
				$Kodesatker.'',   //KDSATKER pemungut
				"999999999999999", //npwp
				"9999999999999999" //niks
			];
			$req_data = [
				"header" => $req_header,
				"detail" => $dd2
			];


			// Send POST request to Simponi
			$simponi_payload = '{"method": "billingcode_v5","data": '.json_encode($req_data).'}';

			// Log request ke Simponi
			LogModel::create([
				'user_name' => $user_login->username,
				'id_satker' => $idsatker,
				'tanggal' => date("Y-m-d H:i:s"),
				'activity' => "Generate Simponi - Request",
				'keterangan' => "reqId: ".$requestId." | id_pengajuan: ".$id_pengajuan." | url: ".$simponi_url
			]);

			$client = new \GuzzleHttp\Client();      
			$response = $client->post($simponi_url, [
				'form_params' => [
					'simponi_req' => $simponi_payload,
				],
			]);  

			// Handle Simponi response
			$statusCode = $response->getStatusCode();
			$hasil = $response->getBody();

			// Log response dari Simponi
			LogModel::create([
				'user_name' => $user_login->username,
				'id_satker' => $idsatker,
				'tanggal' => date("Y-m-d H:i:s"),
				'activity' => "Generate Simponi - Response",
				'keterangan' => "reqId: ".$requestId." | id_pengajuan: ".$id_pengajuan." | status_code: ".$statusCode." | response: ".(string) $hasil
			]);
			$array  = json_decode($hasil); 
		
			if ($statusCode >= 200 && $statusCode < 300) {
				$kode = $array->code; 
				if($array->response->code == '00'){    
					$g_billing = DB::table('tbl_uji_kalibrasi')->select('generate_billing')->where('id_pengajuan', $id_pengajuan)->first();
					$plus_g_billing = (int)$g_billing->generate_billing + 1;   
					DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update([
						'cara_bayar'=>1,
						'no_billing'=>$array->response->data[1],
						'generate_billing'=>$plus_g_billing,
						'jenis_billing' => 'simponi'
					]);

					$data_file = [
						'trx_id' => $array->response->data[0],
						'id_pengajuan'=>$id_pengajuan,
						'kode_billing'=>$array->response->data[1],
						'total_bayar' => $total,
						'tgl_jam_billing'=>$array->response->data[2],
						'tgl_jam_expired_billing' => $array->response->data[3],
						'created_by' => Auth::user()->id,
						'file' => (string) $hasil
					];
					DB::table('tbl_billing')->insert($data_file); 
				} else {
					// Cache::forget($lockKey); // Release lock on error
					DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(['jenis_billing' => null]);
					throw new \Exception('Masalah data kirim simponi: '.$hasil);
				}       
			} else {
				// Cache::forget($lockKey); // Release lock on error
				DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(['jenis_billing' => null]);
				throw new \Exception('Masalah data kirim simponi, status code: ' . $statusCode);
			}

			// Release lock after successful processing
			// Cache::forget($lockKey);

			// Handle file upload
			if (is_null($request->file('gambar'))) {    
				return response()->json(['status'=>'success','message'=>'Berhasil']);        
			} else {
				$uploadedFile = $request->file('gambar');
				$destinationPath = 'BA';
				$nama_file = $uploadedFile->getClientOriginalName();
				$ext = $uploadedFile->getClientOriginalExtension();
				$filename = time().$id_pengajuan.'.'.$ext;
				$uploadedFile->move($destinationPath, $filename);                
				DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(['file_billing'=>$filename]);   
				return response()->json(['status'=>'success','message'=>'Berhasil']);
			}   

		} catch (\Exception $e) {
			// Pastikan lock dilepas jika terjadi error
			DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $request->id_pengajuan)->update(['jenis_billing' => null]);
			
			// Log the exception
			$user_login = Auth::user();
			$idsatker = Session::get('_ID_SATKER');
			$data = [
				'user_name' => $user_login->username,
				'id_satker' => $idsatker,
				'tanggal' => date("Y-m-d H:i:s"),
				'activity' => "Generate Simponi - Error",
				'keterangan' => substr($e->getMessage(), 0, 500)
			];
			LogModel::create($data);

			return response()->json(['status' => 'error', 'pesan' => $e->getMessage()], 500);
		}
	}	  
	public function StoreUploadFile2(Request $request)
    {
		$id_pengajuan = $request->id_pengajuan;

		$validator = Validator::make($request->all(), [
		// 'gambar' => 'required|mimes:jpeg,png,jpg,pdf,gif,svg|max:20480', 
        'gambar' => 'required|mimes:pdf|max:20480', 

		]);
		
		if ($validator->passes()) {
			$uploadedFile = $request->file('gambar');
			// $destinationPath = 'public/LHU';
            $destinationPath = 'LHU';
			$nama_file = $uploadedFile->getClientOriginalName();
			$ext = $uploadedFile->getClientOriginalExtension();
			$explode = explode('.'.$ext,$nama_file);
			$filename = time().$id_pengajuan.$explode[0].'.'.$ext;
			$uploadedFile->move($destinationPath,$filename);

			$tgl 	= date('Y-m-d H:i:s');
			$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('file_lhu'=>$filename,'tgl_upload_lhu'=>$tgl));
			// return redirect('DataPengajuan/view/'.$id_pengajuan);	

			$data = DB::table('tbl_uji_kalibrasi')
						->select('tbl_uji_kalibrasi.*','tbl_jns_uji.jns_pengujian')
						->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
						->where('id_pengajuan', $id_pengajuan)->first();
			
			if($data->jns_pengujian=="Pengujian"){						   
				return redirect('DataPengajuan/view/'.$data->id_pengajuan);		
			} 
			elseif($data->jns_pengujian=="Sampling dan Pengujian")
			{
				return redirect('DataPengajuan/view/'.$data->id_pengajuan);
			}
			elseif($data->jns_pengujian=="Kalibrasi")
			{
				return redirect('DataPengajuan3/view/'.$data->id_pengajuan);
			}
			elseif($data->jns_pengujian=="Sertifikasi")
			{
				return redirect('DataPengajuan4/view/'.$data->id_pengajuan);
			}
			elseif($data->jns_pengujian=="Pelatihan")
			{
				return redirect('DataPengajuan5/view/'.$data->id_pengajuan);
			}
			elseif($data->jns_pengujian=="Inspeksi Teknis")
			{
				return redirect('DataPengajuan6/view/'.$data->id_pengajuan);
			}
			elseif($data->jns_pengujian=="Teknologi Proses dan Mesin")
			{
				return redirect('DataPengajuan7/view/'.$data->id_pengajuan);
			}
			elseif($data->jns_pengujian=="Konsultasi")
			{
				return redirect('DataPengajuan8/view/'.$data->id_pengajuan);
			}
			elseif($data->jns_pengujian=="Inkubator Bisnis")
			{
				return redirect('DataPengajuan9/view/'.$data->id_pengajuan);
			}
			elseif($data->jns_pengujian=="Teknologi Informasi")
			{
				return redirect('DataPengajuan10/view/'.$data->id_pengajuan);
			}		
			elseif($data->jns_pengujian=="Rancang Bangun")
			{
				return redirect('DataPengajuan11/view/'.$data->id_pengajuan);
			}								
			else { ///Jasa lainya
				return redirect('DataPengajuan12/view/'.$data->id_pengajuan);			
			}	
		}else
		{
			return redirect('Upload/lhu/'.$id_pengajuan);	   
		}   
     
    }
	public function StoreUploadFileAdendum(Request $request)
    {
		$id_pengajuan = $request->id_pengajuan;

		$validator = Validator::make($request->all(), [
		// 'gambar' => 'required|mimes:jpeg,png,jpg,pdf,gif,svg|max:20480', 
        'gambar' => 'required|mimes:pdf|max:20480', 

		]);
		
		if ($validator->passes()) {
			$uploadedFile = $request->file('gambar');
			// $destinationPath = 'public/LHU';
            $destinationPath = 'LHU';
			$nama_file = $uploadedFile->getClientOriginalName();
			$ext = $uploadedFile->getClientOriginalExtension();
			$explode = explode($ext,$nama_file);
			$filename = time().$id_pengajuan.$explode[0].'.'.$ext;
			$uploadedFile->move($destinationPath,$filename);

			$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('file_lhu_adendum'=>$filename));
			return redirect('DataPengajuan/adendum/'.$id_pengajuan);		
		}else
		{
			return redirect('Upload/lhu/'.$id_pengajuan);	   
		}   
     
    }
	
	public function StoreUploadFilettd(Request $request)
    {
	  $id_pengajuan = $request->id_pengajuan;
	
	   $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,png,jpg,pdf,gif,svg|max:20480', 
	   
      ]);
	  
      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/LHU';
        $destinationPath = 'LHU';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);
				
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('file_ttd'=>$filename));
		return redirect('DataPengajuan/view/'.$id_pengajuan);		
       }else
	   {
		return redirect('Upload/lhu/'.$id_pengajuan);	   
	   }   
     
      }  
	public function StoreUploadFile3(Request $request)
    {
		$id_pengajuan = $request->id_pengajuan;
		$ebayar = $request->ebayar;
		$idsatker = DB::table('tbl_uji_kalibrasi')->select('id_satker')->where('id_pengajuan', $id_pengajuan)->first();
		$datasatker  = DB::table('tbl_satuankerja')->select('KDSATKER')->where('tbl_satuankerja.id_satker', $idsatker->id_satker)->first();
		$Kodesatker = $datasatker->KDSATKER;
	 
		$validator = Validator::make($request->all(), [
			'gambar' => 'required|mimes:jpeg,pdf,png,jpg,gif,svg|max:20480', 
		]);	  

		if ($validator->passes()) {
			$uploadedFile = $request->file('gambar');
			// $destinationPath = 'public/BB';
            $destinationPath = 'BB';
			$nama_file = $uploadedFile->getClientOriginalName();
			$ext = $uploadedFile->getClientOriginalExtension();
			$filename = time().$id_pengajuan.'.'.$ext;
			$ntpn = $request->ntpn;
			$uploadedFile->move($destinationPath,$filename);
			//-----------------------------------------------simponi-------------------------------------------------------------//
			
			$cekbill = DB::table('tbl_billing')->select('trx_id','kode_billing')->where('id_pengajuan',$id_pengajuan)->orderBy('id','DESC')->first();
			$cekfile = DB::table('tbl_uji_kalibrasi')->select('jenis_billing','file_billing')->where('id_pengajuan',$id_pengajuan)->first();
			
			// if($cekfile->jenis_billing == 'simponi'){

			// 	$simponi_url = env('SIMPONI_URL'); 
			// 	$bill = [
			// 		$cekbill->trx_id,   //TR ID Kl
			// 		env('SIMPONI_USER'),  //User ID
			// 		"SIBskji47g55#%a", //Password
			// 		$cekbill->kode_billing,  //kode billing 
			// 		"019",   //kode KL
			// 		"07",   //kode eselon
			// 		$Kodesatker  //kode satker
			// 	];
			
			// 	$client = new \GuzzleHttp\Client();      
			// 	$response = $client->post($simponi_url, [
			// 		'form_params' => [
			// 			'simponi_req' =>  '{"method": "inquirybilling_v2","data": '.json_encode($bill).'}',
			// 			],
			// 	]);	
				
			// 	// $hasil = '{"method":"inquirybilling_v2","data":["2022051327495215","58280","SIBskji47g55#%a","820220513241495","019","07","247246"],"response":{"code":"00","message":"Sukses.","data":["2022051327505040","59649166769","60D291F085CC38CF","2022-05-13 14:06:32","520008000990","7014","2022-05-13 00:00:00"]}}';
			
			// 	$hasil = $response->getBody();
			// 	$array  = json_decode($hasil); 
			// 	$kode = $array->code; 
			// 	if($array->response->code == '00'){		  
			// 		$update = DB::table('tbl_uji_kalibrasi')
			// 				->where('id_pengajuan', $id_pengajuan)
			// 				->update(array(
			// 					'ntb' => $array->response->data[1],
			// 					'ntpn'=>$array->response->data[2],
			// 					'bank_persepsi'=>$array->response->data[4],
			// 					'channel_pembayaran'=>$array->response->data[5],
			// 					'metode_bayar'=>"Langsung Kas Negara",
			// 					'tgl_bayar' => $array->response->data[3],
			// 					'bukti_bayar'=>$filename
			// 				));		 		  
			// 		$data_file = array('no_billing' => $cekbill->kode_billing,'id_pengajuan'=>$id_pengajuan,'NTB'=>$array->response->data[1],'NTPN'=>$array->response->data[2],'tgl_bayar' => $array->response->data[3]);
			// 		DB::table('tbl_bayar')->insert($data_file);
			// 		return response()->json(['success'=>'Berhasil','message'=>$array->response->message]);		  
			// 	}else
			// 	{
			// 		return response()->json(['error'=>'Gagal','message'=>$array->response->message]);
			// 	} 
			// 	//-----------------------------------------------simponi-------------------------------------------------------------//
			// }else{
				$data = array(
					'bukti_bayar'=>$filename
				);
				if($ntpn != null){
					$data['ntpn'] = $ntpn;
				}
				$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($data);
				//	return redirect('DataPengajuan/view/'.$id_pengajuan);
				return response()->json(['success'=>'Berhasil','message'=>'Berhasil']);		
			// }
		}else
		{
			return response()->json(['success'=>'error','message'=>'Gagal']);
			//  return redirect('DataPengajuan/view/'.$id_pengajuan);		
		}     
    }
	 
	public function StoreUploadFile33(Request $request)
    {	 
	  $id_pengajuan = $request->id_pengajuan;
	  $id_tr = $request->id_prm2;
	  $kode_sample = $request->kode_sample;
		//  dd($request->all());
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|max:20048', 
	   
      ]);	  
     
 	    if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/UJI';
        $destinationPath = 'UJI';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$explode = explode($ext,$nama_file);
		$filename = time().'-'.$explode[0].'.'.$ext;
		$ntpn = $request->ntpn;
		$uploadedFile->move($destinationPath,$filename);				
		$data_file = array('file_name' => $filename,'id_pengajuan'=>$id_pengajuan,'id_tr'=>$id_tr,'created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id,'kode_sample' => $kode_sample);
		DB::table('tbl_file_hasilkalibrasi')->insert($data_file); 
        DB::table('tbl_jadwalkomite')->where('id_tr', $id_tr)->update(['st' => 1]);      
	   return response()->json(['success'=>'Berhasil']);
       }else
	   {
		return response()->json(['success'=>'error']);
      //  return redirect('DataPengajuan/view/'.$id_pengajuan);		
	   }     
     }
	  
    public function StoreUploadFile4(Request $request)
    {
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,png,pdf,jpg|max:20480',	   
      ]);
	  
      $user_id = Auth::user()->id;
      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/user';
        $destinationPath = 'user';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$user_id.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);				
		$update = DB::table('users')->where('id', $user_id)->update(array('gambar'=>$filename));
		Session::put('_POTO',$filename);
		return response()->json(['success'=>'Berhasil']);		
       }	   
	    return response()->json(['error'=>$validator->errors()->all()]);
      }	

    public function StoreUploadFile5(Request $request)
    {
	  //dd('demo');
	  $id_pengajuan = $request->id_pengajuan;
	  $no_billing = $request->no_billing;	
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,png,pdf,jpg,gif,svg|max:20480', 'no_billing' => 'required',
	   'no_billing' => 'required',
	   
      ]);
      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/BA';
        $destinationPath = 'BA';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);
				
		$update = DB::table('tbl_bayar_kontrak')
		->where('id_kontrak', $id_pengajuan)
		->where('status', 0)
		->update(array('file_bill'=>$filename,'nobil'=>$no_billing,'status'=>1));
		return response()->json(['success'=>'Berhasil']);		
       }	   
	   return response()->json(['error'=>$validator->errors()->all()]);
     
    }

    public function StoreUploadFile6(Request $request)
    {
	  
	  $id_pengajuan = $request->id_pengajuan;
	  $id_bayar = $request->id_bayar;	
      $validator = Validator::make($request->all(), [
       'file_bayar' => 'required|mimes:jpeg,png,pdf,jpg,gif,svg|max:20480',
	   'id_bayar' => 'required',
	   
      ]);
	  if ($validator->passes()) {
        $uploadedFile = $request->file('file_bayar');
		
    	// $destinationPath = 'public/BB';
        $destinationPath = 'BB';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_bayar.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);				
		$update = DB::table('tbl_bayar_kontrak')
		->where('id_bayar', $id_bayar)
		->update(array('file_bayar'=>$filename,'status'=>2));
		return response()->json(['success'=>'Berhasil']);		
       }	   
	   return response()->json(['error'=>$validator->errors()->all()]);
     
    }	
	public function StoreUploadsert(Request $request)
    {
	  $id_pengajuan = $request->id_pengajuan;
	  $doket = $request->doket;
	  $dokumen = $request->dokumen;
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,png,pdf,jpg|max:20480',	   
      ]);	  
      $user_id = Auth::user()->id;
	  //dd($doket);
      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/sert';
        $destinationPath = 'sert';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$akses = Session::get('_AKSES');
		$uploadedFile->move($destinationPath,$filename);				
		$data_file = array(
			'keterangan'=>$doket,
			'file' => $filename,
			'file_name' => $nama_file,
			'dokumen' => $dokumen,
			'ext' => $ext,
			'id_pengajuan'=>$id_pengajuan,
			'created_at' => date('Y-m-d H:i:s'),
			'created_by'=>$user_id
		);
		DB::table('tbl_file_ujikalibrasi')->insert($data_file);		
       }	   
	    return response()->json(['error'=>$validator->errors()->all()]);
    }	
	  
	public function StoreUploadsert2(Request $request)
    {
	  $id = $request->id;
	 // dd($id);
	  $doket = $request->doket;
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,png,pdf,jpg|max:20480',	   
      ]);	  
      $user_id = Auth::user()->id;
	  //dd($doket);
      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/sert2';
        $destinationPath = 'sert2';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$akses = Session::get('_ROLEID');
		$uploadedFile->move($destinationPath,$filename);				
		$data_file = array('keterangan'=>$doket,'id_materi' => $id,'filename' => $filename,'role'=>$akses,'created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
		DB::table('tbl_dok_materi')->insert($data_file);		
       }	   
	    return response()->json(['error'=>$validator->errors()->all()]);
    }
	
	public function delDokumen(Request $request)
	{
		//dd($request->id);
		try {

			DB::table("tbl_file_ujikalibrasi")->where("id", $request->id)->delete();

			return response()->json(["status" => "200", "pesan" => "Berhasil"]);
		} catch (\Exception $e) {
			return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
		}
	}
}