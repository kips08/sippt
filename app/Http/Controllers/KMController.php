<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;

class KMController extends Controller
{
    //
	public function __construct(){
        $this->middleware('auth');
    }
	
	public function index(){
		$km = '';
		$kategori = '';
		if(Session::get('_KM') > 0){	
			$select = array('tbl_km.*','tbl_kategori_km.nama_kat');
			$km = DB::table('tbl_km')->select($select)->where('tbl_km.deleted_at', null)->join('tbl_kategori_km', 'tbl_km.kategori', '=', 'tbl_kategori_km.id_kat')->get();
			return view('km',['km' => $km]);		
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}	
	
	public function add($id=0){
		$km = '';
		$kategori = '';
		if(Session::get('_KM') > 0){
			$kategori = DB::table('tbl_kategori_km')->where('tbl_kategori_km.deleted_at', null)->get();		
			if($id > 0){
				$km = DB::table('tbl_km')->where('id_km', $id)->first();							
			}
			return view('km_frm',['km' => $km,'kategori'=>$kategori]);
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}
	
	public function simpan(Request $request){		
		$id_km = !empty($request->id_km) ? (int)$request->id_km : 0;
		$judul = !empty($request->judul) ? ucwords($request->judul) : '';
		$tgl = !empty($request->tgl) ? date('Y-m-d', strtotime($request->tgl)) : 0;	
		$kategori = !empty($request->kategori) ? (int)$request->kategori : 0;
		$expired = !empty($request->tgl_exp)? date('Y-m-d', strtotime($request->tgl_exp)) : 0;
		$berita = !empty($request->berita) ? ucwords($request->berita) : '';
		$uploadedFile = !empty($request->file('userfile')) ? $request->file('userfile') : '';	
		$save = '';		
		$data = array();	
		$this->validate($request, [			
			'userfile' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048'
		]);
		$data = array(			
			'judul'			=> $judul,
			'berita'		=> $berita,
			'tgl'			=> $tgl,
			'expired_at'	=> $expired,
			'kategori'		=> $kategori			
		);
		
		// $destinationPath = 'public/uploads';	
        $destinationPath = 'uploads';    
		if(!empty($uploadedFile)){
			$nama_file = $uploadedFile->getClientOriginalName();
			$ext = $uploadedFile->getClientOriginalExtension();
			$filename = time().$uploadedFile->getClientOriginalName();
			$filename =  Crypt::encryptString($filename);
			$test = $uploadedFile->move($destinationPath,$filename);
			$data += array('file' => $filename,'file_name' => $nama_file,'ext' => $ext);
		}
		
		if($id_km > 0){
			DB::table('tbl_km')->where('id_km',$id_km)->update($data);
			$save = $id_km;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
			$save = DB::table('tbl_km')->insert($data);
		}	
		return redirect('knowledge_management')->with('success', 'File uploaded successfully.');
	}
	
	public function del(Request $request){	
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(			
			'deleted_at'	=> date('Y-m-d H:i:s')		
		);
		echo DB::table('tbl_km')->where('id_km',$id_user)->update($data);		
	}

	public function del_img(Request $request){	
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(			
			'file'		=> '',		
			'ext'		=> '',		
			'file_name'	=> ''
		);
		echo DB::table('tbl_km')->where('id_km',$id_user)->update($data);		
	}	
	
	public function kategori(){
		$kategori = '';
		if(Session::get('_KAT_KM') > 0){	
			$kategori = DB::table('tbl_kategori_km')->where('tbl_kategori_km.deleted_at', null)->get();
			return view('kat_km',['kategori' => $kategori]);		
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}	

	public function simpan_kat(Request $request){		
		$id_kategori = !empty($request->id_kategori) ? (int)$request->id_kategori : 0;
		$kategori = !empty($request->kategori) ? ucwords($request->kategori) : '';		
		$save = '';		
		$data = array();			
		$data = array(			
			'nama_kat'	=> $kategori
		);
			
		if($id_kategori > 0){
			DB::table('tbl_kategori_km')->where('id_kat',$id_kategori)->update($data);
			$save = $id_kategori;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
			$save = DB::table('tbl_kategori_km')->insert($data);
		}	
		
		echo $save;
	}
	
	public function del_kat(Request $request){	
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(			
			'deleted_at'	=> date('Y-m-d H:i:s')		
		);
		echo DB::table('tbl_kategori_km')->where('id_kat',$id_user)->update($data);		
	}	
	
}
