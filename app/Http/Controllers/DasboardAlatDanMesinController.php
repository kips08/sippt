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

class DasboardAlatDanMesinController extends Controller
{
    public function index(){

        $user = User::find(Auth::user()->id);

        //cari code satker
        $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
        $dataKodeSatker = DB::table("users")
        ->select($selectField)
        ->where("users.id",$user->id)
        ->join("tbl_level","users.level","=","tbl_level.id")
        ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
        ->get();

        $tanggalSekarang = date("Y-m-d");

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

        return view("dasboard_alat_dan_mesin",[
            "monitoring_jumlah_persediaan" => $monitoringJumlahPersediaan
        ]);
    }
}
