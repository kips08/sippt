<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Models\JenisAlatDanMesin;
use App\Models\PersediaanAlatDanMesin;
use App\Models\DetailTransaksiAlatDanMesin;
use App\Models\HeadTransaksiAlatDanMesin;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CariAlatDgnTanggaldanJenisOtotmatisTanggalDanNoOrderController extends Controller
{
    public function index($tanggal, $tanggalAkhir, $no_order){

        // $user = User::find(Auth::user()->id);
        // $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
        // $dataKodeSatker = DB::table("users")
        // ->select($selectField)
        // ->where("users.id",$user->id)
        // ->join("tbl_level","users.level","=","tbl_level.id")
        // ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
        // ->get();

        //return $dataKodeSatker[0]->id_satuan_kerja;
        $jenisAlat = JenisAlatDanMesin::all();

        $tanggal = date("Y-m-d", strtotime($tanggal));
        $tanggalAkhir = date("Y-m-d", strtotime($tanggalAkhir));

        $pengajuan = DB::table("tbl_uji_kalibrasi")->where("id_pengajuan", $no_order)->get();
        //return $pengajuan[0]->rekomendasi_alat;

        return view("cari_alat_dgn_tanggal_dan_nama_alat_otomatis_tanggal_dan_no_order",
        ["jenisAlat" => $jenisAlat,"tanggalAwal" => $tanggal, "tanggalAkhir" => $tanggalAkhir,
        "id_pengajuan" => $no_order, "rekomendasi_alat" => $pengajuan[0]->rekomendasi_alat]);
    }

    public function getKetersediaalAlat(Request $request){
        try{

            $user = User::find(Auth::user()->id);
            $selectField = array("users.id","users.name","users.level","tbl_level.id as id_level","tbl_level.id_satker","tbl_satuankerja.id_satker as id_satuan_kerja","tbl_satuankerja.kode_satker");
            $dataKodeSatker = DB::table("users")
            ->select($selectField)
            ->where("users.id",$user->id)
            ->join("tbl_level","users.level","=","tbl_level.id")
            ->join("tbl_satuankerja","tbl_level.id_satker","=","tbl_satuankerja.id_satker")
            ->get();

            $persediaanAlat = [];
            if($request->id_jenis_alat != 0){
                $selectFieldPeraltan = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi"];
                //$persediaanAlat = PersediaanAlatDanMesin::where("id_jenis_alat_dan_mesin",$request->id_jenis_alat)->get();
                $persediaanAlat = DB::table("tbl_persediaan_alat_dan_mesin")
                ->select($selectFieldPeraltan)
                ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
                ->where("id_jenis_alat_dan_mesin",$request->id_jenis_alat)
                ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
                ->get();
            }else{
                $selectFieldPeraltan = ["tbl_persediaan_alat_dan_mesin.*","tbl_jenis_alat_dan_mesin.nama","tbl_jenis_alat_dan_mesin.fungsi"];
                //$persediaanAlat = PersediaanAlatDanMesin::where("id_jenis_alat_dan_mesin",$request->id_jenis_alat)->get();
                $persediaanAlat = DB::table("tbl_persediaan_alat_dan_mesin")
                ->select($selectFieldPeraltan)
                ->where("kode_satker",$dataKodeSatker[0]->id_satuan_kerja)
                ->join("tbl_jenis_alat_dan_mesin","tbl_persediaan_alat_dan_mesin.id_jenis_alat_dan_mesin","=","tbl_jenis_alat_dan_mesin.id")
                ->get();
            }

            $newPersediaanAlat = [];
            $x=0;
            foreach($persediaanAlat as $pAlat){
                $tanggalSekarang = date("Y-m-d");

                if($tanggalSekarang >= $pAlat->kalibrasi_akhir){
                    //alat tidak bisa dipakai
                }else if($pAlat->kondisi == "rusak"){
                    //alat tidak bisa di pakai
                }else{
                    //ambil detail transaksi
                    $detailTransaksi = DetailTransaksiAlatDanMesin::where("id_persediaan_alat_dan_mesin",$pAlat->id)
                    ->where("status","terpakai")->get();

                    $stateKetersediaanAlat = true;

                    foreach($detailTransaksi as $detailTf){
                        //ambil head trasaksi
                        $headTrasaksi = HeadTransaksiAlatDanMesin::find($detailTf->id_head_transaksi_alat_dan_mesin);

                        if($request->tanggal_awal <= $headTrasaksi->tanggal &&  $request->tanggal_akhir >= $headTrasaksi->tanggal){
                            $stateKetersediaanAlat = false;
                        }else if($request->tanggal_awal >= $headTrasaksi->tanggal &&  $request->tanggal_akhir <= $detailTf->perkiraan_pengembalian){
                            $stateKetersediaanAlat = false;
                        }else if($request->tanggal_awal >= $headTrasaksi->tanggal &&  $request->tanggal_awal <= $detailTf->perkiraan_pengembalian &&  $request->tanggal_akhir >= $detailTf->perkiraan_pengembalian){
                            $stateKetersediaanAlat = false;
                        }
                    }

                    if($stateKetersediaanAlat == true){
                        $newPersediaanAlat[$x] = (object)[
                            "fungsi" => $pAlat->fungsi,
                            "gambar" => $pAlat->gambar,
                            "id"=> $pAlat->id,
                            "id_jenis_alat_dan_mesin" => $pAlat->id_jenis_alat_dan_mesin,
                            "kalibrasi_akhir" => $pAlat->kalibrasi_akhir,
                            "kalibrasi_awal" => "2020-11-09",
                            "keterangan" => $pAlat->keterangan,
                            "kode_satker"=> $pAlat->kode_satker,
                            "kondisi" => $pAlat->kondisi,
                            "lokasi_mesin_atau_peralatan" => $pAlat->lokasi_mesin_atau_peralatan,
                            "merek" => $pAlat->merek,
                            "nama"  => $pAlat->nama,
                            "range_ukur" => $pAlat->range_ukur,
                            "status" => $pAlat->status,
                            "tahun_pembelian" => $pAlat->tahun_pembelian,
                            "tahun_pembuatan" => $pAlat->tahun_pembuatan,
                            "tipe" => $pAlat->tipe
                        ];
                        $x++;
                    }

                }
            }

            return response()->json(["status" => "200", "pesan" => "berhasil", "data" => $newPersediaanAlat ]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }
}
