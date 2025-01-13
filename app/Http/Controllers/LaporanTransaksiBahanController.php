<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanTransaksiBahanKimiaExport;
use Auth;
use App\Models\User;

class LaporanTransaksiBahanController extends Controller
{
    public function index(){
        return view("laporan_transaksi_bahan");
    }

    public function getReport(Request $request){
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

            //select interval tanggal
            $selected= ["tbl_head_transaksi_bahan.*",'users.id as user_id', 'users.name',
            'tbl_detail_transaksi_bahan.id_jenis_kimia','tbl_detail_transaksi_bahan.jumlah',
            'tbl_detail_transaksi_bahan.saldo_awal',
            'tbl_detail_transaksi_bahan.saldo','tbl_detail_transaksi_bahan.satuan',
            'tbl_detail_transaksi_bahan.jumlah','tbl_jenis_bahan_kimia.bahasa_pasar'];
            $reports = DB::table('tbl_head_transaksi_bahan')
                      ->select($selected)
                      ->where("kode_satuan_kerja",$dataKodeSatker[0]->id_satuan_kerja)
                      ->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir])
                      ->join('users','tbl_head_transaksi_bahan.id_petugas_gudang','=','users.id')
                      ->join('tbl_detail_transaksi_bahan','tbl_head_transaksi_bahan.id','=','tbl_detail_transaksi_bahan.id_head_transaksi_bahan')
                      ->join('tbl_jenis_bahan_kimia','tbl_detail_transaksi_bahan.id_jenis_kimia','=','tbl_jenis_bahan_kimia.id')
                      ->get();

            return $reports;
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage() ]);
        }
    }

    public function unduhLaporan(){

        $file = Excel::download(new LaporanTransaksiBahanKimiaExport("Andika","17-11-2020","29-11-2020",[]), "Laporan Transaksi Bahan Kimia Periode".date("d-m-y").".xlsx");
        return $file;
    }

    public function unduhLaporanv2(Request $request){
        try{
            return $request;
            $namaFile = "Laporan Transaksi Bahan Kimia Periode ".$request->tanggal_awal." hingga ".$request->tanggal_akhir.".xlsx";
            $user = User::find(Auth::user()->id);
            $file = Excel::download(new LaporanTransaksiBahanKimiaExport($user->name,$request->tanggal_awal,$request->tanggal_akhir,$request->listReport), $namaFile);

            return response()->json(["status" => "200","pesan" => "berhasil",
            "file" => json_encode($file),"nama_file" => $namaFile]);
            // return response()->json(["status" => "200","pesan" => "berhasil",
            // "file" => $file,"nama_file" => $namaFile]);
        }catch(\Exception $e){
            return response()->json(["status" => "500","pesan" => $e->getMessage() ]);
        }
    }

    public function unduhLaporanv3(Request $request){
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

            //select interval tanggal
            $selected= ["tbl_head_transaksi_bahan.*",'users.id as user_id', 'users.name',
            'tbl_detail_transaksi_bahan.id_jenis_kimia','tbl_detail_transaksi_bahan.jumlah',
            'tbl_detail_transaksi_bahan.saldo_awal',
            'tbl_detail_transaksi_bahan.saldo','tbl_detail_transaksi_bahan.satuan',
            'tbl_detail_transaksi_bahan.jumlah','tbl_jenis_bahan_kimia.bahasa_pasar'];
            $reports = DB::table('tbl_head_transaksi_bahan')
                      ->select($selected)
                      ->where("kode_satuan_kerja",$dataKodeSatker[0]->id_satuan_kerja)
                      ->whereBetween('tanggal', [$request->tanggal_awal, $request->tanggal_akhir])
                      ->join('users','tbl_head_transaksi_bahan.id_petugas_gudang','=','users.id')
                      ->join('tbl_detail_transaksi_bahan','tbl_head_transaksi_bahan.id','=','tbl_detail_transaksi_bahan.id_head_transaksi_bahan')
                      ->join('tbl_jenis_bahan_kimia','tbl_detail_transaksi_bahan.id_jenis_kimia','=','tbl_jenis_bahan_kimia.id')
                      ->get();

            $namaFile = "Laporan Transaksi Bahan Kimia Periode ".$request->tanggal_awal." hingga ".$request->tanggal_akhir.".xlsx";
            $user = User::find(Auth::user()->id);
            $file = Excel::download(new LaporanTransaksiBahanKimiaExport($user->name,$request->tanggal_awal,$request->tanggal_akhir,$reports), $namaFile);

            return $file;
    }
}
