<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tarif;
use App\Models\JenisTarif;
use App\Models\User;
use App\Models\PengajuanTarif;
use App\Imports\HImport2;
use App\Models\TarifImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Auth;
use Session;

class TarifController extends Controller
{
    public function index(){
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
        $listJenisTarif = JenisTarif::all();
        $user = User::find(Auth::user()->id);
            //cari code satker
        $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
        $dataKodeSatker = DB::table("users")
        ->select($selectField)
        ->where("users.id",$user->id)
        ->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
        ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
        ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
        ->get();

        $select = array('t_simponi.id','t_simponi.kdtarif', 't_simponi.ALIAS', 't_simponi.tarif', 't_simponi.satuan', 't_simponi.kdmak','t_simponi.no_peraturan');
        $layanan = DB::table('t_simponi')->select($select)
        //->where(DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,1)'), substr($id_kat, 0, 1))
        //info mas sarwo kode 1 digit 23-12-2021
        //->skip(0)
        //->take(20)
        ->get();
        
        $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
        $listTarif = DB::table("tbl_tarif")
        ->select($selected)
        //->join("tbl_jenis_tarif","tbl_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
        ->join("tbl_jenis_tarif",DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
        //->where("jns_tarif",'blu')
        ->get();
		
        // if (substr(Session::get('_LEVEL_NAME'), 0, 5) == 'Admin')
		// {
        //     $select = array('tbl_tarif.id','tbl_tarif.KODE_PARAM', 'tbl_tarif.uraian', 'tbl_tarif.jns_tarif', 'tbl_tarif.harga_tarif', 'tbl_tarif.satuan','tbl_tarif.id_kode_parameter_uji');
        //     $layanan = DB::table('tbl_tarif')->select($select)->selectRaw("''AS TRF,''AS TURAIAN,''as JMLTARIF,''as sat,''as KDAKUN")
        //     ->where('tbl_tarif.status', 1)
        //     ->where('tbl_tarif.jns_tarif', 'pnbp')
        //     ->where(function ($query) {
        //         $query->where('tbl_tarif.KODE_PARAM', '')
        //               ->orWhereRaw("tbl_tarif.KODE_PARAM not in (select KDTARIF from t_tarif) and tbl_tarif.harga_tarif not in (select JMLTARIF from t_tarif WHERE tbl_tarif.KODE_PARAM = t_tarif.KDTARIF) ");
        //     })
        //     //->where(DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,1)'), substr($id_kat, 0, 1))
        //     //info mas sarwo kode 1 digit 23-12-2021
        //     //->skip(0)
        //     //->take(20)
        //     ->get();
            
        //     $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
        //     $listTarif = DB::table("tbl_tarif")
        //     ->select($selected)
        //     //->join("tbl_jenis_tarif","tbl_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
        //     ->join("tbl_jenis_tarif",DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
        //     //->where("jns_tarif",'blu')
        //     ->get();
        // }else
		// {
		
        //     $select = array('tbl_tarif.id','tbl_tarif.KODE_PARAM', 'tbl_tarif.uraian', 'tbl_tarif.jns_tarif', 'tbl_tarif.harga_tarif', 'tbl_tarif.satuan','tbl_tarif.id_kode_parameter_uji');
        //     $layanan = DB::table('tbl_tarif')->select($select)->selectRaw("''AS TRF,''AS TURAIAN,''as JMLTARIF,''as sat,''as KDAKUN")
        //     ->where('tbl_tarif.status', 1)
        //     ->where('tbl_tarif.jns_tarif', 'pnbp')
        //     ->where(function ($query) {
        //         $query->where('tbl_tarif.KODE_PARAM', '')
        //         ->orWhereRaw("tbl_tarif.KODE_PARAM not in (select KDTARIF from t_tarif) and tbl_tarif.harga_tarif not in (select JMLTARIF from t_tarif WHERE tbl_tarif.KODE_PARAM = t_tarif.KDTARIF) ");
        //     })
        //     //->where(DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,1)'), substr($id_kat, 0, 1))
        //     //info mas sarwo kode 1 digit 23-12-2021
        //     //->skip(0)
        //     //->take(20)
        //     ->get();
            
            
        //     $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
        //     $listTarif = DB::table("tbl_tarif")
        //     ->select($selected)
        //     //->join("tbl_jenis_tarif","tbl_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
        //     ->join("tbl_jenis_tarif",DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
        //     //->where("jns_tarif",'blu')
        //     ->get();	
		// }	
        return view('tarif_2', ["layanan" => $layanan,"tarif" => $listTarif, "jenisTarif" => $listJenisTarif,
        "listPengajuanTarif" => @$listPengajuanTarif]);
    }
	public function allsippt(){
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
        $listJenisTarif = JenisTarif::all();
        $user = User::find(Auth::user()->id);
            //cari code satker
        $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
        $dataKodeSatker = DB::table("users")
        ->select($selectField)
        ->where("users.id",$user->id)
        ->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
        ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
        ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
        ->get();
		
        if (Session::get('_LEVEL_NAME') == 'Admin')
		{
            $select = array('tbl_tarif.id', 'tbl_tarif.KODE_PARAM','tbl_tarif.uraian', 'tbl_tarif.jns_tarif', 'tbl_tarif.harga_tarif', 'tbl_tarif.satuan','tbl_tarif.id_kode_parameter_uji','t_tarif.KDTARIF AS TRF','t_tarif.ALIAS AS TURAIAN','t_tarif.JMLTARIF','t_tarif.SATUAN as sat','t_tarif.KDAKUN');
            $layanan = DB::table('tbl_tarif')->select($select)
            ->join("t_tarif", function ($join) {
                $join->on("t_tarif.KDTARIF", "=", "tbl_tarif.KODE_PARAM")
                ->on("t_tarif.JMLTARIF", "=", "tbl_tarif.harga_tarif");
            // ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
            })  
            ->where('tbl_tarif.status', 1)
            ->where('tbl_tarif.KODE_PARAM','<>', '')
            ->where('tbl_tarif.jns_tarif', 'pnbp')
            //->where(DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,1)'), substr($id_kat, 0, 1))
            //info mas sarwo kode 1 digit 23-12-2021
            //->skip(0)
            //->take(20)
            ->get();
            
            $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
            $listTarif = DB::table("tbl_tarif")
            ->select($selected)
            //->join("tbl_jenis_tarif","tbl_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
            ->join("tbl_jenis_tarif",DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
            //->where("jns_tarif",'blu')
            ->get();
        }else
		{
		
            $select = array('tbl_tarif.id', 'tbl_tarif.KODE_PARAM','tbl_tarif.uraian', 'tbl_tarif.jns_tarif', 'tbl_tarif.harga_tarif', 'tbl_tarif.satuan','tbl_tarif.id_kode_parameter_uji','t_tarif.KDTARIF AS TRF','t_tarif.ALIAS AS TURAIAN','t_tarif.JMLTARIF','t_tarif.SATUAN as sat','t_tarif.KDAKUN');
            $layanan = DB::table('tbl_tarif')->select($select)
            ->join("t_tarif", function ($join) {
                $join->on("t_tarif.KDTARIF", "=", "tbl_tarif.KODE_PARAM")
                ->on("t_tarif.JMLTARIF", "=", "tbl_tarif.harga_tarif");
            // ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
            })  
            ->where('tbl_tarif.status', 1)
            ->where('tbl_tarif.KODE_PARAM','<>', '')
            ->where('tbl_tarif.jns_tarif', 'pnbp')
            //->where(DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,1)'), substr($id_kat, 0, 1))
            //info mas sarwo kode 1 digit 23-12-2021
            //->skip(0)
            //->take(20)
            ->get();
            
            
            $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
            $listTarif = DB::table("tbl_tarif")
            ->select($selected)
            //->join("tbl_jenis_tarif","tbl_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
            ->join("tbl_jenis_tarif",DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
            //->where("jns_tarif",'blu')
            ->get();	
		}	
        return view('tarif_2', ["layanan" => $layanan,"tarif" => $listTarif, "jenisTarif" => $listJenisTarif,
        "listPengajuanTarif" => @$listPengajuanTarif]);
    }
    public function simponi(){
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
        $listJenisTarif = JenisTarif::all();
        $user = User::find(Auth::user()->id);
        //dd('01');
        $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
        $dataKodeSatker = DB::table("users")
        ->select($selectField)
        ->where("users.id",$user->id)
        ->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
        ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
        ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
        ->get();
		
        if (Session::get('_LEVEL_NAME') == 'Admin')
		{
            $select = array('t_tarif.*');
            $layanan = DB::table('t_tarif')->select($select)		
            //->where('tbl_tarif.status', 1)		
            ->get();	
		
        }else
		{
		
            $select = array('t_tarif.*');
            $layanan = DB::table('t_tarif')->select($select)		
            //->where('tbl_tarif.status', 1)		
            ->get();		
            
            $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
            $listTarif = DB::table("tbl_tarif")
            ->select($selected)
            //->join("tbl_jenis_tarif","tbl_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
            ->join("tbl_jenis_tarif",DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
            //->where("jns_tarif",'blu')
            ->get();	
		}	
        return view('tarif_3', ["layanan" => $layanan, "jenisTarif" => $listJenisTarif]);
    }
	public function sipptaktivasi(){
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
        $listJenisTarif = JenisTarif::all();
        $user = User::find(Auth::user()->id);
            //cari code satker
        $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
        $dataKodeSatker = DB::table("users")
        ->select($selectField)
        ->where("users.id",$user->id)
        ->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
        ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
        ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
        ->get();
		
        
            $select = array('tbl_tarif.id', 'tbl_tarif.KODE_PP','tbl_tarif.status','tbl_tarif.KODE_PARAM','tbl_tarif.uraian', 'tbl_tarif.jns_tarif', 'tbl_tarif.harga_tarif', 'tbl_tarif.satuan','tbl_tarif.id_kode_parameter_uji');
            $layanan = DB::table('tbl_tarif')->select($select) 
            ->where('tbl_tarif.KODE_PARAM','<>', '')
            ->where('tbl_tarif.jns_tarif', 'pnbp')
            //->where(DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,1)'), substr($id_kat, 0, 1))
            //info mas sarwo kode 1 digit 23-12-2021
            //->skip(0)
            //->take(20)
            ->get();
            
            $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
            $listTarif = DB::table("tbl_tarif")
            ->select($selected)
            //->join("tbl_jenis_tarif","tbl_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
            ->join("tbl_jenis_tarif",DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
            //->where("jns_tarif",'blu')
            ->get();
        	
        return view('tarif_aktivasi', ["layanan" => $layanan,"tarif" => $listTarif, "jenisTarif" => $listJenisTarif,
        "listPengajuanTarif" => @$listPengajuanTarif]);
    }
    public function create(Request $request){

        try{

            $cekTarif = Tarif::where("id_kode_parameter_uji",$request->id_kode_parameter_uji)->count();

            // $cariJenisTarif = JenisTarif::find($request->id_jenis_tarif);
            // $idKodeKategoriUji = $cariJenisTarif->id_kode_kategori_uji;
            // $tarifKategoriSama = Tarif::where("id_jenis_tarif",$request->id_jenis_tarif)->count();
            // $urutSelanjutnya = 0;

            // if($tarifKategoriSama < 9){
            //     $no = $tarifKategoriSama +1;
            //     $urutSelanjutnya = (int)$idKodeKategoriUji."00".$no;
            // }else if($tarifKategoriSama < 99){
            //     $no = $tarifKategoriSama +1;
            //     $urutSelanjutnya = (int)$idKodeKategoriUji."0".$no;
            // }else{
            //     $no = $tarifKategoriSama +1;
            //     $urutSelanjutnya = (int)$idKodeKategoriUji."".$no;
            // }

            if($cekTarif > 0){
                return response()->json(["status" => "500", "pesan" => "Id kode parameter uji telah digunakan" ]);
            }else{
                $save = Tarif::create([
                    "id_kode_parameter_uji" => $request->id_kode_parameter_uji,
                    "id_mst_tarif_kemenkeu" => $request->id_tarif_kemenkeu,
                    "id_jenis_tarif" => $request->id_jenis_tarif,
                    "uraian" => $request->uraian,
                    "satuan" => $request->satuan,
                    "harga_tarif" => str_replace('.','',$request->jumlah_tarif),
                    // "created_at" => date('Y-m-d H-i-s'),
					"jns_tarif" => "blu",
                    "created_by" => Auth::user()->id,
                    "status" => $request->status
                ]);
                return response()->json(['status' => "200",'pesan' => "berhasil"]);
            }
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }

    public function delete(Request $request){
        try{
            //$find = Tarif::where("id",$request->id)->delete();
            $find = Tarif::find($request->id)->delete();
            //return redirect("/tarif");
            return response()->json(["status" => 200, "pesan" => "Berhasil dihapus" ]);
        }catch(\Exception $e){
            return response()->json(["status" => 500, "pesan" => $e->getMessage() ]);
        }
    }

    public function edit(Request $request){
        try{

            //return $request->all();

            $cekTarif = Tarif::where("id_kode_parameter_uji",$request->id_kode_parameter_uji)->count();

            $find = Tarif::where('id',$request->id);

            if($find->get()[0]->id_kode_parameter_uji == $request->id_kode_parameter_uji){
                $data = [
                    "id_kode_parameter_uji" => $request->id_kode_parameter_uji,
                    "id_mst_tarif_kemenkeu" => $request->id_tarif_kemenkeu,
                    "id_jenis_tarif" => $request->id_jenis_tarif,
                    "uraian" => $request->uraian,
                    "satuan" => $request->satuan,
                    "harga_tarif" => str_replace('.','',$request->harga_tarif),
                    "updated_by" => Auth::user()->id,
                    "status" => $request->status,
                    "jns_tarif" => $request->jns_tarif
                ];
                $find->update($data);
                return response()->json(["status" => "200", "pesan" => "Berhasil di edit"]);
            }else if($cekTarif > 0){
                return response()->json(["status" => "500", "pesan" => "Id kode parameter uji telah digunakan"]);
            }else{
                $data = [
                    "id_kode_parameter_uji" => $request->id_kode_parameter_uji,
                    "id_mst_tarif_kemenkeu" => $request->id_tarif_kemenkeu,
                    "id_jenis_tarif" => $request->id_jenis_tarif,
                    "uraian" => $request->uraian,
                    "satuan" => $request->satuan,
                    "harga_tarif" => str_replace('.','',$request->harga_tarif),
                    "updated_by" => Auth::user()->id,
                    "status" => $request->status,
                    "jns_tarif" => $request->jns_tarif
                ];
                $find->update($data);
                return response()->json(["status" => "200", "pesan" => "Berhasil di edit"]);
            }
            //$find->fill($request->all())->save();
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }
    public function upload(Request $request)
    {	   
	    
       // dd($request->all());
		$this->validate($request, [
			'gambar' => 'required|mimes:csv,xls,xlsx'
		]);

		// menangkap file excel
		$file = $request->file('gambar');
		$kode_uji = $request->kode_uji;
		//Log::info($kode_uji);
        
		// membuat nama file unik
		$nama_file = rand().$file->getClientOriginalName();
     	// $file->move('public/file_upload',$nama_file);       
        $file->move('file_upload',$nama_file);       
       
        $Import = new HImport2();
		$ts = Excel::import($Import, public_path('/file_upload/'.$nama_file));
		//dump($Import);
		//$obj = json_encode ($Import->sheetNames, TRUE);	
        $m = count($Import->sheetNames);	
		
       	if($m == 1){	
		$imported  = new TarifImport($kode_uji); 	
		config(['excel.import.startRow' => 2]);
		Excel::import($imported, public_path('/file_upload/'.$nama_file));
		//Excel::toArray(new FileImport($request->month), $file);
		}else
		{
		//return redirect('/admin/activity/peserta/'.$id)->withInfo('Kesalahan Format File, cek jumlah Sheet');        	
		}
		return response()->json(["status" => "200", "pesan" => "oke"]);	
	}
    function status($id){
        $find = Tarif::where('id',$id);
        if($find->get()[0]->status == 1){
            $find->update(['status'=>'0']);
        }else{
            $find->update(['status'=>'1']);
        }
        return redirect('mtarifaktivasi');
    }

    function statuspp(Request $request){
        $find = Tarif::where('KODE_PP',$request->kode_pp);
        if($find->get() != NULL){
            $find->update(['status'=>$request->status]);
            if($find == 1){
                return response()->json(["status" => "200", "pesan" => "Berhasil mengubah data"]);    
            }else{
                return response()->json(["status" => "400", "pesan" => "Gagal mengubah data"]);
            }
        }else{
            return response()->json(["status" => "400", "pesan" => "KODE tidak ditemukan"]);
        }
    }

    public function Tarifdatatable(Request $request)
    {
        $columns = [
            0 => 'id',
            1 => 'kdtarif',
            2 => 'no_peraturan',
            3 => 'ALIAS',
            4 => 'satuan',
            5 => 'tarif'
        ];

        $totalData = DB::table('t_simponi')->count();
        $totalFiltered = $totalData;

        $limit  = $request->length;
        $start  = $request->start;
        $order  = $columns[$request->input('order.0.column')];
        $dir    = $request->input('order.0.dir');

        $query = DB::table('t_simponi')
            ->select('id','kdtarif','no_peraturan','ALIAS','satuan','tarif');

        // 🔎 SEARCH
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];

            $query->where(function ($q) use ($search) {
                $q->where('kdtarif', 'LIKE', "%{$search}%")
                ->orWhere('no_peraturan', 'LIKE', "%{$search}%")
                ->orWhere('ALIAS', 'LIKE', "%{$search}%")
                ->orWhere('satuan', 'LIKE', "%{$search}%");
            });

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

}
