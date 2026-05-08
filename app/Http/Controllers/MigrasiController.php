<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Post; 
use Maatwebsite\Excel\Events\BeforeSheet;
use App\Models\Peserta;
use App\Imports\HImport1;
use App\Imports\HImport2;
use App\ExcelUtils;
use Session;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\PesertaImport;
use App\Exports\PesertaExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use DB;
use Auth;

class MigrasiController extends Controller
{
    public function __construct()
	{
    }

   	public function export_excel()
	{
	  return Excel::download(new PesertaExport, 'Peserta.xlsx');
	}	
	public function upload(Request $request)
    {	   
	    
		ini_set('max_execution_time', 0);
		try {					
			$user_id = Auth::user()->id;
			// dd($request->all());
			$this->validate($request, [
				'gambar' => 'required|mimes:csv,xls,xlsx'
			]);

			// menangkap file excel
			$file = $request->file('gambar');
			$kode_uji = $request->kode_uji;
			//Log::info($kode_uji);
			
			// membuat nama file unik
			$nama_file = rand().$file->getClientOriginalName();
			// $file->move('public/file_upload',$nama_file);       
			$file->move('file_upload',$nama_file);       
		
			$Import = new HImport2();
			$ts = Excel::import($Import, public_path('/file_upload/'.$nama_file));
			//dump($Import);
			// dd($Import);
			// dd($kode_uji ,$Import);
			//$obj = json_encode ($Import->sheetNames, TRUE);	
			$m = count($Import->sheetNames);	
			
			if($m == 1){	
				// $imported  = new PesertaImport($kode_uji); 	
				// config(['excel.import.startRow' => 2]);
				// Excel::import($imported, public_path('/file_upload/'.$nama_file));
				//Excel::toArray(new FileImport($request->month), $file);
				$count = count($Import->sheetData['Sheet1']);
				for ($i=0; $i < $count ; $i++) { 
					if ($Import->sheetData['Sheet1'][$i]['No order'] == null) {
						unset($Import->sheetData['Sheet1'][$i]);
					}
				}
				$data = [];
				$baris = 0;
				foreach($Import->sheetData['Sheet1'] as $row)
				{
					$baris++;

					try {
						$satker = Session::get('_KODESATKER');
					
					$tgl_pengujian  = $this->transformDate($row["TANGGAL"] ?? null, $baris, 'TANGGAL');
					$tgl_selesai    = $this->transformDate($row["TANGGAL SELESAI"] ?? null, $baris, 'TANGGAL SELESAI');
					$tgl_bayar      = $this->transformDate($row["TANGGAL BAYAR"] ?? null, $baris, 'TANGGAL BAYAR');
					$tgl_pengesahan = $this->transformDate($row["TANGGAL PENGESAHAN"] ?? $row["TANGGAL BAYAR"], $baris, 'TANGGAL PENGESAHAN');
					
					// Validasi PROVINSI dan KABKOT terhadap database
					$validProvinsi = true;
					$validKabkot = true;
					$validNegara = true;
					$errorProvinsiKabkot = '';

					if(isset($row["NEGARA"]) && $row["NEGARA"] !== null) {
						$cekNegara = DB::table('tbl_negara')->where('ID', $row["NEGARA"])->first();
						if(!$cekNegara) {
							$validNegara = false;
							$errorProvinsiKabkot = "Kode Negara '{$row["NEGARA"]}' tidak ditemukan di database pada baris {$baris}";
						}
					}

					if(isset($row["PROVINSI"]) && $row["PROVINSI"] !== null) {
						$cekProvinsi = DB::table('tbl_provinsi')->where('kode_provinsi', $row["PROVINSI"])->first();
						if(!$cekProvinsi) {
							$validProvinsi = false;
							$errorProvinsiKabkot = "Kode Provinsi '{$row["PROVINSI"]}' tidak ditemukan di database pada baris {$baris}";
						}
					}

					if(isset($row["KABKOT"]) && $row["KABKOT"] !== null) {
						$cekKabkot = DB::table('tbl_kabupaten')->where('kode_kabupaten', $row["KABKOT"])->first();
						if(!$cekKabkot) {
							$validKabkot = false;
							$errorProvinsiKabkot = "Kode Kabupaten/Kota '{$row["KABKOT"]}' tidak ditemukan di database pada baris {$baris}";
						}
					}

					if(!$validProvinsi && !$validKabkot && !$validNegara) {
						$errorProvinsiKabkot = "Kode Provinsi '{$row["PROVINSI"]}' dan Kode Kabupaten/Kota '{$row["KABKOT"]}' dan Kode Negara '{$row["NEGARA"]}' tidak ditemukan di database pada baris {$baris}";
					}

					if(!$validProvinsi || !$validKabkot || !$validNegara) {
						$datas = [
							"No order" => $row["No order"] ?? '',
							"NAMA PELANGGAN" => $row["NAMA PELANGGAN"] ?? '',
							"TOTAL BAYAR" => '',
							"KETERANGAN " => '',
							"URAIAN " => '',
							"KETERANGAN  LAINYA" => '',
							"JENIS PELANGGAN" => '',
							"TANGGAL" => '',
							"TANGGAL SELESAI" => '',
							"TANGGAL BAYAR" => '',
							"TANGGAL PENGESAHAN" => '',
							"PROVINSI" => $row["PROVINSI"] ?? '',
							"KABKOT" => $row["KABKOT"] ?? '',
							"data" => $errorProvinsiKabkot
						];
						$data[] = $datas;
						continue;
					}

					$vendor = Peserta::where('no_berita_acara',$row["No order"])->where('id_satker',$satker)->where('kode_uji',$kode_uji)->first();
					//return $vendor;
						if($kode_uji == "10" || $kode_uji == "08" || $kode_uji == "07" || $kode_uji == "09" ){
							// if(count($row) == 9){
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["NAMA PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["JENIS PELANGGAN"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){
										if($vendor === null) {
											$cek = Peserta::create([
													'no_berita_acara'=>$row["No order"],
													'nama_pelanggan'=>$row["NAMA PELANGGAN"],
													'id_satker'=>  $satker,
													'total_bayar'=>$row["TOTAL BAYAR"],
													'merek_sample' =>isset($row["KETERANGAN "])?$row["KETERANGAN "]:'-',
													'ket_pengujian' => isset($row["URAIAN "])?$row["URAIAN "]:'-', 
													'uraian_pengujian' => isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-', 
													'jenis_pelanggan' => $row["JENIS PELANGGAN"],
													'kode_uji'=> $kode_uji,
													'st'=> 2,
													'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
													'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
													'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
													'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
													'kode_provinsi' => $row["PROVINSI"],
													'kode_kabupaten' => $row["KABKOT"],
													'kode_negara' => $row["NEGARA"],
													'created_by' => $user_id,
													'created_at' => date('Y-m-d H:i:s')
											]);     
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												);       
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										} else { 
											// dd($row["No order"]);
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'merek_sample'=> isset($row["KETERANGAN "])?$row["KETERANGAN "]:'-',
												'ket_pengujian'=> isset($row["URAIAN "])?$row["URAIAN "]:'-',
												'uraian_pengujian' => isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-',
												'tanggal'=> date('Y-m-d',strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at'=> date('Y-m-d H:i:s')
											));	
												
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Format Tidak Sesuai"
												];
											}
										}
									}else{
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
													
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// 		"TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
						} elseif($kode_uji == "03"){
							// if(count($row) == 10){  
								if($row["No order"] !== null){
									if(isset($row["No order"])  && isset($row["NAMA PELANGGAN"])  && isset($row["JENIS PELANGGAN"])  && isset($row["TOTAL BAYAR"])  && isset($row["JUMLAH ALAT"]) && isset($row["JENIS KLASIFIKASI"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){

										// Validasi JENIS KLASIFIKASI
										$allowedKlasifikasi03 = [
											'SUHU DAN KELEMBABAN',
											'MASSA DAN BESARAN TERKAIT',
											'PANJANG DAN BESARAN TERKAIT',
											'KELISTRIKAN DAN KEMAGNETAN',
											'WAKTU DAN FREKUENSI',
											'AKUSTIK DAN GETARAN',
											'FOTOMETRI DAN RADIOMETRI',
											'INSTRUMEN PENGUJIAN',
											'RADIASI PENGIONAN',
											'PERALATAN KESEHATAN',
										];
										$jenisKlasifikasi03 = strtoupper(trim($row["JENIS KLASIFIKASI"]));
										if(!in_array($jenisKlasifikasi03, $allowedKlasifikasi03)) {
											$datas = [
												"No order" => $row["No order"] ?? '',
												"NAMA PELANGGAN" => $row["NAMA PELANGGAN"] ?? '',
												"TOTAL BAYAR" => '',
												"KETERANGAN " => '',
												"URAIAN " => '',
												"KETERANGAN  LAINYA" => '',
												"JENIS PELANGGAN" => '',
												"JENIS KLASIFIKASI" => $row["JENIS KLASIFIKASI"] ?? '',
												"TANGGAL" => '',
												"TANGGAL SELESAI" => '',
												"TANGGAL BAYAR" => '',
												"TANGGAL PENGESAHAN" => '',
												"PROVINSI" => $row["PROVINSI"] ?? '',
												"KABKOT" => $row["KABKOT"] ?? '',
												"data" => "JENIS KLASIFIKASI '{$row["JENIS KLASIFIKASI"]}' tidak valid pada baris {$baris}. Nilai yang diperbolehkan: " . implode(', ', $allowedKlasifikasi03)
											];
											$data[] = $datas;
											continue;
										}

										if($vendor === null) {
											$cek = Peserta::create([
												'no_berita_acara'=>$row["No order"],
												'nama_pelanggan'=>$row["NAMA PELANGGAN"],
												'id_satker'=>  $satker,
												'total_bayar'=>$row["TOTAL BAYAR"],
												'merek_sample' =>isset($row["KETERANGAN KALIBRASI"])?$row["KETERANGAN KALIBRASI"]:'-',
												'ket_pengujian' => isset($row["URAIAN  KALIBRASI"])?$row["URAIAN  KALIBRASI"]:'-', 
												'uraian_pengujian' => isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-', //
												'jml_sample' => $row["JUMLAH ALAT"],
												'jenis_pelanggan' => $row["JENIS PELANGGAN"],
												'jenis_sertifikasi' => $jenisKlasifikasi03,
												'kode_uji'=> $kode_uji,
												'st'=> 2,
												'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'created_by' => $user_id,
												'created_at' => date('Y-m-d H:i:s')
											]);     
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}  
										} else { 
											// dd($row["No order"]); 
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'uraian_pengujian'=> isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-',
												'merek_sample'=> isset($row["KETERANGAN KALIBRASI"])?$row["KETERANGAN KALIBRASI"]:'-',
												'ket_pengujian'=> isset($row["URAIAN  KALIBRASI"])?$row["URAIAN  KALIBRASI"]:'-',
												'jml_sample' => $row["JUMLAH ALAT"],
												'jenis_sertifikasi' => $jenisKlasifikasi03,
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at'=> date('Y-m-d H:i:s')
											));
											
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										}	
									}else{
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
								
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// 		"TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
							
						} elseif($kode_uji == "05"){
							// if(count($row) == 11){ 
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["NAMA PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["JUMLAH  SERTIFIKAT"]) && isset($row["JENIS PELANGGAN"]) && isset($row["JENIS SERTIFIKASI"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){
										if($vendor === null) {
											$cek = Peserta::create([
												'no_berita_acara'=>$row["No order"],
												'nama_pelanggan'=>$row["NAMA PELANGGAN"],
												'id_satker'=>  $satker,
												'total_bayar'=>$row["TOTAL BAYAR"],
												'merek_sample' =>isset($row["KETERANGAN SERTIFIKASI"])?$row["KETERANGAN SERTIFIKASI"]:'-',
												'ket_pengujian' => isset($row["URAIAN  SERTIFIKASI"])?$row["URAIAN  SERTIFIKASI"]:'-', 
												'uraian_pengujian' => isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-', //
												'jml_sample' => $row["JUMLAH  SERTIFIKAT"],
												'jenis_pelanggan' => $row["JENIS PELANGGAN"],
												'jenis_sertifikasi' => $row["JENIS SERTIFIKASI"],
												'kode_uji'=> $kode_uji,
												'st'=> 2,
												'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'created_by' => $user_id,
												'created_at' => date('Y-m-d H:i:s')
											]);          
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										} else { 
											// dd($row["No order"]); 
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'uraian_pengujian'=> isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-',
												'jenis_sertifikasi'=> $row["JENIS SERTIFIKASI"],
												'merek_sample'=> isset($row["KETERANGAN SERTIFIKASI"])?$row["KETERANGAN SERTIFIKASI"]:'-',
												'ket_pengujian'=> isset($row["URAIAN  SERTIFIKASI"])?$row["URAIAN  SERTIFIKASI"]:'-',
												'jml_sample'=> $row["JUMLAH  SERTIFIKAT"],
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at'=> date('Y-m-d H:i:s')
											));
											
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										}	
									}else{
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
								
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// 		"TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
							
						} elseif($kode_uji == "06"){ 
							// if(count($row) == 10){ 
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["NAMA PELANGGAN"]) && isset($row["JENIS PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["JUMLAH PESERTA"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){
										if($vendor === null) {
											$cek = Peserta::create([
												'no_berita_acara'=>$row["No order"],
												'nama_pelanggan'=>$row["NAMA PELANGGAN"],
												'id_satker'=>  $satker,
												'total_bayar'=>$row["TOTAL BAYAR"],
												'merek_sample' =>isset($row["KETERANGAN"])?$row["KETERANGAN"]:'-',
												'ket_pengujian' => isset($row["URAIAN "])?$row["URAIAN "]:'-', 
												'uraian_pengujian' => isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-', 
												'jml_sample' => $row["JUMLAH PESERTA"],
												'jenis_pelanggan' => $row["JENIS PELANGGAN"],
												'kode_uji'=> $kode_uji,
												'st'=> 2,
												'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'created_by' => $user_id,
												'created_at' => date('Y-m-d H:i:s')
											]);   
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}    
										} else { 
											// dd($row["No order"]); 
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'merek_sample'=> isset($row["KETERANGAN"])?$row["KETERANGAN"]:'-',
												'ket_pengujian'=> isset($row["URAIAN "])?$row["URAIAN "]:'-',
												'uraian_pengujian'=> isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-',
												'jml_sample'=> $row["JUMLAH PESERTA"],
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at'=> date('Y-m-d H:i:s')
											));

											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										}	
									}else{
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
								
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// 		"TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
							
						} elseif($kode_uji == "11"){ 
							// if(count($row) == 9){ 
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["NAMA PELANGGAN"]) && isset($row["JENIS PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){
										if($vendor === null) {
											$cek = Peserta::create([
												'no_berita_acara'=>$row["No order"],
												'nama_pelanggan'=>$row["NAMA PELANGGAN"],
												'id_satker'=>  $satker,
												'total_bayar'=>$row["TOTAL BAYAR"],
												'merek_sample' =>isset($row["KETERANGAN PENGUJIAN"])?$row["KETERANGAN PENGUJIAN"]:'-',
												'ket_pengujian' => isset($row["URAIAN PENGUJIAN"])?$row["URAIAN PENGUJIAN"]:'-', 
												'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:'-', 
												'jenis_pelanggan' => $row["JENIS PELANGGAN"],
												'kode_uji'=> $kode_uji,
												'st'=> 2,
												'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'created_by' => $user_id,
												'created_at' => date('Y-m-d H:i:s')
											]);      
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											} 
										} else { 
											// dd($row["No order"]); 
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'merek_sample'=> isset($row["KETERANGAN PENGUJIAN"])?$row["KETERANGAN PENGUJIAN"]:'-',
												'ket_pengujian'=> isset($row["URAIAN PENGUJIAN"])?$row["URAIAN PENGUJIAN"]:'-',
												'uraian_pengujian'=> isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:'-',
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at'=> date('Y-m-d H:i:s')
											));

