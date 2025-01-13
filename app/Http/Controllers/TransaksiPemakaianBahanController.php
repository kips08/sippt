<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TransaksiBahan;
use App\Models\BahanKimia;
use App\Models\JenisBahanKimia;
use App\Models\SatuanKerja;
use App\Models\PersediaanBahanKimia;
use App\Models\User;
use App\Models\Level;
use App\Models\HeadTransaksiBahan;
use App\Models\DetailTransaksiBahan;
use Illuminate\Support\Facades\DB;
use Auth;

class TransaksiPemakaianBahanController extends Controller
{

    public function index(){

        $user = User::find(Auth::user()->id);
        $kode_satker = DB::select('select kode_satker from tbl_level where id = :id', ['id' => $user->level]);
        $levels = DB::select('select id from tbl_level where kode_satker = :kode_satker', ['kode_satker' => (int)$kode_satker[0]]);
        $usersInSatker = [];

        $x=0;
        foreach($levels as $level){
            //$users = DB::select("select name,level from users where level = :level",["level" => $level->id]);
            //perbaikan hanya analis lab yang menjadi penerima bahan kimia
            $users = DB::select("select users.id,users.name,users.level,tbl_level.nama_level 
                                from users 
                                join tbl_role_permissions on users.id = tbl_role_permissions.user_id
                                join tbl_level on tbl_level.id = tbl_role_permissions.role_id
                                inner join tbl_level on users.level=tbl_level.id  
                                where users.level = :level and SUBSTRING(nama_level,1,6) = 'Analis' ",["level" => $level->id]);
            foreach($users as $user){
                $usersInSatker[$x] = $user;
                $x++;
            }
        }

        //$daftarTransaksiBahan = TransaksiBahan::all();
        $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $user->level]);
        $kodeSatkerDariTableSatuanKerja = DB::select('select id_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);
        $daftarJenisBahanKimia = JenisBahanKimia::all();
        // $daftarTransaksiBahan = TransaksiBahan::where("kode_satuan_kerja",$kodeSatkerDariTableSatuanKerja[0]->kode_satker)->get();

        //select persediaan bahan kimia
        $selectField = ["tbl_persediaan_bahan_kimia.*","tbl_jenis_bahan_kimia.bahasa_pasar","tbl_jenis_bahan_kimia.rumus_kimia"];
        //$selectField = array("tbl_persediaan_bahan_kimia.*");
        $daftarPersediaanBahanKimia = DB::table("tbl_persediaan_bahan_kimia")
        ->select($selectField)
        ->where("kode_satuan_kerja", $kodeSatkerDariTableSatuanKerja[0]->id_satker)
        ->join("tbl_jenis_bahan_kimia","tbl_persediaan_bahan_kimia.id_jenis_kimia","=","tbl_jenis_bahan_kimia.id")
        ->get();

        $selectDaftarBahanKimia = ['tbl_bahan_kimia.*',"tbl_jenis_bahan_kimia.id as id_jenis_bahan_kimia_dar_table_jenis","tbl_jenis_bahan_kimia.bahasa_pasar","tbl_jenis_bahan_kimia.rumus_kimia"];
        $daftarBahanKimia = DB::table("tbl_bahan_kimia")
        ->select($selectDaftarBahanKimia)
        ->join("tbl_jenis_bahan_kimia","tbl_bahan_kimia.id_jenis_bahan_kimia","=","tbl_jenis_bahan_kimia.id")
        ->get();

        //$daftarJenisBahanKimia = JenisBahanKimia::all();

        //return $daftarPersediaanBahanKimia;

        return view('transaksi_pemakaian_bahan',[
        "daftarJenisBahanKimia" => $daftarJenisBahanKimia,
        "usersInSatker" => $usersInSatker,
        "daftarBahanKimia" => $daftarBahanKimia,
        "daftarPersediaanBahanKimia" => $daftarPersediaanBahanKimia]);

    }

