<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Session;

class ParamController extends Controller
{
    //
	
	public function index(){
		if(Session::get('_PELANGGAN') > 0){	
			$parameter = DB::table('tbl_parameter')->where('tbl_parameter.deleted_at', null)->get();
			return view('parameter',['parameter' => $parameter]);		
		}else{
			// return response()->json(['error' => 'Unauthenticated.'], 401);
			return abort(401);
		}
	}
	
	
	public function simpan(Request $request){		
		$id_param = !empty($request->id_param) ? (int)$request->id_param : 0;
		$_key = !empty($request->_key) ? strtoupper($request->_key) : '';
		$_val = !empty($request->_val) ? $request->_val : '';		
		$save = '';		
		$cek_param = DB::table('tbl_parameter')
			->where('deleted_at', '=', null)
			->where('param', '=', $_key)
			->first();
		$_id_param = !empty($cek_param) ? $cek_param->id_param : 0;
		if((int)$_id_param > 0 && (int) $id_param != $_id_param){
			$save = 'taken';
		}else{
		
			$data = array();			
			$data = array(			
				'param'	=> strtoupper($_key),
				'val'	=> $_val
			);
			
			if($id_param > 0){
				DB::table('tbl_parameter')->where('id_param',$id_param)->update($data);
				$save = $id_param;
			}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
				$save = DB::table('tbl_parameter')->insert($data);
			}
		}
		
		echo $save;
	}
	
	public function del(Request $request){	
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(			
			'deleted_at'	=> date('Y-m-d H:i:s')		
		);
		echo DB::table('tbl_parameter')->where('id_param',$id_user)->update($data);		
	}	
	
	
	
}
