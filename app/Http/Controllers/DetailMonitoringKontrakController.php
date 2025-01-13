<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Kontrak;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\Pelanggan;
use File;
use Response;

class DetailMonitoringKontrakController extends Controller
{
    public function index($id_kontrak){

        $user = Auth::user();
        $selectField = ['tbl_level.id','tbl_level.nama_level','tbl_level.id_satker','tbl_level.kode_satker',
        'tbl_satuankerja.kode_satker','tbl_satuankerja.nama_satker','tbl_satuankerja.singkatan'];
        $satker = DB::table("tbl_level")
        ->select($selectField)
        ->where('id',$user->level)
        ->join('tbl_satuankerja',"tbl_satuankerja.id_satker",'=',"tbl_level.id_satker")
        ->get();

        $select = ["tbl_kontrak.*","tbl_satuankerja.nama_satker","tbl_pelanggan.nama_pelanggan","users.id","users.email","users.username"];
        $detailKontrak = DB::table('tbl_kontrak')
        ->select($select)
        ->where("tbl_kontrak.id_kontrak",$id_kontrak)
        ->where('tbl_kontrak.id_satker',$satker[0]->id_satker)
        ->where('tbl_kontrak.deleted_at',null)
        ->join("tbl_satuankerja","tbl_satuankerja.id_satker","=","tbl_kontrak.id_satker")
        ->join("users","users.id","=","tbl_kontrak.kd_lg")
        ->join("tbl_pelanggan","users.email","=","tbl_pelanggan.emails")
        ->get();

        $selectOrder = ["tbl_uji_kalibrasi.*","tbl_bayar_kontrak.id_pengajuan as id_pengajuan_kontrak","tbl_bayar_kontrak.status as status_bayar"];
        $order = DB::table("tbl_uji_kalibrasi")
        //->select($selectOrder)
        ->where('tbl_uji_kalibrasi.id_kontrak', $detailKontrak[0]->id_kontrak)
        ->where('tbl_uji_kalibrasi.no_berita_acara', '<>', null)
        // ->join("tbl_bayar_kontrak","tbl_bayar_kontrak.id_pengajuan","=","tbl_uji_kalibrasi.id_pengajuan")
        // ->orderBy("id_pengajuan","asc")
        ->get();

        //return $order;

        $newOrder = [];
        $x = 0 ;
        foreach($order as $ordr){

            $total = 0 ;

            $sample = DB::table("tbl_uji_sample")->where("id_pengajuan",$ordr->id_pengajuan)->get();

            foreach($sample as $smple){
                $sub_total = $smple->qty * DB::table("tbl_uji_parameter")->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where("id_sample",$smple->id_sample)->first()->jml;
                $total = $total + $sub_total;
            }

            $totalsampling = ((int)$ordr->jml_hari * (int)$ordr->qty_pcc * 530000);

            $totalBayar = $total + $totalsampling + $ordr->bsert;

            //get kontrak by id pengajuan
            $bayarkontrak = DB::table("tbl_bayar_kontrak")
            ->select(["tbl_bayar_kontrak.id_bayar","tbl_bayar_kontrak.id_pengajuan","tbl_bayar_kontrak.status","tbl_bayar_kontrak.nobil"])
            ->where("id_pengajuan",$ordr->id_pengajuan)
            ->where("deleted_at",null)
            //->orderBy("id_bayar","desc")
            ->first();

            //get kontrak by no biling
            $newBayarkontrak = DB::table("tbl_bayar_kontrak")
            ->select(["tbl_bayar_kontrak.id_bayar","tbl_bayar_kontrak.id_pengajuan","tbl_bayar_kontrak.status","tbl_bayar_kontrak.nobil"])
            ->where("nobil",$bayarkontrak->nobil)
            ->where("deleted_at",null)
            //->orderBy("id_bayar","desc")
            ->first();

            $newOrder[$x] = [
                "order" => $ordr,
                "total_bayar" => $totalBayar,
                "bayar_kontrak" => $newBayarkontrak
            ];

            $x++;
        }

        //return $newOrder;

        $billink = DB::table("tbl_bayar_kontrak")
        ->select(["tbl_bayar_kontrak.*","users.name"])
        ->where('id_kontrak', $detailKontrak[0]->id_kontrak)
        ->where("tbl_bayar_kontrak.deleted_at",null)
        ->join("users","users.id","=","tbl_bayar_kontrak.kd_lg")
        ->groupBy("nobil")
        ->orderBy("id_bayar")
        ->get();

        //return $billink;

        $newBilling = [];
        $z = 0;
        //menentukan nominal baru di table biling
        foreach($billink as $blnk){

            $nominal = DB::table("tbl_bayar_kontrak")
            ->select(DB::raw("sum(total) as nominal"))
            ->where("nobil",$blnk->nobil)
            ->where("deleted_at",null)
            ->first()->nominal;

            $newBilling[$z] = [
                "biling" => $blnk,
                "nominal" => $nominal
            ];
            $z++;
        }

        //get total kontrak
        // $totalKontrak = DB::table("tbl_bayar_kontrak")
        // ->select(DB::raw("sum(total) as tot_jumlah"))
        // ->where("id_kontrak",$detailKontrak[0]->id_kontrak)
        // ->first()->tot_jumlah;
        $totalKontrak = 0;
        $totalKontraks = DB::table("tbl_bayar_kontrak")
        ->where("id_kontrak",$detailKontrak[0]->id_kontrak)
        ->where("deleted_at",null)
        //->groupBy("nobil")
        ->get();

        foreach($totalKontraks as $kntrk){
            $totalKontrak = $totalKontrak + $kntrk->total;
        }

        //get total kontrak terbayar
        // $totalKontrakTerbayar = DB::table("tbl_bayar_kontrak")
        // ->select(DB::raw("sum(total) as tot_jumlah"))
        // ->where("id_kontrak",$detailKontrak[0]->id_kontrak)
        // ->where("status","2")
        // ->first()->tot_jumlah;
        $totalKontrakTerbayar = 0;
        $totalKontrakTerbayars = DB::table("tbl_bayar_kontrak")
        ->where("id_kontrak",$detailKontrak[0]->id_kontrak)
        ->where("status","3")
        ->where("deleted_at",null)
        ->groupBy("nobil")
        ->get();

        foreach($totalKontrakTerbayars as $kntrk){
            $total_terbayar_perkontrak = DB::table("tbl_bayar_kontrak")
            ->select(DB::raw('sum(total) as total_perkontrak'))
            ->where("nobil",$kntrk->nobil)
            ->where("deleted_at",null)
            ->first()->total_perkontrak;
            $kontrakTerbayarPerBiling = $total_terbayar_perkontrak;
            $totalKontrakTerbayar = $totalKontrakTerbayar + $kontrakTerbayarPerBiling;
        }

        //return $billink;

        return view("detail_monitoring_kontrak", ["kontrak" => $detailKontrak[0],
        'order' => $newOrder, 'billink' => $newBilling, "totalKontrak" => $totalKontrak,
        "totalKontrakTerbayar" => $totalKontrakTerbayar ]);
    }

