<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\PengajuanTarif;
use App\Models\Tarif;

class PersetujuanTarifController extends Controller
{

    public function index(){

        $dataPengajuan = [];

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

        if(Session::get('_AKSES') == "pjt"){
            $selected = ["tbl_pengajuan_tarif.*","tbl_jenis_tarif.nama","users.name"];
            $listPengajuanTarif = DB::table("tbl_pengajuan_tarif")
            ->select($selected)
            ->where("id_satker",$dataKodeSatker[0]->id_satuan_kerja)
            ->where("status_persetujuan_pjt",0)
            ->where("status_persetujuan_kepala_balai",0)
            //->join("tbl_jenis_tarif","tbl_pengajuan_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
            ->join("tbl_jenis_tarif",DB::raw('substr(tbl_pengajuan_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
            ->join("users","tbl_pengajuan_tarif.created_by","=","users.id")
            ->get();

            $dataPengajuan = $listPengajuanTarif;
        }else if(Session::get('_AKSES') == "kepalabalai"){
            $selected = ["tbl_pengajuan_tarif.*","tbl_jenis_tarif.nama","users.name"];
            $listPengajuanTarif = DB::table("tbl_pengajuan_tarif")
            ->select($selected)
            ->where("id_satker",$dataKodeSatker[0]->id_satuan_kerja)
            ->where("status_persetujuan_pjt",2)
            ->where("status_persetujuan_kepala_balai",0)
            //->join("tbl_jenis_tarif","tbl_pengajuan_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
            ->join("tbl_jenis_tarif",DB::raw('substr(tbl_pengajuan_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
            ->join("users","tbl_pengajuan_tarif.created_by","=","users.id")
            ->get();

            $dataPengajuan = $listPengajuanTarif;
        }

        return view("persetujuan_tarif", ["dataPengajuan" => $dataPengajuan ]);
    }

    public function tolak(Request $request){
        try{
            //return $request->all();

            $cariPengajuanTarif = PengajuanTarif::find($request->id);

            if(Session::get('_AKSES') == "pjt"){
                $data = [
                    "status_persetujuan_pjt" => 1,
                    //"status_persetujuan_kepala_balai" => 0,
                    "pesan_penolakan_pjt" => $request->alasan_penolakan,
                    //"pesan_penolakan_kepala_balai" => "",
                    "updated_by" => Auth::user()->id,
                    "id_user_pjt" => Auth::user()->id,
                    "tanggal_persetujuan_pjt" => date("Y-m-d")
                ];
                $cariPengajuanTarif->fill($data)->save();
                //return $cariPengajuanTarif;
            }else if(Session::get('_AKSES') == "kepalabalai"){
                //return $cariPengajuanTarif;
                $data = [
                    //"status_persetujuan_pjt" => 1,
                    "status_persetujuan_kepala_balai" => 1,
                    //"pesan_penolakan_pjt" => $request->alasan_penolakan,
                    "pesan_penolakan_kepala_balai" => $request->alasan_penolakan,
                    "updated_by" => Auth::user()->id,
                    "id_user_kepala_balai" => Auth::user()->id,
                    "tanggal_persetujuan_kepala_balai" => date("Y-m-d")
                ];
                $cariPengajuanTarif->fill($data)->save();
            }

            return response()->json(["status" => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

    public function terima(Request $request){
        try{
            //return $request->all();

            $cariPengajuanTarif = PengajuanTarif::find($request->id);

            if(Session::get('_AKSES') == "pjt"){
                $data = [
                    "status_persetujuan_pjt" => 2,
                    "updated_by" => Auth::user()->id,
                    "id_user_pjt" => Auth::user()->id,
                    "tanggal_persetujuan_pjt" => date("Y-m-d")
                ];
                $cariPengajuanTarif->fill($data)->save();
                //return $cariPengajuanTarif;
            }else if(Session::get('_AKSES') == "kepalabalai"){
                //return $cariPengajuanTarif;
                $data = [
                    //"status_persetujuan_pjt" => 1,
                    "status_persetujuan_kepala_balai" => 2,
                    //"pesan_penolakan_pjt" => $request->alasan_penolakan,
                    //"pesan_penolakan_kepala_balai" => $request->alasan_penolakan,
                    "updated_by" => Auth::user()->id,
                    "id_user_kepala_balai" => Auth::user()->id,
                    "tanggal_persetujuan_kepala_balai" => date("Y-m-d")
                ];
                $cariPengajuanTarif->fill($data)->save();

                Tarif::create([
                    "id_kode_parameter_uji" => $request->data["id_kode_parameter_uji"],
                    "id_mst_tarif_kemenkeu" => $request->data["id_mst_tarif_kemenkeu"],
                    "id_jenis_tarif" => $request->data["id_jenis_tarif"],
                    "uraian" => $request->data["uraian"],
                    "satuan" => $request->data["satuan"],
                    "harga_tarif" => str_replace('.','',$request->data["harga_tarif"]),
                    // "created_at" => date('Y-m-d H-i-s'),
                    "created_by" => $cariPengajuanTarif->created_by,
                    "status" => $cariPengajuanTarif->status
                ]);
            }

            return response()->json(["status" => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

}
