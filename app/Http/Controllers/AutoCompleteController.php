<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use DB;

class AutoCompleteController extends Controller
{
   public function index()
    {
        return view('search');
    }
 
    public function search(Request $request)
    {
  	$search = $request->get('term');
	$result = DB::table('tbl_pelanggan')->select('nama_pelanggan','alamat')->where('nama_pelanggan', 'LIKE', '%'. $search. '%')->get();
    return response()->json($result);
    } 
	
	public function autocomplete3(Request $request)
    {
  	$search = $request->get('term');
	$result = DB::table('tbl_uji_parameter')->select('kriteria_uji')->where('kriteria_uji', 'LIKE', '%'. $search. '%')->get();
    return response()->json($result);
    } 
	
	public function autocomplete2(Request $request)
    {
  	$search = $request->get('term');
	$result = DB::table('tbl_uji_sample')->select('nama_bahan')->where('nama_bahan', 'LIKE', '%'. $search. '%')->get();
    return response()->json($result);
    }
}
