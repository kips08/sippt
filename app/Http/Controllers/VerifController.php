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

class VerifController extends Controller
{
    //
	public function __construct(){
        // $this->middleware('auth');
    }
	
	public function verif($id,$kode_sample){
		$sample = DB::table('tbl_uji_sample')->select('lhu_tte')->where('id_sample',$id)->where('kode_sample',$kode_sample)->first();
		if($sample->lhu_tte == null){
			return view('verif',['status' => '404']);
		}
		$sample_adendum = DB::table('tbl_uji_sample_adendum')->select('lhu_tte')->where('id_sample_adendum',$id)->where('kode_sample',$kode_sample)->first();
		
		if(isset($sample_adendum) && $sample_adendum->lhu_tte != null){
			return view('verif',['status' => '422']);
		}
		$file = base_path().'/public/LHU/sign/'.$sample->lhu_tte;
		// $file = URL('LHU/sign/'.$sample->lhu_tte);
		
		$result = array();

		// $api_url = "http://10.1.0.254/api/sign/verify";
		$api_url = config('app.tte_verif_url'); //env('TTE_VERIF_URL');
		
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

		return view('verif',['data' => $verif,"name" => $sample->lhu_tte,'status' => '200']);

	}

	public function verif_adendum($id,$kode_sample){
		$sample = DB::table('tbl_uji_sample_adendum')->select('lhu_tte')->where('id_sample',$id)->where('kode_sample',$kode_sample)->first();
		if($sample->lhu_tte == null){
			return view('verif',['status' => '404']);
		}
		$file = base_path().'/public/LHU/sign/'.$sample->lhu_tte;
		// $file = URL('LHU/sign/'.$sample->lhu_tte);
		
		$result = array();

		// $api_url = "http://10.1.0.254/api/sign/verify";
		$api_url = config('app.tte_verif_url'); //env('TTE_VERIF_URL');
		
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

		return view('verif',['data' => $verif,"name" => $sample->lhu_tte,'status' => '200']);

	}
}
