<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PersediaanAlatDanMesin;
use Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Exports\LaporanPersediaanAlat;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\JenisAlatDanMesin;
use App\Models\HeadTransaksiAlatDanMesin;
use App\Models\DetailTransaksiAlatDanMesin;

class LaporanPersediaanPeralatanV2 extends Controller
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

        //$persediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)->get();
        // $selectKolom = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi","tbl_jenis_alat_dan_mesin.id as id__jenis"];
        // $persediaanAlat = DB::table('tbl_persediaan_alat_dan_mesin')
        // ->select($selectKolom)
        // ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
        // ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        // ->orderBy('id',"asc")
        // ->get();

        $selectKolom = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi","tbl_jenis_alat_dan_mesin.id as id__jenis"];
        $persediaanAlat = DB::table('tbl_persediaan_alat_dan_mesin')
        ->select($selectKolom)
        ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->orderBy('id',"asc")
        ->get();

        $newListPersediaan = [];
        $z=0;
        foreach($persediaanAlat as $persediaan){

            $detailTransaksiAlatDanMesin = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$persediaan->id)
            ->where("status","terpakai")
            ->get();

            $daftarTanggalTr = [];
            $y=0;
            foreach($detailTransaksiAlatDanMesin as $detail){
                $headTransaksiAlatDanMesin = HeadTransaksiAlatDanMesin::find($detail->id_head_transaksi_alat_dan_mesin);

                $ujiKalibrasi = DB::table("tbl_uji_kalibrasi")->select(["tbl_uji_kalibrasi.nama_kontak_pengusul","tbl_uji_kalibrasi.no_berita_acara"])
                    ->where("id_pengajuan",$headTransaksiAlatDanMesin->id_pengajuan)
                    ->get();

                $daftarTanggalTr[$y] = (object)[
                    "tanggal_pemakaian" => $headTransaksiAlatDanMesin->tanggal,
                    "tanggal_pengembalian" => $detail->perkiraan_pengembalian,
                    "nama" => $ujiKalibrasi[0]->nama_kontak_pengusul,
                    "no_order" => $ujiKalibrasi[0]->no_berita_acara
                ];

                $y++;

            }

            $newListPersediaan[$z] = (object)[
                "persediaan" => $persediaan,
                "daftar_tanggal_transaksi" => $daftarTanggalTr
            ];
            $z++;
        }

        $listJenisAlatDanMesin = JenisAlatDanMesin::all();

        //return $persediaanAlat;
        return view("laporan_persediaan_peralatan_v2",[
            "peratalan" =>$newListPersediaan,
            "listJenisAlatDanMesin" => $listJenisAlatDanMesin
        ]);
    }

    public function unduhLaporanPersediaan(){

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

        //$persediaanAlat = PersediaanAlatDanMesin::where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)->get();
        $selectKolom = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi","tbl_jenis_alat_dan_mesin.id as id__jenis"];
        $persediaanAlat = DB::table('tbl_persediaan_alat_dan_mesin')
        ->select($selectKolom)
        ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
        ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
        ->orderBy('id',"asc")
        ->get();

        $newListPersediaan = [];
        $z=0;
        foreach($persediaanAlat as $persediaan){

            $detailTransaksiAlatDanMesin = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$persediaan->id)
            ->where("status","terpakai")
            ->get();

            $daftarTanggalTr = [];
            $y=0;
            foreach($detailTransaksiAlatDanMesin as $detail){
                $headTransaksiAlatDanMesin = HeadTransaksiAlatDanMesin::find($detail->id_head_transaksi_alat_dan_mesin);
                $daftarTanggalTr[$y] = (object)[
                    "tanggal_pemakaian" => $headTransaksiAlatDanMesin->tanggal,
                    "tanggal_pengembalian" => $detail->perkiraan_pengembalian
                ];
                $y++;
            }

            $newListPersediaan[$z] = (object)[
                "persediaan" => $persediaan,
                "daftar_tanggal_transaksi" => $daftarTanggalTr
            ];
            $z++;
        }

        $file = Excel::download(new LaporanPersediaanAlat($newListPersediaan,$user->name),"Laporan Pemakaian Alat ".date("Y-m-d")."..xlsx");

        return $file;
    }
}
