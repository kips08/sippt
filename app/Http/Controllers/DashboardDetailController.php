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
                ->join('tbl_jns_uji','tbl_jns_uji.kode_uji','rpt_uji_kalibrasi.kode_uji')
                ->where('rpt_uji_kalibrasi.id_pengajuan',$key)
                ->first();
            if($cek){
                // Cek apakah ada record lain dengan no_berita_acara dan id_satker yang sama
                $duplicateCount = DB::table('rpt_uji_kalibrasi')
                    ->where('no_berita_acara', $cek->no_berita_acara)
                    ->where('id_satker', $cek->id_satker)
                    ->count();

                // Jika hanya 1 record (yang akan dihapus), jalankan DELETE ke API eksternal
                if($duplicateCount == 1){
                    try {
                        $client = new \GuzzleHttp\Client();
                        $response = $client->delete(env('EXTERNAL_API_URL'), [
                            'query' => [
                                'jenis_pelayanan' => $cek->jns_pengujian,
                                'satker_id' => $cek->id_satker,
                                'no_order'  => $cek->no_berita_acara,
                            ],
                            'headers' => [
                                'Accept'        => 'application/json',
                                'Authorization' => 'Bearer ' . (env('EXTERNAL_API_TOKEN') ?? ''),
                            ],
                            'timeout' => 30,
                        ]);
                        Log::info('Delete API eksternal berhasil - no_order: ' . $cek->no_berita_acara . ', satker_id: ' . $cek->id_satker);
                    } catch (\Exception $e) {
                        Log::error('Delete API eksternal gagal - no_order: ' . $cek->no_berita_acara . ', satker_id: ' . $cek->id_satker . ', error: ' . $e->getMessage());
                    }
                }

                $delete = DB::table('rpt_uji_kalibrasi')->where('id_pengajuan',  $key)->delete();
            }
        }
        return redirect()->back();
    }

    public function DataAplikasi()
    {
        return view('dasboard.data-aplikasi');
    }

    public function DataAplikasiAjax(Request $request)
    {
        // Get jenis from filter_jenis_isi parameter
        $jenis = $request->filter_jenis_isi ?? 'transaksi';
        
        if($jenis == 'transaksi'){
            $data = DB::table('tbl_uji_kalibrasi')->count();
            $columns = [
                0 => 'tbl_uji_kalibrasi.id_pengajuan',
                1 => 'tbl_satuankerja.nama_satker',
                2 => 'tbl_uji_kalibrasi.no_berita_acara',
                3 => 'tbl_jns_uji.jns_pengujian',
                4 => 'tbl_uji_kalibrasi.created_at',
                5 => 'tbl_uji_kalibrasi.total_bayar',
                6 => 'tbl_pelanggan.nama_pelanggan'
            ];
    
            $totalData = DB::table('tbl_uji_kalibrasi')->count();
            $totalFiltered = $totalData;
    
            $limit  = $request->length;
            $start  = $request->start;
            $order  = $columns[$request->input('order.0.column')] ?? 'tbl_uji_kalibrasi.id_pengajuan';
            $dir    = $request->input('order.0.dir') ?? 'DESC';
    
            $query = DB::table('tbl_uji_kalibrasi')
                        ->select(
                            'tbl_uji_kalibrasi.id_satker',
                            'tbl_satuankerja.nama_satker',
                            'tbl_uji_kalibrasi.no_berita_acara as no_order',
                            'tbl_jns_uji.jns_pengujian as jenis_pelayanan',
                            DB::raw(" CASE WHEN tbl_jns_uji.jns_pengujian = 'Sertifikasi' THEN tbl_uji_kalibrasi.ket_jns_pengujian ELSE '' END as jenis_sertifikasi"),
                            DB::raw(" CASE WHEN tbl_jns_uji.jns_pengujian = 'Verifikasi' THEN tbl_uji_kalibrasi.ket_jns_pengujian ELSE '' END as jenis_verifikasi"),
                            'tbl_uji_kalibrasi.created_at as tgl_order',
                            DB::raw("
                                (
                                    Select tgl_generate_lhu
                                    FROM tbl_uji_sample
                                    WHERE tbl_uji_sample.id_pengajuan=tbl_uji_kalibrasi.id_pengajuan
                                    ORDER BY id_sample DESC
                                    LIMIT 1
                                ) as tgl_selesai
                            "),
                            'tbl_uji_kalibrasi.ket_pengujian as keterangan_layanan',
                            'tbl_uji_kalibrasi.uraian_pengujian as uraian_layanan',
                            'tbl_uji_kalibrasi.total_bayar',
                            'tbl_uji_kalibrasi.status_dashboard',
                            DB::raw("
                                (
                                    Select COUNT(id_sample) 
                                    from tbl_uji_sample 
                                    where tbl_uji_sample.id_pengajuan=tbl_uji_kalibrasi.id_pengajuan
                                ) as jumlah_sample"
                            ),
                            DB::raw("
                                CASE 
                                WHEN tbl_jns_uji.jns_pengujian = 'Pengujian' THEN 'Sample'
                                WHEN tbl_jns_uji.jns_pengujian = 'Sampling dan Pengujian' THEN 'Sample'
                                WHEN tbl_jns_uji.jns_pengujian = 'Kalibrasi' THEN 'Alat'
                                WHEN tbl_jns_uji.jns_pengujian = 'Sertifikasi' THEN 'Sertifikat'
                                WHEN tbl_jns_uji.jns_pengujian = 'Pelatihan' THEN 'Orang'
                                WHEN tbl_jns_uji.jns_pengujian = 'Inspeksi Teknis' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Teknologi Proses dan Mesin' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Konsultasi' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Teknologi Informasi' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Jasa Lainnya' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Pelaksanaan Litbangyasa' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Alih Teknologi dan RBPI' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Inkubator Bisnis' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Rancang Bangun' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Penyelenggara Uji Profisiensi' THEN 'Laporan'
                                WHEN tbl_jns_uji.jns_pengujian = 'Produsen Bahan Acuan' THEN 'Sample'
                                WHEN tbl_jns_uji.jns_pengujian = 'Verifikasi' THEN 'Sample'
                                WHEN tbl_jns_uji.jns_pengujian = 'Pemeriksaan Produk Halal' THEN 'Sample'
                                ELSE 'Tidak Diketahui'
                                END as satuan_uraian_layanan"
                            ),
                            'tbl_uji_kalibrasi.tgl_bayar as tanggal_bayar',
                            DB::raw("'' as tanggal_pengesahan"),
                            "tbl_pelanggan.kode_pelanggan",
                            "tbl_pelanggan.nama_pelanggan as nama_perusahaan",
                            DB::raw("
                                CASE WHEN tbl_pelanggan.type = 1 THEN 'Industri'
                                WHEN tbl_pelanggan.type = 2 THEN 'Pemerintah'
                                WHEN tbl_pelanggan.type = 3 THEN 'WNI/Perorangan'
                                WHEN tbl_pelanggan.type = 4 THEN 'Mahasiswa'
                                ELSE 'Lain-lain'
                                END as jenis_industri
                            "),
                            "tbl_provinsi.kode_provinsi",
                            "tbl_provinsi.nama_provinsi",
                            "tbl_kabupaten.kode_kabupaten",
                            "tbl_kabupaten.nama_kabupaten"
                        )
                        ->LeftJoin('tbl_satuankerja', 'tbl_uji_kalibrasi.id_satker', '=', 'tbl_satuankerja.id_satker')
                        ->LeftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
                        ->LeftJoin('users', 'tbl_uji_kalibrasi.created_by', '=', 'users.id')
                        ->LeftJoin('tbl_pelanggan', 'users.email', '=', 'tbl_pelanggan.emails')
                        ->LeftJoin('tbl_provinsi', 'tbl_pelanggan.id_provinsi', '=', 'tbl_provinsi.kode_provinsi')
                        ->LeftJoin('tbl_kabupaten', 'tbl_pelanggan.id_kabupaten', '=', 'tbl_kabupaten.kode_kabupaten')
                        // ->whereIn('tbl_uji_kalibrasi.status',[1,3,4])
                        // ->whereIn('tbl_uji_kalibrasi.status',[4])
                        ->whereIn('tbl_uji_kalibrasi.lunas',[1])
                        ->orderBy('tbl_uji_kalibrasi.created_at', 'ASC');
    
            // 🔎 FILTER SATUAN KERJA
            if (!empty($request->filter_satker)) {
                $query->where('tbl_uji_kalibrasi.id_satker', $request->filter_satker);
            }
    
            // 🔎 FILTER JENIS PENGUJIAN
            if (!empty($request->filter_jenis_pengujian)) {
                $query->where('tbl_uji_kalibrasi.kode_uji', $request->filter_jenis_pengujian);
            }
    
            // 🔎 FILTER TANGGAL - Tentukan kolom berdasarkan pilihan
            $dateColumn = 'tbl_uji_kalibrasi.created_at'; // default: tanggal
            $filterDateColumn = $request->filter_date_column ?? 'tanggal';
            switch ($filterDateColumn) {
                case 'tanggal_bayar':
                    $dateColumn = 'tbl_uji_kalibrasi.tgl_bayar';
                    break;
                case 'selesai':
                    // tgl_selesai is a subquery, filter using created_at as fallback
                    // We'll use a raw subquery for the selesai date
                    $dateColumn = DB::raw("(Select tgl_generate_lhu FROM tbl_uji_sample WHERE tbl_uji_sample.id_pengajuan=tbl_uji_kalibrasi.id_pengajuan ORDER BY id_sample DESC LIMIT 1)");
                    break;
                case 'order':
                    $dateColumn = 'tbl_uji_kalibrasi.created_at';
                    break;
                case 'pengesahan':
                    // tanggal_pengesahan is empty string for transaksi, fallback to created_at
                    $dateColumn = 'tbl_uji_kalibrasi.created_at';
                    break;
                default:
                    $dateColumn = 'tbl_uji_kalibrasi.created_at';
                    break;
            }

            // 🔎 FILTER TANGGAL DARI
            if (!empty($request->filter_date_from)) {
                if ($filterDateColumn == 'selesai') {
                    $query->whereRaw("DATE((Select tgl_generate_lhu FROM tbl_uji_sample WHERE tbl_uji_sample.id_pengajuan=tbl_uji_kalibrasi.id_pengajuan ORDER BY id_sample DESC LIMIT 1)) >= ?", [$request->filter_date_from]);
                } else {
                    $query->whereDate($dateColumn, '>=', $request->filter_date_from);
                }
            }
    
            // 🔎 FILTER TANGGAL SAMPAI
            if (!empty($request->filter_date_to)) {
                if ($filterDateColumn == 'selesai') {
                    $query->whereRaw("DATE((Select tgl_generate_lhu FROM tbl_uji_sample WHERE tbl_uji_sample.id_pengajuan=tbl_uji_kalibrasi.id_pengajuan ORDER BY id_sample DESC LIMIT 1)) <= ?", [$request->filter_date_to]);
                } else {
                    $query->whereDate($dateColumn, '<=', $request->filter_date_to);
                }
            }
    
            // 🔎 SEARCH
            if (!empty($request->search['value'])) {
                $search = $request->search['value'];
    
                $query->where(function ($q) use ($search) {
                    $q->where('tbl_uji_kalibrasi.no_berita_acara', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_satuankerja.nama_satker', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_jns_uji.jns_pengujian', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_pelanggan.nama_pelanggan', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_uji_kalibrasi.uraian_pengujian', 'LIKE', "%{$search}%");
                });
    
                $totalFiltered = $query->count();
            }
    
            if (empty($request->search['value'])) {
                $totalFiltered = $query->count();
            }
    
            $data = $query
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
    
            return response()->json([
                "draw"            => intval($request->draw),
                "recordsTotal"    => $totalData,
                "recordsFiltered" => $totalFiltered,
                "data"            => $data
            ]);
        }else if($jenis == 'api' || $jenis == 'upload'){
            if($jenis == 'api'){
                $kode_jenis = 1;
            }else if($jenis == 'upload'){
                $kode_jenis = 2;
            }else{
                $kode_jenis = 3;
            }
            $columns = [
                0 => 'rpt_uji_kalibrasi.id_pengajuan',
                1 => 'tbl_satuankerja.nama_satker',
                2 => 'rpt_uji_kalibrasi.no_berita_acara',
                3 => 'rpt_uji_kalibrasi.jns_tarif',
                4 => 'rpt_uji_kalibrasi.created_at',
                5 => 'rpt_uji_kalibrasi.total_bayar',
                6 => 'rpt_uji_kalibrasi.nama_pelanggan'
            ];
    
            $totalData = DB::table('rpt_uji_kalibrasi')->count();
            $totalFiltered = $totalData;
    
            $limit  = $request->length;
            $start  = $request->start;
            $order  = $columns[$request->input('order.0.column')] ?? 'rpt_uji_kalibrasi.id_pengajuan';
            $dir    = $request->input('order.0.dir') ?? 'DESC';
    
            $query = DB::table('rpt_uji_kalibrasi')
                        ->select(
                            'rpt_uji_kalibrasi.id_satker',
                            'tbl_satuankerja.nama_satker',
                            'rpt_uji_kalibrasi.no_berita_acara as no_order',
                            DB::raw("
                                CASE 
                                    WHEN rpt_uji_kalibrasi.kode_uji = '01' THEN 'Pengujian'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '02' THEN 'Sampling dan Pengujian'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '03' THEN 'Kalibrasi'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '05' THEN 'Sertifikasi'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '06' THEN 'Pelatihan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '07' THEN 'Inspeksi Teknis'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '08' THEN 'Teknologi Proses dan Mesin'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '09' THEN 'Konsultasi'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '11' THEN 'Teknologi Informasi'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '12' THEN 'Jasa Lainnya'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '13' THEN 'Pelaksanaan Litbangyasa'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '14' THEN 'Alih Teknologi dan RBPI'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '10' THEN 'Inkubator Bisnis'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '15' THEN 'Rancang Bangun'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '16' THEN 'Penyelenggara Uji Profisiensi'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '17' THEN 'Produsen Bahan Acuan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '18' THEN 'Verifikasi'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '19' THEN 'Pemeriksaan Produk Halal'
                                    ELSE 'Tidak Diketahui'
                                END as jenis_pelayanan
                            "),
                            DB::raw(" CASE WHEN rpt_uji_kalibrasi.kode_uji = '05' THEN rpt_uji_kalibrasi.jenis_sertifikasi ELSE '' END as jenis_sertifikasi"),
                            DB::raw(" CASE WHEN rpt_uji_kalibrasi.kode_uji = '18' THEN rpt_uji_kalibrasi.jenis_sertifikasi ELSE '' END as jenis_verifikasi"),
                            'rpt_uji_kalibrasi.tanggal as tgl_order',
                            'rpt_uji_kalibrasi.tanggal_selesai as tgl_selesai',
                            'rpt_uji_kalibrasi.ket_pengujian as keterangan_layanan',
                            'rpt_uji_kalibrasi.uraian_pengujian as uraian_layanan',
                            'rpt_uji_kalibrasi.total_bayar',
                            'rpt_uji_kalibrasi.status_dashboard',
                            DB::raw("
                                COALESCE(rpt_uji_kalibrasi.jml_sample, 0) as jumlah_sample"
                            ),
                            DB::raw("
                                CASE 
                                    WHEN rpt_uji_kalibrasi.kode_uji = '01' THEN 'Sample'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '02' THEN 'Sample'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '03' THEN 'Alat'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '05' THEN 'Sertifikat'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '06' THEN 'Orang'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '07' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '08' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '09' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '11' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '12' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '13' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '14' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '10' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '15' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '16' THEN 'Laporan'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '17' THEN 'Sample'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '18' THEN 'Sample'
                                    WHEN rpt_uji_kalibrasi.kode_uji = '19' THEN 'Sample'
                                    ELSE 'Tidak Diketahui'
                                END as satuan_uraian_layanan
                            "),
                            'rpt_uji_kalibrasi.tanggal_bayar',
                            'rpt_uji_kalibrasi.tanggal_pengesahan',
                            DB::raw("'' as kode_pelanggan"),
                            'rpt_uji_kalibrasi.nama_pelanggan as nama_perusahaan',
                            'rpt_uji_kalibrasi.jenis_pelanggan as jenis_industri',
                            'tbl_provinsi.kode_provinsi',
                            'tbl_provinsi.nama_provinsi',
                            'tbl_kabupaten.kode_kabupaten',
                            'tbl_kabupaten.nama_kabupaten'
                        )
                        ->LeftJoin('tbl_satuankerja', 'rpt_uji_kalibrasi.id_satker', '=', 'tbl_satuankerja.id_satker')
                        ->LeftJoin('tbl_provinsi', 'rpt_uji_kalibrasi.kode_provinsi', '=', 'tbl_provinsi.kode_provinsi')
                        ->LeftJoin('tbl_kabupaten', 'rpt_uji_kalibrasi.kode_kabupaten', '=', 'tbl_kabupaten.kode_kabupaten')
                        ->where('rpt_uji_kalibrasi.st',$kode_jenis)
                        ->orderBy('rpt_uji_kalibrasi.created_at', 'ASC');
    
            // 🔎 FILTER SATUAN KERJA
            if (!empty($request->filter_satker)) {
                $query->where('rpt_uji_kalibrasi.id_satker', $request->filter_satker);
            }
    
            // 🔎 FILTER JENIS PENGUJIAN
            if (!empty($request->filter_jenis_pengujian)) {
                $query->where('rpt_uji_kalibrasi.kode_uji', $request->filter_jenis_pengujian);
            }
    
            // 🔎 FILTER TANGGAL - Tentukan kolom berdasarkan pilihan
            $dateColumn = 'rpt_uji_kalibrasi.tanggal'; // default: tanggal
            $filterDateColumn = $request->filter_date_column ?? 'tanggal';
            switch ($filterDateColumn) {
                case 'tanggal_bayar':
                    $dateColumn = 'rpt_uji_kalibrasi.tanggal_bayar';
                    break;
                case 'selesai':
                    $dateColumn = 'rpt_uji_kalibrasi.tanggal_selesai';
                    break;
                case 'order':
                    $dateColumn = 'rpt_uji_kalibrasi.tanggal';
                    break;
                case 'pengesahan':
                    $dateColumn = 'rpt_uji_kalibrasi.tanggal_pengesahan';
                    break;
                default:
                    $dateColumn = 'rpt_uji_kalibrasi.tanggal';
                    break;
            }

            // 🔎 FILTER TANGGAL DARI
            if (!empty($request->filter_date_from)) {
                $query->whereDate($dateColumn, '>=', $request->filter_date_from);
            }
    
            // 🔎 FILTER TANGGAL SAMPAI
            if (!empty($request->filter_date_to)) {
                $query->whereDate($dateColumn, '<=', $request->filter_date_to);
            }
    
            // 🔎 SEARCH
            if (!empty($request->search['value'])) {
                $search = $request->search['value'];
    
                $query->where(function ($q) use ($search) {
                    $q->where('rpt_uji_kalibrasi.no_berita_acara', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_satuankerja.nama_satker', 'LIKE', "%{$search}%")
                    ->orWhere('rpt_uji_kalibrasi.jns_tarif', 'LIKE', "%{$search}%")
                    ->orWhere('rpt_uji_kalibrasi.nama_pelanggan', 'LIKE', "%{$search}%")
                    ->orWhere('rpt_uji_kalibrasi.uraian_pengujian', 'LIKE', "%{$search}%");
                });
    
                $totalFiltered = $query->count();
            }
    
            if (empty($request->search['value'])) {
                $totalFiltered = $query->count();
            }
    
            $data = $query
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
    
            return response()->json([
                "draw"            => intval($request->draw),
                "recordsTotal"    => $totalData,
                "recordsFiltered" => $totalFiltered,
                "data"            => $data
            ]);
        }else{
            return response()->json([
                "draw"            => intval($request->draw),
                "recordsTotal"    => 0,
                "recordsFiltered" => 0,
                "data"            => []
            ]);
        }
    }

    public function getApiSatker()
    {
        $data = DB::table('tbl_satuankerja')
            ->select('id_satker', 'nama_satker')
            ->orderBy('nama_satker', 'ASC')
            ->get();

        return response()->json($data);
    }

    public function getApiJenisPengujian()
    {
        $data = DB::table('tbl_jns_uji')
			->select('kode_uji', 'jns_pengujian')
			// ->whereExists(function ($query) {
			// 	$query->select(DB::raw(1))
			// 		->from('tbl_uji_kalibrasi')
			// 		->whereRaw('tbl_uji_kalibrasi.kode_uji = tbl_jns_uji.kode_uji');
			// 	//->where('tbl_uji_kalibrasi.created_by',Auth::user()->id);
			// })
			->groupBy('kode_uji', 'jns_pengujian')
			->where('deleted_at', null)
			->get();

        return response()->json($data);
    }

    public function sendToApi(Request $request)
    {
        try {
            $data = $request->input('data', []);

            if (empty($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data untuk dikirim'
                ]);
            }

            // Transform data to match external API structure
            $transformedData = [];
            $noOrderList = []; // Track no_order untuk update status nanti
            
            foreach ($data as $row) {
                // Store no_order untuk update status setelah sukses
                $noOrderList[] = $row['no_order'] ?? '';
                
                $id_satker = $row['id_satker'] ?? 0;
                $isFromRpt = false;
                
                // Detect if from rpt_uji_kalibrasi based on row data
                if (!empty($row['id_satker'])) {
                    // Check jika dari rpt dengan mencari di tbl_uji_kalibrasi terlebih dahulu
                    $checkTbl = DB::table('tbl_uji_kalibrasi')
                        ->where('no_berita_acara', $row['no_order'])
                        ->exists();
                    
                    if (!$checkTbl) {
                        // Jika tidak ada di tbl_uji_kalibrasi, berarti dari rpt
                        $isFromRpt = true;
                    }
                }

                // Get satker info
                $satker = DB::table('tbl_satuankerja')
                    ->select('id_satker', 'nama_satker')
                    ->where('id_satker', $id_satker)
                    ->first();

                // Get full date for tanggal_order
                $tanggalOrder = isset($row['tgl_order']) ? date('Y-m-d', strtotime($row['tgl_order'])) : '';
                $tanggalSelesai = isset($row['tgl_selesai']) ? date('Y-m-d', strtotime($row['tgl_selesai'])) : '';
                $tanggalBayar = isset($row['tanggal_bayar']) ? date('Y-m-d', strtotime($row['tanggal_bayar'])) : '';
                $tanggalPengesahan = !empty($row['tanggal_pengesahan']) ? date('Y-m-d', strtotime($row['tanggal_pengesahan'])) : $tanggalBayar;

                // Get provinsi info
                $provinsi = DB::table('tbl_provinsi')
                    ->select('kode_provinsi as id', 'nama_provinsi')
                    ->where('kode_provinsi', $row['kode_provinsi'] ?? null)
                    ->first();
                // Get kabupaten info (assuming it's kabupaten/kota)
                $kota = DB::table('tbl_kabupaten')
                    ->select('kode_kabupaten as id', 'nama_kabupaten as nama_kota')
                    ->where('kode_kabupaten', $row['kode_kabupaten'] ?? null)
                    ->first();

                    
                $transformedData[] = [
                    'satker' => [
                        'id' => (int)($satker->id_satker ?? 0),
                        'nama_satker' => $satker->nama_satker ?? ''
                    ],
                    'no_order' => $row['no_order'] ?? '',
                    'jenis_pelayanan' => $row['jenis_pelayanan'] ?? '',
                    'tanggal_order' => $tanggalOrder,
                    'tanggal_selesai' => $tanggalSelesai,
                    'keterangan_layanan' => $row['keterangan_layanan'] ?? '-',
                    'uraian_layanan' => $row['uraian_layanan'] ?? '-',
                    'total_bayar' => (int)($row['total_bayar'] ?? 0),
                    'jumlah_sample' => (int)($row['jumlah_sample'] ?? 0),
                    'tanggal_bayar' => $tanggalBayar,
                    'tanggal_pengesahan' => $tanggalPengesahan,
                    'jenis_sertifikasi' => $row['jenis_sertifikasi'] ?? '',
                    'jenis_verifikasi' => $row['jenis_verifikasi'] ?? '',
                    'satuan_uraian_layanan' => $row['satuan_uraian_layanan'] ?? null,
                    'pelanggan' => [
                        'nama_pelanggan' => $row['nama_perusahaan'] ?? '',
                        'jenis_industri' => $row['jenis_industri'] ?? '',
                        'provinsi' => [
                            'id' => (int)($provinsi->id ?? 0),
                            'nama_provinsi' => $provinsi->nama_provinsi ?? ''
                        ],
                        'kota' => [
                            'id' => (int)($kota->id ?? 0),
                            'nama_kota' => $kota->nama_kota ?? ''
                        ]
                    ],
                    // Tambahan info untuk update status nanti
                    '_isFromRpt' => $isFromRpt
                ];
            }

            // Send to external API
            $client = new \GuzzleHttp\Client();
            
            try {
                $response = $client->post(env('EXTERNAL_API_URL'), [
                    'json' => $transformedData,
                    'headers' => [
                        'Authorization' => 'Bearer ' . (env('EXTERNAL_API_TOKEN') ?? ''),
                        'Content-Type' => 'application/json'
                    ],
                    'timeout' => 30
                ]);

                $responseBody = json_decode($response->getBody()->getContents(), true);
                
                // Update status setelah berhasil mengirim
                if (!empty($transformedData)) {
                    $noOrderFromTbl = [];
                    $noOrderFromRpt = [];
                    
                    foreach ($transformedData as $item) {
                        $noOrder = $item['no_order'] ?? '';
                        if (!empty($noOrder)) {
                            if ($item['_isFromRpt'] ?? false) {
                                $noOrderFromRpt[] = $noOrder;
                            } else {
                                $noOrderFromTbl[] = $noOrder;
                            }
                        }
                    }
                    
                    // Update status_dashboard = 1 di tbl_uji_kalibrasi
                    if (!empty($noOrderFromTbl)) {
                        DB::table('tbl_uji_kalibrasi')
                            ->whereIn('no_berita_acara', $noOrderFromTbl)
                            ->update([
                                'status_dashboard' => 1
                            ]);
                    }
                    
                    // Update status = 1 di rpt_uji_kalibrasi
                    if (!empty($noOrderFromRpt)) {
                        DB::table('rpt_uji_kalibrasi')
                            ->whereIn('no_berita_acara', $noOrderFromRpt)
                            ->update([
                                'status_dashboard' => 1
                            ]);
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil dikirim ke API eksternal',
                    'count' => count($transformedData),
                    'response' => $responseBody
                ]);

            } catch (\GuzzleHttp\Exception\RequestException $e) {
                $errorMsg = $e->getMessage();
                $errorDetails = [];
                
                if ($e->hasResponse()) {
                    $errorBody = $e->getResponse()->getBody()->getContents();
                    $decodedError = json_decode($errorBody, true);
                    
                    if ($decodedError && isset($decodedError['errors'])) {
                        // Parse validation errors dari API
                        $errorMessages = [];
                        foreach ($decodedError['errors'] as $field => $messages) {
                            // Hapus prefix index (e.g. "0.tanggal_bayar" -> "tanggal_bayar")
                            $cleanField = preg_replace('/^\d+\./', '', $field);
                            // Ganti underscore dengan spasi dan capitalize
                            $readableField = ucwords(str_replace('_', ' ', $cleanField));
                            foreach ($messages as $msg) {
                                // Ganti "validation.required" jadi pesan yang lebih readable
                                $readableMsg = str_replace('validation.', '', $msg);
                                $errorMessages[] = $readableField . ': ' . $readableMsg;
                            }
                        }
                        $errorMsg = implode(', ', $errorMessages);
                        $errorDetails = $decodedError['errors'];
                    } else if ($decodedError && isset($decodedError['message'])) {
                        $errorMsg = $decodedError['message'];
                    } else {
                        $errorMsg = $errorBody;
                    }
                }

                Log::error('External API Error: ' . $errorMsg);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim ke API eksternal: ' . $errorMsg,
                    'errors' => $errorDetails
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Send to API Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function ProyeksiPenerimaan()
    {
        return view('dasboard.proyeksi-penerimaan');
    }

    public function ProyeksiPenerimaanAjax(Request $request)
    {
        $columns = [
            0 => 'rpt_uji_kalibrasi_total.id',
            1 => 'tbl_satuankerja.nama_satker',
            2 => 'rpt_uji_kalibrasi_total.jenis_layanan',
            3 => 'rpt_uji_kalibrasi_total.jenis_klasifikasi',
            4 => 'rpt_uji_kalibrasi_total.proyeksi_penerimaan',
            5 => 'rpt_uji_kalibrasi_total.tahun',
            6 => 'rpt_uji_kalibrasi_total.created_at',
            7 => 'rpt_uji_kalibrasi_total.updated_at',
        ];

        $totalData = DB::table('rpt_uji_kalibrasi_total')->count();
        $totalFiltered = $totalData;

        $limit  = $request->length;
        $start  = $request->start;
        $order  = $columns[$request->input('order.0.column')] ?? 'rpt_uji_kalibrasi_total.id';
        $dir    = $request->input('order.0.dir') ?? 'DESC';

        $query = DB::table('rpt_uji_kalibrasi_total')
                    ->select(
                        'rpt_uji_kalibrasi_total.id',
                        'rpt_uji_kalibrasi_total.id_satker',
                        'tbl_satuankerja.nama_satker',
                        'rpt_uji_kalibrasi_total.jenis_layanan',
                        'rpt_uji_kalibrasi_total.jenis_klasifikasi',
                        'rpt_uji_kalibrasi_total.proyeksi_penerimaan',
                        'rpt_uji_kalibrasi_total.tahun',
                        'rpt_uji_kalibrasi_total.created_at',
                        'rpt_uji_kalibrasi_total.updated_at'
                    )
                    ->LeftJoin('tbl_satuankerja', 'rpt_uji_kalibrasi_total.id_satker', '=', 'tbl_satuankerja.id_satker')
                    ->orderBy('rpt_uji_kalibrasi_total.id', 'DESC');

        // 🔎 FILTER SATUAN KERJA
        if (!empty($request->filter_satker)) {
            $query->where('rpt_uji_kalibrasi_total.id_satker', $request->filter_satker);
        }

        // 🔎 FILTER JENIS LAYANAN
        if (!empty($request->filter_jenis_layanan)) {
            $query->where('rpt_uji_kalibrasi_total.jenis_layanan', $request->filter_jenis_layanan);
        }

        // 🔎 FILTER JENIS KLASIFIKASI
        if (!empty($request->filter_jenis_klasifikasi)) {
            $query->where('rpt_uji_kalibrasi_total.jenis_klasifikasi', $request->filter_jenis_klasifikasi);
        }

        // 🔎 FILTER TAHUN
        if (!empty($request->filter_tahun)) {
            $query->where('rpt_uji_kalibrasi_total.tahun', $request->filter_tahun);
        }

        // 🔎 SEARCH
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];

            $query->where(function ($q) use ($search) {
                $q->where('tbl_satuankerja.nama_satker', 'LIKE', "%{$search}%")
                ->orWhere('rpt_uji_kalibrasi_total.jenis_layanan', 'LIKE', "%{$search}%")
                ->orWhere('rpt_uji_kalibrasi_total.jenis_klasifikasi', 'LIKE', "%{$search}%")
                ->orWhere('rpt_uji_kalibrasi_total.tahun', 'LIKE', "%{$search}%");
            });

            $totalFiltered = $query->count();
        }

        if (empty($request->search['value'])) {
            $totalFiltered = $query->count();
        }

        $data = $query
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->get();

        return response()->json([
            "draw"            => intval($request->draw),
            "recordsTotal"    => $totalData,
            "recordsFiltered" => $totalFiltered,
            "data"            => $data
        ]);
    }
    public function sendToApiProyeksi(Request $request)
    {
        try {
            $data = $request->input('data', []);

            if (empty($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data untuk dikirim'
                ]);
            }

            $transformedData = [];
            $idsToUpdate = [];
            
            foreach ($data as $row) {
                if (!empty($row['id'])) {
                    $idsToUpdate[] = $row['id'];
                }

                $transformedData[] = [
                    'id_satker' => (int)($row['id_satker'] ?? 0),
                    'tanggal_update' => date('Y-m-d H:i:s'),
                    'jenis_pelayanan' => $row['jenis_layanan'] ?? '',
                    'proyeksi_penerimaan' => (float)($row['proyeksi_penerimaan'] ?? 0)
                ];
            }

            $client = new \GuzzleHttp\Client();
            
            try {
                $response = $client->post(env('EXTERNAL_API_URL_PROYEKSI'), [
                    'json' => $transformedData,
                    'headers' => [
                        'Authorization' => 'Bearer ' . (env('EXTERNAL_API_TOKEN') ?? ''),
                        'Content-Type' => 'application/json'
                    ],
                    'timeout' => 30
                ]);

                $responseBody = json_decode($response->getBody()->getContents(), true);

                // Update status di rpt_uji_kalibrasi_total (jika ada kolom status nantinya, kita persiapkan)
                // DB::table('rpt_uji_kalibrasi_total')->whereIn('id', $idsToUpdate)->update(['status_dashboard' => 1]);

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil dikirim ke API eksternal',
                    'count' => count($transformedData),
                    'response' => $responseBody
                ]);

            } catch (\GuzzleHttp\Exception\RequestException $e) {
                $errorMsg = $e->getMessage();
                $errorDetails = [];
                
                if ($e->hasResponse()) {
                    $errorBody = $e->getResponse()->getBody()->getContents();
                    $decodedError = json_decode($errorBody, true);
                    
                    if ($decodedError && isset($decodedError['errors'])) {
                        $errorMessages = [];
                        foreach ($decodedError['errors'] as $field => $messages) {
                            $cleanField = preg_replace('/^\d+\./', '', $field);
                            $readableField = ucwords(str_replace('_', ' ', $cleanField));
                            foreach ($messages as $msg) {
                                $readableMsg = str_replace('validation.', '', $msg);
                                $errorMessages[] = $readableField . ': ' . $readableMsg;
                            }
                        }
                        $errorMsg = implode(', ', $errorMessages);
                        $errorDetails = $decodedError['errors'];
                    } else if ($decodedError && isset($decodedError['message'])) {
                        $errorMsg = $decodedError['message'];
                    } else {
                        $errorMsg = $errorBody;
                    }
                }

                \Illuminate\Support\Facades\Log::error('External API Error (Proyeksi): ' . $errorMsg);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim ke API eksternal: ' . $errorMsg,
                    'errors' => $errorDetails
                ], 500);
            }

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Send to API Error (Proyeksi): ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