    public function detailOrder($id_pengajuan){

        $select = array('tbl_uji_kalibrasi.*','tbl_jns_uji.jns_pengujian');
			$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->where('id_pengajuan', $id_pengajuan)->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')->first();
            $jenis_aju 		= !empty($pengajuan->id_jenis_pengujian)? $pengajuan->id_jenis_pengujian : 0;
            //dd($jenis_aju);
            $type_bayar 		= !empty($pengajuan->type_bayar)? $pengajuan->type_bayar : '';

			$select = array('tbl_uji_parameter.*','users.name','tbl_uji_sample.*');

			$parameter_uji = DB::table('tbl_uji_parameter')->select($select)
			->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=',
			'tbl_uji_parameter.id_sample')
			->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
			->whereNull('tbl_uji_parameter.deleted_at')
			->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
			->get();

			$history = DB::table('tbl_history_pengajuan')
			->select('tbl_history_pengajuan.*','tbl_level.nama_level','users.name')
			->leftJoin('users', 'tbl_history_pengajuan.status_by', '=', 'users.id')
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
			->where('id_pengajuan', $id_pengajuan)
			->orderBy('tbl_history_pengajuan.id')
			->get();

			$select = array('tbl_jadwal.*','users.*');
			$pic_ppc = DB::table('tbl_jadwal')->select($select)
			->where('tbl_jadwal.id_pengajuan', $id_pengajuan)
			->LeftJoin('users', 'tbl_jadwal.id_koor', '=', 'users.id')
            ->Orderby('tbl_jadwal.id_jdw', 'desc')->limit(1)
			->get();

