<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;

class LSProController extends Controller
{
    public function index(){
		 // dd($target);
    	// if (Session::get('_BIAYA') > 0) {
    		$select = array('tbl_lspro.*', 'tbl_satuankerja.nama_satker','tbl_satuankerja.kode_satker','tbl_satuankerja.alamat','tbl_satuankerja.id_satker','tbl_satuankerja.lingkup');
    		$lspro = DB::table('tbl_lspro')
    		->select($select)
    		->rightjoin('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_lspro.id_satker')    
    		->get();
    		$satker = DB::table('tbl_lspro')->whereNull('deleted_at')->get();
			//dd($lspro);			
    		return view('lsPro', ['lspro'=>$lspro,'satker'=>$satker]);
    }
	
	public function list(){
		 // dd($target);
    	// if (Session::get('_BIAYA') > 0) {
    		$select = array('tbl_lspro.*');
    		$lspro = DB::table('tbl_lspro')
    		->select($select)    		
    		->get();
    		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
			//dd($lspro);
    		return view('masterlsPro', ['lspro'=>$lspro,'satker'=>$satker]);
    }

    public function store(Request $request){
    	$data 		= array();
    	$id	= !empty($request->id)? $request->id: 0;
		//dd($id);
    	$komoditi  = !empty($request->komoditi)? $request->komoditi: '';
    	$nomor_sni	= !empty($request->nomor_sni)? $request->nomor_sni: 0;
    	$judul_sni	= !empty($request->judul_sni)? $request->judul_sni: 0;
		$sistem_sertifikasi	= !empty($request->sistem_sertifikasi)? $request->sistem_sertifikasi: 0;
    	$save		= 0;
    	$data		= array(
    					'komoditi' 	=> $komoditi,
    					'nomor_sni'		=> $nomor_sni,
    					'judul_sni'		=> $judul_sni,
						'sistem_sertifikasi'=> $sistem_sertifikasi,
    	);
    	if ($id>0) {
    		$save = DB::table('tbl_lspro')->where('id', $id)->update($data);
    	}else{
    		$save = DB::table('tbl_lspro')->insert($data);
    	}
    	echo $save;
    }

    public function update(Request $request){
    	$id_satker 	= !empty($request->id_satker)? $request->id_satker: 0;
		$ruang_lingkup  = !empty($request->ruang_lingkup)? $request->ruang_lingkup: '';
		//dd($ruang_lingkup);
    	$data	= array(
    				'lingkup' => $ruang_lingkup,
    	);  
       // dd($data);		
    	$update = DB::table('tbl_satuankerja')->where('id_satker', $id_satker)->update($data);
    	
		//dd($id_satker);
      echo $update;
    }
    public function delete(Request $request){
    	$id 	= !empty($request->id)? $request->id: 0;
    	$data	= array(
    				'deleted_at' => date('Y-m-d H:i:s'),
    				//'deleted_by' => Auth::user()->id,
    	);
    	if ($id > 0) {
    		$delete = DB::table('tbl_lspro')->where('id', $id)->update($data);
    	}

    }
}
