<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JenisAlatDanMesin;
use Auth;

class JenisAlatDanMesinController extends Controller
{
    public function index(){
        $data = JenisAlatDanMesin::all();
        return view('jenis_alat_dan_mesin', ["listAlatDanMesin" => $data]);
    }

    public function create(Request $request){
        //return response()->json(["status" => "200", "data" => $request->all()]);
        try{
            JenisAlatDanMesin::create([
                "nama" => $request->nama,
                "fungsi" => $request->fungsi,
                "created_by" => Auth::user()->id
            ]);
            return response()->json(["status" => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

    public function delete(Request $request){
        try{
            JenisAlatDanMesin::find($request->id)->delete();
            return response()->json(["status" => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

    public function edit(Request $request){
        try{
            JenisAlatDanMesin::find($request->id)->fill([
                "nama" => $request->nama,
                "fungsi" => $request->fungsi,
                "updated_by" => Auth::user()->id
            ])->save();
            return response()->json(['status' => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
        }
    }

}
