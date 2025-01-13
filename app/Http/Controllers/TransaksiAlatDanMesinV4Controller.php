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

class TransaksiAlatDanMesinV4Controller extends Controller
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
        // $selectFieldMonitoringJumlah = ["tbl_persediaan_alat_dan_mesin.id","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin",
        // "tbl_jenis_alat_dan_mesin.id as id_jenis","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi",
        // DB::raw("count(tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin) as total"),
        // DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.status = 'terpakai' ,1,0)) as terpakai"),
        // DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.status = 'tersedia' ,1,0)) as tersedia"),
        // DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.kalibrasi_akhir <= '$tanggalSekarang' ,1,0)) as kedaluarsa"),
        // DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.kondisi = 'baik' ,1,0)) as kondisi_baik"),
        // DB::raw("sum(if(tbl_persediaan_alat_dan_mesin.kondisi = 'rusak' ,1,0)) as kondisi_rusak")];
        // //$selectFieldMonitoringJumlah = ["tbl_jenis_alat_dan_mesin.id","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi"];
        // $monitoringJumlahPersediaan = DB::table("tbl_persediaan_alat_dan_mesin")
        // ->select($selectFieldMonitoringJumlah)
        // ->where("kode_satker",$dataKodeSatker[0]->id_satker)
        // ->leftjoin("tbl_jenis_alat_dan_mesin","tbl_jenis_alat_dan_mesin.id","=","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin")
        // ->groupBy("tbl_jenis_alat_dan_mesin.id")
        // ->get();
        //return $monitoringJumlahPersediaan;

        //monitoringJumlahPersediaan v2
        $monitoringJumlahPersediaan = [];
        $jenisAlat = JenisAlatDanMesin::all();
        //$headTransasiAlatDanMesin = HeadTransaksiAlatDanMesin::where("tanggal",$tanggalSekarang)->get();

        $x=0;
        foreach($jenisAlat as $jAlat){

            $persediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->get();
            $jumlahPersediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->get()->count();
            $kedaluarsa = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kalibrasi_akhir","<=",$tanggalSekarang)->get()->count();
            $kondisiBaik = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kondisi","baik")->get()->count();
            $kondisiRusak = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kondisi","rusak")->get()->count();

            $tersedia = 0;
            $terpakai = 0;

            $tanggalHariIni = date("Y-m-d");
            foreach($persediaanAlat as $alat){
                $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)
                ->where("status","terpakai")->get();

                $stateAlat = true;
                foreach($detailTransaksi as $detailTr){
                    $headTrasaksi = HeadTransaksiAlatDanMesin::find($detailTr->id_head_transaksi_alat_dan_mesin);
                    //cari transaksi yang hari ini
                    if($headTrasaksi->tanggal <= $tanggalHariIni && $detailTr->perkiraan_pengembalian >= $tanggalHariIni){
                        $stateAlat = false;
                    }
                }

                if($stateAlat == true){
                    $tersedia++;
                }else{
                    $terpakai++;
                }
            }

            $monitoringJumlahPersediaan[$x] = (object)[
                "id" => 8,
                "id_jenis_alat_dan_mesin" => $jAlat->id,
                "id_jenis" => $jAlat->id,
                "nama" => $jAlat->nama,
                "fungsi" => $jAlat->fungsi,
                "total" => $jumlahPersediaanAlat,
                "terpakai" => $terpakai,
                "tersedia" => $tersedia,
                "kedaluarsa" => $kedaluarsa,
                "kondisi_baik" => $kondisiBaik,
                "kondisi_rusak" => $kondisiRusak
            ];

            $x++;
        }

        //return $headTransasiAlatDanMesin;
        //return $monitoringJumlahPersediaan;

        //daftar alat terpakai
        $selectFieldAlatTerpakai = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.id as a_id_jenis","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi" ];
        $daftarPersediaanAlat = DB::table("tbl_persediaan_alat_dan_mesin")
        ->select($selectFieldAlatTerpakai)
        ->where("kode_satker",$dataKodeSatker[0]->id_satker)
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->get();

        //return $daftarAlatTerpakai;

        $daftarTransaksi = [];
        $daftarHeadTransaksi = [];
        $x=0;
        $y=0;
        foreach($daftarPersediaanAlat as $alat){
            $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)->where("status","terpakai")->get();
            //$headTransaksi = HeadTransaksiAlatDanMesin::find($detailTransaksi->id_head_transaksi_alat_dan_mesin);

            if($detailTransaksi != null){
                foreach($detailTransaksi as $detail){
                    $headTransaksi = HeadTransaksiAlatDanMesin::find($detail->id_head_transaksi_alat_dan_mesin);
                    $daftarTransaksi[$x] = [
                        "head" => $headTransaksi,
                        "detail" => $detail,
                        "alat" => $alat
                    ];
                    $x++;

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
                }
            }
        }

        //return $daftarTransaksi;

        //return $monitoringJumlahPersediaan;
        return view("transaksi_alat_dan_mesin_v4",[
            "userInSatker" => $userSatker,
            "persediaanAlatDanMesin" => $persediaanAlatDanMesin,
            "monitoring_jumlah_persediaan" => $monitoringJumlahPersediaan,
            "daftarUjiKalibrasi" => $daftarUjiKalibrasi,
            "daftarTransaksi" => $daftarTransaksi,
            "daftarHeadTransaksi" => $daftarHeadTransaksi
        ]);
    }

    public function indexDgnOtomatisNomerOrder($idPengajuan){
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

        $daftarUjiKalibrasiPersatker = UjiKalibrasi::where("id_satker",$dataKodeSatker[0]->id_satuan_kerja)->where("id_pengajuan",$idPengajuan)->get();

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

        $monitoringJumlahPersediaan = [];
        $jenisAlat = JenisAlatDanMesin::all();
        //$headTransasiAlatDanMesin = HeadTransaksiAlatDanMesin::where("tanggal",$tanggalSekarang)->get();

        $x=0;
        foreach($jenisAlat as $jAlat){

            $persediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->get();
            $jumlahPersediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->get()->count();
            $kedaluarsa = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kalibrasi_akhir","<=",$tanggalSekarang)->get()->count();
            $kondisiBaik = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kondisi","baik")->get()->count();
            $kondisiRusak = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kondisi","rusak")->get()->count();

            $tersedia = 0;
            $terpakai = 0;

            $tanggalHariIni = date("Y-m-d");
            foreach($persediaanAlat as $alat){
                $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)
                ->where("status","terpakai")->get();

                $stateAlat = true;
                foreach($detailTransaksi as $detailTr){
                    $headTrasaksi = HeadTransaksiAlatDanMesin::find($detailTr->id_head_transaksi_alat_dan_mesin);
                    //cari transaksi yang hari ini
                    if($headTrasaksi->tanggal <= $tanggalHariIni && $detailTr->perkiraan_pengembalian >= $tanggalHariIni){
                        $stateAlat = false;
                    }
                }

                if($stateAlat == true){
                    $tersedia++;
                }else{
                    $terpakai++;
                }
            }

            $monitoringJumlahPersediaan[$x] = (object)[
                "id" => 8,
                "id_jenis_alat_dan_mesin" => $jAlat->id,
                "id_jenis" => $jAlat->id,
                "nama" => $jAlat->nama,
                "fungsi" => $jAlat->fungsi,
                "total" => $jumlahPersediaanAlat,
                "terpakai" => $terpakai,
                "tersedia" => $tersedia,
                "kedaluarsa" => $kedaluarsa,
                "kondisi_baik" => $kondisiBaik,
                "kondisi_rusak" => $kondisiRusak
            ];

            $x++;
        }

        //return $headTransasiAlatDanMesin;
        //return $monitoringJumlahPersediaan;

        //daftar alat terpakai
        $selectFieldAlatTerpakai = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.id as a_id_jenis","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi" ];
        $daftarPersediaanAlat = DB::table("tbl_persediaan_alat_dan_mesin")
        ->select($selectFieldAlatTerpakai)
        ->where("kode_satker",$dataKodeSatker[0]->id_satker)
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->get();

        //return $daftarAlatTerpakai;

        $daftarTransaksi = [];
        $daftarHeadTransaksi = [];
        $x=0;
        $y=0;
        foreach($daftarPersediaanAlat as $alat){
            $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)->where("status","terpakai")->get();
            //$headTransaksi = HeadTransaksiAlatDanMesin::find($detailTransaksi->id_head_transaksi_alat_dan_mesin);

            if($detailTransaksi != null){
                foreach($detailTransaksi as $detail){
                    $headTransaksi = HeadTransaksiAlatDanMesin::find($detail->id_head_transaksi_alat_dan_mesin);
                    $daftarTransaksi[$x] = [
                        "head" => $headTransaksi,
                        "detail" => $detail,
                        "alat" => $alat
                    ];
                    $x++;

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
                }
            }
        }

        //return $daftarTransaksi;

        $jadwalPengajuan = DB::table("tbl_jadwal")->select(["tgl_mulai","tgl_berakhir"])
        ->where("id_pengajuan",$idPengajuan)
        ->get()
        ->first();

        $tanggalAwal = date("Y-m-d", strtotime($jadwalPengajuan->tgl_mulai));
        $tanggalAkhir = date("Y-m-d", strtotime($jadwalPengajuan->tgl_berakhir));

        //return $monitoringJumlahPersediaan;
        return view("transaksi_alat_dan_mesin_v4_order",[
            "userInSatker" => $userSatker,
            "persediaanAlatDanMesin" => $persediaanAlatDanMesin,
            "monitoring_jumlah_persediaan" => $monitoringJumlahPersediaan,
            "daftarUjiKalibrasi" => $daftarUjiKalibrasi,
            "daftarTransaksi" => $daftarTransaksi,
            "daftarHeadTransaksi" => $daftarHeadTransaksi,
            "tanggal_awal" => $tanggalAwal,
            "tanggal_akhir" => $tanggalAkhir
        ]);
    }

    //transaksi_alat_dan_mesin_v4_pengembalian_order
    public function indexDgnOtomatisNomerOrderPengembalian($idPengajuan){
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

        $daftarUjiKalibrasiPersatker = UjiKalibrasi::where("id_satker",$dataKodeSatker[0]->id_satuan_kerja)->where("id_pengajuan",$idPengajuan)->get();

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

        $monitoringJumlahPersediaan = [];
        $jenisAlat = JenisAlatDanMesin::all();
        //$headTransasiAlatDanMesin = HeadTransaksiAlatDanMesin::where("tanggal",$tanggalSekarang)->get();

        $x=0;
        foreach($jenisAlat as $jAlat){

            $persediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->get();
            $jumlahPersediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->get()->count();
            $kedaluarsa = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kalibrasi_akhir","<=",$tanggalSekarang)->get()->count();
            $kondisiBaik = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kondisi","baik")->get()->count();
            $kondisiRusak = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satker)->where("id_jenis_alat_dan_mesin",$jAlat->id)->where("kondisi","rusak")->get()->count();

            $tersedia = 0;
            $terpakai = 0;

            $tanggalHariIni = date("Y-m-d");
            foreach($persediaanAlat as $alat){
                $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)
                ->where("status","terpakai")->get();

                $stateAlat = true;
                foreach($detailTransaksi as $detailTr){
                    $headTrasaksi = HeadTransaksiAlatDanMesin::find($detailTr->id_head_transaksi_alat_dan_mesin);
                    //cari transaksi yang hari ini
                    if($headTrasaksi->tanggal <= $tanggalHariIni && $detailTr->perkiraan_pengembalian >= $tanggalHariIni){
                        $stateAlat = false;
                    }
                }

                if($stateAlat == true){
                    $tersedia++;
                }else{
                    $terpakai++;
                }
            }

            $monitoringJumlahPersediaan[$x] = (object)[
                "id" => 8,
                "id_jenis_alat_dan_mesin" => $jAlat->id,
                "id_jenis" => $jAlat->id,
                "nama" => $jAlat->nama,
                "fungsi" => $jAlat->fungsi,
                "total" => $jumlahPersediaanAlat,
                "terpakai" => $terpakai,
                "tersedia" => $tersedia,
                "kedaluarsa" => $kedaluarsa,
                "kondisi_baik" => $kondisiBaik,
                "kondisi_rusak" => $kondisiRusak
            ];

            $x++;
        }

        //return $headTransasiAlatDanMesin;
        //return $monitoringJumlahPersediaan;

        //daftar alat terpakai
        $selectFieldAlatTerpakai = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.id as a_id_jenis","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi" ];
        $daftarPersediaanAlat = DB::table("tbl_persediaan_alat_dan_mesin")
        ->select($selectFieldAlatTerpakai)
        ->where("kode_satker",$dataKodeSatker[0]->id_satker)
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->get();

        //return $daftarAlatTerpakai;

        $daftarTransaksi = [];
        $daftarHeadTransaksi = [];
        $x=0;
        $y=0;

        $headTransaksi = HeadTransaksiAlatDanMesin::where("id_pengajuan",$idPengajuan)->get()->first();
        $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_head_transaksi_alat_dan_mesin",$headTransaksi->id)
        ->where("status","terpakai")
        ->get();

        $ujiKalibrasi = UjiKalibrasi::where("id_pengajuan",$headTransaksi->id_pengajuan)->get()->first();

        if(count($detailTransaksi) > 0){
            $daftarHeadTransaksi[0] =  [
                "head" => $headTransaksi,
                "uji_kalibrasi" => $ujiKalibrasi
            ];
        }

        foreach($detailTransaksi as $detail){

            $alatYgDigunakan = "";
            foreach($daftarPersediaanAlat as $alat){
                if($alat->id == $detail->id_persediaan_alat_dan_mesin){
                    $alatYgDigunakan = $alat;
                    break;
                }
            }

            $daftarTransaksi[$x] = [
                "head" => $headTransaksi,
                "detail" => $detail,
                "alat" => $alatYgDigunakan
            ];
            $x++;
        }

        // foreach($daftarPersediaanAlat as $alat){
        //     $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)->where("status","terpakai")->get();
        //     //$headTransaksi = HeadTransaksiAlatDanMesin::find($detailTransaksi->id_head_transaksi_alat_dan_mesin);

        //     if($detailTransaksi != null){
        //         foreach($detailTransaksi as $detail){
        //             $headTransaksi = HeadTransaksiAlatDanMesin::find($detail->id_head_transaksi_alat_dan_mesin);
        //             $daftarTransaksi[$x] = [
        //                 "head" => $headTransaksi,
        //                 "detail" => $detail,
        //                 "alat" => $alat
        //             ];
        //             $x++;

        //             $stateHeader = false;
        //             foreach($daftarHeadTransaksi as $daftarHeadTransaksiChild){
        //                 //jika ada
        //                 if($daftarHeadTransaksiChild["head"]->id == $headTransaksi->id){
        //                     $stateHeader = true;
        //                     break;
        //                 //jika tidak ada
        //                 }else{
        //                     $stateHeader = false;
        //                 }
        //             }

        //             //jika tidak ada masukan ke array
        //             if($stateHeader == false){
        //                 $ujiKalibrasi = UjiKalibrasi::where("id_pengajuan",$headTransaksi->id_pengajuan)->get()->first();

        //                 //jika file lhu tidak samadengan kosong maka bisa dikembalikan
        //                 // if($ujiKalibrasi->file_lhu != null){
        //                     $daftarHeadTransaksi[$y] =  [
        //                         "head" => $headTransaksi,
        //                         "uji_kalibrasi" => $ujiKalibrasi
        //                     ];
        //                     $y++;
        //                 // }
        //             }
        //         }
        //     }
        // }

        //return $daftarTransaksi;

        //return $monitoringJumlahPersediaan;
        return view("transaksi_alat_dan_mesin_v4_pengembalian_order",[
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
                $transaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$alat->id)
                ->where("status","terpakai")->orderBy('updated_at','DESC')->get();

                $tanggalTanggalAlatTerpakai = [];
                $ab=0;
                foreach($transaksi as $detailTransaksi){
                    $headTransaksi = HeadTransaksiAlatDanMesin::find($detailTransaksi->id_head_transaksi_alat_dan_mesin);

                    $ujiKalibrasi = DB::table("tbl_uji_kalibrasi")->select(["tbl_uji_kalibrasi.nama_kontak_pengusul","tbl_uji_kalibrasi.no_berita_acara"])
                    ->where("id_pengajuan",$headTransaksi->id_pengajuan)
                    ->get();

                    $tanggalTanggalAlatTerpakai[$ab] = (object)[
                        "tanggal_peminjaman" => $headTransaksi->tanggal,
                        "tanggal_pengembalian" => $detailTransaksi->perkiraan_pengembalian,
                        "nama" => $ujiKalibrasi[0]->nama_kontak_pengusul,
                        "no_order" => $ujiKalibrasi[0]->no_berita_acara
                    ];

                    $ab++;
                }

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
                    "tanggal_pemakaian" => $tanggalTanggalAlatTerpakai
                    // "perkiraan_pengembalian" => $transaksi->perkiraan_pengembalian,
                    // "jenis_transaksi" => $headTransaksi->jenis_transaksi,
                    // "tanggal_peminjaman" => $headTransaksi->tanggal
                ];
                $x++;
            }
            $draw = $request->draw;
            $data = array(
                'draw' => $draw,
                'recordsTotal' => count($newSelectData),
                'recordsFiltered' => count($newSelectData),
                'data' => $newSelectData
            );
            return $data;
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
                        "perkiraan_pengembalian" => $request->perkiraan_pengembalian,
                        "status" => "terpakai"
                    ]);

                    // $data = ["status" => "terpakai"];
                    // PersediaanAlatDanMesin::find($item['id_persediaan_alat_dan_mesin'])->fill($data)->save();
                }

            }else if($request->jenis_transaksi == "pengembalian"){

                $findHeadTransaksi = HeadTransaksiAlatDanMesin::where("id_pengajuan", $request->id_pengejuan_pengembalian)->get()->first();

                //return $request->all();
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

                    $detailTransaksiPeminjamans = DetailTransaksiAlatDanMesin::where("id_head_transaksi_alat_dan_mesin",$findHeadTransaksi->id)
                    ->where("id_persediaan_alat_dan_mesin",$item['id_persediaan_alat_dan_mesin'])
                    ->get()->first();

                    $detailTransaksiPeminjamans->update([
                        "status" => "tersedia"
                    ]);

                    //update kondisi alat dan mesin jika nginput kondisi pengembalian
                    if($item['kondisi'] != null){
                        $cariPesediaanAlatDanMesin = PersediaanAlatDanMesin::find($item['id_persediaan_alat_dan_mesin']);
                        $cariPesediaanAlatDanMesin->fill(["kondisi" => $item['kondisi']])->save();
                    }

                }

                foreach($request->daftarData as $item){
                    DetailTransaksiAlatDanMesin::create([
                        "id_head_transaksi_alat_dan_mesin" => $headTransaksi->id,
                        "id_persediaan_alat_dan_mesin" => $item['id_persediaan_alat_dan_mesin'],
                        "perkiraan_pengembalian" => $request->perkiraan_pengembalian,
                        "status" => "tersedia"
                    ]);

                    // $data = ["status" => "tersedia"];
                    // PersediaanAlatDanMesin::find($item['id_persediaan_alat_dan_mesin'])->fill($data)->save();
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

    public function daftarAlatTanggaldanTanggalPengembalian(Request $request){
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

            $daftarPeralatan = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)->get();

            $selectFieldListTransaksi = ["tbl_head_transaksi_alat_dan_mesin.*","tbl_detail_transaksi_alat_dan_mesin.id as id_transaksi_detail",
            "tbl_detail_transaksi_alat_dan_mesin.id_persediaan_alat_dan_mesin","tbl_detail_transaksi_alat_dan_mesin.perkiraan_pengembalian",
            "tbl_detail_transaksi_alat_dan_mesin.status"];
            $listTransaksi = DB::table("tbl_head_transaksi_alat_dan_mesin")
            ->select($selectFieldListTransaksi)
            ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
            ->where("jenis_transaksi","pemakaian")
            ->join("tbl_detail_transaksi_alat_dan_mesin","tbl_head_transaksi_alat_dan_mesin.id","=","tbl_detail_transaksi_alat_dan_mesin.id_head_transaksi_alat_dan_mesin")
            ->get();

            $newDaftarPeralatan = [];
            $x = 0;
            foreach($daftarPeralatan as $alat){

                //jika alat kedaluarsa
                if($alat->kalibrasi_akhir <= date("Y-m-d") ){
                    //alat kedaluarsa
                }else if($alat->kondisi == "rusak"){
                    //alat rusak
                }else{
                    $jenisAlat = JenisAlatDanMesin::find($alat->id_jenis_alat_dan_mesin);

                    $stateAlat = true;

                    foreach($listTransaksi as $tr){
                        //jika transaksi alat ditemukan
                        if($alat->id == $tr->id_persediaan_alat_dan_mesin){
                            //jika alat terpakai
                            if($tr->status != "tersedia" ){
                                if($request->tanggal_awal <= $tr->tanggal && $request->tanggal_akhir >= $tr->tanggal){
                                    $stateAlat = false;
                                }else if($request->tanggal_awal >= $tr->tanggal && $request->tanggal_akhir <= $tr->perkiraan_pengembalian){
                                    $stateAlat = false;
                                }else if($request->tanggal_awal >= $tr->tanggal  && $request->tanggal_awal <= $tr->perkiraan_pengembalian && $request->tanggal_akhir >= $tr->perkiraan_pengembalian){
                                    $stateAlat = false;
                                }
                            }
                        }
                    }

                    //jika alat tidak di gunakan di tanggal interval
                    if($stateAlat == true){
                        //masukan ke daftar tersedia
                        $newDaftarPeralatan[$x] = (object)[
                            "id" => $alat->id,
                            "id_jenis" => $jenisAlat->id,
                            "nama" => $jenisAlat->nama,
                            "fungsi" => $jenisAlat->fungsi,
                            "merek" => $alat->merek,
                            "tahun_pembuatan" => $alat->tahun_pembuatan,
                            "tahun_pembelian" => $alat->tahun_pembelian,
                            "lokasi_mesin_atau_peralatan" => $alat->lokasi_mesin_atau_peralatan,
                            "kalibrasi_awal" => $alat->kalibrasi_awal,
                            "kalibrasi_akhir" => $alat->kalibrasi_akhir,
                            "keterangan" => $alat->keterangan,
                            "tipe" => $alat->tipe,
                            "range_ukur" => $alat->range_ukur,
                            "gambar" => $alat->gambar,
                            "kondisi" => $alat->kondisi,
                        ];
                        $x++;
                    }
                }
            }
            $data = array(
                'draw' => $draw,
                'recordsTotal' => count($newDaftarPeralatan),
                'recordsFiltered' => count($newDaftarPeralatan),
                'data' => $newDaftarPeralatan
            );
            // return $data;
            return response()->json(["status" => "200", "pesan" => "Berhasil", "data" => $newDaftarPeralatan]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }

    }

    public function cekKeterSediaanAlat(Request $request){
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

            $daftarPeralatan = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)->get();

            $selectFieldListTransaksi = ["tbl_head_transaksi_alat_dan_mesin.*","tbl_detail_transaksi_alat_dan_mesin.id as id_transaksi_detail",
            "tbl_detail_transaksi_alat_dan_mesin.id_persediaan_alat_dan_mesin","tbl_detail_transaksi_alat_dan_mesin.perkiraan_pengembalian",
            "tbl_detail_transaksi_alat_dan_mesin.status"];
            $listTransaksi = DB::table("tbl_head_transaksi_alat_dan_mesin")
            ->select($selectFieldListTransaksi)
            ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
            ->where("jenis_transaksi","pemakaian")
            ->join("tbl_detail_transaksi_alat_dan_mesin","tbl_head_transaksi_alat_dan_mesin.id","=","tbl_detail_transaksi_alat_dan_mesin.id_head_transaksi_alat_dan_mesin")
            ->get();

            $newDaftarPeralatan = [];
            $x = 0;
            foreach($daftarPeralatan as $alat){

                //jika alat kedaluarsa
                if($alat->kalibrasi_akhir <= date("Y-m-d") ){
                    //alat kedaluarsa
                }else if($alat->kondisi == "rusak"){
                    //alat rusak
                }else{
                    $jenisAlat = JenisAlatDanMesin::find($alat->id_jenis_alat_dan_mesin);

                    $stateAlat = true;

                    foreach($listTransaksi as $tr){
                        //jika transaksi alat ditemukan
                        if($alat->id == $tr->id_persediaan_alat_dan_mesin){
                            //jika alat terpakai
                            if($tr->status != "tersedia" ){
                                if($request->tanggal_awal <= $tr->tanggal && $request->tanggal_akhir >= $tr->tanggal){
                                    $stateAlat = false;
                                }else if($request->tanggal_awal >= $tr->tanggal && $request->tanggal_akhir <= $tr->perkiraan_pengembalian){
                                    $stateAlat = false;
                                }else if($request->tanggal_awal >= $tr->tanggal  && $request->tanggal_awal <= $tr->perkiraan_pengembalian && $request->tanggal_akhir >= $tr->perkiraan_pengembalian){
                                    $stateAlat = false;
                                }
                            }
                        }
                    }

                    //jika alat tidak di gunakan di tanggal interval
                    if($stateAlat == true){
                        //masukan ke daftar tersedia
                        $newDaftarPeralatan[$x] = (object)[
                            "id" => $alat->id,
                            "id_jenis_alat_dan_mesin" => $jenisAlat->id,
                            "nama" => $jenisAlat->nama,
                            "fungsi" => $jenisAlat->fungsi,
                            "merek" => $alat->merek,
                            "tipe" => $alat->tipe,
                            "range_ukur" => $alat->range_ukur,
                            "tahun_pembuatan" => $alat->tahun_pembuatan,
                            "tahun_pembelian" => $alat->tahun_pembelian,
                            "lokasi_mesin_atau_peralatan" => $alat->lokasi_mesin_atau_peralatan,
                            "kalibrasi_awal" => $alat->kalibrasi_awal,
                            "kalibrasi_akhir" => $alat->kalibrasi_akhir,
                            "keterangan" => $alat->keterangan,
                            "status" => "",
                            "gambar" => $alat->gambar,
                            "kondisi" => $alat->kondisi,
                            "perkiraan_pengembalian" => "",
                            "tanggal_pemakaian" => ""
                        ];
                        $x++;
                    }
                }
            }
            $data = array(
                'draw' => $draw,
                'recordsTotal' => count($daftarPeralatan),
                'recordsFiltered' => count($daftarPeralatan),
                'data' => $newDaftarPeralatan
            );
            return $data;
            // return response()->json(["status" => "200", "pesan" => "berhasil", "data" => $newDaftarPeralatan]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }
}
