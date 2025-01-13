<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JenisBahanKimia;
use Auth;

class JenisBahanKimiaController extends Controller
{
    public function index(){
        $listBahanKimia = JenisBahanKimia::all();
        return view('jenis_bahan_kimia',['list' => $listBahanKimia]);
    }

    public function create(Request $request){
        try{

            JenisBahanKimia::create([
                "bahasa_pasar" => $request->bahasa_pasar,
                "bahasa_kimia" => $request->bahasa_kimia,
                "rumus_kimia" => $request->rumus_kimia,
                "created_by" => Auth::user()->id
            ]);

            return response()->json(["status" => "200", "pesan" => "Berhasil" ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }

    public function delete(Request $request){
        try{
            $find = JenisBahanKimia::find($request->id)->delete();
            return response()->json(["status" => "200", "pesan" => "berhasil" ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }

    public function update(Request $request){
        try{
            $find = JenisBahanKimia::find($request->id);
            $find->fill([
                "bahasa_pasar" => $request->bahasa_pasar,
                "bahasa_kimia" => $request->bahasa_kimia,
                "rumus_kimia" => $request->rumus_kimia,
                "updated_by" => Auth::user()->id
            ])->save();
            return response()->json(["status" => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

}