    public function create(Request $request){
        try{
            $user = User::find(Auth::user()->id);
            $kode_satker = DB::select('select kode_satker from tbl_level where id = :id', ['id' => $user->level]);
            $levels = DB::select('select id from tbl_level where kode_satker = :kode_satker', ['kode_satker' => (int)$kode_satker[0]]);
            $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $user->level]);
            $kodeSatkerDariTableSatuanKerja = DB::select('select id_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);
            $userReceive = User::find($request->id_penerima_bahan);

            if($request->jenis_transaksi == "penambahan"){
                $jumlahPersediaan;

                foreach($request->listBahan as $listBahan){
                    //cek persediaan
                    $carPersediaan = PersediaanBahanKimia::where("id_jenis_kimia",$listBahan['id_jenis_bahan_kimia'])
                    ->where("kode_satuan_kerja",$kodeSatkerDariTableSatuanKerja[0]->id_satker)
                    ->get()->first();

                    if($carPersediaan != null){
                        $jumlahPersediaan = $carPersediaan->jumlah + $listBahan['jumlah'];
                        $data = [
                            "jumlah" => $jumlahPersediaan
                        ];
                        //update persediaan
                        $carPersediaan->update($data);

                        //catat transaksi
                        TransaksiBahan::create([
                            "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                            "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                            "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                            "tanggal" => $request->tanggal,
                            "jenis_transaksi" => $request->jenis_transaksi,
                            "jumlah" => $listBahan["jumlah"],
                            "saldo" => $carPersediaan->jumlah,
                            "id_petugas_gudang" => $user->id,
                            "role_petugas_gudang" => $user->level,
                            "id_petugas_penerima" => $userReceive->id,
                            "id_role_petugas_penerima" => $userReceive->level,
                            "created_by" => Auth::user()->id
                        ]);
                    }else{
                        $jumlahPersediaan = $listBahan['jumlah'];
                        $data = [
                            "id_jenis_kimia" => $listBahan['id_jenis_bahan_kimia'],
                            "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                            "jumlah" => $jumlahPersediaan,
                            "satuan" => $listBahan['satuan'],
                        ];
                        //buat persediaan
                        $buatPersediaan =PersediaanBahanKimia::create($data);

                        //catat transaksi
                        TransaksiBahan::create([
                            "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                            "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                            "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                            "tanggal" => $request->tanggal,
                            "jenis_transaksi" => $request->jenis_transaksi,
                            "jumlah" => $listBahan["jumlah"],
                            "saldo" => $buatPersediaan->jumlah,
                            "id_petugas_gudang" => $user->id,
                            "role_petugas_gudang" => $user->level,
                            "id_petugas_penerima" => $userReceive->id,
                            "id_role_petugas_penerima" => $userReceive->level,
                            "created_by" => Auth::user()->id
                        ]);
                    }
                }
            }else if($request->jenis_transaksi == "pengurangan"){
                $jumlahPersediaan;

                foreach($request->listBahan as $listBahan){
                    //cek persediaan
                    $carPersediaan = PersediaanBahanKimia::where("id_jenis_kimia",$listBahan['id_jenis_bahan_kimia'])
                    ->where("kode_satuan_kerja",$kodeSatkerDariTableSatuanKerja[0]->id_satker)
                    ->get()->first();

                    $jumlahPersediaan = $carPersediaan->jumlah - $listBahan['jumlah'];
                    $data = [
                        "jumlah" => $jumlahPersediaan,
                    ];

                    //buat persediaan
                    $carPersediaan->update($data);

                    //catat transaksi
                    TransaksiBahan::create([
                        "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                        "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                        "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                        "tanggal" => $request->tanggal,
                        "jenis_transaksi" => $request->jenis_transaksi,
                        "jumlah" => $listBahan["jumlah"],
                        "saldo" => $carPersediaan->jumlah,
                        "id_petugas_gudang" => $user->id,
                        "role_petugas_gudang" => $user->level,
                        "id_petugas_penerima" => $userReceive->id,
                        "id_role_petugas_penerima" => $userReceive->level,
                        "created_by" => Auth::user()->id
                    ]);

                }
            }else{
                return response()->json(["status" => "200", "pesan" => "Jenis Transaksi tidak dipili, Pilih jenis transaksi" ]);
            }

            if($request->jenis_transaksi =="penambahan"){
                return response()->json(["status" => "200", "pesan" => "Bahan berhasil ditambahkan" ]);
            }else if($request->jenis_transaksi =="pengurangan"){
                return response()->json(["status" => "200", "pesan" => "Berhasil digunakan" ]);
            }
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }


