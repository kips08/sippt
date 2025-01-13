<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modelas\Kontrak;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\Pelanggan;
use File;
use Response;
use Session;
use App\Models\User;

class KontrakControllerV2 extends Controller
{

    public function index(){

        $user = Auth::user();
		$user_id = Auth::user()->id;
        $selectField = ['tbl_level.id','tbl_level.nama_level','tbl_level.id_satker','tbl_level.kode_satker',
        'tbl_satuankerja.kode_satker','tbl_satuankerja.nama_satker','tbl_satuankerja.singkatan'];
        $satker = DB::table("tbl_level")
        ->select($selectField)
        ->where('id',$user->level)
        ->join('tbl_satuankerja',"tbl_satuankerja.id_satker",'=',"tbl_level.id_satker")
        ->get();

        $daftar_total_bayar = [];

        //jika pengguna
        if(substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan'){

            $pelanggan = DB::table("tbl_pelanggan")->where("emails",$user->email)->get();

            $select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker",'users.name as nama_pelanggan'];
            $listKontrak = DB::table('tbl_kontrak')
            ->select($select)
            //->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
            ->where('tbl_kontrak.kd_lg',$user_id)
            ->where('tbl_kontrak.deleted_at',null)
            ->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
            ->join("users","users.id","=","tbl_kontrak.kd_lg")
            ->orderBy("tbl_kontrak.id_kontrak",'asc')
            ->get();


        //selain pengguna
        }else{
            $select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker","tbl_pelanggan.nama_pelanggan","users.id","users.email","users.username"];
            $listKontrak = DB::table('tbl_kontrak')
            ->select($select)
            ->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
            ->where('tbl_kontrak.deleted_at',null)
            ->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
            ->join("users","users.id","=","tbl_kontrak.kd_lg")
            ->join("tbl_pelanggan","users.email","=","tbl_pelanggan.emails")
            ->orderBy("tbl_kontrak.id_kontrak",'asc')
            ->get();

            //return $listKontrak;


            //$daftar_total_bayar = [];
            $y =0 ;

            //mencari total bayar kontrak dan yang telah terbayar
            foreach($listKontrak as $kontrak){
                $selectOrder = ["tbl_uji_kalibrasi.*","tbl_bayar_kontrak.id_pengajuan as id_pengajuan_kontrak","tbl_bayar_kontrak.status as status_bayar"];
                $order = DB::table("tbl_uji_kalibrasi")
                //->select($selectOrder)
                ->where('tbl_uji_kalibrasi.id_kontrak', $kontrak->id_kontrak)
                ->where('tbl_uji_kalibrasi.no_berita_acara', '<>' ,null)
                // ->join("tbl_bayar_kontrak","tbl_bayar_kontrak.id_pengajuan","=","tbl_uji_kalibrasi.id_pengajuan")
                // ->orderBy("id_pengajuan","asc")
                ->get();

                //return $order;
                // $newOrder = [];
                $x = 0 ;
                $total_bayar = 0;
                foreach($order as $ordr){

                    // $total = 0 ;

                    // $sample = DB::table("tbl_uji_sample")->where("id_pengajuan",$ordr->id_pengajuan)->get();

                    // foreach($sample as $smple){
                    //     $sub_total = $smple->qty * DB::table("tbl_uji_parameter")->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where("id_sample",$smple->id_sample)->first()->jml;
                    //     $total = $total + $sub_total;
                    // }

                    // $totalsampling = ((int)$ordr->jml_hari *(int)$ordr->qty_pcc * 530000);

                    // $totalBayar = $total + $totalsampling + $ordr->bsert;

                    //total bayar dulu
                    //$total_bayar = $total_bayar + $totalBayar;
                    $total_bayar = $total_bayar + $ordr->total_bayar;

                    $x++;
                }


                //get total kontrak terbayar
                $totalKontrakTerbayar = 0;
                // $totalKontrakTerbayar = DB::table("tbl_bayar_kontrak")
                // ->select(DB::raw("sum(total) as tot_jumlah"))
                // ->where("id_kontrak",$kontrak->id_kontrak)
                // ->where("status","3")
                // ->first()->tot_jumlah;
                $daftarBayarKontrak = DB::table("tbl_bayar_kontrak")
                ->where("id_kontrak",$kontrak->id_kontrak)
                ->where("status","3")
                ->where("deleted_at",null)
                ->groupBy("nobil")
                ->get();

                foreach($daftarBayarKontrak as $iBayar){
                    $total = DB::table("tbl_bayar_kontrak")
                    ->select(DB::raw("sum(total) as tot_jumlah"))
                    ->where("nobil",$iBayar->nobil)
                    ->where("deleted_at",null)
                    ->first()->tot_jumlah;

                    $totalKontrakTerbayar = $totalKontrakTerbayar + $total;
                }


                $totalKontrakTerbayar = $totalKontrakTerbayar ? $totalKontrakTerbayar : 0;
                $satuPersen = $total_bayar / 100;

                $persentasePembayaran = 0;
                // agar tidak Division by zero
                if($totalKontrakTerbayar > 0 && $satuPersen > 0){
                    $persentasePembayaran = $totalKontrakTerbayar == 0 ? 0 : $totalKontrakTerbayar / $satuPersen;
                }

                $daftar_total_bayar[$y] = [
                    "id_kontrak" => $kontrak->id_kontrak,
                    "total_bayar" => $total_bayar,
                    "total_kontrak_terbayar" => $totalKontrakTerbayar,
                    "persentase_pembayaran" => number_format($persentasePembayaran, 2)
                ];

                $y++;
            }

            //return $daftar_total_bayar;
        }


        //$daftarPelanggan = Pelanggan::all();

        $daftarUser = DB::table("users")
        ->select(['users.id','users.username','tbl_pelanggan.nama_pelanggan'])
        ->join('tbl_pelanggan','tbl_pelanggan.emails','=','users.email')
        ->join('tbl_level', 'tbl_level.id', '=', 'users.level')
			->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
        ->get();

        //return $daftarUser;
		//dd($user);

        return view('kontrak_v2', ['ls_kontrak' => $listKontrak, "ls_pelanggan" => $daftarUser,
         "daftar_total_bayar" => $daftar_total_bayar ]);
    }

