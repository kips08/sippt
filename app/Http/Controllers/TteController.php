<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;
use Storage;
use File;
use App\Models\Log as LogModel;

class TteController extends Controller
{
    //
	public function __construct(){
        $this->middleware('auth');
    }
	public function index(){

		 $level = Session::get('_LEVEL_NAME');
		 $akses = Session::get('_AKSES');
		 $user_id = Auth::user()->id;
		 $idsatker = Session::get('_ID_SATKER');

		 $idsatker = Session::get('_KODESATKER');
		 if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_' || Session::get('_LEVEL_NAME') == 'Admin')
		 {
			$tte = DB::table('tbl_tte')
				->select('tbl_tte.*','users.name')
				->join('users','users.id','tbl_tte.created_by')
				->where('id_satker', '=', $idsatker)
				->orderBy('tbl_tte.id', 'desc')
				->get();
			return view('tte',['tte' => $tte,'tte_adendum' => [], 'tte_kwitansi' => [], 'akun' => 'admin']);
		}
		else
		{
			$tte = DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_sample.*','tbl_uji_kalibrasi.no_berita_acara','tbl_uji_kalibrasi.created_at as tgl_order')
				->selectRaw('(select tgl_tte from tbl_tte where tbl_tte.kode_sample = tbl_uji_sample.kode_sample order by tbl_tte.id DESC limit 1) as tgl_tte')
				->join('tbl_uji_sample','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')
				->where('lhu_tte_user_kiri', '=', $user_id)
				->orWhere('lhu_tte_user_kanan', '=', $user_id)
				->orderBy('tbl_uji_sample.status_tte_kanan', 'asc')
				->orderBy('tbl_uji_sample.id_pengajuan', 'desc')
				->get();

			$tte_adendum = DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_sample_adendum.*','tbl_uji_kalibrasi.no_berita_acara','tbl_uji_kalibrasi.created_at as tgl_order')
				->selectRaw('(select tgl_tte from tbl_tte where tbl_tte.kode_sample = tbl_uji_sample_adendum.kode_sample order by tbl_tte.id DESC limit 1) as tgl_tte')
				->join('tbl_uji_sample_adendum','tbl_uji_sample_adendum.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')
				->where('lhu_tte_user_kiri', '=', $user_id)
				->orWhere('lhu_tte_user_kanan', '=', $user_id)
				->orderBy('tbl_uji_sample_adendum.status_tte_kanan', 'asc')
				->orderBy('tbl_uji_sample_adendum.id_pengajuan', 'desc')
				->get();
			$tte_kwitansi = DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_kalibrasi.id_pengajuan','tbl_uji_kalibrasi.status_tte_kwitansi','tbl_uji_kalibrasi.file_kwitansi','tbl_uji_kalibrasi.no_berita_acara','tbl_uji_kalibrasi.no_billing','tbl_uji_kalibrasi.created_at as tgl_order')
				->selectRaw('(select tgl_tte from tbl_tte where tbl_tte.kode_sample = tbl_uji_kalibrasi.no_billing order by tbl_tte.id DESC limit 1) as tgl_tte')
				->where('tte_kwitansi', '=', $user_id)
				->orderBy('tbl_uji_kalibrasi.status_tte_kwitansi', 'asc')
				->orderBy('tbl_uji_kalibrasi.id_pengajuan', 'desc')
				->get();

			return view('tte',['tte' => $tte,'tte_adendum' => $tte_adendum,'tte_kwitansi' => $tte_kwitansi,'akun' => 'balai']);
		}

	}

