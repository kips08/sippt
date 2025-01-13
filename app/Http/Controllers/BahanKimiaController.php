<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\BahanKimia;
use App\Models\JenisBahanKimia;
use Auth;

class BahanKimiaController extends Controller
{
    function index(){
        $data = BahanKimia::all();
        $dataJenisKimia = JenisBahanKimia::all();
        return view('bahan_kimia',["listBahanKimia" => $data, 'listJenisBahanKimia' =>  $dataJenisKimia]);
    }

    function create(Request $request){
        try{

            $cekBahanKimia = BahanKimia::where("id_jenis_bahan_kimia",$request->id_jenis_bahan_kimia)
            ->where("jenis_kemasan",$request->jenis_kemasan)
            ->where("ukuran_kemasan",$request->ukuran_kemasan)
            ->where("satuan_ukuran_kemasan",$request->satuan_ukuran_kemasan)
            ->get()->first();

            if($cekBahanKimia != null){
                return response()->json(['status' => "500", "pesan" => "Tidak bisa ditambahkan, Bahan telah tersedia"]);
            }

            BahanKimia::create([
                "id_jenis_bahan_kimia" => $request->id_jenis_bahan_kimia,
                "jenis_kemasan" => $request->jenis_kemasan,
                "ukuran_kemasan" => $request->ukuran_kemasan,
                "satuan_ukuran_kemasan" => $request->satuan_ukuran_kemasan,
                "created_by" => Auth::user()->id
            ]);

            return response()->json(['status' => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
        }
    }

    function delete(Request $request){
        try{
            $find = BahanKimia::find($request->id)->delete();
            return response()->json(['status' => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
        }
    }

    function edit(Request $request){
        try{

            $cekBahanKimia = BahanKimia::where("id_jenis_bahan_kimia",$request->id_jenis_bahan_kimia)
            ->where("jenis_kemasan",$request->jenis_kemasan)
            ->where("ukuran_kemasan",$request->ukuran_kemasan)
            ->where("satuan_ukuran_kemasan",$request->satuan_ukuran_kemasan)
            ->get()->first();

            if($cekBahanKimia != null){
                return response()->json(['status' => "500", "pesan" => "Tidak bisa diupdate, Bahan telah tersedia"]);
            }

            $find = BahanKimia::find($request->id);
            $find->fill([
                "id_jenis_bahan_kimia" => $request->id_jenis_bahan_kimia,
                "jenis_kemasan" => $request->jenis_kemasan,
                "ukuran_kemasan" => $request->ukuran_kemasan,
                "satuan_ukuran_kemasan" => $request->satuan_ukuran_kemasan,
                "updated_by" => Auth::user()->id
            ])->save();
            return response()->json(['status' => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
        }
    }
}