			$select = array('a.*','b.*','c.*');
			$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
			->where('a.id_pengajuan', $id_pengajuan)
			->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
			->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')

			->get();

			//dd($listalat);

			$select = array('tbl_jadwalppc.*','users.*');
			$list_ppc = DB::table('tbl_jadwalppc')->select($select)
			->where('tbl_jadwalppc.id_pengajuan', $id_pengajuan)
			->LeftJoin('users', 'tbl_jadwalppc.id_ppc', '=', 'users.id')
			->get();

			$idjadwal = $pic_ppc->first();
			$idjadwal = $idjadwal->id_jdw;

        	$status = DB::table('tbl_inbox')
			->select('tbl_inbox.*','users.name','tbl_level.*')
			->leftJoin('tbl_level', 'tbl_inbox.role', '=', 'tbl_level.id')
			->leftJoin('users', 'tbl_inbox.approval_by', '=', 'users.id')
			->where('tbl_inbox.id_pengajuan', $id_pengajuan)
			->where('tbl_inbox.status', 1)
			->orderBy('tbl_inbox.id')
			->get();
			$urut = $status->first();

			$statuse = DB::table('tbl_approval')
				->whereNull('deleted_at')
				->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
				->where('urutan', '=', $pengajuan->next_urutan)
				->get();

			 $select = array('tbl_uji_sample.*','tbl_laboratorium.nama_lab','tbl_laboratorium.kode_lab','tbl_laboratorium.id_koorlab');

			 $sample = DB::table('tbl_uji_sample')->select($select)
			 ->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample','=', 'tbl_uji_sample.id_sample')
			 ->leftjoin('tbl_laboratorium', 'tbl_laboratorium.id_lab','=', 'tbl_uji_sample.id_lab')
			 ->groupBy('tbl_uji_sample.id_sample')
			 ->where('tbl_uji_sample.id_pengajuan', $id_pengajuan)
			 ->get();

			$lab = DB::table('tbl_laboratorium')->where('tbl_laboratorium.id_satker', $pengajuan->id_satker)->get();

			$select = array('users.*');
		    $analis = DB::table('users')->select($select)
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
			->where('tbl_level.kode_satker', $pengajuan->id_satker)
			->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")
			->get();


            $select = array('users.*');
		    $ppc = DB::table('users')->select($select)
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
			->where('tbl_level.kode_satker', $pengajuan->id_satker)
			->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")
			->get();

			$alat = DB::table('tbl_persediaan_alat_dan_mesin')->where('kode_satker', $pengajuan->id_satker)->get();
			$files = DB::table('tbl_file_ujikalibrasi')->where('id_pengajuan', $id_pengajuan)->get();

