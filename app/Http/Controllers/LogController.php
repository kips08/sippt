<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Log;
use Illuminate\Support\Facades\DB;
use Auth;
use Session;

class LogController extends Controller
{
    public function index(){

        //buat log
        // $user = Auth::user();
        // $idsatker = Session::get('_ID_SATKER');
        // $data = [
        //     'user_name' => $user->username,
        //     'id_satker' => $idsatker,
        //     'tanggal' => date("Y-m-d H:i:s"),
        //     'activity' => "lihat log",
        //     'keterangan' => "melihat daftar yang menggunakan aplikasi"
        // ];
        // Log::create($data);

        //$log = Log::all();
        //$selectColumn = ["tbl_log.*","tbl_satuankerja.nama_satker"];
        $log = DB::table("tbl_log")
        //->select($selectColumn)
        //->join("tbl_satuankerja",'tbl_satuankerja.id_satker','=','tbl_log.id_satker')
        ->orderBy('id','desc')
        ->get();

        $newLog = [];
        $x = 0;
        foreach($log as $lg){
            $satker = DB::table("tbl_satuankerja")->where("id_satker",$lg->id_satker)->get()->first();
            $newLog[$x] = (object)[
                "id" => $lg->id,
                "user_name" => $lg->user_name,
                "id_satker" => $lg->id_satker,
                "tanggal" => $lg->tanggal,
                "activity" => "$lg->activity",
                "keterangan" => $lg->keterangan,
                "created_at" => $lg->created_at,
                "updated_at" => $lg->updated_at,
                "deleted_at"=> $lg->deleted_at,
                "nama_satker" => $satker->nama_satker
            ];
            $x++;
        }

        //return $newLog;

        return view("log_view", ["log" => $newLog]);
    }
}
