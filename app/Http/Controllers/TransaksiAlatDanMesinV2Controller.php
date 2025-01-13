<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PersediaanAlatDanMesin;
use App\Models\JenisAlatDanMesin;
use App\Models\User;
use App\Models\HeadTransaksiAlatDanMesin;
use App\Models\DetailTransaksiAlatDanMesin;
use Auth;
use Illuminate\Support\Facades\DB;
use Session;

class TransaksiAlatDanMesinV2Controller extends Controller
{
    public function index(){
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
        //var_dump($dataKodeSatker[0]);

        //pengguna persatker
        $selectFieldUser = ["users.id","users.name","users.akses","users.level","tbl_level.id as id_level","tbl_level.nama_level"];
        $userSatker = DB::table("tbl_level")
        ->select($selectFieldUser)
        ->where("tbl_level.id_satker",$dataKodeSatker[0]->id_satker)
        ->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
        ->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
        ->get();

        //persediaan alat dan mesin
        $selectFieldPersediaan = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.id as id_jenis_alat_dan_mesin_tbl_jenis","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi"];
        $persediaanAlatDanMesin = DB::table("tbl_persediaan_alat_dan_mesin")
        ->select($selectFieldPersediaan)
        ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->get();

        //return $persediaanAlatDanMesin;


        //jumlah tersedia, terpakai ,baik , rusak, total alat, dan kedaluarsa
        $tanggalSekarang = date("Y-m-d");
        //return $tanggalSekarang;
        $selectFieldMonitoringJumlah = ["tbl_persediaan_alat_dan_mesin.id","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin",
        "tbl_jenis_alat_dan_mesin.id as id_jenis","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi",
        DB::raw("count(tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin) as total"),
        DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.status = 'terpakai' ,1,0)) as terpakai"),
        DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.status = 'tersedia' ,1,0)) as tersedia"),
        DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.kalibrasi_akhir <= '$tanggalSekarang' ,1,0)) as kedaluarsa"),
        DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.kondisi = 'baik' ,1,0)) as kondisi_baik"),
        DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.kondisi = 'rusak' ,1,0)) as kondisi_rusak")];
        //$selectFieldMonitoringJumlah = ["tbl_jenis_alat_dan_mesin.id","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi"];
        $monitoringJumlahPersediaan = DB::table("tbl_persediaan_alat_dan_mesin")
        ->select($selectFieldMonitoringJumlah)
        ->where("kode_satker",$dataKodeSatker[0]->id_satker)
        ->leftjoin("tbl_jenis_alat_dan_mesin","tbl_jenis_alat_dan_mesin.id","=","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin")
        ->groupBy("tbl_jenis_alat_dan_mesin.id")
        ->get();

        //return $monitoringJumlahPersediaan;
        return view("transaksi_alat_dan_mesin_v2",[
            "userInSatker" => $userSatker,
            "persediaanAlatDanMesin" => $persediaanAlatDanMesin,
            "monitoring_jumlah_persediaan" => $monitoringJumlahPersediaan
        ]);
    }

    public function getDetailAlatDanMesin(Request $request){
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

            $selectFieldDAta = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama"];
            $daftarAlat = DB::table("tbl_persediaan_alat_dan_mesin")
            ->select($selectFieldDAta)
            ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
            ->where("id_jenis_alat_dan_mesin",$request->id_jenis_alat)
            ->join("tbl_jenis_alat_dan_mesin","tbl_jenis_alat_dan_mesin.id","=","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin")
            ->get();

            $newSelectData = [];
            $x=0;
            foreach($daftarAlat as $alat){
                $transaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)->get()->last();
                $headTransaksi = HeadTransaksiAlatDanMesin::find($transaksi->id_head_transaksi_alat_dan_mesin);
                $newSelectData[$x] = [
                    "id" => $alat->id,
                    "id_jenis_alat_dan_mesin" => $alat->id_jenis_alat_dan_mesin,
                    "kalibrasi_akhir" => $alat->kalibrasi_akhir,
                    "kalibrasi_awal" => $alat->kalibrasi_awal,
                    "keterangan" => $alat->keterangan,
                    "kode_satker" => $alat->kode_satker,
                    "kondisi" => $alat->kondisi,
                    "lokasi_mesin_atau_peralatan" => $alat->lokasi_mesin_atau_peralatan,
                    "merek" => $alat->merek,
                    "nama" => $alat->nama,
                    "status" => $alat->status,
                    "tahun_pembelian" => $alat->tahun_pembelian,
                    "tahun_pembuatan" => $alat->tahun_pembuatan,
                    "perkiraan_pengembalian" => $transaksi->perkiraan_pengembalian,
                    "jenis_transaksi" => $headTransaksi->jenis_transaksi,
                    "tanggal_peminjaman" => $headTransaksi->tanggal
                ];
                $x++;
            }

            return $newSelectData;
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

    public function create(Request $request){
        try{
            $user = User::find(Auth::user()->id);
            $peminjam = User::find($request->id_peminjam);
            //cari code satker
            $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
            $dataKodeSatker = DB::table("users")
            ->select($selectField)
            ->where("users.id",$user->id)
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
            ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
            ->get();
            //return $request;
            if($request->jenis_transaksi == "pemakaian"){
                $headTransaksi = HeadTransaksiAlatDanMesin::create([
                    "kode_satker" => $dataKodeSatker[0]->id_satuan_kerja,
                    "jenis_transaksi" => $request->jenis_transaksi,
                    "tanggal" => $request->tanggal,
                    "lokasi_peminjaman" => $request->lokasi_peminjaman,
                    "id_petugas_gudang" => $user->id,
                    "id_role_petugas_gudang" => $user->level,
                    "id_peminjam" => $peminjam->id,
                    "id_role_peminjam" => $peminjam->level
                ]);

                foreach($request->daftarData as $item){
                    DetailTransaksiAlatDanMesin::create([
                        "id_head_transaksi_alat_dan_mesin" => $headTransaksi->id,
                        "id_persediaan_alat_dan_mesin" => $item['id_persediaan_alat_dan_mesin'],
                        "perkiraan_pengembalian" => $request->perkiraan_pengembalian
                    ]);

                    $data = ["status" => "terpakai"];
                    PersediaanAlatDanMesin::find($item['id_persediaan_alat_dan_mesin'])->fill($data)->save();
                }

            }else if($request->jenis_transaksi == "pengembalian"){
                $headTransaksi = HeadTransaksiAlatDanMesin::create([
                    "kode_satker" => $dataKodeSatker[0]->id_satuan_kerja,
                    "jenis_transaksi" => $request->jenis_transaksi,
                    "tanggal" => $request->tanggal,
                    "lokasi_peminjaman" => $request->lokasi_peminjaman,
                    "id_petugas_gudang" => $user->id,
                    "id_role_petugas_gudang" => $user->level,
                    "id_peminjam" => $peminjam->id,
                    "id_role_peminjam" => $peminjam->level
                ]);

                foreach($request->daftarData as $item){
                    DetailTransaksiAlatDanMesin::create([
                        "id_head_transaksi_alat_dan_mesin" => $headTransaksi->id,
                        "id_persediaan_alat_dan_mesin" => $item['id_persediaan_alat_dan_mesin'],
                        "perkiraan_pengembalian" => $request->perkiraan_pengembalian
                    ]);

                    $data = ["status" => "tersedia"];
                    PersediaanAlatDanMesin::find($item['id_persediaan_alat_dan_mesin'])->fill($data)->save();
                }
            }else{
                return response()->json(["status" => "500", "pesan" => "Pilih jenis transaksi"]);
            }

            if($request->jenis_transaksi == "pemakaian"){
                return response()->json(["status" => "200", "pesan" => "Pemakaian berhasil"]);
            }else if($request->jenis_transaksi == "pengembalian"){
                return response()->json(["status" => "200", "pesan" => "Pengembalian berhasil"]);
            }
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }
}
