<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Kontrak;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\Pelanggan;
use File;
use Response;

class PersetujuanKontrakController extends Controller
{
    public function index(){

        $user = Auth::user();
        $selectField = ['tbl_level.id','tbl_level.nama_level','tbl_level.id_satker','tbl_level.kode_satker',
        'tbl_satuankerja.kode_satker','tbl_satuankerja.nama_satker','tbl_satuankerja.singkatan'];
        $satker = DB::table("tbl_level")
        ->select($selectField)
        ->where('id',$user->level)
        ->join('tbl_satuankerja',"tbl_satuankerja.id_satker",'=',"tbl_level.id_satker")
        ->get();

        $select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker","tbl_pelanggan.nama_pelanggan","users.id","users.email","users.username"];
        $listKontrak = DB::table('tbl_kontrak')
        ->select($select)
        ->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
        ->where('tbl_kontrak.deleted_at',null)
        ->where('approve_kep_balai','<>',0)
        ->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
        ->join("users","users.id","=","tbl_kontrak.kd_lg")
        ->join("tbl_pelanggan","users.email","=","tbl_pelanggan.emails")
        ->orderBy("tbl_kontrak.id_kontrak",'asc')
        ->get();

        $daftarPelanggan = Pelanggan::all();

        return view('persetujuan_kontrak', ['ls_kontrak' => $listKontrak, "ls_pelanggan" => $daftarPelanggan ]);
    }

    public function detail($id_kontrak){

        $user = Auth::user();
        $selectField = ['tbl_level.id','tbl_level.nama_level','tbl_level.id_satker','tbl_level.kode_satker',
        'tbl_satuankerja.kode_satker','tbl_satuankerja.nama_satker','tbl_satuankerja.singkatan'];
        $satker = DB::table("tbl_level")
        ->select($selectField)
        ->where('id',$user->level)
        ->join('tbl_satuankerja',"tbl_satuankerja.id_satker",'=',"tbl_level.id_satker")
        ->get();

        $select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker","tbl_pelanggan.nama_pelanggan","users.id","users.email","users.username"];
        $detailKontrak = DB::table('tbl_kontrak')
        ->select($select)
        ->where("tbl_kontrak.id_kontrak",$id_kontrak)
        ->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
        ->where('tbl_kontrak.deleted_at',null)
        ->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
        ->join("users","users.id","=","tbl_kontrak.kd_lg")
        ->join("tbl_pelanggan","users.email","=","tbl_pelanggan.emails")
        ->get();

        //return $detailKontrak;

        return view("detail_persetujuan_kontrak", ["kontrak" => $detailKontrak[0]]);
    }

    public function approve(Request $request){
        try{

            $user = Auth::user();

            $data = [
                'approve_kep_balai' => 2,
                'id_kep_balai' => $user->id
            ];

            $update = Kontrak::where("id_kontrak",$request->id_kontrak)->update($data);

            return response()->json(["status" => "200", "pesan" => $request->all() ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

    public function cancel(Request $request){
        try{

            $user = Auth::user();

            $data = [
                'approve_kep_balai' => 0,
                'id_kep_balai' => $user->id,
                'ket_penolakan' => $request->ket_penolakan
            ];

            $update = Kontrak::where("id_kontrak",$request->id_kontrak)->update($data);

            return response()->json(["status" => "200", "pesan" => $request->all() ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

}
