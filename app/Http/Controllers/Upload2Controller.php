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
use Auth;
use Session;

class Upload2Controller extends Controller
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

    public function StoreUploadFile(Request $request)
    {
	  
	 // dd('01');
	  $id_pengajuan = $request->id_pengajuan;
	  $no_billing = $request->no_billing;	
	  
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|max:2048', 'no_billing' => 'required',
	   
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
				
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('file_billing'=>$filename,'no_billing'=>$no_billing));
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
	  //dd($param_satker);	  
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|max:2048',	   
      ]);
     // dd($request->file('gambar2'));
      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/KK';
        $destinationPath = 'KK';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$uploadedFile->move($destinationPath,$filename);
		 
		$data_file = array('file_name' => $filename,'id_pengajuan'=>$id_pengajuan,'param_satker'=>$param_satker,'id_sample'=>$sample,'created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id,'kriteria_uji' => $kriteria_uji);
		DB::table('tbl_uji_parameter')->insert($data_file);
		return response()->json(['success'=>'Berhasil']);		
       }	   
	   return response()->json(['error'=>$validator->errors()->all()]);
     
    }
	public function StoreUploadFile21(Request $request)
    {
	  $id_pengajuan = $request->id_pengajuan;
	
	   $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,png,jpg,pdf,gif,svg|max:2048', 
	   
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
	public function StoreUploadFile2(Request $request)
    {
	  $id_pengajuan = $request->id_pengajuan;
	
	   $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,png,jpg,pdf,gif,svg|max:2048', 
	   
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
		return redirect('DataPengajuan/view/'.$id_pengajuan);		
       }else
	   {
		return redirect('Upload/lhu/'.$id_pengajuan);	   
	   }   
     
      }
	  
	public function StoreUploadFile3(Request $request)
    {
	 
	 $id_pengajuan = $request->id_pengajuan;
      $validator = Validator::make($request->all(), [
       'gambar' => 'required|mimes:jpeg,pdf,png,jpg,gif,svg|max:20048', 
	   
      ]);	  
     // dd($id_pengajuan);
      if ($validator->passes()) {
        $uploadedFile = $request->file('gambar');
    	// $destinationPath = 'public/BB';
        $destinationPath = 'BB';
		$nama_file = $uploadedFile->getClientOriginalName();
		$ext = $uploadedFile->getClientOriginalExtension();
		$filename = time().$id_pengajuan.'.'.$ext;
		$ntpn = $request->ntpn;
		$uploadedFile->move($destinationPath,$filename);				
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('bukti_bayar'=>$filename,'ntpn'=>$ntpn));
	//	return redirect('DataPengajuan/view/'.$id_pengajuan);
        return response()->json(['success'=>'Berhasil']);		
       }else
	   {
		return response()->json(['success'=>'error']);
      //  return redirect('DataPengajuan/view/'.$id_pengajuan);		
	   }     
     } 


    public function StoreUploadFile6(Request $request)
    {
	  
	  $id_pengajuan = $request->id_pengajuan;
	  $id_bayar = $request->id_bayar;	
      $validator = Validator::make($request->all(), [
       'file_bayar' => 'required|mimes:jpeg,png,pdf,jpg,gif,svg|max:2048',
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
}