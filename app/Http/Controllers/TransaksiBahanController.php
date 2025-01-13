<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TransaksiBahan;
use App\Models\BahanKimia;
use App\Models\JenisBahanKimia;
use App\Models\SatuanKerja;
use App\Models\User;
use App\Models\Level;
use Illuminate\Support\Facades\DB;
use Auth;

class TransaksiBahanController extends Controller
{
    public function index(){

        $user = User::find(Auth::user()->id);
        $kode_satker = DB::select('select kode_satker from tbl_level where id = :id', ['id' => $user->level]);
        $levels = DB::select('select id from tbl_level where kode_satker = :kode_satker', ['kode_satker' => (int)$kode_satker[0]]);
        $usersInSatker = [];

        $x=0;
        foreach($levels as $level){
            //$users = DB::select("select name,level from users where level = :level",["level" => $level->id]);
            $users = DB::select("select users.id,users.name,users.level,tbl_level.nama_level from users inner join tbl_level on users.level=tbl_level.id  where users.level = :level ",["level" => $level->id]);
            foreach($users as $user){
                $usersInSatker[$x] = $user;
                $x++;
            }
        }

        //$daftarTransaksiBahan = TransaksiBahan::all();
        $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $user->level]);
        $kodeSatkerDariTableSatuanKerja = DB::select('select kode_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);
        $daftarTransaksiBahan = TransaksiBahan::where("kode_satuan_kerja",$kodeSatkerDariTableSatuanKerja[0]->kode_satker)->get();
        $daftarJenisBahanKimia = JenisBahanKimia::all();

        return view("transaksi_bahan",["transaksi" => $daftarTransaksiBahan,
        "daftarJenisBahanKimia" => $daftarJenisBahanKimia,
        "usersInSatker" => $usersInSatker]);
    }

    public function create(Request $request){
        //return response()->json(["data" => $request->all()]);
        try{

            $saldo = 0;
            $idPenerimaBahanKimia = $request->id_penerima_bahan_kimia;
            $userCrete = User::find(Auth::user()->id);
            $userReceive = User::find($idPenerimaBahanKimia);
            $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $userCrete->level]);
            $kodeSatkerDariTableSatuanKerja = DB::select('select kode_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);

            $cariTransaksiBahan = TransaksiBahan::where("kode_satuan_kerja",$kodeSatkerDariTableSatuanKerja[0]->kode_satker)->where("id_jenis_kimia",$request->id_jenis_kimia)->get()->last();

            if($cariTransaksiBahan != null){
                $saldoTelahAda = $cariTransaksiBahan->saldo;
                if($request->jenis_transaksi == "penambahan"){
                    $saldo = $saldoTelahAda + $request->jumlah;
                }else{
                    $saldo = $saldoTelahAda - $request->jumlah;
                    if($saldo < 0){
                        return response()->json(["status" => "500", "pesan" => "Tidak bisa dikurangi, persediaan tidak cukup untuk dikurangi" ]);
                    }
                }
            }else{
                if($request->jenis_transaksi == "penambahan"){
                    $saldo = $saldo + $request->jumlah;
                }else{
                    //$saldo = $saldo - $request->jumlah;
                    return response()->json(["status" => "500", "pesan" => "Tidak bisa dikurangi, persediaan tidak tersedia" ]);
                }
            }

            TransaksiBahan::create([
                "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->kode_satker,
                "id_jenis_kimia" => $request->id_jenis_kimia,
                "tanggal" => $request->tanggal,
                "jenis_transaksi" => $request->jenis_transaksi,
                "jumlah" => $request->jumlah,
                "saldo" => $saldo,
                "id_petugas_gudang" => $userCrete->id,
                "role_petugas_gudang" => $userCrete->level,
                "id_petugas_penerima" => $userReceive->id,
                "id_role_petugas_penerima" => $userReceive->level,
                "created_by" => Auth::user()->id
            ]);
            return response()->json(["status" => "200", "pesan" => "Berhasil"]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }

    public function delete(Request $request){
        try{
            TransaksiBahan::find($request->id)->delete();
            return response()->json(["status" => "200", "pesan" => "berhasil" ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }

    public function edit(Request $request){
        try{
            //return $request;
            $saldo = 0;
            $idPenerimaBahanKimia = $request->id_penerima_bahan_kimia;
            $userCrete = User::find(Auth::user()->id);
            $userReceive = User::find($idPenerimaBahanKimia);
            $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $userCrete->level]);
            $kodeSatkerDariTableSatuanKerja = DB::select('select kode_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);

            //$cariTransaksiBahan = TransaksiBahan::where("kode_satuan_kerja",$kodeSatkerDariTableSatuanKerja[0]->kode_satker)->where("id_jenis_kimia",$request->id_jenis_kimia)->get()->last();
            $cariTransaksiBahan = TransaksiBahan::find($request->id);

            $saldoTelahAda = $cariTransaksiBahan->saldo;
            if($request->jenis_transaksi == "penambahan"){
                $saldo = $saldoTelahAda - $cariTransaksiBahan->jumlah;
                $saldo = $saldo + $request->jumlah;
            }else{
                $saldo = $saldoTelahAda - $cariTransaksiBahan->jumlah;
                $saldo = $saldo - $request->jumlah;
                if($saldo < 0){
                    return response()->json(["status" => "500", "pesan" => "Tidak bisa dikurangi, persediaan tidak cukup untuk dikurangi" ]);
                }
            }


            TransaksiBahan::find($request->id)
            ->fill([
                "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->kode_satker,
                "id_jenis_kimia" => $cariTransaksiBahan->id_jenis_kimia,
                "tanggal" => $request->tanggal,
                "jenis_transaksi" => $request->jenis_transaksi,
                "jumlah" => $request->jumlah,
                "saldo" => $saldo,
                "id_petugas_gudang" => $userCrete->id,
                "role_petugas_gudang" => $userCrete->level,
                "id_petugas_penerima" => $userReceive->id,
                "id_role_petugas_penerima" => $userReceive->level,
                "created_by" => Auth::user()->id
            ])->save();
            return response()->json(["status" => "200", "pesan" => "berhasil" ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }
}
