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
use App\Models\UjiKalibrasi;

class TransaksiAlatDanMesinV3Controller extends Controller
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

        //daftar order di table uji kalibrasi
        //$selectFieldUjiKaliBrasi = ["tbl_uji_kalibrasi.*","tbl_head_transaksi_alat_dan_mesin.id as id_transaksi","tbl_head_transaksi_alat_dan_mesin.jenis_transaksi"];
        // $daftarUjiKalibrasi = DB::table("tbl_uji_kalibrasi")
        // ->select($selectFieldUjiKaliBrasi)
        // ->where("id_satker",$dataKodeSatker[0]->id_satuan_kerja)
        // ->leftjoin("tbl_head_transaksi_alat_dan_mesin","tbl_uji_kalibrasi.id_pengajuan","!=","tbl_head_transaksi_alat_dan_mesin.id_pengajuan")
        // ->where("tbl_head_transaksi_alat_dan_mesin.jenis_transaksi","pemakaian")
        // ->orderBy("id_pengajuan","asc")
        // ->get();
        $daftarUjiKalibrasiPersatker = UjiKalibrasi::where("id_satker",$dataKodeSatker[0]->id_satuan_kerja)->get();

        $daftarUjiKalibrasi = [];

        $x=0;
        foreach($daftarUjiKalibrasiPersatker as $ujiKalibrasi){
            $cariTransaksi = HeadTransaksiAlatDanMesin::where(["id_pengajuan" => $ujiKalibrasi->id_pengajuan, "jenis_transaksi" => "pemakaian"])->get()->last();
            //jika telah ada transaksi maka id pengajuan atau nomer order tidak muncul
            if($cariTransaksi == null){
                $daftarUjiKalibrasi[$x] = $ujiKalibrasi;
                $x++;
            }
        }

        //return $daftarUjiKalibrasi;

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

        //daftar alat terpakai
        $selectFieldAlatTerpakai = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.id as a_id_jenis","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi" ];
        $daftarAlatTerpakai = DB::table("tbl_persediaan_alat_dan_mesin")
        ->select($selectFieldAlatTerpakai)
        ->where("kode_satker",$dataKodeSatker[0]->id_satker)
        ->where("status","terpakai")
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->get();

        //return $daftarAlatTerpakai;

        $daftarTransaksi = [];
        $daftarHeadTransaksi = [];
        $x=0;
        $y=0;
        foreach($daftarAlatTerpakai as $alat){
            $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)->get()->last();
            //$headTransaksi = HeadTransaksiAlatDanMesin::find($detailTransaksi->id_head_transaksi_alat_dan_mesin);
            $headTransaksi = HeadTransaksiAlatDanMesin::find($detailTransaksi->id_head_transaksi_alat_dan_mesin);
            $daftarTransaksi[$x] = [
                "head" => $headTransaksi,
                "detail" => $detailTransaksi,
                "alat" => $alat
            ];

            $stateHeader = false;
            foreach($daftarHeadTransaksi as $daftarHeadTransaksiChild){
                //jika ada
                if($daftarHeadTransaksiChild["head"]->id == $headTransaksi->id){
                    $stateHeader = true;
                    break;
                //jika tidak ada
                }else{
                    $stateHeader = false;
                }
            }

            //jika tidak ada masukan ke array
            if($stateHeader == false){
                $ujiKalibrasi = UjiKalibrasi::where("id_pengajuan",$headTransaksi->id_pengajuan)->get()->first();

                //jika file lhu tidak samadengan kosong maka bisa dikembalikan
                // if($ujiKalibrasi->file_lhu != null){
                    $daftarHeadTransaksi[$y] =  [
                        "head" => $headTransaksi,
                        "uji_kalibrasi" => $ujiKalibrasi
                    ];
                    $y++;
                // }
            }

            $x++;
        }

        //return $daftarTransaksi;

        //return $monitoringJumlahPersediaan;
        return view("transaksi_alat_dan_mesin_v3",[
            "userInSatker" => $userSatker,
            "persediaanAlatDanMesin" => $persediaanAlatDanMesin,
            "monitoring_jumlah_persediaan" => $monitoringJumlahPersediaan,
            "daftarUjiKalibrasi" => $daftarUjiKalibrasi,
            "daftarTransaksi" => $daftarTransaksi,
            "daftarHeadTransaksi" => $daftarHeadTransaksi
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
                    "id_pengajuan" => $request->id_pengajuan,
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

                $findHeadTransaksi = HeadTransaksiAlatDanMesin::where("id_pengajuan", $request->id_pengejuan_pengembalian)->get()->last();

                $headTransaksi = HeadTransaksiAlatDanMesin::create([
                    "id_pengajuan" => $request->id_pengejuan_pengembalian,
                    "kode_satker" => $dataKodeSatker[0]->id_satuan_kerja,
                    "jenis_transaksi" => $request->jenis_transaksi,
                    "tanggal" => $request->tanggal,
                    "lokasi_peminjaman" => $request->lokasi_peminjaman,
                    "id_petugas_gudang" => $user->id,
                    "id_role_petugas_gudang" => $user->level,
                    "id_peminjam" => $findHeadTransaksi->id_peminjam,
                    "id_role_peminjam" => $findHeadTransaksi->id_role_peminjam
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

    public function cekKeterSediaanAlat(Request $request){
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

            //$daftarAlatDalamSatker = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)->get();
            $selectFielddaftarAlatDalamSatker = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi"];
            $daftarAlatDalamSatker = DB::table("tbl_persediaan_alat_dan_mesin")
            ->select($selectFielddaftarAlatDalamSatker)
            ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
            ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
            ->get();

            $daftarAlatTersedia = [];
            $x=0;
            foreach($daftarAlatDalamSatker as $persediaanAlat){
                if($persediaanAlat->kondisi == "baik" && $persediaanAlat->status == "tersedia"){
                    $daftarAlatTersedia[$x] = $persediaanAlat;
                    $x++;
                }
                else if($persediaanAlat->status == "terpakai"){
                    $cariDetailTransaksiAlat = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$persediaanAlat->id)->get()->last();
                    $cariHeadTransaksiAlat = HeadTransaksiAlatDanMesin::find($cariDetailTransaksiAlat->id_head_transaksi_alat_dan_mesin);

                    //jika tanggal awal > dari tanggal pengembalia , tanggal peminjaman, dan tanggal akhir > tanggal pengembalian maka alat tersedia
                    if($request->tanggal_awal > $cariDetailTransaksiAlat->perkiraan_pengembalian &&
                       $request->tanggal_awal > $cariHeadTransaksiAlat->tanggal &&
                       $request->tanggal_akhir > $cariDetailTransaksiAlat->perkiraan_pengembalian){
                       $daftarAlatTersedia[$x] = (object)[
                            "gambar" => $persediaanAlat->gambar,
                            "nama" => $persediaanAlat->nama,
                            "fungsi" => $persediaanAlat->fungsi,
                            "id" => $persediaanAlat->id,
                            "id_jenis_alat_dan_mesin" => $persediaanAlat->id_jenis_alat_dan_mesin,
                            "kalibrasi_akhir" => $persediaanAlat->kalibrasi_akhir,
                            "kalibrasi_awal" => $persediaanAlat->kalibrasi_awal,
                            "keterangan" => $persediaanAlat->keterangan,
                            "kode_satker" => $persediaanAlat->kode_satker,
                            "kondisi" => $persediaanAlat->kondisi,
                            "lokasi_mesin_atau_peralatan" => $persediaanAlat->lokasi_mesin_atau_peralatan,
                            "merek" => $persediaanAlat->merek,
                            "status" => $persediaanAlat->status,
                            "tahun_pembelian" => $persediaanAlat->tahun_pembelian,
                            "tahun_pembuatan" => $persediaanAlat->tahun_pembuatan,
                            "perkiraan_pengembalian" => $cariDetailTransaksiAlat->perkiraan_pengembalian,
                            "tanggal_pemakaian" => $cariHeadTransaksiAlat->tanggal
                        ];
                        $x++;

                    //jika tanggal awal < dari tanggal pengembalian , tanggal peminjaman, dan tanggal akhir < tanggal pengembalian maka alat tersedia
                    }else if($request->tanggal_awal < $cariDetailTransaksiAlat->perkiraan_pengembalian &&
                            $request->tanggal_awal < $cariHeadTransaksiAlat->tanggal &&
                            $request->tanggal_akhir < $cariHeadTransaksiAlat->tanggal){
                                $daftarAlatTersedia[$x] = (object)[
                                    "gambar" => $persediaanAlat->gambar,
                                    "nama" => $persediaanAlat->nama,
                                    "fungsi" => $persediaanAlat->fungsi,
                                    "id" => $persediaanAlat->id,
                                    "id_jenis_alat_dan_mesin" => $persediaanAlat->id_jenis_alat_dan_mesin,
                                    "kalibrasi_akhir" => $persediaanAlat->kalibrasi_akhir,
                                    "kalibrasi_awal" => $persediaanAlat->kalibrasi_awal,
                                    "keterangan" => $persediaanAlat->keterangan,
                                    "kode_satker" => $persediaanAlat->kode_satker,
                                    "kondisi" => $persediaanAlat->kondisi,
                                    "lokasi_mesin_atau_peralatan" => $persediaanAlat->lokasi_mesin_atau_peralatan,
                                    "merek" => $persediaanAlat->merek,
                                    "status" => $persediaanAlat->status,
                                    "tahun_pembelian" => $persediaanAlat->tahun_pembelian,
                                    "tahun_pembuatan" => $persediaanAlat->tahun_pembuatan,
                                    "perkiraan_pengembalian" => $cariDetailTransaksiAlat->perkiraan_pengembalian,
                                    "tanggal_pemakaian" => $cariHeadTransaksiAlat->tanggal
                                ];
                                $x++;
                    }
                }
            }

            return response()->json(["status" => "200", "pesan" => "berhasil", "data" => $daftarAlatTersedia]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }
}