            if(!empty($pengajuan->next_urutan)){
			$next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
				->whereNull('deleted_at')
				->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
				->where('urutan', '>', $pengajuan->next_urutan)
				//->where('id_satker', $pengajuan->id_satker)
				->get();
			$obj = $next_step->first();

		    }else
			{

			if($pengajuan->id_jenis_pengujian == 9){
			$next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
				->whereNull('deleted_at')
				->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
				->where('urutan', '=', 24)
				->get();
			$obj = $next_step->first();
			}else
			{
			$next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
				->whereNull('deleted_at')
				->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
				->where('urutan', '=', 16)
				->get();
			$obj = $next_step->first();
			}


			}

			$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
			$total_bayar = $total_bayar->jml;

			$sel = array('tbl_approval.*', 'users.id as id_user','users.*');

			$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)->where('id_jns_uji', '=',
            $pengajuan->id_jenis_pengujian)
			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')->get();

			$urutane= !empty($urut->urutan) ? $urut->urutan : '';
			$sel2 = array('tbl_approval.*', 'users.id as id_user','users.*');

			$next_approver2 = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')->where('urutan', $urutane)->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)
			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')->get();
			$stat = $next_approver2->first();


			if($pengajuan->id_jenis_pengujian == 9){
			if($type_bayar == "kontrak")
			{

			//dd($obj->urutan);
			if($obj->urutan == 6)
			{

            $obj->urutan = $obj->urutan + 2;
			$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
			$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')
			->where('urutan', $obj->urutan)
			//->where('users.id', $pengajuan->created_by)
			->where('id_jns_uji', '=',
            $pengajuan->id_jenis_pengujian)
			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')->get();
			}


			if($obj->urutan == 24)
			{
			$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
			$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)->where('users.id', $pengajuan->created_by)->where('id_jns_uji', '=',
            $pengajuan->id_jenis_pengujian)
			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')->get();
			}

			}
			else
			{
			if($obj->urutan == 4 || $obj->urutan == 6 || $obj->urutan == 24)
			{
			$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
			$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)->where('users.id', $pengajuan->created_by)->where('id_jns_uji', '=',
            $pengajuan->id_jenis_pengujian)
			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')->get();
			}
			}

			}else
			{
			if($type_bayar == "kontrak")
            {
			if($obj->urutan == 5)
            {
			$obj->urutan = $obj->urutan + 2;
			$sel = array('tbl_approval.*', 'users.id as id_user','users.*');

			$next_approver = DB::table('tbl_approval')->select($sel)
			->whereNull('tbl_approval.deleted_at')
			->where('urutan', 7)
			->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)
			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
			->get();

			}else
            {
			if($obj->urutan == 3 || $obj->urutan == 16)
			{
			$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
			$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)->where('users.id', $pengajuan->created_by)->where('id_jns_uji', '=',
            $pengajuan->id_jenis_pengujian)
			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')->get();

			}
			}

			}else
            {
			if($obj->urutan == 3 || $obj->urutan == 5 || $obj->urutan == 17)
			{

			$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
			$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)->where('users.id', $pengajuan->created_by)->where('id_jns_uji', '=',
            $pengajuan->id_jenis_pengujian)
			->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')->get();

			}
			}

			}



			foreach ($next_approver as $key => $value) {

				if (substr($value->nama_level,0,6) == 'Analis') {
                  // dd($value->id_user);

					$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_parameter.*');
					$selected = DB::table('tbl_uji_kalibrasi')
					->select($select)
					->leftJoin('tbl_uji_parameter','tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_parameter.id_pengajuan')
					->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
					->where('tbl_uji_parameter.id_analis', $value->id_user)
					->whereNull('tbl_uji_parameter.updated_by')
					->whereNull('deleted_at')->get();

					//dd($selected);


				if ($selected->isEmpty()) {
						$next_approver->forget($key);
					}
				}
			   }

        return view("detail_monitoring_kontrak_item_order",[
        'pengajuan' => $pengajuan,'statuse'=>$status,
        'sample'=>$sample,'pic_ppc'=>$pic_ppc,'history'=>$history,
        'files'=>$files, 'parameter_uji' => $parameter_uji,
        'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar]);
    }

}