											if($cek){											
													$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										}	
									}else{
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
								
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// "TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
							
						} elseif($kode_uji == "18"){
							// if(count($row) == 11){ 
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["NAMA PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["JUMLAH  VERIFIKASI"]) && isset($row["JENIS PELANGGAN"]) && isset($row["JENIS VERIFIKASI"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){
										if($vendor === null) {
											$cek = Peserta::create([
												'no_berita_acara'=>$row["No order"],
												'nama_pelanggan'=>$row["NAMA PELANGGAN"],
												'id_satker'=>  $satker,
												'total_bayar'=>$row["TOTAL BAYAR"],
												'merek_sample' =>isset($row["KETERANGAN VERIFIKASI"])?$row["KETERANGAN VERIFIKASI"]:'-',
												'ket_pengujian' => isset($row["URAIAN  VERIFIKASI"])?$row["URAIAN  VERIFIKASI"]:'-', 
												'uraian_pengujian' => isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-', //
												'jml_sample' => $row["JUMLAH  VERIFIKASI"],
												'jenis_pelanggan' => $row["JENIS PELANGGAN"],
												'jenis_sertifikasi' => $row["JENIS VERIFIKASI"],
												'kode_uji'=> $kode_uji,
												'st'=> 2,
												'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'created_by' => $user_id,
												'created_at' => date('Y-m-d H:i:s')
											]);          
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										} else { 
											// dd($row["No order"]); 
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'uraian_pengujian'=> isset($row["KETERANGAN  LAINYA"])?$row["KETERANGAN  LAINYA"]:'-',
												'jenis_sertifikasi'=> $row["JENIS VERIFIKASI"],
												'merek_sample'=> isset($row["KETERANGAN VERIFIKASI"])?$row["KETERANGAN VERIFIKASI"]:'-',
												'ket_pengujian'=> isset($row["URAIAN  VERIFIKASI"])?$row["URAIAN  VERIFIKASI"]:'-',
												'jml_sample'=> $row["JUMLAH  VERIFIKASI"],
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at' => date('Y-m-d H:i:s')
											));
											
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										}	
									}else{
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
								
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// 		"TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
							
						} elseif($kode_uji == "19"){
							// if(count($row) == 10){ 
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["NAMA PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["JENIS PELANGGAN"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){
										if($vendor === null) {
											$cek = Peserta::create([
												'no_berita_acara'=>$row["No order"],
												'nama_pelanggan'=>$row["NAMA PELANGGAN"],
												'id_satker'=>  $satker,
												'total_bayar'=>$row["TOTAL BAYAR"],
												'merek_sample' =>isset($row["KETERANGAN PENGUJIAN"])?$row["KETERANGAN PENGUJIAN"]:'-',
												'ket_pengujian' => isset($row["URAIAN PENGUJIAN"])?$row["URAIAN PENGUJIAN"]:'-', 
												'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:'-', 
												'jml_sample' => 1,
												'jenis_pelanggan' => $row["JENIS PELANGGAN"],
												'kode_uji'=> $kode_uji,
												'st'=> 2,
												'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'created_by' => $user_id,
												'created_at' => date('Y-m-d H:i:s')
											]);     
											if($cek){										
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												);   
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										} else  { 
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'merek_sample'=> isset($row["KETERANGAN PENGUJIAN"])?$row["KETERANGAN PENGUJIAN"]:'-',
												'ket_pengujian'=> isset($row["URAIAN PENGUJIAN"])?$row["URAIAN PENGUJIAN"]:'-',
												'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:'-',
												'jml_sample'=> 1,
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at' => date('Y-m-d H:i:s')
											));
											if($cek){										
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												);   
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										}
									}else{
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
								
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// "TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
							// dd($datas);
							
						} elseif ($kode_uji == "12" || $kode_uji == "15") {
							// if(count($row) == 9){
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["NAMA PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["JENIS PELANGGAN"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){
										if($vendor === null) {
											$cek = Peserta::create([
													'no_berita_acara'=>$row["No order"],
													'nama_pelanggan'=>$row["NAMA PELANGGAN"],
													'id_satker'=>  $satker,
													'total_bayar'=>$row["TOTAL BAYAR"],
													'merek_sample' =>isset($row["KETERANGAN"])?$row["KETERANGAN"]:'-',
													'ket_pengujian' => isset($row["URAIAN"])?$row["URAIAN"]:'-', 
													'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:-'', 
													'jenis_pelanggan' => $row["JENIS PELANGGAN"],
													'kode_uji'=> $kode_uji,
													'st'=> 2,
													'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
													'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
													'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
													'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
													'kode_provinsi' => $row["PROVINSI"],
													'kode_kabupaten' => $row["KABKOT"],
													'kode_negara' => $row["NEGARA"],
													'created_by' => $user_id,
													'created_at' => date('Y-m-d H:i:s')
											]);     

											if($cek){										
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										} else { 
											// dd($row["No order"]);
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'merek_sample'=> isset($row["KETERANGAN"])?$row["KETERANGAN"]:'-',
												'ket_pengujian'=> isset($row["URAIAN"])?$row["URAIAN"]:'-',
												'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:-'',
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at' => date('Y-m-d H:i:s')
											));
											if($cek){
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												); 
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
											
										}
									}else{
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
													
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// 		"TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
						}elseif($kode_uji == "01"){
							// if(count($row) == 10){ 
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["NAMA PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["JUMLAH SAMPLE"]) && isset($row["JENIS PELANGGAN"]) && isset($row["JENIS KLASIFIKASI"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){									

										// Validasi JENIS KLASIFIKASI
										$allowedKlasifikasi01 = [
											'FISIKA',
											'KIMIA',
											'MEKANIK',
											'MIKROBIOLOGI',
											'LINGKUNGAN',
											'ELEKTRONIKA',
											'TELEMATIKA',
											'KELISTRIKAN',
										];
										$jenisKlasifikasi01 = strtoupper(trim($row["JENIS KLASIFIKASI"]));
										if(!in_array($jenisKlasifikasi01, $allowedKlasifikasi01)) {
											$datas = [
												"No order" => $row["No order"] ?? '',
												"NAMA PELANGGAN" => $row["NAMA PELANGGAN"] ?? '',
												"TOTAL BAYAR" => '',
												"KETERANGAN " => '',
												"URAIAN " => '',
												"KETERANGAN  LAINYA" => '',
												"JENIS PELANGGAN" => '',
												"JENIS KLASIFIKASI" => $row["JENIS KLASIFIKASI"] ?? '',
												"TANGGAL" => '',
												"TANGGAL SELESAI" => '',
												"TANGGAL BAYAR" => '',
												"TANGGAL PENGESAHAN" => '',
												"PROVINSI" => $row["PROVINSI"] ?? '',
												"KABKOT" => $row["KABKOT"] ?? '',
												"data" => "JENIS KLASIFIKASI '{$row["JENIS KLASIFIKASI"]}' tidak valid pada baris {$baris}. Nilai yang diperbolehkan: " . implode(', ', $allowedKlasifikasi01)
											];
											$data[] = $datas;
											continue;
										}

										if($vendor === null) {
											$cek = Peserta::create([
												'no_berita_acara'=>$row["No order"],
												'nama_pelanggan'=>$row["NAMA PELANGGAN"],
												'id_satker'=>  $satker,
												'total_bayar'=>$row["TOTAL BAYAR"],
												'merek_sample' =>isset($row["KETERANGAN PENGUJIAN"])?$row["KETERANGAN PENGUJIAN"]:'-',
												'ket_pengujian' => isset($row["URAIAN PENGUJIAN"])?$row["URAIAN PENGUJIAN"]:'-', 
												'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:'-', 
												'jml_sample' => $row["JUMLAH SAMPLE"],
												'jenis_pelanggan' => $row["JENIS PELANGGAN"],
												'jenis_sertifikasi' => $jenisKlasifikasi01,
												'kode_uji'=> $kode_uji,
												'st'=> 2,
												'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'created_by' => $user_id,
												'created_at' => date('Y-m-d H:i:s')
											]);       
											if($cek){										
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												);   
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										} else  { 
											// dd($row[0]);
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'merek_sample'=> isset($row["KETERANGAN PENGUJIAN"])?$row["KETERANGAN PENGUJIAN"]:'-',
												'ket_pengujian'=> isset($row["URAIAN PENGUJIAN"])?$row["URAIAN PENGUJIAN"]:'-',
												'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:'-',
												'jml_sample'=> $row["JUMLAH SAMPLE"],
												'jenis_sertifikasi' => $jenisKlasifikasi01,
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at' => date('Y-m-d H:i:s')
											));
											if($cek){										
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												);  
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										}
									}else {
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
								
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// "TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
							// dd($datas);
						}else {
							// if(count($row) == 10){ 
								if($row["No order"] !== null){
									if(isset($row["No order"]) && isset($row["NAMA PELANGGAN"]) && isset($row["TOTAL BAYAR"]) && isset($row["JUMLAH SAMPLE"]) && isset($row["JENIS PELANGGAN"]) && isset($row["TANGGAL"]) && isset($row["TANGGAL SELESAI"]) && isset($row["TANGGAL BAYAR"]) && isset($row["PROVINSI"]) && isset($row["KABKOT"])){									
										if($vendor === null) {
											$cek = Peserta::create([
												'no_berita_acara'=>$row["No order"],
												'nama_pelanggan'=>$row["NAMA PELANGGAN"],
												'id_satker'=>  $satker,
												'total_bayar'=>$row["TOTAL BAYAR"],
												'merek_sample' =>isset($row["KETERANGAN PENGUJIAN"])?$row["KETERANGAN PENGUJIAN"]:'-',
												'ket_pengujian' => isset($row["URAIAN PENGUJIAN"])?$row["URAIAN PENGUJIAN"]:'-', 
												'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:'-', 
												'jml_sample' => $row["JUMLAH SAMPLE"],
												'jenis_pelanggan' => $row["JENIS PELANGGAN"],
												'kode_uji'=> $kode_uji,
												'st'=> 2,
												'tanggal' => date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai' => date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar' => date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'created_by' => $user_id,
												'created_at' => date('Y-m-d H:i:s')
											]);       
											if($cek){										
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Tambah"
													]
												);   
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										} else  { 
											// dd($row[0]);
											$cek = DB::table('rpt_uji_kalibrasi')
											->where('no_berita_acara', '=', $row["No order"])
											->where('id_satker', '=', $satker)
											->where('kode_uji', '=', $kode_uji)
											->update(array(
												'updated_by'=>$user_id,
												'st'=> 2,
												'nama_pelanggan'=> $row["NAMA PELANGGAN"],
												'jenis_pelanggan'=> $row["JENIS PELANGGAN"],
												'total_bayar'=> $row["TOTAL BAYAR"],
												'merek_sample'=> isset($row["KETERANGAN PENGUJIAN"])?$row["KETERANGAN PENGUJIAN"]:'-',
												'ket_pengujian'=> isset($row["URAIAN PENGUJIAN"])?$row["URAIAN PENGUJIAN"]:'-',
												'uraian_pengujian' => isset($row["KETERANGAN LAINYA"])?$row["KETERANGAN LAINYA"]:'-',
												'jml_sample'=> $row["JUMLAH SAMPLE"],
												'tanggal'=> date('Y-m-d', strtotime($tgl_pengujian)),
												'tanggal_selesai'=> date('Y-m-d', strtotime($tgl_selesai)),
												'tanggal_bayar'=> date('Y-m-d', strtotime($tgl_bayar)),
												'tanggal_pengesahan' => date('Y-m-d', strtotime($tgl_pengesahan)),
												'kode_provinsi' => $row["PROVINSI"],
												'kode_kabupaten' => $row["KABKOT"],
												'kode_negara' => $row["NEGARA"],
												'updated_at' => date('Y-m-d H:i:s')
											));
											if($cek){										
												$datas = array_merge(
													$row,
													[
														"tgl_selesai" => date('Y-m-d', strtotime($tgl_selesai)),
														"tgl_order" => date('Y-m-d', strtotime($tgl_pengujian)),
														"tgl_bayar" => date('Y-m-d', strtotime($tgl_bayar)),
														"tgl_pengesahan" => date('Y-m-d', strtotime($tgl_pengesahan)),
														"data" => "Ubah"
													]
												);  
											}else{
												$datas = [
													"No order" => '',
													"NAMA PELANGGAN" => '',
													"TOTAL BAYAR" => '',
													"KETERANGAN " => '',
													"URAIAN " => '',
													"KETERANGAN  LAINYA" => '',
													"JENIS PELANGGAN" => '',
													"TANGGAL" => '',
													"TANGGAL SELESAI" => '',
													"TANGGAL BAYAR" => '',
													"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
													"data" =>"Gagal Ditambahkan"
												];
											}
										}
									}else {
										$datas = [
											"No order" => '',
											"NAMA PELANGGAN" => '',
											"TOTAL BAYAR" => '',
											"KETERANGAN " => '',
											"URAIAN " => '',
											"KETERANGAN  LAINYA" => '',
											"JENIS PELANGGAN" => '',
											"TANGGAL" => '',
											"TANGGAL SELESAI" => '',
											"TANGGAL BAYAR" => '',
											"TANGGAL PENGESAHAN" => '',
													"PROVINSI" => '',
													"KABKOT" => '',
											"data" =>"Format Tidak Sesuai di baris {$baris}"
										];
									}
								}
								
							// }else{
							// 	$datas = [
							// 		"No order" => '',
							// 		"NAMA PELANGGAN" => '',
							// 		"TOTAL BAYAR" => '',
							// 		"KETERANGAN " => '',
							// 		"URAIAN " => '',
							// 		"KETERANGAN  LAINYA" => '',
							// 		"JENIS PELANGGAN" => '',
							// 		"TANGGAL" => '',
							// 		"TANGGAL SELESAI" => '',
							// 		"TANGGAL BAYAR" => '',
							// "TANGGAL PENGESAHAN" => '',
							// 		"data" =>"Gagal"
							// 	];
							// }
							// dd($datas);
						} 	 
						$data[] = $datas;	
					} catch (\Throwable $e) {
						// Tangkap error dan teruskan ke baris berikutnya

						return response()->json([
							'status' => 400,
							'pesan'  => "❌ Error di baris {$baris}: " . $e->getMessage(),
							'data'   => $row,
						]);
					}		
				} 
				return response()->json(["status" => "200", "kode_uji" =>$kode_uji, "pesan" => $data]);	
			}else
			{
				return response()->json(["status" => "400", "kode_uji" =>$kode_uji, "pesan" => "Kesalahan Format File, cek jumlah Sheet"]);	
				// return redirect('/admin/activity/peserta/'.$id)->withInfo('Kesalahan Format File, cek jumlah Sheet');        	
			}
		} catch (\Exception $e) {
			return response()->json([
				'status' => 400,
				'pesan'  => "❌ Terjadi kesalahan saat memproses file: " . $e->getMessage(),
			]);
		}
	}

	public function transformDate($value, $baris = null, $kolom = 'tanggal')
	{
		// Kosong langsung null
		if (empty($value)) return null;

		// Jika berupa object DateTime (misal dari Excel), langsung format
		if ($value instanceof \DateTime) {
			return $value->format('Y-m-d');
		}

		// Jika berupa angka (Excel numeric date)
		if (is_numeric($value)) {
			// Excel serial number (mulai dari 1900)
			return \Carbon\Carbon::createFromTimestamp(($value - 25569) * 86400)->format('Y-m-d');
		}

		// Bersihkan spasi dan ubah "/" jadi "-"
		$value = trim(str_replace('/', '-', $value));

		// Coba beberapa format umum
		$formats = ['Y-m-d', 'd-m-Y', 'Y-m-d H:i:s', 'd-m-Y H:i:s'];

		foreach ($formats as $format) {
			$dt = \DateTime::createFromFormat($format, $value);
			if ($dt && $dt->format($format) === $value) {
				return $dt->format('Y-m-d');
			}
		}

		// Terakhir, coba strtotime() biasa
		$timestamp = strtotime($value);
		if ($timestamp !== false) {
			return date('Y-m-d', $timestamp);
		}

		// Kalau semua gagal → error info lengkap
		return response()->json([
			'status' => 400,
			'pesan' => "❌ Format tanggal tidak dikenali di baris {$baris}, kolom {$kolom}: '{$value}'. Gunakan format Y-m-d atau Y/m/d."
		]);
	}
}