	public function simpan(Request $request){
		ini_set('max_execution_time', 0);
		// ini_set('allow_url_fopen', '1');
		$user_id = Auth::user()->id;

		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$passphrase 	= !empty($request->passphrase) ? $request->passphrase : '';
		
		$sample = DB::table('tbl_uji_sample')
						->select('tbl_uji_sample.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
						->join('tbl_uji_kalibrasi','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')	
						->where('id_sample',$id)->first();
		// if($sample->lhu_tte == null){
			// $file = URL('LHU/ori/'.$sample->lhu_original);
			$logo = URL('assets/logobsre.png');
		// }else{
			$file = base_path().'/public/LHU/ori/'.$sample->lhu_original;
			// $file = URL('LHU/ori/'.$sample->lhu_original);
		// }
		$jumlah_param = DB::table('tbl_uji_parameter')
					->where('id_sample',$id)->get()->count();

		if($jumlah_param <= 20){
			$page = 2;
		}elseif ($jumlah_param <= 40) {
			$page = 3;
		}elseif ($jumlah_param <= 60) {
			$page = 4;
		}elseif ($jumlah_param <= 80) {
			$page = 5;
		}elseif ($jumlah_param <= 100) {
			$page = 6;
		}elseif ($jumlah_param <= 120) {
			$page = 7;
		}else{
			$total_page = 7;
		}

		if($sample->lhu_tte_user_kiri == $user_id){
			$id_user_tte = $sample->lhu_tte_user_kiri;
			$data_user = DB::table('users')->where('id',$id_user_tte)->first();
			$nik = $data_user->NIK;
		}elseif ($sample->lhu_tte_user_kanan == $user_id) {
			$id_user_tte = $sample->lhu_tte_user_kanan;
			$data_user = DB::table('users')->where('id',$id_user_tte)->first();
			$nik = $data_user->NIK;
		}else{
			return false;
		}
		
		$result = array();

		$api_url = config('app.tte_url'); //env('TTE_URL');
		if($data = @file_get_contents($file) !== false){
			$file_name = basename($file);
			$file_data = file_get_contents($file);
		}else{
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'status' => 'Gagal',
				'deskripsi' => 'File Bermasalah',
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);
			return 'file';
		}

		// $ch = curl_init();
		// curl_setopt_array($ch, array(
		// 	CURLOPT_URL => $api_url,
		// 	CURLOPT_CUSTOMREQUEST => 'OPTIONS',
		// 	CURLOPT_RETURNTRANSFER => true,
		// 	CURLOPT_HEADER => true,
		// 	CURLOPT_NOBODY => true,
		// 	CURLOPT_VERBOSE => true,
		// ));
		// $r = curl_exec($ch);

		// // echo PHP_EOL.'Response Headers:'.PHP_EOL;
		// // print_r($r);
		// curl_close($ch);

		$cek_url = config('app.cek_tte_url'); //env('CEK_TTE_URL');
		$socket = fsockopen($cek_url, 80, $errno, $errstr);
		if ($socket === false) {
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'status' => 'Gagal',
				'deskripsi' => $errno.' : '.$errstr,
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);
			return 'server';
		}
		// if($data = @file_get_contents($logo) !== false){
		// 	$logo_name = basename($logo);
		// 	$logo_data = file_get_contents($logo);
		// }else{
		// 	$data_tte = [
		// 		'tgl_order' => $sample->tgl_order,
		// 		'no_order' => $sample->no_berita_acara,
		// 		'kode_sample' => $sample->kode_sample,
		// 		'kode_lhu' => $sample->kode_lhu,
		// 		'nama_bahan' => $sample->nama_bahan,
		// 		'ket_sample' => $sample->ket_sample,
		// 		'status' => 'Gagal',
		// 		'deskripsi' => 'Logo Bermasalah',
		// 		'id_satker' => $sample->sample_satker,
		// 		'created_by' => $user_id
		// 	];
		// 	$save_tte = DB::table('tbl_tte')->insert($data_tte);
		// 	echo 'taken';
		// }
		
      	$boundary = uniqid(); // Membuat boundary unik
		// $url = URL('tte/verif/'.$sample->id_sample.'/'.$kodesample);
		$data = array(
					"file" => array(
						"name" => $file_name,
						"content" => $file_data,
						"type" => "application/pdf",
					),
					"nik" => $nik,
					"passphrase" => $passphrase,
					"tampilan" => "invisible",
					// "image" => true,
					// "imageTTD" => array(
					// 	"name" => $logo_name,
					// 	"content" => $logo_data,
					// 	"type" => "image/png",
					// ),
					// "page" => $page,
					// "xAxis" => 300,
					// "yAxis" => 230,
					// "width" => 600,
					// "height" => 210
                );

		$post_data = array();

		foreach ($data as $key => $value) {
			if (is_array($value) && isset($value['name'], $value['content'], $value['type'])) {
				// Ini adalah bagian file
				$post_data[] = "--$boundary";
				$post_data[] = "Content-Disposition: form-data; name=\"$key\"; filename=\"{$value['name']}\"";
				$post_data[] = "Content-Type: {$value['type']}";
				$post_data[] = "";
				$post_data[] = $value['content'];
			} else {
				// Ini adalah parameter lainnya
				$post_data[] = "--$boundary";
				$post_data[] = "Content-Disposition: form-data; name=\"$key\"";
				$post_data[] = "";
				$post_data[] = $value;
			}
		}

		$post_data[] = "--$boundary--";
		$post_data[] = "";

		$post_body = implode("\r\n", $post_data);