    public function simpan(Request $request){
        try{

            $user = Auth::user();
            $selectField = ['tbl_level.id','tbl_level.nama_level','tbl_level.id_satker','tbl_level.kode_satker',
            'tbl_satuankerja.kode_satker','tbl_satuankerja.nama_satker','tbl_satuankerja.singkatan'];
            $satker = DB::table("tbl_level")
            ->select($selectField)
            ->where('id',$user->level)
            ->join('tbl_satuankerja',"tbl_satuankerja.id_satker",'=',"tbl_level.id_satker")
            ->get();

            //id kontrak kosong
            if($request->id_kontrak == null){

                //$request->nilai = str_replace('.','',$request->nilai);

                $file = $request->file('file');
                $namaFile = "";

                if($file != null){
                    $namaFile = time()."_".$file->getClientOriginalName();
                }else{
                    $namaFile = "";
                }

                $data = [
                    'id_satker' => $satker[0]->id_satker,
                    "nomor_kontrak" => $request->nomor_kontrak,
                    'kd_lg' => $request->kd_lg,
                    'Keterangan_kontrak' => $request->Keterangan_kontrak,
                    'tgl_mulai' => $request->tgl_mulai,
                    'tgl_berakhir' => $request->tgl_berakhir,
                    'nilai' => str_replace('.','',$request->nilai),
                    // 'status' => $request->status,
                    'status' => 1,
                    'file' => $namaFile,
                    'created_by' => $user->id,
                    'approve_pjt' => 2,
                    'approve_kep_balai' => 1,
                    "ket_penolakan" => "",
                    'id_pjt' => $user->id,
                    'id_kep_balai' => 0
                ];

                Kontrak::create($data);

                if($file != null){
                    $file = $request->file('file');
                    //$namaFile = time()."_".$file->getClientOriginalName();
                    // $file->move("public/file_kontrak",$namaFile);
                    $file->move("file_kontrak",$namaFile);
                }

                //return response()->json(["status" => "200", "pesan" => "buat", "data" => $request->all()]);
            }else{
                //return response()->json(["status" => "200", "pesan" => "Edit", "data" => $request->all()]);

                $file = $request->file('file');
                $namaFile = "";
                //return $file;

                if($file != null){
                    $namaFile = time()."_".$file->getClientOriginalName();
                    //return $namaFile;
                    $cariFile = Kontrak::where("id_kontrak",$request->id_kontrak)->get()->first()->file;

                    // File::delete("public/file_kontrak/".$cariFile);
                    File::delete("file_kontrak/".$cariFile);
                }else{
                    $namaFile = Kontrak::where("id_kontrak",$request->id_kontrak)->get()->first()->file;
                    //return $namaFile;
                }

                $data = [
                    'id_satker' => $satker[0]->id_satker,
                    "nomor_kontrak" => $request->nomor_kontrak,
                    'kd_lg' => $request->kd_lg,
                    'Keterangan_kontrak' => $request->Keterangan_kontrak,
                    'tgl_mulai' => $request->tgl_mulai,
                    'tgl_berakhir' => $request->tgl_berakhir,
                    'nilai' => str_replace('.','',$request->nilai),
                    // 'status' => $request->status,
                    'status' => 1,
                    'file' => $namaFile,
                    // 'approve_pjt' => 2,
                    // 'approve_kep_balai' => 1,
                    // "ket_penolakan" => "",
                    // 'id_pjt' => $user->id,
                    // 'id_kep_balai' => 0
                ];

                $update = Kontrak::where("id_kontrak",$request->id_kontrak)->update($data);

                if($file != null){
                    $file = $request->file('file');
                    //$namaFile = time()."_".$file->getClientOriginalName();
                    // $file->move("public/file_kontrak",$namaFile);
                    $file->move("file_kontrak",$namaFile);
                }



            }


            return response()->json(["status" => "200", "pesan" => "berhasil", "data" => $request->all()]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => "gagal tambah data, pastikan data diisi dengan lenkap"]);
        }
    }

    public function hapus(Request $request){
        try{
            Kontrak::where("id_kontrak", $request->id_kontrak)->delete();
            return response()->json(["status" => "200", "pesan" => "berhasil", "data" => $request->all()]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

    public function ajukan(Request $request){
        try{

            $user = Auth::user();

            $data = [
                'approve_pjt' => 2,
                'approve_kep_balai' => 1,
                "ket_penolakan" => "",
                'id_pjt' => $user->id,
                'id_kep_balai' => 0
            ];

            $update = Kontrak::where("id_kontrak",$request->id_kontrak)->update($data);

            return response()->json(["status" => "200", "pesan" => "berhasil", "data" => $request->all()]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }

    }

    public function downloadFile(Request $request){
        try{
            return Response::download($request->uri_file);
        }catch(\Exception $e){
            return  $e->getMessage();
        }
    }

}
