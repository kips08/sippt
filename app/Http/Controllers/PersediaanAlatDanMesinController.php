<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PersediaanAlatDanMesin;
use App\Models\JenisAlatDanMesin;
use App\Models\SatuanKerja;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\User;
use File;

class PersediaanAlatDanMesinController extends Controller
{
    public function index(){
        $user = User::find(Auth::user()->id);
        $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $user->level]);
        $kodeSatkerDariTableSatuanKerja = DB::select('select id_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);


        $listJenisAlatDanMesin = JenisAlatDanMesin::all();
        $listAlat = PersediaanAlatDanMesin::where('kode_satker',$kodeSatkerDariTableSatuanKerja[0]->id_satker)->get();

        return view("persediaan_alat_dan_mesin",["listAlat" => $listAlat,
         "listJenisAlatDanMesin" => $listJenisAlatDanMesin ]);
    }

    public function create(Request $request){
        try{
            $user = User::find(Auth::user()->id);
            $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $user->level]);
            $kodeSatkerDariTableSatuanKerja = DB::select('select id_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);

            $foto = $request->file('gambar');
            $namaFile = time()."_".$foto->getClientOriginalName();
            // $foto->move("public/gambar_alat_dan_mesin",$namaFile);
            $foto->move("gambar_alat_dan_mesin",$namaFile);

            PersediaanAlatDanMesin::create([
                "id_jenis_alat_dan_mesin" => $request->id_jenis_alat_dan_mesin,
                "kode_satker" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                "merek" => $request->merek,
                "tahun_pembuatan" => $request->tahun_pembuatan,
                "tahun_pembelian" => $request->tahun_pembelian,
                "lokasi_mesin_atau_peralatan" => $request->lokasi_mesin_atau_peralatan,
                "kalibrasi_awal" => $request->kalibrasi_awal,
                "kalibrasi_akhir" => $request->kalibrasi_akhir,
                "tipe" => $request->tipe,
                "range_ukur" => $request->range_ukur,
                "keterangan" => $request->keterangan,
                // "gambar" => "/public/gambar_alat_dan_mesin/".$namaFile,
                "gambar" => "/gambar_alat_dan_mesin/".$namaFile,
                //"status" => "tersedia",
                "kondisi" => $request->kondisi,
                "created_by" => Auth::user()->id
            ]);

            return response()->json(["status" => "200", "pesan" => "berhasil" ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }

    public function delete(Request $request){
        try{
            //return $request->all();

            $find = PersediaanAlatDanMesin::find($request->id);
            $gambar = substr($find->gambar,1,strlen($find->gambar));
            $find->delete();


            File::delete($gambar);

            return response()->json(["status" => "200", "pesan" => "Berhasil" ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }

    }

    public function edit(Request $request){
        try{
            $cariData = PersediaanAlatDanMesin::find($request->id);
            $gambar = "";

            if($request->gambar == "undefined"){
                $gambar = $cariData->gambar;
            }else{
                $foto = $request->file('gambar');
                $namaFile = time()."_".$foto->getClientOriginalName();
                // $foto->move("public/gambar_alat_dan_mesin",$namaFile);
                $foto->move("gambar_alat_dan_mesin",$namaFile);
                // $gambar = "/public/gambar_alat_dan_mesin/".$namaFile;
                $gambar = "/gambar_alat_dan_mesin/".$namaFile;
                $gambarSebelumnya = substr($cariData->gambar,1,strlen($cariData->gambar));
                File::delete($gambarSebelumnya);
            }

            $user = User::find(Auth::user()->id);
            $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $user->level]);
            $kodeSatkerDariTableSatuanKerja = DB::select('select id_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);

            $cariData->fill([
                "id_jenis_alat_dan_mesin" => $request->id_jenis_alat_dan_mesin,
                "kode_satker" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                "merek" => $request->merek,
                "tahun_pembuatan" => $request->tahun_pembuatan,
                "tahun_pembelian" => $request->tahun_pembelian,
                "lokasi_mesin_atau_peralatan" => $request->lokasi_mesin_atau_peralatan,
                "kalibrasi_awal" => $request->kalibrasi_awal,
                "kalibrasi_akhir" => $request->kalibrasi_akhir,
                "tipe" => $request->tipe,
                "range_ukur" => $request->range_ukur,
                "keterangan" => $request->keterangan,
                "gambar" => $gambar,
                "kondisi" => $request->kondisi,
                "updated_by" => Auth::user()->id
            ])->save();

            return response()->json(["status" => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }
}
