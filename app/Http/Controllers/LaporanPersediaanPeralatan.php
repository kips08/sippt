<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PersediaanAlatDanMesin;
use Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Exports\LaporanPersediaanAlat;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\JenisAlatDanMesin;

class LaporanPersediaanPeralatan extends Controller
{
    public function index(){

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

        //$persediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)->get();
        $selectKolom = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi","tbl_jenis_alat_dan_mesin.id as id__jenis"];
        $persediaanAlat = DB::table('tbl_persediaan_alat_dan_mesin')
        ->select($selectKolom)
        ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->orderBy('id',"asc")
        ->get();

        $listJenisAlatDanMesin = JenisAlatDanMesin::all();

        //return $persediaanAlat;
        return view("laporan_persediaan_peralatan",[
            "peratalan" =>$persediaanAlat,
            "listJenisAlatDanMesin" => $listJenisAlatDanMesin
        ]);
    }

    public function unduhLaporanPersediaan(){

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

        //$persediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)->get();
        $selectKolom = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi","tbl_jenis_alat_dan_mesin.id as id__jenis"];
        $persediaanAlat = DB::table('tbl_persediaan_alat_dan_mesin')
        ->select($selectKolom)
        ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->orderBy('id',"asc")
        ->get();

        $file = Excel::download(new LaporanPersediaanAlat($persediaanAlat,$user->name),"Laporan Persediaan Alat ".date("Y-m-d")."..xlsx");

        return $file;
    }
}
