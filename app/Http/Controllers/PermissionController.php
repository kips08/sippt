<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tarif;
use App\Models\JenisTarif;
use App\Models\User;
use App\Models\PengajuanTarif;
use Illuminate\Support\Facades\DB;
use Auth;

class PermissionController extends Controller
{
    public function index(){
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

        $selected = ["tbl_pengajuan_tarif.*","tbl_jenis_tarif.nama"];
        $listPengajuanTarif = DB::table("tbl_pengajuan_tarif")
        ->select($selected)
        ->where("id_satker",$dataKodeSatker[0]->id_satuan_kerja)
        // ->where("status_persetujuan_pjt","<>",2)
        // ->where("status_persetujuan_kepala_balai","<>",2)
        //dulu ->join("tbl_jenis_tarif","tbl_pengajuan_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
        ->join("tbl_jenis_tarif",DB::raw('substr(tbl_pengajuan_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
        ->orderBy('id','desc')
        ->get();

        $selected = ["tbl_tarif.*","tbl_jenis_tarif.nama"];
        $listTarif = DB::table("tbl_tarif")
        ->select($selected)
        //->join("tbl_jenis_tarif","tbl_tarif.id_jenis_tarif","=","tbl_jenis_tarif.id")
        ->join("tbl_jenis_tarif",DB::raw('substr(tbl_tarif.id_kode_parameter_uji,1,4)'),"=",DB::raw("substr(tbl_jenis_tarif.id_kode_kategori_uji,1,4)"))
        ->get();

        return view('permission', ["userid" => $listTarif, "role" => $listJenisTarif,
        "listsso" => $listPengajuanTarif]);
    }

    public function create(Request $request){

        try{

            $cekTarif = Tarif::where("id_kode_parameter_uji",$request->id_kode_parameter_uji)->count();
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
                    "status" => $request->status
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
                    "status" => $request->status
                ];
                $find->update($data);
                return response()->json(["status" => "200", "pesan" => "Berhasil di edit"]);
            }
            //$find->fill($request->all())->save();
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }
}