		$curl = curl_init($api_url);

		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $post_body);

		$tte_akun = config('app.tte_akun');//env('TTE_AKUN');
		$tte_cre = config('app.tte_cre');//env('TTE_CRE');
		curl_setopt($curl, CURLOPT_HTTPHEADER, array(
			"Content-Type: multipart/form-data; boundary=$boundary",
			"Authorization: Basic " . base64_encode("$tte_akun:$tte_cre")
		));

		$response = curl_exec($curl); 
		$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$body = json_decode($response,true);

		if ($http_code >= 200 && $http_code < 300) {
			file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $response);
	
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'tte' => $sample->lhu_original,
				'tgl_tte' => date('d-m-Y h:i:s'),
				'status' => 'Berhasil',
				'deskripsi' => 'Berhasil',
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];

			if($sample->lhu_tte_user_kanan != null && $sample->lhu_tte_user_kiri != null){
				$save = DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('status_tte_kanan'=>1,'status_tte_kiri'=>1,'lhu_tte'=>$sample->lhu_original));
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				// file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $result);
			}elseif($sample->lhu_tte_user_kanan != null){
				$save = DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('status_tte_kanan'=>1,'lhu_tte'=>$sample->lhu_original));
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				// file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $result);
			}elseif($sample->lhu_tte_user_kiri != null) {
				$save = DB::table('tbl_uji_sample')->where('id_sample', $id)->update(array('status_tte_kiri'=>1,'lhu_tte'=>$sample->lhu_original));
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				// file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $result);
			}else{
				$save = 'taken';
			}

			return $save;
		}else{
			if ($body == null && $response == null) {
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Jaringan Atau Server Bermasalah',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'taken';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2031){
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Passphrase Salah',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'pass';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2021){
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Akun Tidak Aktif',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'akun';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2011){
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Akun Tidak Ditemukan',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'nik';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2041){
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Status Sertifikat Expired',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'sertifikat';
			}else{
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Error',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id,
					'response' => json_encode($body, JSON_UNESCAPED_UNICODE)
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'error';
			}
		}
		

		// $target_url = 'http://singa.torche.id:8888/api/sign/pdf?nik='.$nik.'&passphrase='.rawurlencode($passphrase).'&tampilan=invisible'; // Write your URL here
		// $target_url = 'http://10.1.0.243/api/sign/pdf'; // Write your URL here
		
		// $post = array(
		// 	'file' => curl_file_create($file),
		// 	'nik' => '0803202100007062',
		// 	'passphrase' => 'Hantek1234.!',
		// 	'tampilan' => 'invisible'	
		// );
		
		// $ch = curl_init();
		// 	$fp = fopen(base_path().'/public/LHU/sign/'.$sample->lhu_original, 'w');
		// 	curl_setopt($ch, CURLOPT_FILE, $fp);
			
		// 	curl_setopt($ch, CURLOPT_URL,$target_url);
			
		// 	curl_setopt($ch, CURLOPT_POST,1);
			
		// 	curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
			

		// 	$test = curl_exec($ch);
		
		// curl_close($ch);
		
		// fclose($fp);
		// sleep(5);
		// move_uploaded_file($result,base_path().'/public/lhu/sign/tes1.pdf');
		// storage::put('lhu/sign/tes.pdf',$result);
		// file_put_contents(base_path().'/public/LHU/sign/tte4.pdf',$result);
		
		
	}

	public function simpan_adendum(Request $request){
		ini_set('max_execution_time', 0);
		// ini_set('allow_url_fopen', '1');
		$user_id = Auth::user()->id;

		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$passphrase 	= !empty($request->passphrase) ? $request->passphrase : '';
		
		$sample = DB::table('tbl_uji_sample_adendum')
						->select('tbl_uji_sample_adendum.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
						->join('tbl_uji_kalibrasi','tbl_uji_sample_adendum.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')	
						->where('id_sample',$id)->first();
		// if($sample->lhu_tte == null){
			// $file = URL('LHU/ori/'.$sample->lhu_original);
			$logo = URL('assets/logobsre.png');
		// }else{
			$file = base_path().'/public/LHU/ori/'.$sample->lhu_original;
			// $file = URL('LHU/ori/'.$sample->lhu_original);
		// }
		$jumlah_param = DB::table('tbl_uji_parameter')
					->where('id_sample',$id)->get()->count();

		if($jumlah_param <= 20){
			$page = 2;
		}elseif ($jumlah_param <= 40) {
			$page = 3;
		}elseif ($jumlah_param <= 60) {
			$page = 4;
		}elseif ($jumlah_param <= 80) {
			$page = 5;
		}elseif ($jumlah_param <= 100) {
			$page = 6;
		}elseif ($jumlah_param <= 120) {
			$page = 7;
		}else{
			$total_page = 7;
		}

		if($sample->lhu_tte_user_kiri == $user_id){
			$id_user_tte = $sample->lhu_tte_user_kiri;
			$data_user = DB::table('users')->where('id',$id_user_tte)->first();
			$nik = $data_user->NIK;
		}elseif ($sample->lhu_tte_user_kanan == $user_id) {
			$id_user_tte = $sample->lhu_tte_user_kanan;
			$data_user = DB::table('users')->where('id',$id_user_tte)->first();
			$nik = $data_user->NIK;
		}else{
			return false;
		}
		
		$result = array();

		$api_url = config('app.tte_url');
		if($data = @file_get_contents($file) !== false){
			$file_name = basename($file);
			$file_data = file_get_contents($file);
		}else{
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'status' => 'Gagal',
				'deskripsi' => 'File Bermasalah',
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);
			return 'file';
		}

		// $ch = curl_init();
		// curl_setopt_array($ch, array(
		// 	CURLOPT_URL => $api_url,
		// 	CURLOPT_CUSTOMREQUEST => 'OPTIONS',
		// 	CURLOPT_RETURNTRANSFER => true,
		// 	CURLOPT_HEADER => true,
		// 	CURLOPT_NOBODY => true,
		// 	CURLOPT_VERBOSE => true,
		// ));
		// $r = curl_exec($ch);

		// // echo PHP_EOL.'Response Headers:'.PHP_EOL;
		// // print_r($r);
		// curl_close($ch);

		$cek_url = config('app.cek_tte_url'); //env('CEK_TTE_URL');
		$socket = fsockopen($cek_url, 80, $errno, $errstr);
		if ($socket === false) {
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'status' => 'Gagal',
				'deskripsi' => $errno.' : '.$errstr,
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);
			return 'server';
		}
		// if($data = @file_get_contents($logo) !== false){
		// 	$logo_name = basename($logo);
		// 	$logo_data = file_get_contents($logo);
		// }else{
		// 	$data_tte = [
		// 		'tgl_order' => $sample->tgl_order,
		// 		'no_order' => $sample->no_berita_acara,
		// 		'kode_sample' => $sample->kode_sample,
		// 		'kode_lhu' => $sample->kode_lhu,
		// 		'nama_bahan' => $sample->nama_bahan,
		// 		'ket_sample' => $sample->ket_sample,
		// 		'status' => 'Gagal',
		// 		'deskripsi' => 'Logo Bermasalah',
		// 		'id_satker' => $sample->sample_satker,
		// 		'created_by' => $user_id
		// 	];
		// 	$save_tte = DB::table('tbl_tte')->insert($data_tte);
		// 	echo 'taken';
		// }
		
      	$boundary = uniqid(); // Membuat boundary unik
		// $url = URL('tte/verif/'.$sample->id_sample.'/'.$kodesample);
		$data = array(
					"file" => array(
						"name" => $file_name,
						"content" => $file_data,
						"type" => "application/pdf",
					),
					"nik" => $nik,
					"passphrase" => $passphrase,
					"tampilan" => "invisible",
					// "image" => true,
					// "imageTTD" => array(
					// 	"name" => $logo_name,
					// 	"content" => $logo_data,
					// 	"type" => "image/png",
					// ),
					// "page" => $page,
					// "xAxis" => 300,
					// "yAxis" => 230,
					// "width" => 600,
					// "height" => 210
                );

		$post_data = array();

		foreach ($data as $key => $value) {
			if (is_array($value) && isset($value['name'], $value['content'], $value['type'])) {
				// Ini adalah bagian file
				$post_data[] = "--$boundary";
				$post_data[] = "Content-Disposition: form-data; name=\"$key\"; filename=\"{$value['name']}\"";
				$post_data[] = "Content-Type: {$value['type']}";
				$post_data[] = "";
				$post_data[] = $value['content'];
			} else {
				// Ini adalah parameter lainnya
				$post_data[] = "--$boundary";
				$post_data[] = "Content-Disposition: form-data; name=\"$key\"";
				$post_data[] = "";
				$post_data[] = $value;
			}
		}

		$post_data[] = "--$boundary--";
		$post_data[] = "";

		$post_body = implode("\r\n", $post_data);

		$curl = curl_init($api_url);

		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $post_body);

		$tte_akun = config('app.tte_akun');//env('TTE_AKUN');
		$tte_cre = config('app.tte_cre');//env('TTE_CRE');
		curl_setopt($curl, CURLOPT_HTTPHEADER, array(
			"Content-Type: multipart/form-data; boundary=$boundary",
			"Authorization: Basic " . base64_encode("$tte_akun:$tte_cre")
		));

		$response = curl_exec($curl); 
		$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$body = json_decode($response,true);

		if ($http_code >= 200 && $http_code < 300) {
			file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $response);
	
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'tte' => $sample->lhu_original,
				'tgl_tte' => date('d-m-Y h:i:s'),
				'status' => 'Berhasil',
				'deskripsi' => 'Berhasil',
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];

			if($sample->lhu_tte_user_kanan != null && $sample->lhu_tte_user_kiri != null){
				$save = DB::table('tbl_uji_sample_adendum')->where('id_sample', $id)->update(array('status_tte_kanan'=>1,'status_tte_kiri'=>1,'lhu_tte'=>$sample->lhu_original));
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				// file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $result);
			}elseif($sample->lhu_tte_user_kanan != null){
				$save = DB::table('tbl_uji_sample_adendum')->where('id_sample', $id)->update(array('status_tte_kanan'=>1,'lhu_tte'=>$sample->lhu_original));
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				// file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $result);
			}elseif($sample->lhu_tte_user_kiri != null) {
				$save = DB::table('tbl_uji_sample_adendum')->where('id_sample', $id)->update(array('status_tte_kiri'=>1,'lhu_tte'=>$sample->lhu_original));
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				// file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $result);
			}else{
				$save = 'taken';
			}

			return $save;
		}else{
			if ($body == null && $response == null) {
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Jaringan Atau Server Bermasalah',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'taken';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2031){
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Passphrase Salah',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'pass';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2021){
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Akun Tidak Aktif',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'akun';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2011){
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Akun Tidak Ditemukan',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'nik';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2041){
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Status Sertifikat Expired',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'sertifikat';
			}else{
				$data_tte = [
					'tgl_order' => $sample->tgl_order,
					'no_order' => $sample->no_berita_acara,
					'kode_sample' => $sample->kode_sample,
					'kode_lhu' => $sample->kode_lhu,
					'nama_bahan' => $sample->nama_bahan,
					'ket_sample' => $sample->ket_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Error',
					'id_satker' => $sample->sample_satker,
					'created_by' => $user_id,
					'response' => json_encode($body, JSON_UNESCAPED_UNICODE)
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'error';
			}
		}
		

		// $target_url = 'http://singa.torche.id:8888/api/sign/pdf?nik='.$nik.'&passphrase='.rawurlencode($passphrase).'&tampilan=invisible'; // Write your URL here
		// $target_url = 'http://10.1.0.243/api/sign/pdf'; // Write your URL here
		
		// $post = array(
		// 	'file' => curl_file_create($file),
		// 	'nik' => '0803202100007062',
		// 	'passphrase' => 'Hantek1234.!',
		// 	'tampilan' => 'invisible'	
		// );
		
		// $ch = curl_init();
		// 	$fp = fopen(base_path().'/public/LHU/sign/'.$sample->lhu_original, 'w');
		// 	curl_setopt($ch, CURLOPT_FILE, $fp);
			
		// 	curl_setopt($ch, CURLOPT_URL,$target_url);
			
		// 	curl_setopt($ch, CURLOPT_POST,1);
			
		// 	curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
			

		// 	$test = curl_exec($ch);
		
		// curl_close($ch);
		
		// fclose($fp);
		// sleep(5);
		// move_uploaded_file($result,base_path().'/public/lhu/sign/tes1.pdf');
		// storage::put('lhu/sign/tes.pdf',$result);
		// file_put_contents(base_path().'/public/LHU/sign/tte4.pdf',$result);
		
		
	}

	public function simpan_kwitansi(Request $request){
		ini_set('max_execution_time', 0);
		// ini_set('allow_url_fopen', '1');
		$user_id = Auth::user()->id;

		$id 	= !empty($request->id) ? (int)$request->id : 0;
		$passphrase 	= !empty($request->passphrase) ? $request->passphrase : '';
		
		$order = DB::table('tbl_uji_kalibrasi')
				->select(
					'tbl_uji_kalibrasi.id_pengajuan',
					'tbl_uji_kalibrasi.id_satker',
					'tbl_uji_kalibrasi.file_kwitansi',
					'tbl_uji_kalibrasi.tte_kwitansi',
					'tbl_uji_kalibrasi.no_berita_acara',
					'tbl_uji_kalibrasi.no_billing',
					'tbl_uji_kalibrasi.created_at as tgl_order'
				)
				->selectRaw('(select tgl_tte from tbl_tte where tbl_tte.kode_sample = tbl_uji_kalibrasi.no_billing order by tbl_tte.id DESC limit 1) as tgl_tte')
				->where('tbl_uji_kalibrasi.id_pengajuan',$id)				
				->first();
		// if($sample->lhu_tte == null){
			// $file = URL('LHU/ori/'.$sample->lhu_original);
			$logo = URL('assets/logobsre.png');
		// }else{
			$file = base_path().'/public/LHU/ori/'.$order->file_kwitansi;
			// $file = URL('LHU/ori/'.$sample->lhu_original);
		// }


		if($order->tte_kwitansi == $user_id){
			$id_user_tte = $order->tte_kwitansi;
			$data_user = DB::table('users')->where('id',$id_user_tte)->first();
			$nik = $data_user->NIK;
		}else{
			return false;
		}
		
		$result = array();

		$api_url = config('app.tte_url');
		if($data = @file_get_contents($file) !== false){
			$file_name = basename($file);
			$file_data = file_get_contents($file);
		}else{
			$data_tte = [
				'tgl_order' => $order->tgl_order,
				'no_order' => $order->no_berita_acara,
				'kode_sample' => $order->no_billing,
				'kode_lhu' => $order->no_billing,
				'nama_bahan' => '',
				'ket_sample' => $order->merek_sample,
				'status' => 'Gagal',
				'deskripsi' => 'File Bermasalah',
				'id_satker' => $order->id_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);
			return 'file';
		}

		// $ch = curl_init();
		// curl_setopt_array($ch, array(
		// 	CURLOPT_URL => $api_url,
		// 	CURLOPT_CUSTOMREQUEST => 'OPTIONS',
		// 	CURLOPT_RETURNTRANSFER => true,
		// 	CURLOPT_HEADER => true,
		// 	CURLOPT_NOBODY => true,
		// 	CURLOPT_VERBOSE => true,
		// ));
		// $r = curl_exec($ch);

		// // echo PHP_EOL.'Response Headers:'.PHP_EOL;
		// // print_r($r);
		// curl_close($ch);

		$cek_url = config('app.cek_tte_url'); //env('CEK_TTE_URL');
		$socket = fsockopen($cek_url, 80, $errno, $errstr);
		if ($socket === false) {
			$data_tte = [
				'tgl_order' => $order->tgl_order,
				'no_order' => $order->no_berita_acara,
				'kode_sample' => $order->no_billing,
				'kode_lhu' => $order->no_billing,
				'nama_bahan' => '',
				'ket_sample' => $order->merek_sample,
				'status' => 'Gagal',
				'deskripsi' => $errno.' : '.$errstr,
				'id_satker' => $order->id_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);
			return 'server';
		}
		// if($data = @file_get_contents($logo) !== false){
		// 	$logo_name = basename($logo);
		// 	$logo_data = file_get_contents($logo);
		// }else{
		// 	$data_tte = [
		// 		'tgl_order' => $sample->tgl_order,
		// 		'no_order' => $sample->no_berita_acara,
		// 		'kode_sample' => $sample->kode_sample,
		// 		'kode_lhu' => $sample->kode_lhu,
		// 		'nama_bahan' => $sample->nama_bahan,
		// 		'ket_sample' => $sample->ket_sample,
		// 		'status' => 'Gagal',
		// 		'deskripsi' => 'Logo Bermasalah',
		// 		'id_satker' => $sample->sample_satker,
		// 		'created_by' => $user_id
		// 	];
		// 	$save_tte = DB::table('tbl_tte')->insert($data_tte);
		// 	echo 'taken';
		// }
		
      	$boundary = uniqid(); // Membuat boundary unik
		// $url = URL('tte/verif/'.$sample->id_sample.'/'.$kodesample);
		$data = array(
					"file" => array(
						"name" => $file_name,
						"content" => $file_data,
						"type" => "application/pdf",
					),
					"nik" => $nik,
					"passphrase" => $passphrase,
					"tampilan" => "invisible",
					// "image" => true,
					// "imageTTD" => array(
					// 	"name" => $logo_name,
					// 	"content" => $logo_data,
					// 	"type" => "image/png",
					// ),
					// "page" => $page,
					// "xAxis" => 300,
					// "yAxis" => 230,
					// "width" => 600,
					// "height" => 210
                );

		$post_data = array();

		foreach ($data as $key => $value) {
			if (is_array($value) && isset($value['name'], $value['content'], $value['type'])) {
				// Ini adalah bagian file
				$post_data[] = "--$boundary";
				$post_data[] = "Content-Disposition: form-data; name=\"$key\"; filename=\"{$value['name']}\"";
				$post_data[] = "Content-Type: {$value['type']}";
				$post_data[] = "";
				$post_data[] = $value['content'];
			} else {
				// Ini adalah parameter lainnya
				$post_data[] = "--$boundary";
				$post_data[] = "Content-Disposition: form-data; name=\"$key\"";
				$post_data[] = "";
				$post_data[] = $value;
			}
		}

		$post_data[] = "--$boundary--";
		$post_data[] = "";

		$post_body = implode("\r\n", $post_data);

		$curl = curl_init($api_url);

		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $post_body);

		$tte_akun = config('app.tte_akun');//env('TTE_AKUN');
		$tte_cre = config('app.tte_cre');//env('TTE_CRE');
		curl_setopt($curl, CURLOPT_HTTPHEADER, array(
			"Content-Type: multipart/form-data; boundary=$boundary",
			"Authorization: Basic " . base64_encode("$tte_akun:$tte_cre")
		));

		$response = curl_exec($curl); 
		$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$body = json_decode($response,true);

		if ($http_code >= 200 && $http_code < 300) {
			file_put_contents(base_path().'/public/LHU/sign/'.$order->file_kwitansi, $response);
				
			$data_tte = [
				'tgl_order' => $order->tgl_order,
				'no_order' => $order->no_berita_acara,
				'kode_sample' => $order->no_billing,
				'kode_lhu' => $order->no_billing,
				'nama_bahan' => '',
				'ket_sample' => $order->merek_sample,
				'tte' => $order->file_kwitansi,
				'tgl_tte' => date('d-m-Y h:i:s'),
				'status' => 'Berhasil',
				'deskripsi' => 'Berhasil',
				'id_satker' => $order->id_satker,
				'created_by' => $user_id
			];

			if($order->tte_kwitansi != null){
				$save = DB::table('tbl_uji_kalibrasi')->where('tbl_uji_kalibrasi.id_pengajuan', $id)->update(array('status_tte_kwitansi'=>1,'file_kwitansi'=>$order->file_kwitansi));
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				// file_put_contents(base_path().'/public/LHU/sign/'.$sample->lhu_original, $result);
			}else{
				$save = 'taken';
			}

			return $save;
		}else{
			if ($body == null && $response == null) {
				$data_tte = [
					'tgl_order' => $order->tgl_order,
					'no_order' => $order->no_berita_acara,
					'kode_sample' => $order->no_billing,
					'kode_lhu' => $order->no_billing,
					'nama_bahan' => '',
					'ket_sample' => $order->merek_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Jaringan Atau Server Bermasalah',
					'id_satker' => $order->id_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'taken';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2031){
				$data_tte = [
					'tgl_order' => $order->tgl_order,
					'no_order' => $order->no_berita_acara,
					'kode_sample' => $order->no_billing,
					'kode_lhu' => $order->no_billing,
					'nama_bahan' => '',
					'ket_sample' => $order->merek_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Passphrase Salah',
					'id_satker' => $order->id_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'pass';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2021){
				$data_tte = [
					'tgl_order' => $order->tgl_order,
					'no_order' => $order->no_berita_acara,
					'kode_sample' => $order->no_billing,
					'kode_lhu' => $order->no_billing,
					'nama_bahan' => '',
					'ket_sample' => $order->merek_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Akun Tidak Aktif',
					'id_satker' => $order->id_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'akun';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2011){
				$data_tte = [
					'tgl_order' => $order->tgl_order,
					'no_order' => $order->no_berita_acara,
					'kode_sample' => $order->no_billing,
					'kode_lhu' => $order->no_billing,
					'nama_bahan' => '',
					'ket_sample' => $order->merek_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Akun Tidak Ditemukan',
					'id_satker' => $order->id_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'nik';
			}elseif(isset($body['status_code']) && $body['status_code'] == 2041){
				$data_tte = [
					'tgl_order' => $order->tgl_order,
					'no_order' => $order->no_berita_acara,
					'kode_sample' => $order->no_billing,
					'kode_lhu' => $order->no_billing,
					'nama_bahan' => '',
					'ket_sample' => $order->merek_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Status Sertifikat Expired',
					'id_satker' => $order->id_satker,
					'created_by' => $user_id
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'sertifikat';
			}else{
				$data_tte = [
					'tgl_order' => $order->tgl_order,
					'no_order' => $order->no_berita_acara,
					'kode_sample' => $order->no_billing,
					'kode_lhu' => $order->no_billing,
					'nama_bahan' => '',
					'ket_sample' => $order->merek_sample,
					'status' => 'Gagal',
					'deskripsi' => 'Error',
					'id_satker' => $order->id_satker,
					'created_by' => $user_id,
					'response' => json_encode($body, JSON_UNESCAPED_UNICODE)
				];
				$save_tte = DB::table('tbl_tte')->insert($data_tte);
				return 'error';
			}
		}
		

		// $target_url = 'http://singa.torche.id:8888/api/sign/pdf?nik='.$nik.'&passphrase='.rawurlencode($passphrase).'&tampilan=invisible'; // Write your URL here
		// $target_url = 'http://10.1.0.243/api/sign/pdf'; // Write your URL here
		
		// $post = array(
		// 	'file' => curl_file_create($file),
		// 	'nik' => '0803202100007062',
		// 	'passphrase' => 'Hantek1234.!',
		// 	'tampilan' => 'invisible'	
		// );
		
		// $ch = curl_init();
		// 	$fp = fopen(base_path().'/public/LHU/sign/'.$sample->lhu_original, 'w');
		// 	curl_setopt($ch, CURLOPT_FILE, $fp);
			
		// 	curl_setopt($ch, CURLOPT_URL,$target_url);
			
		// 	curl_setopt($ch, CURLOPT_POST,1);
			
		// 	curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
			

		// 	$test = curl_exec($ch);
		
		// curl_close($ch);
		
		// fclose($fp);
		// sleep(5);
		// move_uploaded_file($result,base_path().'/public/lhu/sign/tes1.pdf');
		// storage::put('lhu/sign/tes.pdf',$result);
		// file_put_contents(base_path().'/public/LHU/sign/tte4.pdf',$result);
		
		
	}

	public function del(Request $request){

		$id = !empty($request->id_del) ? (int)$request->id_del : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);


        $ttd_surat = DB::table('tbl_ttd')->where('id',$id)->first();
        $user = Auth::user();
        $idsatker = Session::get('_ID_SATKER');
        $data = [
            'user_name' => $user->username,
            'id_satker' => $idsatker,
            'tanggal' => date("Y-m-d H:i:s"),
            'activity' => "Management ttd surat",
            'ttderangan' => "menghapus ttd surat dengan id : ".$id." - ".$ttd_surat->nama
        ];
		
		$delete = DB::table('tbl_ttd')->where('id',$id)->delete();
        LogModel::create($data);

        echo $delete;
	}

	public function verif($id,$sample){
		$sample = DB::table('tbl_uji_sample')->where('id_sample',$id)->where('kode_sample',$sample)->first();
		if($sample->lhu_tte == null){
			return view('verif',['status' => '404']);
		}
		$file = base_path().'/public/LHU/ori/'.$sample->lhu_tte;
		// $file = URL('LHU/sign/'.$sample->lhu_tte);
		
		$result = array();

		$api_url = "http://10.1.0.243/api/sign/verify";
		
		$file_name = basename($file);
		$file_data = file_get_contents($file);

		$boundary = uniqid(); // Membuat boundary unik

		$data = array(
					"signed_file" => array(
						"name" => $file_name,
						"content" => $file_data,
						"type" => "application/pdf",
					)
					);

		$post_data = array();

		foreach ($data as $key => $value) {
			if (is_array($value) && isset($value['name'], $value['content'], $value['type'])) {
			// Ini adalah bagian file
			$post_data[] = "--$boundary";
			$post_data[] = "Content-Disposition: form-data; name=\"$key\"; filename=\"{$value['name']}\"";
			$post_data[] = "Content-Type: {$value['type']}";
			$post_data[] = "";
			$post_data[] = $value['content'];
			} else {
			// Ini adalah parameter lainnya
			$post_data[] = "--$boundary";
			$post_data[] = "Content-Disposition: form-data; name=\"$key\"";
			$post_data[] = "";
			$post_data[] = $value;
			}
		}

		$post_data[] = "--$boundary--";
		$post_data[] = "";

		$post_body = implode("\r\n", $post_data);

		$curl = curl_init($api_url);

		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $post_body);

		$tte_akun = config('app.tte_akun');//env('TTE_AKUN');
		$tte_cre = config('app.tte_cre');//env('TTE_CRE');
		curl_setopt($curl, CURLOPT_HTTPHEADER, array(
			"Content-Type: multipart/form-data; boundary=$boundary",
			"Authorization: Basic " . base64_encode("$tte_akun:$tte_cre")
		));

		$response = curl_exec($curl); 
		
		$verif = json_decode($response,true);
		// dd($verif['details']->signature_field);
		return view('verif',['data' => $verif,'status' => '200']);

	}



}