    //fix dipakai
    public function createv2(Request $request){
        try{
            $user = User::find(Auth::user()->id);
            $kode_satker = DB::select('select kode_satker from tbl_level where id = :id', ['id' => $user->level]);
            $levels = DB::select('select id from tbl_level where kode_satker = :kode_satker', ['kode_satker' => (int)$kode_satker[0]]);
            $idSatker = DB::select('select id_satker from tbl_level where id = :id', ['id' => $user->level]);
            $kodeSatkerDariTableSatuanKerja = DB::select('select id_satker from tbl_satuankerja where id_satker = :id', ['id' => (int)$idSatker[0]]);
            $userReceive = User::find($request->id_penerima_bahan);

            if($request->jenis_transaksi == "penambahan"){
                $jumlahPersediaan;

                //catat head transaksi
                $createHeadTransaksi = HeadTransaksiBahan::create([
                    "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                    "tanggal" => $request->tanggal,
                    "jenis_transaksi" => $request->jenis_transaksi,
                    "id_petugas_gudang" => $user->id,
                    "id_role_petugas_gudang" => $user->level,
                    "id_petugas_penerima" => $userReceive->id,
                    "id_role_petugas_penerima" => $userReceive->level
                ]);

                foreach($request->listBahan as $listBahan){
                    //cek persediaan
                    $carPersediaan = PersediaanBahanKimia::where("id_jenis_kimia",$listBahan['id_jenis_bahan_kimia'])
                    ->where("kode_satuan_kerja",$kodeSatkerDariTableSatuanKerja[0]->id_satker)
                    ->get()->first();

                    if($carPersediaan != null){
                        $saldoAwal = $carPersediaan->jumlah;
                        $jumlahPersediaan = $carPersediaan->jumlah + $listBahan['jumlah'];
                        $data = [
                            "jumlah" => $jumlahPersediaan
                        ];
                        //update persediaan
                        $carPersediaan->update($data);

                        //catat transaksi
                        // TransaksiBahan::create([
                        //     "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                        //     "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                        //     "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                        //     "tanggal" => $request->tanggal,
                        //     "jenis_transaksi" => $request->jenis_transaksi,
                        //     "jumlah" => $listBahan["jumlah"],
                        //     "saldo" => $carPersediaan->jumlah,
                        //     "id_petugas_gudang" => $user->id,
                        //     "role_petugas_gudang" => $user->level,
                        //     "id_petugas_penerima" => $userReceive->id,
                        //     "id_role_petugas_penerima" => $userReceive->level,
                        //     "created_by" => Auth::user()->id
                        // ]);

                        DetailTransaksiBahan::create([
                            "id_head_transaksi_bahan" => $createHeadTransaksi->id,
                            "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                            "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                            "uraian" => "",
                            "jumlah" => $listBahan["jumlah"],
                            "satuan" => $listBahan["satuan"],
                            "saldo_awal" => $saldoAwal,
                            "saldo" => $carPersediaan->jumlah
                        ]);
                    }else{
                        $jumlahPersediaan = $listBahan['jumlah'];
                        $data = [
                            "id_jenis_kimia" => $listBahan['id_jenis_bahan_kimia'],
                            "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                            "jumlah" => $jumlahPersediaan,
                            "satuan" => $listBahan['satuan'],
                        ];
                        //buat persediaan
                        $buatPersediaan =PersediaanBahanKimia::create($data);

                        //catat transaksi
                        // TransaksiBahan::create([
                        //     "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                        //     "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                        //     "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                        //     "tanggal" => $request->tanggal,
                        //     "jenis_transaksi" => $request->jenis_transaksi,
                        //     "jumlah" => $listBahan["jumlah"],
                        //     "saldo" => $buatPersediaan->jumlah,
                        //     "id_petugas_gudang" => $user->id,
                        //     "role_petugas_gudang" => $user->level,
                        //     "id_petugas_penerima" => $userReceive->id,
                        //     "id_role_petugas_penerima" => $userReceive->level,
                        //     "created_by" => Auth::user()->id
                        // ]);
                        DetailTransaksiBahan::create([
                            "id_head_transaksi_bahan" => $createHeadTransaksi->id,
                            "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                            "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                            "uraian" => "",
                            "jumlah" => $listBahan["jumlah"],
                            "satuan" => $listBahan["satuan"],
                            "saldo_awal" => 0,
                            "saldo" => $buatPersediaan->jumlah
                        ]);
                    }
                }
            }else if($request->jenis_transaksi == "pengurangan"){
                $jumlahPersediaan;

                //catat head transaksi
                $createHeadTransaksi = HeadTransaksiBahan::create([
                    "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                    "tanggal" => $request->tanggal,
                    "jenis_transaksi" => $request->jenis_transaksi,
                    "id_petugas_gudang" => $user->id,
                    "id_role_petugas_gudang" => $user->level,
                    "id_petugas_penerima" => $userReceive->id,
                    "id_role_petugas_penerima" => $userReceive->level
                ]);

                foreach($request->listBahan as $listBahan){
                    //cek persediaan
                    $carPersediaan = PersediaanBahanKimia::where("id_jenis_kimia",$listBahan['id_jenis_bahan_kimia'])
                    ->where("kode_satuan_kerja",$kodeSatkerDariTableSatuanKerja[0]->id_satker)
                    ->get()->first();

                    $saldoAwal = $carPersediaan->jumlah;
                    $jumlahPersediaan = $carPersediaan->jumlah - $listBahan['jumlah'];
                    $data = [
                        "jumlah" => $jumlahPersediaan,
                    ];

                    //buat persediaan
                    $carPersediaan->update($data);

                    //catat transaksi
                    // TransaksiBahan::create([
                    //     "kode_satuan_kerja" => $kodeSatkerDariTableSatuanKerja[0]->id_satker,
                    //     "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                    //     "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                    //     "tanggal" => $request->tanggal,
                    //     "jenis_transaksi" => $request->jenis_transaksi,
                    //     "jumlah" => $listBahan["jumlah"],
                    //     "saldo" => $carPersediaan->jumlah,
                    //     "id_petugas_gudang" => $user->id,
                    //     "role_petugas_gudang" => $user->level,
                    //     "id_petugas_penerima" => $userReceive->id,
                    //     "id_role_petugas_penerima" => $userReceive->level,
                    //     "created_by" => Auth::user()->id
                    // ]);
                    DetailTransaksiBahan::create([
                        "id_head_transaksi_bahan" => $createHeadTransaksi->id,
                        "id_jenis_kimia" => $listBahan["id_jenis_bahan_kimia"],
                        "id_bahan_kimia" => $listBahan["id_bahan_kimia"],
                        "uraian" => "",
                        "jumlah" => $listBahan["jumlah"],
                        "satuan" => $listBahan["satuan"],
                        "saldo_awal" => $saldoAwal,
                        "saldo" => $carPersediaan->jumlah
                    ]);
                }
            }else{
                return response()->json(["status" => "500", "pesan" => "Jenis Transaksi tidak dipilih, Pilih jenis transaksi" ]);
            }

            if($request->jenis_transaksi =="penambahan"){
                return response()->json(["status" => "200", "pesan" => "Bahan berhasil ditambahkan" ]);
            }else if($request->jenis_transaksi =="pengurangan"){
                return response()->json(["status" => "200", "pesan" => "Berhasil digunakan" ]);
            }
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }
}
