<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ApiModel;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{	    
  public function get_all_pengujian2($id=0)
  {
	 $id = base64_decode($id);	
	 //dd($id); 
	 $all = ApiModel::where("kode_uji", "=", "01")->where("id_satker", "=",$id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();			
      return response()->json($all,200);    
  }
 public function get_all_kalibrasi2($id=0)
  {
	$id = base64_decode($id);	
	$all = ApiModel::where("kode_uji", "=", "03")->where("id_satker", "=",$id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
      return response()->json($all,200);    
  }   
 
  public function get_all_sertifikasi2($id)
  {
	 $id = base64_decode($id);	
	 $all = ApiModel::where("kode_uji", "=", "05")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','jenis_pelanggan AS jenis_pelanggan','nama_pelanggan AS nama_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
      return response()->json($all,200);    
  }
  public function get_all_pelatihan2($id)
  {
	 $id = base64_decode($id);	
	 $all = ApiModel::where("kode_uji", "=", "06")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
      return response()->json($all,200);    
  } 
 public function get_all_inspeksiteknis2($id)
  {
	 //dd('01'); 
	 $id = base64_decode($id);	
	 $all = ApiModel::where("kode_uji", "=", "07")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
      return response()->json($all,200);    
  }   
  public function get_all_teknologiproses2($id)
  {
	//dd('01');
	  $id = base64_decode($id);	
      $all = ApiModel::where("kode_uji", "=", "08")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
    return response()->json($all,200);      
  } 
  public function get_all_konsultasi2($id)
  {
	//dd('01');
	  $id = base64_decode($id);	
      $all = ApiModel::where("kode_uji", "=", "09")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
    return response()->json($all,200);      
  }
  public function get_all_inkubator2($id)
  {
	//dd('01');
	  $id = base64_decode($id);	
      $all = ApiModel::where("kode_uji", "=", "10")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
     return response()->json($all,200);      
  }
  
   public function get_all_rbpi2($id)
  {
	//dd('01');
	  $id = base64_decode($id);	
      $all = ApiModel::where("kode_uji", "=", "11")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
     return response()->json($all,200);      
  }
  public function get_all_lainya2($id)
  {
	//dd('01');
	  $id = base64_decode($id);	
      $all = ApiModel::where("kode_uji", "=", "15")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
     return response()->json($all,200);      
  }
      public function get_all_ti2($id)
  {
	//dd('01');
	  $id = base64_decode($id);	
      $all = ApiModel::where("kode_uji", "=", "15")->where("id_satker", "=", $id)
				->select('no_berita_acara AS no_order','nama_pelanggan AS nama_pelanggan','jenis_pelanggan AS jenis_pelanggan','id_satker AS id_satker','tanggal AS tanggal_order','tanggal_selesai AS tanggal_selesai','merek_sample AS keterangan_uji','ket_pengujian AS keterangan_lainya','uraian_pengujian AS uraian_pengujian','total_bayar AS total_bayar','jml_sample AS jml_sample')
			->get();
     return response()->json($all,200);      
  }
  public function post_pengujian2($id=0,Request $request)
  {	  
       
       $id = base64_decode($id);
	  // dd($id);
	   $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){
        $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_uji;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_pengujian;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_sample;
		$insert->kode_uji = "01";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{	 
		 DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker', $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_uji,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_pengujian,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sample,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);				
		}
  }

   public function post_kalibrasi2($id=0,Request $request)
  {
       $id = base64_decode($id);
	   $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){	   
	    $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_kalibrasi;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_kalibrasi;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_alat;
		$insert->kode_uji = "03";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker', $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_kalibrasi,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_kalibrasi,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_alat,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);		
			
		}	
  } 
  public function post_sertifikasi2($id=0,Request $request)
  {
     $id = base64_decode($id);
	   $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');		
		if($cek->jml == 0){		  
	    $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->jenis_sertifikasi = $request->jenis_sertifikasi;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_sertifikasi;
		$insert->ket_pengujian = $request->uraian_sertifikasi;
		$insert->uraian_pengujian = $request->keterangan_lainya;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_sertifikat;
		$insert->kode_uji = "05";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker', $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_sertifikasi,'ket_pengujian'=>$request->uraian_sertifikasi,'uraian_pengujian'=>$request->keterangan_lainya,'jenis_sertifikasi'=>$request->jenis_sertifikasi,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sertifikat,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);		
			
		}	
  } 
  public function post_pelatihan2($id=0,Request $request)
  {
	  $id = base64_decode($id);
	  $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){	
	    $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_pelatihan;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_pelatihan;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_peserta;
		$insert->kode_uji = "06";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker',  $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_pelatihan,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_pelatihan,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_peserta,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);		
		}	
  }  

  public function post_inspeksiteknis2($id=0,Request $request)
  {
	  $id = base64_decode($id);
	  $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){
	   $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_inspeksi;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_inspeksi;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_sample;
		$insert->kode_uji = "07";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker', $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_inspeksi,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_inspeksi,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sample,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);	
		}	
  } 

  public function post_teknologiproses2($id=0,Request $request)
  {
	 
     $id = base64_decode($id);
	 $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){
	    $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_tekpro;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_tekpro;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_sample;
		$insert->kode_uji = "08";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker',  $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_tekpro,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_tekpro,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sample,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);	
		}	
  } 
  public function post_konsultasi2($id=0,Request $request)
  {
	  
	  $id = base64_decode($id);
	  $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){
	   $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker =  $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_konsultasi;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_konsultasi;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = 1;
		$insert->kode_uji = "09";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker',  $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_konsultasi,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_konsultasi,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sample,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);	
		}	
  }
  public function post_inkubator2($id=0,Request $request)
  {
	  $id = base64_decode($id);
	  $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){
	   $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_inkubasi;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_inkubasi;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_sample;
		$insert->kode_uji = "10";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker',  $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_inkubasi,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_inkubasi,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sample,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);	
		}	
  } 
  public function post_ti2($id=0,Request $request)
  {
	  $id = base64_decode($id);
	  $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){
	   $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker =  $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_ti;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_ti;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_sample;
		$insert->kode_uji = "11";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker', $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_uji,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_pengujian,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sample,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);	
		}	
  } 
  
   
  public function post_jasalainya2($id=0,Request $request)
  {
	 $id = base64_decode($id);
	 $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->where('id_satker',$id)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){
	   $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_jasalainya;
		$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_jasalainya;
		$insert->total_bayar = $request->total_bayar;
		$insert->jml_sample = $request->jml_sample;
		$insert->kode_uji = "12";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker', $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_jasalainya,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_jasalainya,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sample,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);	
		}	
  }
  public function post_rbpi2($id=0,Request $request)
  {
	   $id = base64_decode($id);
	  $cek = DB::table('rpt_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $request->no_order)->first();
		$tgl 	= date('Y-m-d H:i:s');
		if($cek->jml == 0){
	   $insert = new ApiModel;
        $insert->no_berita_acara = $request->no_order;       		
        $insert->nama_pelanggan = $request->nama_pelanggan;
		$insert->jenis_pelanggan = $request->jenis_pelanggan;
		$insert->id_satker = $id;
		$insert->tanggal = date('Y-m-d', strtotime($request->tanggal_order));
		$insert->tanggal_selesai = date('Y-m-d', strtotime($request->tanggal_selesai));
		$insert->merek_sample = $request->keterangan_rbpi;
	//	$insert->ket_pengujian = $request->keterangan_lainya;
		$insert->uraian_pengujian = $request->uraian_rbpi;
		$insert->total_bayar = $request->total_bayar;
		//$insert->jml_sample = $request->jml_sample;
		$insert->kode_uji = "15";
        $insert->save();
		return response([
                'status' => true,
                'message' => 'Data berhasil di tambah',
         ], 200);
		}else
		{
		DB::table('rpt_uji_kalibrasi')
		->where('no_berita_acara', $request->no_order)
		->where('id_satker', $id)
		->update(array('nama_pelanggan'=>$request->nama_pelanggan,'jenis_pelanggan'=>$request->jenis_pelanggan,'tanggal'=>date('Y-m-d', strtotime($request->tanggal_order)),'tanggal_selesai'=> date('Y-m-d', strtotime($request->tanggal_selesai)),'merek_sample'=>$request->keterangan_rbpi,'ket_pengujian'=>$request->keterangan_lainya,'uraian_pengujian'=>$request->uraian_rbpi,'total_bayar'=>$request->total_bayar,'jml_sample'=>$request->jml_sample,'updated_at2'=>$tgl));
		return response([
         'status' => true,
                'message' => 'Data berhasil di rubah',
         ], 200);	
		}	
  }  
  public function post_bayar(Request $request)
  {
    $data = file_get_contents('php://input');
	$array  = json_decode($data); 
	$kode0 = $array->simponi_req->data[0];
	$kode1 = $array->simponi_req->data[1];
	$kode2 = $array->simponi_req->data[2];
	$kode3 = $array->simponi_req->data[3];
	$kode4 = $array->simponi_req->data[4];
	$kode5 = $array->simponi_req->data[5];
	
	$datablk  = $array->simponi_req->data; 
//	
   $respone2 = '{"simponi_result":{"method":"activeinquiry_v2","data":["58280","2022101034987075","820221010362521","2C23F9E6BB5EEC0C","2C23F9E6BB5EEC0C","2022-10-10 15:25:04","520002000990","7012","2022-10-10 15:25:04"],"response_code": "3"}}';
 
   $cekbill = DB::table('tbl_billing')->where('status',0)->where('kode_billing',$kode2)->count();
   $cekorder = DB::table('tbl_uji_kalibrasi')->where('no_billing',$kode2)->count();
   $order = DB::table('tbl_uji_kalibrasi')->where('no_billing',$kode2)->first();   
   if($cekbill == 1 && $cekorder == 1){   
   DB::table('tbl_uji_kalibrasi')->where('no_billing',$kode2)->update(array('ntpn'=>$kode3,'ntb'=>$kode1,'metode_bayar'=>"Langsung Kas Negara",'lunas'=>1));
   
   DB::table('tbl_billing')->where('kode_billing', $kode2)->update(array('status'=>1));
  $sel = array('tbl_approval.*', 'users.id as id_user','users.*');		
  $next_approver = DB::table('tbl_approval')
			//->select($sel)
  ->whereNull('tbl_approval.deleted_at')->where('urutan', 7)
  ->where('id_jns_uji', '=',$order->id_jenis_pengujian)			
  ->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
  ->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
  ->get();
   foreach ($next_approver as $key => $value) {  
   $data_inbox 	= array(
				'id_pengajuan'	=> $order->id_pengajuan,
				'approval_by' 	=> $value->user_id,  //#
				'role' 			=> $value->level, //#
				'status' 		=> 1,
				'urutan' 		=> 7,
				'created_at'	=> date('Y-m-d H:i:s')
				);
    }							
	DB::table('tbl_inbox')->where('id_pengajuan', $order->id_pengajuan)->update(array('status'=>3));
   $inbox = DB::table('tbl_inbox')->insert($data_inbox);							
   $data_file = array('no_billing' => $kode2,'id_pengajuan'=>$kode0,'NTB'=>$kode1,'NTPN'=>$kode3,'tgl_bayar' => $kode5,'file' => $data);
	DB::table('tbl_bayar')->insert($data_file);  
   $status = 3;
   $req_data = [
            "method" => "activeinquiry_v2",
            "data" => $datablk,
			"response_code" => $status
   ];  
   }else
   {
   $status = 2;
   $req_data = [
            "method" => "activeinquiry_v2",
            "data" => $datablk,
			"response_code" => $status
   ];     
   } 
   $response = '{"simponi_result": '.json_encode($req_data).'}';    
   return $response;	
			
  } 
 public function update_data_uji(Request $request, $id){
 
        $check = ApiModel::firstWhere('id', $id);
        if($check){
            $data = ApiModel::find($id);
            $data->merek_sample = $request->input('merek_sample');
            $data->ket_pengujian = $request->input('ket_pengujian');
			$data->uraian_pengujian = $request->input('uraian_pengujian');
            $data->save();
              return response([
                'status' => true,
                'message' => 'Data berhasil di rubah',
              ], 200);
        } else {
            
            return response([
                'status' => false,
                'message' => 'Data Tidak ditemukan'
            ], 404);
        }
    }
	public function update_data_kalibrasi(Request $request, $id){
 
        $check = ApiModel::firstWhere('id', $id);
        if($check){
            $data = BarangModel::find($id);
            $data->merek_sample = $request->input('merek_sample');
            $data->ket_pengujian = $request->input('ket_pengujian');
			$data->uraian_pengujian = $request->input('uraian_pengujian');
            $data->save();
              return response([
                'status' => true,
                'message' => 'Data berhasil di rubah',
              ], 200);
        } else {
            
            return response([
                'status' => false,
                'message' => 'Data Tidak ditemukan'
            ], 404);
        }
    }
   public function delete($id){
        $check = ApiModel::firstWhere('id_pengajuan', $id);
        if($check){
            ApiModel::destroy($id);
            return response([
                'status' => true,
                'message' => 'Data Dihapus',
            ], 200);
        } else {
            return response([
                'status' => false,
                'message' => 'Kode Tidak ditemukan'
            ], 404);
        }
    } 
  
}
