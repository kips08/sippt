<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JenisTarif;
use Auth;

class JenisTarifController extends Controller
{
    public function index(){
        $daftarTarif = $this->getAllJenisTarif();
        return view("jenis_tarif",["daftarTarif" => $daftarTarif]);
    }

    public function getAllJenisTarif(){
        return JenisTarif::all();
    }

    public function create(Request $request){
        try{
            JenisTarif::create([
                "id_kode_kategori_uji" => $request->id_kode_kategori_uji,
                "nama" => $request->nama,
                "created_by" => Auth::user()->id
            ]);
            return response()->json(['status' => "200","pesan" => "Penambahan berhasil",
            "data" => $this->getAllJenisTarif()]);
        }catch(\Exception $e){
            return response()->json(['status' => "500","pesan" => $e->getMessage(),
            "data" => $this->getAllJenisTarif()]);
        }
    }

    public function delete(Request $request){
        try{
            JenisTarif::find($request->id)->delete();
            return response()->json(['status' => "200","pesan" => "Penambahan berhasil",
            "data" => $this->getAllJenisTarif()]);
        }catch(\Exception $e){
            return response()->json(['status' => "500","pesan" => $e->getMessage(),
            "data" => $this->getAllJenisTarif()]);
        }
    }

    public function update(Request $request){
        try{

            $cariJenisTarif = JenisTarif::find($request->id);
            $cariJenisTarif->fill([
                "id_kode_kategori_uji" => $request->id_kode_kategori_uji,
                "nama" => $request->nama,
                "updated_by" => Auth::user()->id
            ])->save();

            return response()->json(["status" => "200", "pesan" => "Edit berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

}
