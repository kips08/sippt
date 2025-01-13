<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Tarif;
use App\Imports\AsTarifImport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;
use Auth;
use Session;

class AsTarifController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       // dd('01');
		$level = Session::get('_LEVEL_NAME');
        $akses = Session::get('_AKSES');
        $user = User::find(Auth::user()->id);
//dd('01');	
        if ($request->ajax()) 
        {
		
            $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
            $data = DB::table("tbl_tarif")->get();
            //dd($data);
            dd(Datatables::of($data)->addColumn('action', 'mtarif-action')->rawColumns(['action'])->addIndexColumn()->make(true));
        }
        $acuan_tarif = DB::table("tbl_tarif")->select("Ket_trf", "status")->distinct()->orderByDesc("status")->get();
		//dd($acuan_tarif); 
        return view('asTarif', ["acuan_tarif" => $acuan_tarif]);
    }   
      
    public function store(Request $request)
    {  
 
        $companyId = $request->id; 
        $company   =   Tarif::updateOrCreate(
                    [
                     'id' => $companyId
                    ],
                    [
                    'id_kode_parameter_uji' => $request->id_kode_parameter_uji,
                    'uraian' => $request->uraian, 
                    'satuan' => $request->satuan,
                    'harga_tarif' => $request->harga_tarif
                    ]);    
                         
        return Response()->json($company);
 
    }
      
    public function update(Request $request)
    {   
        $where = array('id' => $request->id);
        $company  = Tarif::where($where)->first();
      
        return Response()->json($company);
    }
      
    public function import_xls(Request $request) 
    {
        // validasi
        $this->validate($request, [
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);
        $file = $request->file('file');
        $nama_file = rand().$file->getClientOriginalName();
        $path = $file->storeAs('/', $nama_file);
        Excel::import(new AsTarifImport, storage_path('/app/'.$nama_file));
        Session::flash('sukses','Data berhasil diimpor'); 
        return redirect('/mtarif');
    }

    public function activate_tarif($ket) {
        if (!empty($ket)) {
            $ket = base64_decode($ket);
            $affected = DB::table('tbl_tarif')->where('Ket_trf', "=", $ket)->update(['status' => 1]);
            if ($affected) {
                DB::table('tbl_tarif')->where('Ket_trf', "!=", $ket)->update(['status' => 0]);
                Session::flash('sukses','Acuan Tarif berhasil diaktifkan.'); 
            }
        }
        return redirect('/mtarif');
    }

}