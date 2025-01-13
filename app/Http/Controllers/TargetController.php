<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;

class TargetController extends Controller
{
    public function index(){
    	// if (Session::get('_BIAYA') > 0) {
    		$select = array('tbl_target.*', 'tbl_satuankerja.nama_satker');
    		$target = DB::table('tbl_target')
    		->select($select)
    		->join('tbl_satuankerja', 'tbl_target.id_satker', '=', 'tbl_satuankerja.id_satker')
    		->whereNull('tbl_target.deleted_at')
    		->get();
    		$satker = DB::table('tbl_satuankerja')->whereNull('deleted_at')->get();
    		return view('target', ['target'=>$target, 'satker'=>$satker]);
    	// }else{
    		// return abort(401);
    	// }
    }

    public function store(Request $request){
    	$data 		= array();
    	$id_target	= !empty($request->id_target)? $request->id_target: 0;
    	$tahun  = !empty($request->tahun)? $request->tahun: '';
    	$nominal	= !empty($request->nominal)? $request->nominal: 0;
    	$id_satker	= !empty($request->satker)? $request->satker: 0;
    	$save		= 0;
    	$data		= array(
    					'tahun' 	=> $tahun,
    					'nominal'		=> $nominal,
    					'id_satker'		=> $id_satker,
    	);
    	if ($id_target>0) {
    		$save = DB::table('tbl_target')->where('id_target', $id_target)->update($data);
    	}else{
    		$data += array(
    			'created_at'	=> date('Y-m-d H:i:s'),
    			'created_by'	=> Auth::user()->id,
    		);
    		$save = DB::table('tbl_target')->insert($data);
    	}
    	echo $save;
    }


    public function delete(Request $request){
    	$id 	= !empty($request->id)? $request->id: 0;
    	$data	= array(
    				'deleted_at' => date('Y-m-d H:i:s'),
    				//'deleted_by' => Auth::user()->id,
    	);
    	if ($id > 0) {
    		$delete = DB::table('tbl_target')->where('id_target', $id)->update($data);
    	}

    }
}
