<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;

class BiayaController extends Controller
{
    public function index(){
    	// if (Session::get('_BIAYA') > 0) {
    		$select = array('tbl_biaya_lain.*', 'tbl_satuankerja.nama_satker');
    		$biaya = DB::table('tbl_biaya_lain')
    		->select($select)
    		->join('tbl_satuankerja', 'tbl_biaya_lain.id_satker', '=', 'tbl_satuankerja.id_satker')
    		->whereNull('tbl_biaya_lain.deleted_at')
    		->get();
    		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
    		return view('biaya', ['biaya'=>$biaya, 'satker'=>$satker]);
    	// }else{
    		// return abort(401);
    	// }
    }

    public function store(Request $request){
    	$data 		= array();
    	$id_biaya	= !empty($request->id_biaya)? $request->id_biaya: 0;
    	$nama_biaya = !empty($request->nama_biaya)? $request->nama_biaya: '';
    	$nominal	= !empty($request->nominal)? $request->nominal: 0;
    	$id_satker	= !empty($request->satker)? $request->satker: 0;
    	$save		= 0;
    	$data		= array(
    					'nama_biaya' 	=> $nama_biaya,
    					'nominal'		=> $nominal,
    					'id_satker'		=> $id_satker,
    	);
    	if ($id_biaya>0) {
    		$save = DB::table('tbl_biaya_lain')->where('id', $id_biaya)->update($data);
    	}else{
    		$data += array(
    			'created_at'	=> date('Y-m-d H:i:s'),
    			'created_by'	=> Auth::user()->id,
    		);
    		$save = DB::table('tbl_biaya_lain')->insert($data);
    	}
    	echo $save;
    }

    
    public function delete(Request $request){
    	$id 	= !empty($request->id)? $request->id: 0;
    	$data	= array(
    				'deleted_at' => date('Y-m-d H:i:s'),
    				'deleted_by' => Auth::user()->id,
    	); 
    	if ($id > 0) {
    		$delete = DB::table('tbl_biaya_lain')->where('id', $id)->update($data);
    	}

    }
}
