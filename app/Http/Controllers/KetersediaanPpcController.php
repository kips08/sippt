<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\User;

class KetersediaanPpcController extends Controller
{
    public function index(){
        return view("ketersediaan_ppc");
    }

    public function cariKetersediaanPpc(Request $request){
        try{

            //return $request->all();

            $user = User::find(Auth::user()->id);
            $peminjam = User::find($request->id_peminjam);
            //cari code satker
            $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
            $dataKodeSatker = DB::table("users")
            ->select($selectField)
            ->where("users.id",$user->id)
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
            ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
            ->get();

            //return $request->all();

            $selectFieldPpc = ["users.name","users.id","tbl_level.id_satker","tbl_level.id as id_level"];
            //$selectFieldPpc = ["users.name","users.id","tbl_level.id_satker","tbl_level.id as id_level"];
            $ppcDalamSatuanKerja = DB::table("users")
            ->select($selectFieldPpc)
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
			->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")
            ->where("tbl_level.id_satker",$dataKodeSatker[0]->id_satuan_kerja)
            ->get();

            $newListPpcTersedia = [];
            $x=0;
            foreach($ppcDalamSatuanKerja as $ppc){
                $jadwalPpc = DB::table("tbl_jadwalppc")->where("id_ppc", $ppc->id)->where("st",1)->get();

                $statePcc = true;

                foreach($jadwalPpc as $jadwalPcc1){

                    $jadwal = DB::table("tbl_jadwal")->where("id_jdw",$jadwalPcc1->id_jdw)->get()->first();

                    if($request->tanggal_awal <= $jadwal->tgl_mulai && $request->tanggal_akhir >= $jadwal->tgl_mulai){
                        $statePcc = false;
                    }
                    else if($request->tanggal_awal >= $jadwal->tgl_mulai && $request->tanggal_akhir <= $jadwal->tgl_berakhir){
                        $statePcc = false;
                    }
                    else
                    if(
                        $request->tanggal_awal >= $jadwal->tgl_mulai &&
                        $request->tanggal_awal <= $jadwal->tgl_berakhir &&
                        $request->tanggal_akhir > $jadwal->tgl_berakhir){
                        $statePcc = false;
                    }
                }

                if($statePcc == true){
                    $newListPpcTersedia[$x] = (object)[
                        "id" => $ppc->id,
                        "id_level" => $ppc->id_level,
                        "id_satker" => $ppc->id_satker,
                        "name" => $ppc->name
                    ];
                    $x++;
                }

            }

            return response()->json(['status' => "200", "pesan" => "berhasil" , "data" => $newListPpcTersedia]);
        }catch(\Exception $e){
            return response()->json(['status' => "500", "pesan" => $e->getMessage() ]);
        }
    }
}
