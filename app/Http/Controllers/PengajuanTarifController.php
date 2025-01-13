<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PengajuanTarif;
use App\Models\Tarif;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Auth;

class PengajuanTarifController extends Controller
{
    public function create(Request $request){

        try{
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

            $cekTarif = Tarif::where("id_kode_parameter_uji",$request->id_kode_parameter_uji)->count();
            $cekPengajuanTarif = PengajuanTarif::where("id_kode_parameter_uji",$request->id_kode_parameter_uji)->count();

            if($cekTarif > 0){
                return response()->json(["status" => "500", "pesan" => "Id kode parameter uji telah digunakan" ]);
            }else if($cekPengajuanTarif > 0){
                return response()->json(["status" => "500", "pesan" => "Id kode parameter uji telah digunakan" ]);
            }else{
                $save = PengajuanTarif::create([
                    "id_kode_parameter_uji" => $request->id_kode_parameter_uji,
                    "id_mst_tarif_kemenkeu" => $request->id_tarif_kemenkeu,
                    "id_jenis_tarif" => $request->id_jenis_tarif,
                    "uraian" => $request->uraian,
                    "satuan" => $request->satuan,
                    "harga_tarif" => str_replace('.','',$request->jumlah_tarif),
                    // "created_at" => date('Y-m-d H-i-s'),
                    "status_persetujuan_pjt" => 0,
                    "status_persetujuan_kepala_balai" => 0,
                    "id_satker" => $dataKodeSatker[0]->id_satuan_kerja,
                    "pesan_penolakan_pjt" => "",
                    "pesan_penolakan_kepala_balai" => "",
                    "created_by" => Auth::user()->id,
                    "id_user_pjt" => 0,
                    "tanggal_persetujuan_pjt" => "",
                    "id_user_kepala_balai" => 0,
                    "tanggal_persetujuan_kepala_balai" => "",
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
            $find = PengajuanTarif::find($request->id)->delete();
            //return redirect("/tarif");
            return response()->json(["status" => 200, "pesan" => "Berhasil dihapus" ]);
        }catch(\Exception $e){
            return response()->json(["status" => 500, "pesan" => $e->getMessage() ]);
        }
    }

    public function edit(Request $request){
        try{

            $cekTarif = Tarif::where("id_kode_parameter_uji",$request->id_kode_parameter_uji)->count();
            $cekPengajuanTarif = PengajuanTarif::where("id_kode_parameter_uji",$request->id_kode_parameter_uji)->count();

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

            $find = PengajuanTarif::where('id',$request->id);

            if($find->get()[0]->id_kode_parameter_uji == $request->id_kode_parameter_uji){
                $data = [
                    "id_kode_parameter_uji" => $request->id_kode_parameter_uji,
                    "id_mst_tarif_kemenkeu" => $request->id_tarif_kemenkeu,
                    "id_jenis_tarif" => $request->id_jenis_tarif,
                    "uraian" => $request->uraian,
                    "satuan" => $request->satuan,
                    "harga_tarif" => str_replace('.','',$request->harga_tarif),
                    "status_persetujuan_pjt" => 0,
                    "status_persetujuan_kepala_balai" => 0,
                    "id_satker" => $dataKodeSatker[0]->id_satuan_kerja,
                    "pesan_penolakan_pjt" => "",
                    "pesan_penolakan_kepala_balai" => "",
                    "updated_by" => Auth::user()->id,
                    "id_user_pjt" => 0,
                    "tanggal_persetujuan_pjt" => "",
                    "id_user_kepala_balai" => 0,
                    "tanggal_persetujuan_kepala_balai" => "",
                    "status" => $request->status
                ];
                $find->update($data);
                return response()->json(["status" => "200", "pesan" => "Berhasil di edit"]);
            }else if($cekTarif > 0){
                return response()->json(["status" => "500", "pesan" => "Id kode parameter uji telah digunakan"]);
            }else if($cekPengajuanTarif > 0){
                return response()->json(["status" => "500", "pesan" => "Id kode parameter uji telah digunakan"]);
            }
            else{
                $data = [
                    "id_kode_parameter_uji" => $request->id_kode_parameter_uji,
                    "id_mst_tarif_kemenkeu" => $request->id_tarif_kemenkeu,
                    "id_jenis_tarif" => $request->id_jenis_tarif,
                    "uraian" => $request->uraian,
                    "satuan" => $request->satuan,
                    "harga_tarif" => str_replace('.','',$request->harga_tarif),
                    "status_persetujuan_pjt" => 0,
                    "status_persetujuan_kepala_balai" => 0,
                    "id_satker" => $dataKodeSatker[0]->id_satuan_kerja,
                    "pesan_penolakan_pjt" => "",
                    "pesan_penolakan_kepala_balai" => "",
                    "updated_by" => Auth::user()->id,
                    "id_user_pjt" => 0,
                    "tanggal_persetujuan_pjt" => "",
                    "id_user_kepala_balai" => 0,
                    "tanggal_persetujuan_kepala_balai" => "",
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
