<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;
use Mail;
use App\Exports\LaporanOrder;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class DataPengajuan2Controller extends Controller
{
  	public function __construct(){
        $this->middleware('auth');
    }


   	public function index(Request $request){
		$user_id = Auth::user()->id;

		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');
		$idsatker = Session::get('_ID_SATKER');
		$akses = Session::get('_AKSES');

		$based = "pengajuan";
		if ($request->has('based')) {
			$based = $request->input('based');
			session(['idx-based' => $based]); //save to session
		} else {
			//load from session
			if ($request->session()->has('idx-based')) {
				$based = $request->session()->get('idx-based', 'pengajuan');
			}
		}

		$tgl1 = date('01-m-Y'); //awal bulan
		if ($request->has('tgl1')) {
			$tgl1 = $request->input('tgl1');
			session(['rpt1-tgl1' => $tgl1]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl1')) {
				$tgl1 = $request->session()->get('rpt1-tgl1', date('01-m-Y'));
			}
		}

		$tgl2 = date('t-m-Y');  //akhir bulan
		if ($request->has('tgl2')) {
			$tgl2 = $request->input('tgl2');
			session(['rpt1-tgl2' => $tgl2]); //save to session
		} else {
			//load from session
			if ($request->session()->has('rpt1-tgl2')) {
				$tgl2 = $request->session()->get('rpt1-tgl2', date('t-m-Y'));
			}
		}

			$order = DB::table('tbl_uji_kalibrasi')->select('tbl_uji_kalibrasi.id_pengajuan')
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.kode_uji', '02')
				->whereNotNull("lunas")
				->where('tbl_uji_kalibrasi.status', '>', 0);
				
				if ($based != "") {
					if ($based == "pengajuan") {
						$order->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($based == "mulai") {
						$order->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
				}
				
			$order =  $order->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get()->count();
		
			$sample = DB::table('tbl_uji_kalibrasi')->select('tbl_uji_kalibrasi.id_pengajuan')
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->whereNotNull("lunas")
				->where('tbl_uji_kalibrasi.kode_uji', '02');								
				
				if ($based != "") {
					if ($based == "pengajuan") {
						$sample->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($based == "mulai") {
						$sample->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
				}						

			$sample =  $sample->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get()->count();
			
			$target = DB::table('tbl_jns_uji')
				->select(DB::raw('sum(tbl_jns_uji_target.target) as count'))	
				->join('tbl_jns_uji_target','tbl_jns_uji_target.id_pengujian','tbl_jns_uji.id_pengujian')		              			
				->where('tbl_jns_uji_target.tahun',date("Y", strtotime($tgl1)))						              			
				->where('tbl_jns_uji.id_satker', $idsatker)							
				->where('tbl_jns_uji.kode_uji', '02');	
			$target = $target->get();
			$target = isset($target[0]->count)?$target[0]->count:0;
			
			$hasil = DB::table('tbl_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')			
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)							
				->where('tbl_uji_kalibrasi.kode_uji', '02')
				->whereNotNull("lunas");	
				if ($based != "") {
					if ($based == "pengajuan") {
						$hasil->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($based == "mulai") {
						$hasil->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
				}
			$hasil = $hasil->get();
			$hasil = isset($hasil[0]->count)?$hasil[0]->count:0;
			
			$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi','tbl_uji_kalibrasi.ket_jns_pengujian as jenis_pengujian', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*', 'tbl_jns_uji.jns_pengujian');
			$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
				->join('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftjoin("tbl_approval", function ($join) {
					$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
						->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
				})
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.kode_uji', '02')
				->whereNotNull("lunas")
				->where('tbl_uji_kalibrasi.status', '>', 0);
				
				if ($based != "") {
					if ($based == "pengajuan") {
						$pengajuan->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($based == "mulai") {
						$pengajuan->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
				}
			$pengajuan = $pengajuan->orderBy('tbl_inbox.id', 'DESC')->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get();

		// if ($level == "Pelanggan") {

		// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat');
		// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
		// 		->where('tbl_uji_kalibrasi.created_by', $user_id)
		// 		->where('tbl_uji_kalibrasi.kode_uji', '02')
		// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
		// 		->get();
		// } elseif ($level == "Admin") {
		// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
		// } elseif ($akses == "adminsatker") {

		// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat', 'tbl_approval.*');
		// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
		// 		->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
		// 		->leftjoin("tbl_approval", function ($join) {
		// 			$join->on("tbl_approval.id_jns_uji", "=", "tbl_uji_kalibrasi.id_jenis_pengujian")
		// 				->on("tbl_approval.urutan", "=", "tbl_uji_kalibrasi.next_urutan");
		// 		})
		// 		//->where([['tbl_inbox.role', '=', $role_id ],])
		// 		->where('tbl_uji_kalibrasi.id_satker', $idsatker)
		// 		->where('tbl_uji_kalibrasi.status', '>', 0)
		// 		->where('tbl_uji_kalibrasi.kode_uji', '02')
		// 		->orderBy('tbl_inbox.id', 'DESC')
		// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
		// 		->get();
		// 	//$view = "dasboard/CS";

		// } else {
		// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat');
		// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')->where([
		// 		['tbl_inbox.role', '=', $role_id],
		// 	])
		// 	->where('tbl_uji_kalibrasi.kode_uji', '02')
		// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
		// 		->get();
		// }
		$data = [
			'pengajuan' => $pengajuan,
			'order' => $order,
			'sample' => $sample,
			'target' => $target,
			'hasil' => $hasil,
			'based' => $based,
			'tgl1' => $tgl1, 
			'tgl2' => $tgl2,
			'no_data' => '2'
		];
		return view('pengajuan', $data);

    }

	public function view($id_kontrak=0){

		   	$select = array('tbl_kontrak.*','users.*');
			$kontrak = DB::table('tbl_kontrak')->select($select)
			->Join('users', 'tbl_kontrak.kd_lg', '=', 'users.id')
			->where('tbl_kontrak.id_kontrak', $id_kontrak)			
			->first();

			$select = array('tbl_uji_kalibrasi.*');
			$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
		    ->where('tbl_uji_kalibrasi.id_kontrak', $id_kontrak)
			//->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get();

			$select = array('tbl_kontrak.*','tbl_bayar_kontrak.*');
			$billing = DB::table('tbl_bayar_kontrak')->select($select)
			->Join('tbl_kontrak', 'tbl_bayar_kontrak.id_kontrak', '=', 'tbl_kontrak.id_kontrak')
			->where('tbl_bayar_kontrak.id_kontrak', $id_kontrak)
			->where('tbl_bayar_kontrak.status', 0)
			->get();

			$select = array('tbl_kontrak.*','tbl_bayar_kontrak.*');
			$billing2 = DB::table('tbl_bayar_kontrak')->select($select)
			->Join('tbl_kontrak', 'tbl_bayar_kontrak.id_kontrak', '=', 'tbl_kontrak.id_kontrak')
			->where('tbl_bayar_kontrak.id_kontrak', $id_kontrak)
            ->where('tbl_bayar_kontrak.status','>=', 1)
            ->where('tbl_bayar_kontrak.deleted_at', null)
			->groupBy('tbl_bayar_kontrak.file_bill')
			->get();
			//dd($kontrak);
			$total_bayar = 0;
            if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){
	        $view = 'pengujiankontrak/view_bendahara';
			$tbl_e_billing = DB::table('tbl_billing')->where('id_pengajuan',$id_pengajuan)->orderBy('id','desc')->first();
			return view($view,['kontrak' => $kontrak,'pengajuan' => $pengajuan,'billing2'=>$billing2,'billing'=>$billing, 'tbl_e_billing'=>$tbl_e_billing]);
			}
			else{
			//dd($kontrak);
			return view($view,['kontrak' => $kontrak,'pengajuan' => $pengajuan,'billing2'=>$billing2,'total_bayar'=>$total_bayar]);
			}

    }
	public function belum(){
            
			$satker = Session::get('_KODESATKER');
			$select = array('tbl_uji_kalibrasi.*');
			$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
		    ->where('tbl_uji_kalibrasi.id_satker', $satker)
			->where('tbl_uji_kalibrasi.lunas', null)
			->where('tbl_uji_kalibrasi.type_bayar', 'kontrak')
			->get();

            if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){
	        $view = 'pengujiankontrak/view_belum';
			return view($view,['kontrak' => $kontrak,'pengajuan' => $pengajuan,'billing2'=>$billing2,'billing'=>$billing]);
			}
			else{
			$view = 'view_pengajuan';
			return view($view,['kontrak' => $kontrak,'pengajuan' => $pengajuan,'billing2'=>$billing2,'total_bayar'=>$total_bayar]);
			}

    }
	public function all(){
            
			$satker = Session::get('_KODESATKER');
			
			$select = array('tbl_uji_kalibrasi.*');
			$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
		    ->where('tbl_uji_kalibrasi.id_satker', $satker)
			->where('tbl_uji_kalibrasi.type_bayar', 'kontrak')
			->get();
			
			//dd($satker);
            if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){
	        $view = 'pengujiankontrak/view_all';
			return view($view,['kontrak' => $kontrak,'pengajuan' => $pengajuan]);
			}
			else{
			$view = 'view_pengajuan';
			return view($view,['kontrak' => $kontrak,'pengajuan' => $pengajuan]);
			}

    }
	public function lunas(){
            
			$satker = Session::get('_KODESATKER');
			$select = array('tbl_uji_kalibrasi.*');
			$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
		    ->where('tbl_uji_kalibrasi.id_satker', $satker)
			->where('tbl_uji_kalibrasi.lunas', 1)
			->where('tbl_uji_kalibrasi.type_bayar', 'kontrak')
			->get();

            if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){
	        $view = 'pengujiankontrak/view_lunas';
			return view($view,['kontrak' => $kontrak,'pengajuan' => $pengajuan,'billing2'=>$billing2,'billing'=>$billing]);
			}
			else{
			$view = 'view_pengajuan';
			return view($view,['kontrak' => $kontrak,'pengajuan' => $pengajuan,'billing2'=>$billing2,'total_bayar'=>$total_bayar]);
			}

    }
	public function reset(Request $request){
		$id_kontrak = !empty($request->id_kontrak) ? (int)$request->id_kontrak : 0;
		echo DB::table('tbl_bayar_kontrak')->where('status',0)->where('id_kontrak',$id_kontrak)->delete();
	}
	public function storeSelectedParam2(Request $request){
	 	    $data 	= array();
		    $id_param 	= $request->input('param');
            $id_kontrak = $request->input('id_kontrak');
			$id_satker 	= $request->input('id_satker');
            $kd_lg 	= $request->input('kd_lg');
            //dd($id_kontrak);
		    $param2 = explode (",",$id_param);
			for ( $i = 0; $i < count($param2); $i++ ) {
			      $parame = $param2[$i];
				  Log::info($id_kontrak);
			  	  $val 	= explode('Þ', $parame);
				  $id_pengajuan = $val[0];
				  $id_kontrak = $id_kontrak;
				  $no_berita_acara = $val[1];
                  $total = $val[2];

				 $data = array(
							'id_pengajuan'		=> $id_pengajuan,
							'id_kontrak'		=> $id_kontrak,
							'id_satker'		    => $id_satker,
							'kode_pengajuan'    => $no_berita_acara,
							'kd_lg'		        => $kd_lg,
							'total'		        => $total,
							'created_at' 			=> date('Y-m-d H:i:s'),
							'created_by'			=> Auth::user()->id,
							);

			   $save = DB::table('tbl_bayar_kontrak')->insert($data);
			}

    }
    public function unduhOrderExcell(Request $request){

        $idPengajuan = $request->id_pengajuan;

        $kalibrasi = DB::table("tbl_uji_kalibrasi")->where('id_pengajuan',$idPengajuan)->get();
        $pelanggan = DB::table("tbl_pelanggan")->where('id_pelanggan',$kalibrasi[0]->id_kontak_pengusul)->get();
        $sample = DB::table("tbl_uji_sample")->where("id_pengajuan",$kalibrasi[0]->id_pengajuan)->get();
        $parameter = [];

        $x=0;
        foreach($sample as $smpl){
            $parameter[$x] = [
                "id_sample" => $smpl->id_sample,
                "parameter" => DB::table("tbl_uji_parameter")->where("id_sample",$smpl->id_sample)->get()
            ];
            $x++;
        }

        $file = Excel::download(new LaporanOrder($kalibrasi[0], $pelanggan[0], $sample, $parameter), "Laporan Order ".$kalibrasi[0]->no_berita_acara.".xlsx");

        return $file;
    }

    public function batal(Request $request){
        try{

            $data = [
                "deleted_at" => date("Y-m-d H:i:s")
            ];

            $update = DB::table("tbl_bayar_kontrak")->where("id_bayar",$request->id_bayar)->update($data);
            $select = DB::table("tbl_bayar_kontrak")->where("id_bayar",$request->id_bayar)->first();
            $update = DB::table("tbl_bayar_kontrak")->where("nobil",$select->nobil)->update($data);


            return response()->json(["status" => "200", "pesan" => "berhasil" , "data" => $update]);
        }catch(\Exception $e){
            return response()->json(["status" => "500", "pesan" => $e->getMessage()]);
        }
    }

}
