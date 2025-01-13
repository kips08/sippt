<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;
use App\Exports\LaporanOrder;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\Metadata\Compatibility;

class DashboardDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct(){
        $this->middleware('auth');
    }

    public function sample()
    {
        $user_id = Auth::user()->id;

		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');
        $idsatker = Session::get('_ID_SATKER');
        $akses = Session::get('_AKSES');

        //privilage
        // if ($level == "Admin"){

        // }

        //get data        
        $select = array('tbl_uji_sample.*', 'tbl_satuankerja.nama_satker');
        $sampleList = DB::table('tbl_uji_sample')->select($select)
                    //->join('tbl_uji_parameter', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
                    ->join ('tbl_satuankerja','tbl_uji_sample.sample_satker','=','tbl_satuankerja.id_satker')                                        
                    ->get();
        ///waiting confirmation
        // $sampleList = DB::table('rpt_uji_kalibrasi')->select($select)
        //             ->join ('tbl_satuankerja','tbl_satuankerja.id_satker','=','rpt_uji_kalibrasi.id_satker')                                        
        //             ->get();

        return view('dashboard.sample-list',Compact('sampleList'));
    }

    public function OrderDetail($kode)
    {
        $akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
        
        $dataReq = '';
        $select = array('rpt_uji_kalibrasi.*','tbl_satuankerja.*');
        if (Session::get('_LEVEL_NAME') == 'Admin'){
             $dataReq = DB::table('rpt_uji_kalibrasi')->select($select)
             ->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker')               
             ->where('kode_uji', $kode)
             ->get();
        }else
        {
            $dataReq = DB::table('rpt_uji_kalibrasi')
            ->where('kode_uji', $kode)
            ->where('id_satker', $idsatker)
            ->get();	
        }	
        return view('dashboard.detail-order', compact('dataReq'));
    }

    public function OrderDetail2()
    {
        $akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
        
        $dataReq = '';
        $select = array('tbl_uji_kalibrasi.*','tbl_satuankerja.*');
        if (Session::get('_LEVEL_NAME') == 'Admin' || $akses == "kepala_bskji" || $akses == "sekretaris_bskji"){
             $dataReq = DB::table('tbl_uji_kalibrasi')->select($select)
             ->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'tbl_uji_kalibrasi.id_satker')  
             ->orderBy('tbl_uji_kalibrasi.id_satker') 
             ->get();
        }else
        {
            $dataReq = DB::table('tbl_uji_kalibrasi')            
            ->where('id_satker', $idsatker)
            ->orderBy('tbl_uji_kalibrasi.id_satker')
            ->get();	
        }	
        return view('dashboard.detail-order', compact('dataReq'));
    }
	
	public function OrderDetail3()
    {
        $akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
        
        $dataReq = '';
        $select = array('rpt_uji_kalibrasi.*','tbl_satuankerja.*');
        if (Session::get('_LEVEL_NAME') == 'Admin' || $akses == "kepala_bskji" || $akses == "sekretaris_bskji"){
            
         $dataReq = DB::table('rpt_uji_kalibrasi')->distinct()
		  ->join('tbl_satuankerja', 'tbl_satuankerja.id_satker', '=', 'rpt_uji_kalibrasi.id_satker') 
         ->where('kode_uji', '01')	
         ->get('rpt_uji_kalibrasi.nama_pelanggan');
		 // dd($dataReq);
        }else
        {
            $dataReq = DB::table('rpt_uji_kalibrasi')->distinct()           
            ->where('id_satker', $idsatker)
            ->orderBy('rpt_uji_kalibrasi.id_satker')
            ->get();	
        }	
		
        return view('dashboard.detail-plg', compact('dataReq'));
    }

    public function Pelanggan()
    {
        $PelangganList=DB::table('tbl_pelanggan');
        return view('dashboard.pelanggan-list', compact('PelangganList'));
    }

    public function NilaiPNBP($kode)
    {       
        $idsatker = Session::get('_ID_SATKER');
        $akses = Session::get('_AKSES');
		$role_id = Session::get('_ROLEID');
        
        $kalibrasi="";

        if (Session::get('_LEVEL_NAME') == 'Admin'){
            
            if($kode=="00")
            {
           
            $kalibrasi = DB::table('tbl_uji_kalibrasi')                                      
            ->join ('tbl_satuankerja','tbl_uji_kalibrasi.id_satker','=','tbl_satuankerja.id_satker')         
            ->groupBy('tbl_uji_kalibrasi.id_satker')            			
            ->get();  
			 foreach($kalibrasi as $list){
			   $list->total = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as total_bayar'))->where('id_satker',$list->id_satker)->get();			   
			 }
			
             //dd($kalibrasi);			
			  
            }
            else{
                    $kalibrasi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as total_bayar'), 'tbl_satuankerja.nama_satker')                                       
                    ->join ('tbl_satuankerja','rpt_uji_kalibrasi.id_satker','=','tbl_satuankerja.id_satker')
                    //->whereYear('rpt_uji_kalibrasi.created_at', date("Y"))	
                    ->where('kode_uji', $kode)
                    //->groupBy(DB::raw('YEAR(rpt_uji_kalibrasi.created_at)','rpt_uji_kalibrasi.id_satker'))                    
                    ->groupBy(DB::raw('rpt_uji_kalibrasi.id_satker'))                    
                    ->get();  
            }                            
                    
       }else
       {

           $kalibrasi = DB::table('rpt_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as total_bayar'), 'tbl_satuankerja.nama_satker')                                       
                    ->join ('tbl_satuankerja','rpt_uji_kalibrasi.id_satker','=','tbl_satuankerja.id_satker')
                   // ->whereYear('rpt_uji_kalibrasi.created_at', date("Y"))	
                    ->where('kode_uji', $kode)
                    ->where('rpt_uji_kalibrasi.id_satker', $idsatker)
                    //->groupBy(DB::raw('YEAR(rpt_uji_kalibrasi.created_at)','rpt_uji_kalibrasi.id_satker'))
                    ->groupBy(DB::raw('rpt_uji_kalibrasi.id_satker'))                    
                    ->get();  
       }	


             
       //return response()->json(["kalibrasi" => $kalibrasi]);  
        return view('dashboard.pnpb-list-new', compact('kalibrasi'));
    }

    public function NilaiPNBPbySatker($idsatker)
    {
        //old
        // $select = array('tbl_uji_kalibrasi.*', 'tbl_satuankerja.nama_satker');
        // $kalibrasi = DB::table('tbl_uji_kalibrasi')->select($select)                    
        //             ->join ('tbl_satuankerja','tbl_uji_kalibrasi.id_satker','=','tbl_satuankerja.id_satker')
        //             ->whereIn('status',[1,3,4])      
        //             ->where('tbl_uji_kalibrasi.id_satker', $idsatker)                                   
        //             ->get();    
        //new
        $select = array('rpt_uji_kalibrasi.*', 'tbl_satuankerja.nama_satker');
        $kalibrasi = DB::table('rpt_uji_kalibrasi')->select($select)                    
                    ->join ('tbl_satuankerja','rpt_uji_kalibrasi.id_satker','=','tbl_satuankerja.id_satker')
                    ->where('rpt_uji_kalibrasi.id_satker', $idsatker)                                   
                    ->get();    
        return view('dashboard.pnpb-list', compact('kalibrasi'));
    }

    public function PlanVsActual()
    {


        $DataUji = DB::table('tbl_target')->select("tbl_target.tahun","tbl_target.nominal as plan","tbl_target.id_satker","tbl_satuankerja.nama_satker")
        ->join ('tbl_satuankerja','tbl_target.id_satker','=','tbl_satuankerja.id_satker')
        ->get();

        foreach($DataUji as $item)
        {
            $dataActual = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as total'))                    
                    ->where('id_satker',$item->id_satker)
                    ->whereIn('status',[1,3,4])
                    ->groupBy(DB::raw('YEAR(created_at)','id_satker'))                    
                    ->get();
            if(count($dataActual)){
                $total=0;
                foreach($dataActual as $itm)
                {
                    $total+=$itm->total;
                }
                $item->actual=$total;
            }
            else{
                $item->actual="0";
            }
        }
            
        return view('dashboard.plan-vs-actual',compact('DataUji'));
    }
       public function SummaryPlanVsActual()
    {

        $sumplan=0;
        $sumactual=0;
        $DataUji = DB::table('tbl_target')->select("tbl_target.tahun","tbl_target.nominal as plan","tbl_target.id_satker","tbl_satuankerja.nama_satker")
        ->join ('tbl_satuankerja','tbl_target.id_satker','=','tbl_satuankerja.id_satker')
        ->get();

        foreach($DataUji as $item)
        {
            $sumplan+=$item->plan;

            $dataActual = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as total'))                    
                    ->where('id_satker',$item->id_satker)
                    ->whereIn('status',[1,3,4])
                    ->groupBy(DB::raw('YEAR(created_at)','id_satker'))                    
                    ->get();
            if(count($dataActual)){
                $total=0;
                foreach($dataActual as $itm)
                {
                    $total+=$itm->total;
                }
                $item->actual=$total;
            }
            else{
                $item->actual="0";
            }

            $sumactual+=$item->actual;
        }
            
        return response()->json(["plan" => $sumplan, "actual" => $sumactual]);    
    }
    public function GetPNBP($idsatker)
    {
        // $dataReq = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as count'))
		// 		 ->whereYear('param_satker',$idsatker)
		// 		//->whereYear('created_at', date("Y"))
		// 		 ->get();
        
        $dataReq = DB::table('tbl_uji_kalibrasi')->select(DB::raw('sum(total_bayar) as count'))
				 ->where('id_satker',$idsatker)		
                 ->whereIn('status',[1,3,4])		
				 ->get();
         return response()->json(["pnbp" => $dataReq]);        
    }

    //remove Rpt Kalibrasi from dashboard
    public function destroy($id)
    {
        $cek = DB::table('rpt_uji_kalibrasi')
                ->where('rpt_uji_kalibrasi.id_pengajuan',$id)
                ->first();
        if($cek){
            $delete = DB::table('rpt_uji_kalibrasi')->where('id_pengajuan',  $id)->delete();
            return response()->json(['success' => 'data berhasil didelete!']);
        }
        else{
            return response()->json(['error' => 'data tidak ditemukan!']);
        }


    }
    public function delete_data_api(Request $request)
    {
        $rpt = $request->rpt;
        $id = $request->id_api;
        if($id == null){
            return redirect($rpt);
        }
        foreach ($id as $key) {
            $cek = DB::table('rpt_uji_kalibrasi')
                ->where('rpt_uji_kalibrasi.id_pengajuan',$key)
                ->first();
            if($cek){
                $delete = DB::table('rpt_uji_kalibrasi')->where('id_pengajuan',  $key)->delete();
            }
        }
        return redirect($rpt);
    }
}
