<?php
namespace App\Http\Controllers;

use App\Models\NotificationMessage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Auth;
use Session;
use Mail;
use App\Exports\LaporanOrder2;
use App\Exports\LaporanOrder3;
use Maatwebsite\Excel\Facades\Excel;
use Milon\Barcode\DNS2D;
use Illuminate\Support\Facades\URL;
use App\Exports\LaporanOrderKonsultasi;
use App\Http\Service\NatsService;
use App\Jobs\SendWaNotification;
use Carbon\Carbon;

use function PHPUnit\Framework\isEmpty;

class DataPengajuanController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(){
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function allindex(Request $request){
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
				->whereNotNull("lunas")
				->whereNotIn('tbl_uji_kalibrasi.status',[0,2]);
				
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
				->whereNotIn('tbl_uji_kalibrasi.status',[0,2]);								
				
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
				->where('tbl_jns_uji.id_satker', $idsatker);	
			$target = $target->get();
			$target = isset($target[0]->count)?$target[0]->count:0;
			
			$hasil = DB::table('tbl_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')			
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)	
				->whereNotNull("lunas")
				->whereNotIn('tbl_uji_kalibrasi.status',[0,2]);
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
				->whereNotNull("lunas")
				->whereNotIn('tbl_uji_kalibrasi.status',[0,2]);
				
				if ($based != "") {
					if ($based == "pengajuan") {
						$pengajuan->whereBetween('tbl_uji_kalibrasi.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
					if ($based == "mulai") {
						$pengajuan->whereBetween('tbl_inbox.created_at', [[Carbon::parse(date('Y-m-d', strtotime($tgl1)))->startOfDay(), Carbon::parse(date('Y-m-d', strtotime($tgl2)))->endOfDay()]]);
					}
				}
			$pengajuan = $pengajuan->orderBy('tbl_inbox.id', 'DESC')->groupBy('tbl_uji_kalibrasi.id_pengajuan')->get();

			// if ($level == "Pelanggan")
			// {

			// $select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat');
			// $pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
		    // ->where('tbl_uji_kalibrasi.created_by', $user_id)
			// ->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			// ->get();

			// } elseif($level == "Admin"){
			// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			// }
            // elseif(substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_'){

            //     $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat','tbl_approval.*');
            //      $pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
            //      ->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
            //      ->leftjoin("tbl_approval",function($join){
            //       $join->on("tbl_approval.id_jns_uji","=","tbl_uji_kalibrasi.id_jenis_pengujian")
            //      ->on("tbl_approval.urutan","=","tbl_uji_kalibrasi.next_urutan");})
            //      //->where([['tbl_inbox.role', '=', $role_id ],])
            //      ->where('tbl_uji_kalibrasi.id_satker', $idsatker)
            //      ->where('tbl_uji_kalibrasi.status','>', 0)
            //      ->orderBy('tbl_inbox.id', 'DESC')
            //      ->groupBy('tbl_uji_kalibrasi.id_pengajuan')
            //      ->get();
            //      //$view = "dasboard/CS";

            //  }
            // else{
			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat');
			// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')->where([
			// 		['tbl_inbox.role', '=', $role_id ],
			// ])
			// ->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			// ->get();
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
				'no_data' => ''
			];
			return view('pengajuan',$data);

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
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
				->where('tbl_uji_kalibrasi.kode_uji', '01')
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
				->where('tbl_uji_kalibrasi.kode_uji', '01');								
				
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
				->where('tbl_jns_uji.kode_uji', '01');	
			$target = $target->get();
			$target = isset($target[0]->count)?$target[0]->count:0;
			
			$hasil = DB::table('tbl_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')			
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)							
				->where('tbl_uji_kalibrasi.kode_uji', '01')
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
				->where('tbl_uji_kalibrasi.kode_uji', '01')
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

			// if ($level == "Pelanggan")
			// {

			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat');
			// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
			// 	->where('tbl_uji_kalibrasi.created_by', $user_id)
			// 	->where('tbl_uji_kalibrasi.status','>', 0)
			// 	->where('tbl_uji_kalibrasi.kode_uji', '01')
			// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			// 	->get();

			// } elseif($level == "Admin"){
			// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
			// }elseif(substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_'){

            //     $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_kalibrasi.created_at as created_at_kalibrasi', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat','tbl_approval.*');
            //      $pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
            //      ->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')
            //      ->leftjoin("tbl_approval",function($join){
            //       $join->on("tbl_approval.id_jns_uji","=","tbl_uji_kalibrasi.id_jenis_pengujian")
            //      ->on("tbl_approval.urutan","=","tbl_uji_kalibrasi.next_urutan");})
            //      //->where([['tbl_inbox.role', '=', $role_id ],])
            //      ->where('tbl_uji_kalibrasi.id_satker', $idsatker)
            //      ->where('tbl_uji_kalibrasi.status','>', 0)
			// 	 ->where('tbl_uji_kalibrasi.kode_uji', '01')
			// 	 ->whereNotNull("lunas")
            //      ->orderBy('tbl_inbox.id', 'DESC')
            //      ->groupBy('tbl_uji_kalibrasi.id_pengajuan')
            //      ->get();
                 //$view = "dasboard/CS";

            //  }
            // else{
			// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start','tbl_inbox.updated_at as end','tbl_inbox.status as stat');
			// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')->where([
			// 		['tbl_inbox.role', '=', $role_id ],
			// 	])
			// 	->where('tbl_uji_kalibrasi.status','>', 0)
			// 	->where('tbl_uji_kalibrasi.kode_uji', '01')
			// 	->whereNotNull("lunas")
			// 	->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			// 	->get();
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
				'no_data' => '1'
			];
			return view('pengajuan',$data);

    }

	public function getLayanan($val, $id)
	{
		$id_pengajuan = $id;
		$id_sample = $val;
		$idsatker = Session::get('_ID_SATKER');
			
		$select2 = array('tbl_jadwalkomite.*','tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample','users.name');
		$selected_param = DB::table('tbl_jadwalkomite')
		->select($select2)
		->Join('users', 'tbl_jadwalkomite.user_id', '=', 'users.id')
		->LeftJoin('tbl_uji_parameter','tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
		->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan)
		->where('tbl_uji_parameter.id_sample', $id_sample)	
		->get();
		
		//dd($selected_param);
		return View('view-sample', ["selected_param" => $selected_param]); //    compact('layanan'));
	}	

	public function getLayananAdendum($val, $id)
	{
		$id_pengajuan = $id;
		$id_sample = $val;
		$idsatker = Session::get('_ID_SATKER');
			
		$select = array('tbl_jadwalkomite.*','tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample','users.name');
		$select2 = array('tbl_jadwaladendum.*','tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample','users.name');
		$selected_param = DB::table('tbl_jadwalkomite')
		->select($select)
		->Join('users', 'tbl_jadwalkomite.user_id', '=', 'users.id')
		->LeftJoin('tbl_uji_parameter','tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
		->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan)
		->where('tbl_uji_parameter.id_sample', $id_sample)	
		->get();
		$selected_param_adendum = DB::table('tbl_jadwaladendum')
		->select($select2)
		->Join('users', 'tbl_jadwaladendum.user_id', '=', 'users.id')
		->LeftJoin('tbl_uji_parameter','tbl_uji_parameter.id', '=', 'tbl_jadwaladendum.id_param')
		->where('tbl_jadwaladendum.id_pengajuan', $id_pengajuan)
		->where('tbl_uji_parameter.id_sample', $id_sample)	
		->get();
		
		// dd($selected_param);
		return View('view-sample', ["selected_param" => $selected_param]); //    compact('layanan'));
	}	

	
	public static function terbilang($nilai)
    {
      	$nilai = abs($nilai);
		$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
		$temp = "";
		if ($nilai < 12) {
			$temp = " ". $huruf[$nilai];
		} else if ($nilai <20) {
			$temp = ($nilai - 10). " belas";
		} else if ($nilai < 100) {
			$temp = ($nilai/10)." puluh". ($nilai % 10);
		} else if ($nilai < 200) {
			$temp = " seratus" .($nilai - 100);
		} else if ($nilai < 1000) {
			$temp = ($nilai/100) . " ratus" . ($nilai % 100);
		} else if ($nilai < 2000) {
			$temp = " seribu" . ($nilai - 1000);
		} else if ($nilai < 1000000) {
			$temp = ($nilai/1000) . " ribu" . ($nilai % 1000);
		} else if ($nilai < 1000000000) {
			$temp = ($nilai/1000000) . " juta" . ($nilai % 1000000);
		} else if ($nilai < 1000000000000) {
			$temp = ($nilai/1000000000) . " milyar" . (fmod($nilai,1000000000));
		} else if ($nilai < 1000000000000000) {
			$temp = ($nilai/1000000000000) . " trilyun" . (fmod($nilai,1000000000000));
		}             
      return $temp;

    }   		

	public static function tglindo($tanggal)
    {
      $bulan = array (
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
        );        
        $pecahkan = explode('-', $tanggal);         
      return $pecahkan[0] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[2];

    }
	
	public function certs(){
		ini_set('max_execution_time', 0);
		$user_id = Auth::user()->id;

		$level = Session::get('_LEVEL_NAME');
		$role_id = Session::get('_ROLEID');
        $idsatker = Session::get('_ID_SATKER');
        $akses = Session::get('_AKSES');

	     if(substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan'){

                 $select = array('tbl_uji_kalibrasi.*', 'tbl_uji_sample.*');
                 $pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
				 ->join('tbl_uji_sample', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_uji_sample.id_pengajuan')             
                 ->where('tbl_uji_kalibrasi.id_satker', $idsatker)
                 ->where('tbl_uji_kalibrasi.status',4)
                 // ->groupBy('tbl_uji_kalibrasi.id_pengajuan')
                 ->get();
                 //$view = "dasboard/CS";

            }
            else{

			}
		return view('pengajuancert',['pengajuan' => $pengajuan]);

    }
   	public function upd_status_kalab(Request $request)
	{
		$id_pengajuan 		= !empty($request->id) ? (int)$request->id : 0;
		$id_user 	 		= !empty($request->id_kontak_pengusul) ? $request->id_kontak_pengusul : '';
		$id_jenis_pengujian = !empty($request->id_jenis_pengujian) ? (int)$request->id_jenis_pengujian : 0;
		$status 			= !empty($request->nilai) ? (int)$request->nilai : 0;
		$urutan 			= !empty($request->urutan) ? (int)$request->urutan : 0;
		$role_id 			= !empty($request->role) ? (int)$request->role : 0;
		$id_satker 			= !empty($request->id_satker) ? (int)$request->id_satker : 0;
		$notes	 			= !empty($request->note) ? $request->note : '';
		$lhunotes	 		= !empty($request->lhunote) ? $request->lhunote : '';
		$kesimpulan	 		= !empty($request->kesimpulan) ? $request->kesimpulan : '';
		$lhu	 		    = !empty($request->lhu) ? $request->lhu : 0;

		$jml_approver		= !empty($request->jml_approver) ? $request->jml_approver : '';
		$tgl 				= date('Y-m-d H:i:s');
		$req 				= $request->all();
		$count_nextappr		= !empty($req['approver']) ? count($req['approver']) : 0;

		$approval 			= '';
		$dt_updt			= array();
		$dt_inbx 			= array();
		$diff				= 0;

		// Set TTD & QRCode sertifikat pelatihan
		if ($urutan == 17) {
			$this->_setApprovedSertifikat($id_pengajuan);
		};
		// END ## Set TTD & QRCode sertifikat pelatihan
        
		$current_urutan = $urutan;
		//next
		$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))->where([['deleted_at', null], ['id_jns_uji', $id_jenis_pengujian], ['urutan', '>', $urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->get();
		$select = array('tbl_uji_kalibrasi.*', 'tbl_jns_uji.jns_pengujian');
		$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->where('id_pengajuan', $id_pengajuan)->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')->first();
		$id_user 	= $pengajuan->id_kontak_pengusul;
		$email = DB::table('tbl_pelanggan')->select(DB::raw('emails'))->where('id_pelanggan', $id_user)->get()->first();
		$email_to = $email->emails;


		if ($status > 2) {

			if ($current_urutan > 0 && $jml_approver == 1) {

				$dt_inbx = array('status' => 3, 'updated_at' => $tgl);
				if ($lhu == 1) {
					Log::info('LHU Simpul');
					$dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? $next[0]->urutan : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id, 'lhunote' => $lhunotes, 'lhu_simpul' => $kesimpulan);
					$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
				} else {
					$dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? $next[0]->urutan : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id);
					$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
				}
			} else if ($current_urutan > 0 && $jml_approver > 1) {

				$inbox = DB::table('tbl_inbox')->select(DB::raw('count(status) as approve'))->where('id_pengajuan', $id_pengajuan)->where('urutan', $urutan)->where('status', 3)->get();
				$cinbox = DB::table('tbl_inbox')->select(DB::raw('count(status) as approve'))->where('id_pengajuan', $id_pengajuan)->where('urutan', $urutan)->where('status', 1)->get();
				$diff = $jml_approver - $inbox[0]->approve;


				if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {
					if ($cinbox[0]->approve == 1) {
						$dt_updt = array('status' => 3, 'status_by' => Auth::user()->id, 'next_urutan' => $next[0]->urutan, 'jml_approver' => $count_nextappr);
						$dt_inbx = array('status' => 3, 'updated_at' => $tgl);
						$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					} else {
						$dt_inbx = array('status' => 3, 'updated_at' => $tgl);
					}
				} else {

					if ($diff == 1) {
						$dt_updt = array('status' => 3, 'status_by' => Auth::user()->id, 'next_urutan' => $next[0]->urutan, 'jml_approver' => $count_nextappr);
						$dt_inbx = array('status' => 3, 'updated_at' => $tgl);
					} elseif ($diff > 1) {
						$dt_updt = array('status' => 3, 'next_urutan' => $next[0]->urutan, 'jml_approver' => $count_nextappr);
						$dt_inbx = array('status' => 3, 'updated_at' => $tgl);
						//Log::info('S5');
					}
					if ($lhu == 1) {
						Log::info('LHU Simpul 2');
						$dt_updt = array('status' => !empty($next[0]->urutan) ? 3 : 4, 'next_urutan' => !empty($next[0]->urutan) ? $next[0]->urutan : 0, 'jml_approver' => $count_nextappr, 'status_by' => Auth::user()->id, 'lhunote' => $lhunotes, 'lhu_simpul' => $kesimpulan);
						$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					} else {
						Log::info('LHU Simpul 3');
						$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					}
				}
			} else {
				//harusnya ke sini terakhir
				$dt_updt = array('status' => 4, 'next_urutan' => 0, 'next_role' => 0);
				$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
			}
		}

		//update reject
		if ($status == 2) {
			if ($urutan > 1) {
				//Log::info('uji 1');
				$select = array(DB::raw('max(urutan) as urutan,role_id'));
				$back_approval	= DB::table('tbl_history_pengajuan')
					->select(DB::raw('max(urutan) as urutan'))
					->where('id_pengajuan', $id_pengajuan)
					->where('urutan', '<', $urutan)
					->orderBy('urutan', 'DESC')
					->groupBy('id_pengajuan')
					->first();
				$urutan_mundur 	= !empty($back_approval->urutan) ? $back_approval->urutan : 0;
			} else {
				Log::info('uji 2');
				$urutan_mundur 	= $urutan;
			}

			//Log::info('uji 3');
			$jml_app = DB::table('tbl_inbox')->select(DB::raw('count(id) as count'))
				->where('id_pengajuan', $id_pengajuan)
				->where('urutan', $urutan_mundur)
				->get();
			$jml_app = $jml_app[0]->count;

			$dt_updt = array('status' => 2, 'next_urutan' => $urutan_mundur, 'updated_at' => $tgl, 'status_by' => Auth::user()->id, 'jml_approver' => $jml_app);
			$dt_inbx = array('status' => 1, 'updated_at' => $tgl);

			$dt_in = array('st' => 0, 'updated_by' => Null, 'hasil_analisa' => Null);

			DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('urutan', $urutan)->delete();


			//update wf untuk approver sebelum

			$inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)
				->where('urutan', $urutan_mundur)
				->where('st', 0)
				->update($dt_inbx);

			$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);

			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {
				DB::table('tbl_uji_parameter')->where('id_pengajuan', $id_pengajuan)->update($dt_in);
			}
		}

		//array data untuk tabel history
		$data = array(
			'id_pengajuan'	=> $id_pengajuan,
			'urutan'		=> $urutan,
			'status'		=> $status,
			'status_by'		=> Auth::user()->id,
			'notes'			=> $notes,
			'created_at'	=> $tgl,
			'role_id'		=> Session::get('_ROLEID')

		);
		$history 	= DB::table('tbl_history_pengajuan')->insert($data);
		if ($status == 3) {
			$subjek = "Approve";
		} else {
			$subjek = "Reject";
		}


		//$this->send_mail($subjek,$notes,$email_to);
		$userNotify = DB::table('users')
			->where('email', $email_to)
			->first();

		NotificationMessage::create([
			'user_id' => $userNotify->id,
			'no_order' => $id_pengajuan,
			'pesan' => 'Informasi Approval',
			'note' => $notes,
			'status' => strtolower($subjek),
			'category' => 'app'
		]);
		event(new \App\Events\NotificationMessage('Informasi Approval', $userNotify->id));
		//update workflow untuk current approver
		if ((substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') && $status == 3) {

			#update inbox untuk approve
			$inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('approval_by', Auth::user()->id)->update($dt_inbx);
		} else if ((substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium') && $status == 3) {

			#update inbox untuk approve
			$inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->update($dt_inbx);
		} else {
			if ($status == 3) {
				$inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->update($dt_inbx);
			}
		}
		if ($status > 1) {
			//workflow inbox untuk next approver
			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {

				if ($jml_approver > 1) { //cek jika urutan saat ini approver >
					if ($diff > 0) {
						if (isset($req['approver'])) {
							if ($cinbox[0]->approve == 1) {
								Log::info('approve sarwo 2');
								foreach ($req['approver'] as $key => $value) {
									$_role 			= 0;
									$val 			= explode('Þ', $value);
									$data_inbox 	= array(
										'id_pengajuan'	=> $id_pengajuan,
										'approval_by' 	=> (int)$val[0],
										'role' 			=> (int)$val[3],
										'status' 		=> 1,
										'urutan' 		=> (int)$val[2],
										'created_at'	=> date('Y-m-d H:i:s')
									);
									$cek_inbox = DB::table('tbl_inbox')
												->select('id')
												->where('id_pengajuan', $id_pengajuan)
												->where('approval_by', $val[0])
												->where('role', $val[3])
												->where('status', 1)
												->where('urutan', $val[2])
												->get();
									if(count($cek_inbox) == 0){
										$inbox = DB::table('tbl_inbox')->insert($data_inbox);
									}
									// $inbox = DB::table('tbl_inbox')->insert($data_inbox);
								}
							}
						}
					}
				} else {

					if (isset($req['approver'])) {

						Log::info('approve sarwo 3');
						foreach ($req['approver'] as $key => $value) {
							$_role 			= 0;
							$val 			= explode('Þ', $value);
							$data_inbox 	= array(
								'id_pengajuan'	=> $id_pengajuan,
								'approval_by' 	=> (int)$val[0],
								'role' 			=> (int)$val[3],
								'status' 		=> 1,
								'urutan' 		=> (int)$val[2],
								'created_at'	=> date('Y-m-d H:i:s')
							);
							$cek_inbox = DB::table('tbl_inbox')
										->select('id')
										->where('id_pengajuan', $id_pengajuan)
										->where('approval_by', $val[0])
										->where('role', $val[3])
										->where('status', 1)
										->where('urutan', $val[2])
										->get();
							if(count($cek_inbox) == 0){
								$inbox = DB::table('tbl_inbox')->insert($data_inbox);
							}
							// $inbox = DB::table('tbl_inbox')->insert($data_inbox);
						}
					}
				}
				Log::info('end analis');
			} else {
				if ($jml_approver > 1) {

					if ($diff > 0) {
						if (isset($req['approver'])) {
							foreach ($req['approver'] as $key => $value) {
								$_role 			= 0;
								$val 			= explode('Þ', $value);
								$data_inbox 	= array(
									'id_pengajuan'	=> $id_pengajuan,
									'approval_by' 	=> (int)$val[0],
									'role' 			=> (int)$val[3],
									'status' 		=> 1,
									'urutan' 		=> (int)$val[2],
									'created_at'	=> date('Y-m-d H:i:s')
								);
								$cek_inbox = DB::table('tbl_inbox')
											->select('id')
											->where('id_pengajuan', $id_pengajuan)
											->where('approval_by', $val[0])
											->where('role', $val[3])
											->where('status', 1)
											->where('urutan', $val[2])
											->get();
								if(count($cek_inbox) == 0){
									$inbox = DB::table('tbl_inbox')->insert($data_inbox);
								}
								// $inbox = DB::table('tbl_inbox')->insert($data_inbox);
							}

				$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
						}
					}
				} else {
					if (isset($req['approver'])) {

						foreach ($req['approver'] as $key => $value) {
							$_role 			= 0;
							$val 			= explode('Þ', $value);
							$data_inbox 	= array(
								'id_pengajuan'	=> $id_pengajuan,
								'approval_by' 	=> (int)$val[0],
								'role' 			=> (int)$val[3],
								'status' 		=> 1,
								'urutan' 		=> (int)$val[2],
								'created_at'	=> date('Y-m-d H:i:s')
							);
							$cek_inbox = DB::table('tbl_inbox')
									->select('id')
									->where('id_pengajuan', $id_pengajuan)
									->where('approval_by', $val[0])
									->where('role', $val[3])
									->where('status', 1)
									->where('urutan', $val[2])
									->get();
							if(count($cek_inbox) == 0){
								$inbox = DB::table('tbl_inbox')->insert($data_inbox);
							}
							// $inbox = DB::table('tbl_inbox')->insert($data_inbox);
						}
					}
				}
			}
		}
		
		return redirect()->action('DataPengajuanController@index');
	}

	public function view($id_pengajuan=0){
		// try {
			// dd('01');
        		$idsatker = Session::get('_ID_SATKER');
				$select = array('tbl_uji_kalibrasi.*','tbl_jns_uji.jns_pengujian');			
				$pengajuan = DB::table('tbl_uji_kalibrasi')
				->select($select)
				->selectRaw("case when tbl_uji_kalibrasi.`type`  = '01' then 'Industri'
				when tbl_uji_kalibrasi.`type` = '02' then 'Pemerintah'
				when tbl_uji_kalibrasi.`type`  = '04' then 'WNI/Perorangan'
				when tbl_uji_kalibrasi.`type`  = '03' then 'Mahasiswa'
				else 'Lain-lain' end as nama_jp")
				->where('id_pengajuan', $id_pengajuan)
				->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
				->leftJoin('tbl_jenis_pelanggan', 'tbl_uji_kalibrasi.type', '=', 'tbl_jenis_pelanggan.kode_jp')
				->first();
				// dd($pengajuan);
				
				$jenis_aju 		= !empty($pengajuan->kode_uji)? $pengajuan->kode_uji : 0;
				$type_bayar 		= !empty($pengajuan->type_bayar)? $pengajuan->type_bayar : '';
				$list_bayar = DB::table('tbl_type_bayar')->where('kode',01)->where('deleted_at', null)->get();
				$select = array('tbl_uji_parameter.*','users.name','tbl_uji_sample.*','tbl_laboratorium.nama_lab');

				$parameter_uji = DB::table('tbl_uji_parameter')->select($select)
				->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=',
				'tbl_uji_parameter.id_sample')
				->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
				->LeftJoin('tbl_laboratorium', 'tbl_uji_sample.id_lab', '=', 'tbl_laboratorium.id_lab')
				->whereNull('tbl_uji_parameter.deleted_at')
				->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
				->orderBy('tbl_uji_parameter.kriteria_uji')
				->get();
				///dd($parameter_uji);

				$history = DB::table('tbl_history_pengajuan')
				->select('tbl_history_pengajuan.*','users.name')
				->selectRaw("
					CASE
						WHEN tbl_history_pengajuan.role_id is null THEN 
							(SELECT nama_level FROM tbl_level WHERE tbl_level.id = users.level)
						ELSE
							(SELECT nama_level FROM tbl_level WHERE tbl_level.id = tbl_history_pengajuan.role_id)
					END as nama_level
				")
				->leftJoin('users', 'tbl_history_pengajuan.status_by', '=', 'users.id')
				// ->leftJoin('tbl_level', 'users.level', '=', 'tbl_level.id')
				->where('id_pengajuan', $id_pengajuan)
				->orderBy('tbl_history_pengajuan.id')
				->get();

				$select = array('tbl_jadwal.*','users.*');
				$jdwl = DB::table('tbl_jadwal')->select($select)
				->where('tbl_jadwal.id_pengajuan', $id_pengajuan)
				->LeftJoin('users', 'tbl_jadwal.id_koor', '=', 'users.id')
				->Orderby('tbl_jadwal.id_jdw', 'desc')->limit(1)
				->get();
				
				$cek_urutan_lhu = DB::table('tbl_jadwalkomite')->where('id_pengajuan', $id_pengajuan)->orderBy('urutan')->orderBy('id_tr')->get();

				// Cek apakah semua urutan kosong (null atau 0)
				$allOrdersEmpty = $cek_urutan_lhu->every(function ($item) {
					return is_null($item->urutan) || $item->urutan == 0;
				});

				// $select = array('tbl_jadwalkomite.*','users.*','tbl_jadwalkomite.satuan as stn','tbl_jadwalkomite.id_tr as id_tr','tbl_uji_parameter.id as id_param','tbl_uji_parameter.kriteria_uji as kriteria_uji','tbl_uji_sample.*','tbl_uji_parameter.akreditasi as akreditasi','tbl_uji_parameter.subkon');
				$select = [
					'tbl_jadwalkomite.*',
					'users.*',
					'tbl_jadwalkomite.satuan as stn',
					'tbl_jadwalkomite.id_tr as id_tr',
					'tbl_uji_parameter.id as id_param',
					'tbl_uji_parameter.jenis as jenis_param',
					'tbl_uji_parameter.kriteria_uji as kriteria_uji',
					'tbl_uji_sample.*'
				];

				$pic_ppc = DB::table('tbl_jadwalkomite')
					->select($select)
					->join('tbl_uji_parameter', 'tbl_jadwalkomite.id_param', '=', 'tbl_uji_parameter.id')
					->join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
					->leftJoin('users', 'tbl_jadwalkomite.user_id', '=', 'users.id')
					->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan);

				$pic_ppc->when($allOrdersEmpty, function ($query) {
					return $query->orderBy('tbl_uji_sample.kode_sample', 'ASC')
								->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
								->orderBy('tbl_jadwalkomite.catatan_analis', 'ASC');
				}, function ($query) {
					return $query->orderBy('tbl_uji_sample.kode_sample', 'ASC')
								->orderByRaw('tbl_jadwalkomite.urutan IS NULL ASC')
								->orderBy('tbl_jadwalkomite.urutan', 'ASC');
				});

				$pic_ppc = $pic_ppc->get();

				// dd($pic_ppc);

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
				
				// dd($status);
				$urut = $status->first();
				
				//dd($urut);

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
				$kop = DB::table('tbl_kop_surat')->where('tbl_kop_surat.id_satker', $pengajuan->id_satker)->get();
				$footer = DB::table('tbl_footer')->where('tbl_footer.id_satker', $pengajuan->id_satker)->get();
				$footnote = DB::table('tbl_footnote')->where('tbl_footnote.id_satker', $pengajuan->id_satker)->get();
				$ttd = DB::table('tbl_ttd')
						->select('tbl_ttd.*','users.name','tbl_level.nama_level')
						->join('users', 'tbl_ttd.user_id', '=', 'users.id')
						->join('tbl_level','users.level','=','tbl_level.id')
						->where('tbl_ttd.id_satker', $pengajuan->id_satker)
    					->orderByRaw("CASE WHEN SUBSTRING(nama_level,1,12) = 'Kepala Balai' THEN 0 ELSE 1 END")
						->get();
				$watermark = DB::table('tbl_watermark')->where('tbl_watermark.id_satker', $pengajuan->id_satker)->get();
				$judul = DB::table('tbl_judul')->where('tbl_judul.id_satker', $pengajuan->id_satker)->get();
				$simbol = DB::table('tbl_simbol')->get();
				$tembusan = DB::table('tbl_tembusan')->where('tbl_tembusan.id_satker', $pengajuan->id_satker)->get();

				$alat = DB::table('tbl_persediaan_alat_dan_mesin')->where('kode_satker', $pengajuan->id_satker)->get();
				$files = DB::table('tbl_file_ujikalibrasi')->where('id_pengajuan', $id_pengajuan)->get();
				//dd('01');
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
					if($pengajuan->kode_uji == 02){
						$next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
							->whereNull('deleted_at')
							->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
							->where('urutan', '=', 15)
							->get();
						$obj = $next_step->first();
					}else
					{
						$next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
							->whereNull('deleted_at')
							->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
							->where('urutan', '=', 15)
							->get();
						$obj = $next_step->first();
					}
				}

				$tbl_approval = DB::table('tbl_approval')
					->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)
					->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)
					->first();

				if($pengajuan->kode_uji == '05'){
					$tbl_lvl = DB::table('tbl_level')
								->where('id_satker',$pengajuan->id_satker)
								->where(function ($query) {
									$query->where('nama_level','LIKE','%Auditor%')
										  ->orWhere('nama_level','LIKE','%Tim Penilai%')
										  ->orWhere('nama_level','LIKE','%Lead Auditor%');
								})->get();

					$output_array = array();
					foreach($tbl_lvl as $a) 
					{
							array_push($output_array,$a->id);
					}
					
					$select = array('users.*');
					$analis = DB::table('users')->select($select)
								->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
								->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
								->where('tbl_level.kode_satker', $pengajuan->id_satker)
								->whereIn('tbl_role_permissions.role_id', function($query){
									$query->select('id')
										->from('tbl_level')
										->where(function ($querys) {
											$querys->where('nama_level','LIKE','%Auditor%')
													->orWhere('nama_level','LIKE','%Tim Penilai%')
													->orWhere('nama_level','LIKE','%Lead Auditor%');
										});
								})
								->where('users.status', '1')
								->whereNull('users.deleted_at')
								->get();
	
					$select = array('users.*');
					$ppc = DB::table('users')->select($select)
							->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
							->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
							->where('tbl_level.kode_satker', $pengajuan->id_satker)
							->whereIn('tbl_role_permissions.role_id', function($query){
								$query->select('id')
									->from('tbl_level')
									->where(function ($querys) {
										$querys->where('nama_level','LIKE','%Auditor%')
												->orWhere('nama_level','LIKE','%Tim Penilai%')
												->orWhere('nama_level','LIKE','%Lead Auditor%');
									});
							})
							->where('users.status', '1')
							->whereNull('users.deleted_at')
							->get();
				}else{
					$tbl_lvl = DB::table('tbl_level')->where('id_satker',$pengajuan->id_satker)->where('nama_level','LIKE','%analis%')->first();

					$select = array('users.*');
					$analis = DB::table('users')->select($select)
					->selectRaw("(SELECT count(id) FROM tbl_inbox WHERE tbl_inbox.approval_by = users.id and tbl_inbox.status = 1 limit 1) as total_kerja")
					->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
					->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
					->where('tbl_level.kode_satker', $pengajuan->id_satker)
					->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")
					->where('users.status', '1')
					->whereNull('users.deleted_at')
					->get();
	
					$select = array('users.*');
					$ppc = DB::table('users')->select($select)
					->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
					->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
					->where('tbl_level.kode_satker', $pengajuan->id_satker)
					->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")
					->where('users.status', '1')
					->whereNull('users.deleted_at')
					->get();
				}				

				$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
				$total_bayar = $total_bayar->jml;

				$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
				// if($pengajuan->id_jenis_pengujian == 17){
				// 	if($obj->urutan == 15){
				// 		$laju = (int)$obj->urutan + 1;
				// 		$next_approver = DB::table('tbl_approval')
				// 		//->select($sel)
				// 		->whereNull('tbl_approval.deleted_at')->where('urutan', $laju)
				// 		->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)			
				// 		->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
				// 		->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
				// 		//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				// 		->get();
				// 	}else{
				// 		$next_approver = DB::table('tbl_approval')
				// 		//->select($sel)
				// 		->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)
				// 		->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)			
				// 		->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
				// 		->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
				// 		//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				// 		->get();
				// 	}
				// }else{
					$next_approver = DB::table('tbl_approval')
									->select('*')
									->selectRaw('(select nama_level from tbl_level where tbl_level.id = tbl_approval.role_id) as nama_level')
									->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
									->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
									->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)
									->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)			
									->where('users.status' ,'=','1')
									//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
									->get();
				if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {
					$data_inbox_penyelia = DB::table('tbl_inbox')
									->select('tbl_inbox.*','tbl_level.nama_level')
									->join('tbl_level', 'tbl_inbox.role', '=', 'tbl_level.id')
									->where('id_pengajuan', $id_pengajuan)
									->whereRaw('substr(tbl_level.nama_level,1,8) = "Penyelia"')
									->where('tbl_inbox.urutan','<',(int)$pengajuan->next_urutan)
									->orderBy('tbl_inbox.urutan','desc')
									->get();
					$prev_approver_penyelia = DB::table('tbl_approval')
									->select('users.id')
									->selectRaw('(select nama_level from tbl_level where tbl_level.id = tbl_approval.role_id) as nama_level')
									->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
									->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
									->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)
									->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)			
									->where('users.status' ,'=','1')
									->where('users.id', $data_inbox_penyelia[0]->approval_by)
									//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
									->first();
					if($obj->urutan == 12){
						$prev_approver_penyelia = DB::table('tbl_approval')
										->select('users.id')
										->selectRaw('(select nama_level from tbl_level where tbl_level.id = tbl_approval.role_id) as nama_level')
										->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
										->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
										->whereNull('tbl_approval.deleted_at')->where('urutan', 11)
										->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)			
										->where('users.status' ,'=','1')
										->where('users.id', $data_inbox_penyelia[0]->approval_by)
										//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
										->first();
						$next_approver = DB::table('tbl_approval')
										->select('*')
										->selectRaw('(select nama_level from tbl_level where tbl_level.id = tbl_approval.role_id) as nama_level')
										->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
										->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
										->whereNull('tbl_approval.deleted_at')->where('urutan', 11)
										->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)			
										->where('users.status' ,'=','1')
										//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
										->get();
					}
				}
				// }else{
				// }
				// }
				// dd($next_approver);
				$urutane= !empty($urut->urutan) ? $urut->urutan : '';
				// dd($obj->urutan);
				if(substr(Session::get('_LEVEL_NAME'),0,9) == 'Bendahara'){
					$next_approver3 = DB::table('tbl_approval')->whereNull('tbl_approval.deleted_at')->where('urutan', $urutane)->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)
					//->join('users', 'tbl_approval.role_id', '=', 'users.level')
					->get();
					$role_id = Session::get('_ROLEID');
					if($next_approver3->first() == null){
						$next_approver2 = DB::table('tbl_approval')->whereNull('tbl_approval.deleted_at')->where('role_id', $role_id)->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)
						->orderBy('tbl_approval.urutan', 'asc')
						//->join('users', 'tbl_approval.role_id', '=', 'users.level')
						->get();
					}else{
						$next_approver2 = DB::table('tbl_approval')->whereNull('tbl_approval.deleted_at')->where('urutan', $urutane)->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)
						//->join('users', 'tbl_approval.role_id', '=', 'users.level')
						->get();
					}
					
				}else{
					$next_approver2 = DB::table('tbl_approval')->whereNull('tbl_approval.deleted_at')->where('urutan', $urutane)->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)
					//->join('users', 'tbl_approval.role_id', '=', 'users.level')
					->get();
				}
				$stat = $next_approver2->first();

				//untuk kontrak
				if($pengajuan->kode_uji == 02){
					// if($type_bayar == 02)
					// {
							
					// 	if($obj->urutan == 5)
					// 	{

					// 		$obj->urutan = $obj->urutan + 2;
					// 		$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
					// 		$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')
					// 		->where('urutan', $obj->urutan)	
					// 		->where('users.status' ,'=','1')
					// 		//->where('users.id', $pengajuan->created_by)
					// 		->where('id_jns_uji', '=',
					// 		$pengajuan->id_jenis_pengujian)->join('users', 'tbl_approval.role_id', '=', 'users.level')->get();
					// 	}

					// 	if($obj->urutan == 3  || $obj->urutan == 15)
					// 	{
					// 		$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
					// 		$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')	
					// 		->where('users.status' ,'=','1')->where('urutan', $obj->urutan)->where('users.id', $pengajuan->created_by)->where('id_jns_uji', '=',
					// 		$pengajuan->id_jenis_pengujian)
					// 		->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
					// 		->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')->get();
					// 	}

					// }
					// else
					// {
						// if($pengajuan->id_jenis_pengujian == 16){
							if($obj->urutan == 3 || $obj->urutan == 5 || $obj->urutan == 15)
							{
								$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
								$next_approver = DB::table('tbl_approval')->select($sel)	
								->join('users', 'tbl_approval.role_id', '=', 'users.level')
								->join('tbl_level', 'tbl_level.id', '=', 'users.level')
								->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
								->where('users.status' ,'=','1')
								->whereNull('tbl_approval.deleted_at')
								->where('urutan', $obj->urutan)
								->where('users.id', $pengajuan->created_by)
								->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)->get();
							}
						// }else{
						// 	if($obj->urutan == 4 || $obj->urutan == 6 || $obj->urutan == 23)
						// 	{
						// 		$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
						// 		$next_approver = DB::table('tbl_approval')->select($sel)->whereNull('tbl_approval.deleted_at')->where('urutan', $obj->urutan)->where('users.id', $pengajuan->created_by)->where('id_jns_uji', '=',
						// 		$pengajuan->id_jenis_pengujian)->join('users', 'tbl_approval.role_id', '=', 'users.level')->get();
						// 	}
						// }
					// }

				}else
				{

					// if($type_bayar == 02)
					// {
					// 	if($obj->urutan == 5)
					// 	{
					// 		$obj->urutan = $obj->urutan + 2;
					// 		$sel = array('tbl_approval.*', 'users.id as id_user','users.*');

					// 		$next_approver = DB::table('tbl_approval')->select($sel)
					// 		->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
					// 		->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
					// 		->whereNull('tbl_approval.deleted_at')
					// 		->where('urutan', 7)	
					// 		->where('users.status' ,'=','1')
					// 		->where('id_jns_uji', '=',$pengajuan->id_jenis_pengujian)
					// 		->get();

					// 	}else
					// 	{

					// 		if($obj->urutan == 3 || $obj->urutan == 15)
					// 		{
					// 			$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
					// 			$next_approver = DB::table('tbl_approval')->select($sel)	
					// 			->join('users', 'tbl_approval.role_id', '=', 'users.level')
					// 			->join('tbl_level', 'tbl_level.id', '=', 'users.level')
					// 			->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
					// 			->where('users.status' ,'=','1')
					// 			->whereNull('tbl_approval.deleted_at')
					// 			->where('urutan', $obj->urutan)
					// 			->where('users.id', $pengajuan->created_by)
					// 			->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)->get();
					// 		}
					// 	}

					// }else
					// {
						//dd($obj->urutan);
						if($obj->urutan == 3 || $obj->urutan == 5 || $obj->urutan == 15)
						{

							$sel = array('tbl_approval.*', 'users.id as id_user','users.*');
							$next_approver = DB::table('tbl_approval')->select($sel)	
							->join('users', 'tbl_approval.role_id', '=', 'users.level')
							->join('tbl_level', 'tbl_level.id', '=', 'users.level')
							->whereRaw("SUBSTRING(nama_level,1,9) = 'Pelanggan'")
							->where('users.status' ,'=','1')
							->whereNull('tbl_approval.deleted_at')
							->where('urutan', $obj->urutan)
							->where('users.id', $pengajuan->created_by)
							->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)->get();
						}
					// }
				}
				
				foreach ($next_approver as $key => $value) {

					if (substr($value->nama_level,0,6) == 'Analis') {
						$select = array('tbl_uji_kalibrasi.*', 'tbl_jadwalkomite.*');
						$selected = DB::table('tbl_uji_kalibrasi')
						->select($select)
						->leftJoin('tbl_jadwalkomite','tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_jadwalkomite.id_pengajuan')
						->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
						->where('tbl_jadwalkomite.user_id', $value->user_id)
						->get();

						if ($selected->isEmpty()) {
							$next_approver->forget($key);
						}
					}
				}
			$levl = Session::get('_AKSES');
			//dd($levl);

			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {


					$select2 = array('tbl_jadwalkomite.*','tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample','tbl_uji_parameter.catatan_cs');
					$selected_param = DB::table('tbl_jadwalkomite')
					->select($select2)
					->LeftJoin('tbl_uji_parameter','tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
					->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan)
					->where('tbl_jadwalkomite.user_id', Auth::user()->id);
					//->where('tbl_uji_parameter.st',1)
					
					$selected_param->when($allOrdersEmpty, function ($query) {
						return $query->orderBy('tbl_uji_parameter.id_sample', 'ASC')
									->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
									->orderBy('tbl_jadwalkomite.catatan_analis', 'ASC');
					}, function ($query) {
						return $query->orderBy('tbl_uji_parameter.id_sample', 'ASC')
									->orderByRaw('tbl_jadwalkomite.urutan IS NULL ASC')
									->orderBy('tbl_jadwalkomite.urutan', 'ASC');
					});

					$selected_param = $selected_param->get();

			
					$select2 = array('tbl_uji_parameter.*','tbl_tarif.*','tbl_uji_sample.kode_sample');

					$hasil_param = DB::table('tbl_uji_parameter')
					->select($select2)
					->LeftJoin('tbl_uji_sample','tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
					->Join('tbl_tarif','tbl_uji_parameter.id_parameter_uji', '=', 'tbl_tarif.id')
					->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
					->where('tbl_uji_parameter.id_analis', Auth::user()->id)
					->where('tbl_uji_parameter.st',1)
					//->whereNull('tbl_uji_parameter.updated_by')
					->whereNull('tbl_uji_parameter.deleted_at')->get();
				//dd($selected_param);

				return view('pengujian/input_hasil_analisa',['pengajuan' => $pengajuan,'history'=>$history,'statuse'=>$status,'sample'=>$sample, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'hasil_param'=>$hasil_param,'oto'=>$stat, 'selected_param'=>$selected_param,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'simbol' => $simbol,'prev_approver_penyelia' => $prev_approver_penyelia]);

			}
				// else if (Session::get('_AKSES') == 'mantek') {

				// 		$select2 = array('tbl_uji_parameter.*','uji_parameter.*','users.name','tbl_uji_sample.kode_sample');
				// 		$hasil_param2 = DB::table('tbl_uji_parameter')
				// 		->select($select2)

				// 		->Join('uji_parameter','tbl_uji_parameter.id_parameter_uji', '=', 'uji_parameter.id')
				// 		->LeftJoin('tbl_uji_sample','tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
				// 		->Join('users','users.id', '=', 'tbl_uji_parameter.id_analis')
				// 		->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
				// 		->whereNull('tbl_uji_parameter.deleted_at')->get();

				// 		return view('view_mantek',['pengajuan' => $pengajuan,'statuse'=>$status,'sample'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);

				// }
			else if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan'){

				$survey_balai = DB::table('tbl_satuankerja')->select('survey')->where('id_satker', $pengajuan->id_satker)->first();
				
				if($jenis_aju == 02)
				{
				$view = 'pengujian/view_pelanggan';
				}else
				{
				$view = 'pengujian/view_pelanggan';
				}
				return view($view,['pengajuan' => $pengajuan,'statuse'=>$status,'sample'=>$sample,'pic_ppc'=>$pic_ppc,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'survey_balai' => $survey_balai]);
			}
			else if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara'){
					
				if($jenis_aju == 02)
				{
					$view = 'pengujian/view_bendahara';
				}else
				{
					$view = 'pengujian/view_bendahara';
				}

				if($pengajuan->tarif_baru == 'tidak'){
					$select = array('tbl_uji_parameter.ID as IDI','tbl_uji_parameter.*','users.name','tbl_uji_sample.*','t_tarif.KDTARIF AS TRF','t_tarif.TURAIAN AS TURAIAN','t_tarif.JMLTARIF','t_tarif.KODE_PP');
					$parameter_uji = DB::table('tbl_uji_parameter')->select($select)
						->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=','tbl_uji_parameter.id_sample')
						->leftjoin("t_tarif", function ($join) {
						$join->on("t_tarif.KDTARIF", "=", "tbl_uji_parameter.KODE_PARAM")
							->on("t_tarif.JMLTARIF", "=", "tbl_uji_parameter.tarif_kriteria_uji");
							// ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
						})
						->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
						->whereNull('tbl_uji_parameter.deleted_at')
						->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
						->get();			
						//dd($parameter_uji);	
	
					if(!empty($parameter_uji)){
						foreach($parameter_uji as $n){
							/*SIMPONISEMENTARA **/		
							$SIMPONI  = DB::table('tbl_tarif')
							->where('uraian', 'like','%'.$n->kriteria_uji.'%')
							->where('harga_tarif',$n->tarif_kriteria_uji)
							->first();
								
							DB::table('tbl_uji_parameter')
							->where('id', $n->IDI)
							->whereRaw("(KODE_PARAM = '' or KODE_PARAM is null or KODE_PARAM = '-')")
							->update(array('KODE_PARAM' => $SIMPONI->KODE_PARAM,'KODE_PP' => '2021019'));
						}
					}
				}

				$tbl_e_billing = DB::table('tbl_billing')->where('id_pengajuan',$id_pengajuan)->orderBy('id','desc')->first();
				
				return view($view,['pengajuan' => $pengajuan,'statuse'=>$status,'sample2'=>$sample,'pic_ppc'=>$pic_ppc,'ppc'=>$ppc,'jdwl'=>$jdwl,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'tbl_e_billing'=>$tbl_e_billing]);
			}
			else if (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI'){
				if($jenis_aju == 02)
				{
				$view = 'pengujian/view_pjt';
				}else
				{
				$view = 'pengujian/view_pjt';
				}

				return view($view,['pengajuan' => $pengajuan,'pic_ppc'=>$pic_ppc,'statuse'=>$status,'sample'=>$sample,'ppc'=>$ppc,'jdwl'=>$jdwl,'lab'=>$lab,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
			}
			else if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan'){
				if($jenis_aju == 02)
				{
					$view = 'pengujian/view_cs';
				}else
				{
					$view = 'pengujian/view_cs';
				}
				//dd($parameter_uji);
				return view($view,['pengajuan' => $pengajuan,'statuse'=>$status,'sample2'=>$sample,'sample'=>$sample,'pic_ppc'=>$pic_ppc,'ppc'=>$ppc,'jdwl'=>$jdwl,'lab'=>$lab,'list_bayar' => $list_bayar,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'watermark'=>$watermark,'judul'=>$judul,'tembusan' => $tembusan,'simbol' => $simbol]);
			}
				// else if (Session::get('_AKSES') == 'kasielab'){

				// 	//dd('kasielab');
				// 	return view('sample/view_kasie',['pengajuan' => $pengajuan,'statuse'=>$status,'pic_ppc'=>$pic_ppc,'list_ppc'=>$list_ppc,'ppc'=>$ppc,'jdwl'=>$jdwl,'idjadwal'=>$idjadwal,'lab'=>$lab,'alat'=>$alat,'sample'=>$sample,'sample2'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);

				// }
			else if (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium'){

				if($jenis_aju == 02)
				{
				$view = 'pengujian/view_koorlab';
				}else
				{
				$view = 'pengujian/view_koorlab';

				}

				$param_selec = '';
				$jumlah_param_selec = count($parameter_uji) ?? 0;
				$i = 0;
				foreach($parameter_uji as $n){
					$i++;
					if($i == $jumlah_param_selec){
						$param_selec .= $n->id_parameter_uji;
					}else{
						$param_selec .= $n->id_parameter_uji.',';
					}
				}
				
				$tbl_paket = DB::table('tbl_paket_param_analis')->where('id_satker',$idsatker)->whereRaw("param IN ($param_selec)")->get();

				return view($view,['pengajuan' => $pengajuan,'ppc'=>$jdwl,'pic_ppc'=>$pic_ppc,'statuse'=>$status,'sample'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files,'analis'=>$analis, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'watermark'=>$watermark,'judul'=>$judul,'tembusan' => $tembusan,'simbol' => $simbol,'paket' => $tbl_paket]);

			}
			else if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai'){

				return view('sample/view_kalab',['pengajuan' => $pengajuan,'statuse'=>$status,'pic_ppc'=>$pic_ppc,'list_ppc'=>$list_ppc,'ppc'=>$ppc,'jdwl'=>$pic_ppc,'idjadwal'=>$idjadwal,'lab'=>$lab,'alat'=>$alat,'sample'=>$sample,'sample2'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);

			}
				// else if (Session::get('_AKSES') == 'kasiu'){

				// 	if($jenis_aju == 02)
				// 	{
				// 	//dd($obj->urutan);
				// 	if($obj->urutan < 10){
				// 	return view('sample/view_kasie',['pengajuan' => $pengajuan,'statuse'=>$status,'pic_ppc'=>$pic_ppc,'list_ppc'=>$list_ppc,'ppc'=>$ppc,'jdwl'=>$pic_ppc,'idjadwal'=>$idjadwal,'lab'=>$lab,'alat'=>$alat,'sample'=>$sample,'sample2'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
				// 	}else
				// 	{

				// 	$view = 'pengujian/view_kasiu';
				// 	return view($view,['pengajuan' => $pengajuan,'statuse'=>$status,'pic_ppc'=>$pic_ppc,'list_ppc'=>$list_ppc,'ppc'=>$ppc,'jdwl'=>$pic_ppc,'idjadwal'=>$idjadwal,'lab'=>$lab,'alat'=>$alat,'sample'=>$sample,'sample2'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);

				// 	}
				// 	}else
				// 	{
				// 	$view = 'pengujian/view_kasiu';
				// 	return view($view,['pengajuan' => $pengajuan,'statuse'=>$status,'pic_ppc'=>$pic_ppc,'list_ppc'=>$list_ppc,'ppc'=>$ppc,'jdwl'=>$pic_ppc,'idjadwal'=>$idjadwal,'lab'=>$lab,'alat'=>$alat,'sample'=>$sample,'sample2'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);

				// 	}

				// }
				// else if (Session::get('_AKSES') == 'ppc'){

				// 	return view('sample/view_ppc',['pengajuan' => $pengajuan,'statuse'=>$status,'pic_ppc'=>$pic_ppc,'ppc'=>$ppc,'jdwl'=>$pic_ppc,'list_ppc'=>$list_ppc,'alat'=>$alat,'idjadwal'=>$idjadwal,'lab'=>$lab,'listalat'=>$listalat,'sample'=>$sample,'sample2'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);

				// }
				// else if (Session::get('_AKSES') == 'gudang'){
				// 	// dd($listalat);
				// 	return view('sample/view_gudang',['pengajuan' => $pengajuan,'statuse'=>$status,'pic_ppc'=>$pic_ppc,'ppc'=>$ppc,'jdwl'=>$pic_ppc,'idjadwal'=>$idjadwal,'lab'=>$lab,'listalat'=>$listalat,'sample'=>$sample,'sample2'=>$sample,'hasiluji'=>$hasil_param2,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'oto'=>$stat,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
				// }
			else{
				return view('view_pengajuan',['pengajuan' => $pengajuan,'statuse'=>$status,'sample'=>$sample,'history'=>$history,'files'=>$files, 'parameter_uji' => $parameter_uji, 'next_approver'=>$next_approver,'total_bayar'=>$total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
			}
		// } catch(\Exception $e){
		// 	return $e;
		// }
	}
		
	public function adendum($id_pengajuan = 0)
	{
		$select = array('tbl_uji_kalibrasi.*', 'tbl_jns_uji.jns_pengujian', 'tbl_jenis_pelanggan.nama_jp');
		$pengajuan = DB::table('tbl_uji_kalibrasi')
			->select($select)
			->where('id_pengajuan', $id_pengajuan)
			->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')
			->leftJoin('tbl_jenis_pelanggan', 'tbl_uji_kalibrasi.type', '=', 'tbl_jenis_pelanggan.kode_jp')
			->first();

		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 		= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';

		$select = array('tbl_uji_parameter.*', 'users.name', 'tbl_uji_sample.*');

		$list_bayar = DB::table('tbl_type_bayar')->where('kode',01)->where('deleted_at', null)->get();
		$parameter_uji = DB::table('tbl_uji_parameter')->select($select)
			->Join(
				'tbl_uji_sample',
				'tbl_uji_sample.id_sample',
				'=',
				'tbl_uji_parameter.id_sample'
			)
			->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
			->whereNull('tbl_uji_parameter.deleted_at')
			->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
			->get();

		$history = DB::table('tbl_history_pengajuan')
			->select('tbl_history_pengajuan.*','users.name')
				->selectRaw("
					CASE
						WHEN tbl_history_pengajuan.role_id is null THEN 
							(SELECT nama_level FROM tbl_level WHERE tbl_level.id = users.level)
						ELSE
							(SELECT nama_level FROM tbl_level WHERE tbl_level.id = tbl_history_pengajuan.role_id)
					END as nama_level
				")
				->leftJoin('users', 'tbl_history_pengajuan.status_by', '=', 'users.id')
				// ->leftJoin('tbl_level', 'users.level', '=', 'tbl_level.id')
				->where('id_pengajuan', $id_pengajuan)
				->orderBy('tbl_history_pengajuan.id')
				->get();

		$select = array('tbl_jadwalkomite.*', 'users.*', 'tbl_uji_parameter.kriteria_uji as kriteria_uji', 'tbl_uji_sample.*');
		$pic_ppc = DB::table('tbl_jadwalkomite')->select($select)
			->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan)
			->Join('tbl_uji_parameter', 'tbl_jadwalkomite.id_param', '=', 'tbl_uji_parameter.id')
			->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample', '=', 'tbl_uji_parameter.id_sample')
			->LeftJoin('users', 'tbl_jadwalkomite.user_id', '=', 'users.id')
			->get();


		$select = array('a.*', 'b.*', 'c.*');
		$listalat = DB::table('tbl_head_transaksi_alat_dan_mesin as a')->select($select)
			->where('a.id_pengajuan', $id_pengajuan)
			->LeftJoin('tbl_detail_transaksi_alat_dan_mesin as b', 'b.id_head_transaksi_alat_dan_mesin', '=', 'a.id')
			->LeftJoin('tbl_persediaan_alat_dan_mesin as c', 'b.id_persediaan_alat_dan_mesin', '=', 'c.id')
			->get();

		//dd($listalat);
		$select = array('tbl_jadwalppc.*', 'users.*');
		$list_ppc = DB::table('tbl_jadwalppc')->select($select)
			->where('tbl_jadwalppc.id_pengajuan', $id_pengajuan)
			->LeftJoin('users', 'tbl_jadwalppc.id_ppc', '=', 'users.id')
			->get();

		$idjadwal = $pic_ppc->first();
		$idjadwal = $idjadwal->id_jdw;
		$status = DB::table('tbl_inbox')
			->select('tbl_inbox.*', 'users.name', 'tbl_level.*')
			->leftJoin('tbl_level', 'tbl_inbox.role', '=', 'tbl_level.id')
			->leftJoin('users', 'tbl_inbox.approval_by', '=', 'users.id')
			->where('tbl_inbox.id_pengajuan', $id_pengajuan)
			->where('tbl_inbox.status', 1)
			->orderBy('tbl_inbox.id')
			->get();
		$urut = $status->first();
		
		$status_adendum = DB::table('tbl_uji_kalibrasi')
			->select( 'users.name')
			->leftJoin('users', 'tbl_uji_kalibrasi.adendum_approve', '=', 'users.id')
			->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
			->first();

		$statuse = DB::table('tbl_approval')
			->whereNull('deleted_at')
			->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
			->where('urutan', '=', $pengajuan->next_urutan)
			->get();

		$select = array('tbl_uji_sample.*', 'tbl_laboratorium.nama_lab', 'tbl_laboratorium.kode_lab', 'tbl_laboratorium.id_koorlab');

		$sample = DB::table('tbl_uji_sample')->select($select)
			->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')
			->leftjoin('tbl_laboratorium', 'tbl_laboratorium.id_lab', '=', 'tbl_uji_sample.id_lab')
			->groupBy('tbl_uji_sample.id_sample')
			->where('tbl_uji_sample.id_pengajuan', $id_pengajuan)
			->get();

		$lab = DB::table('tbl_laboratorium')->where('tbl_laboratorium.id_satker', $pengajuan->id_satker)->get();
		$kop = DB::table('tbl_kop_surat')->where('tbl_kop_surat.id_satker', $pengajuan->id_satker)->get();
		$footer = DB::table('tbl_footer')->where('tbl_footer.id_satker', $pengajuan->id_satker)->get();
		$footnote = DB::table('tbl_footnote')->where('tbl_footnote.id_satker', $pengajuan->id_satker)->get();
		$ttd = DB::table('tbl_ttd')
				->select('tbl_ttd.*','users.name','tbl_level.nama_level')
				->join('users', 'tbl_ttd.user_id', '=', 'users.id')
				->join('tbl_level','users.level','=','tbl_level.id')
				->where('tbl_ttd.id_satker', $pengajuan->id_satker)
				->orderByRaw("CASE WHEN SUBSTRING(nama_level,1,12) = 'Kepala Balai' THEN 0 ELSE 1 END")
				->get();
		$watermark = DB::table('tbl_watermark')->where('tbl_watermark.id_satker', $pengajuan->id_satker)->get();
		$judul = DB::table('tbl_judul')->where('tbl_judul.id_satker', $pengajuan->id_satker)->get();
		$simbol = DB::table('tbl_simbol')->get();
		$tembusan = DB::table('tbl_tembusan')->where('tbl_tembusan.id_satker', $pengajuan->id_satker)->get();

		$select = array('users.*');
		$analis = DB::table('users')->select($select)
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
			->where('tbl_level.kode_satker', $pengajuan->id_satker)
			->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")
			->where('users.status', '1')
			->whereNull('users.deleted_at')
			->get();

		$select = array('users.*');
		$ppc = DB::table('users')->select($select)
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
			->where('tbl_level.kode_satker', $pengajuan->id_satker)
			->whereRaw("SUBSTRING(nama_level,1,6) = 'Analis'")
			->where('users.status', '1')
			->whereNull('users.deleted_at')
			->get();

		$alat = DB::table('tbl_persediaan_alat_dan_mesin')->where('kode_satker', $pengajuan->id_satker)->get();
		$files = DB::table('tbl_file_ujikalibrasi')->where('id_pengajuan', $id_pengajuan)->get();

		//dd($pengajuan->next_urutan);			
		if (!empty($pengajuan->next_urutan)) {
			$next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
				->whereNull('deleted_at')
				->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
				->where('urutan', '>', $pengajuan->next_urutan)
				->where('id_satker', $pengajuan->id_satker)
				->get();
			$obj = $next_step->first();
			//dd($next_step);
		} else {
			///*********		
			if ($pengajuan->kode_uji == 06) {
				$next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
					->whereNull('deleted_at')
					->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
					->where('urutan', '=', 23)
					->get();
				$obj = $next_step->first();
			} else {
				$next_step = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan'))
					->whereNull('deleted_at')
					->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
					->where('urutan', '=', 15)
					->get();
				$obj = $next_step->first();
			}
			///*********
		}

		$total_bayar = DB::table('tbl_uji_parameter')->select(DB::raw('sum(tarif_kriteria_uji) as jml'))->where('id_pengajuan', $id_pengajuan)->first();
		$total_bayar = $total_bayar->jml;

		//dd($obj->urutan);

		$sel = array('tbl_approval.*', 'users.id as id_user', 'users.*');
		if($pengajuan->adendum == 0 || $pengajuan->adendum == 2){
			$next_approver = DB::table('users')
				->selectRaw('users.*,tbl_level.*,users.id as id_user')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $pengajuan->id_satker)
				->where('users.status' ,'=','1')
				->whereRaw("tbl_level.nama_level like '%Kepala Balai%' ")
				//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				->get();
			$next_approver_reject = DB::table('users')
				->selectRaw('users.*,tbl_level.*,users.id as id_user')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $pengajuan->id_satker)
				->where('users.status' ,'=','1')
				->whereRaw("tbl_level.nama_level like '%Kepala Balai%' ")
				//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				->get();
		}elseif ($pengajuan->adendum == 3) {
			$next_approver = DB::table('users')
				->selectRaw('users.*,tbl_level.*,users.id as id_user')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $pengajuan->id_satker)
				->where('users.status' ,'=','1')
				->whereRaw("tbl_level.nama_level like '%Manajer/Pengelola Jasa Teknis%' ")
				//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				->get();
			$next_approver_reject = DB::table('users')
				->selectRaw('users.*,tbl_level.*,users.id as id_user')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $pengajuan->id_satker)
				->where('users.status' ,'=','1')
				->where('users.id', $pengajuan->adendum_penyelia)
				//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				->get();
		}elseif ($pengajuan->adendum == 4) {
			$next_approver = DB::table('users')
				->selectRaw('users.*,tbl_level.*,users.id as id_user')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $pengajuan->id_satker)
				->where('users.status' ,'=','1')
				->whereRaw("tbl_level.nama_level like '%Customer Service%' ")
				//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				->get();
			$next_approver_reject = DB::table('users')
				->selectRaw('users.*,tbl_level.*,users.id as id_user')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $pengajuan->id_satker)
				->where('users.status' ,'=','1')
				->whereRaw("tbl_level.nama_level like '%Kepala Balai%' ")
				//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				->get();
		}else{
			$next_approver = DB::table('users')
				->selectRaw('users.*,tbl_level.*,users.id as id_user')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $pengajuan->id_satker)
				->where('users.status' ,'=','1')
				->where('users.id', $pengajuan->adendum_penyelia)
				//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				->get();
			$next_approver_reject = DB::table('users')
				->selectRaw('users.*,tbl_level.*,users.id as id_user')
				->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
				->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
				->where('tbl_level.id_satker', $pengajuan->id_satker)
				->where('users.status' ,'=','1')
				->whereRaw("tbl_level.nama_level like '%Manajer/Pengelola Jasa Teknis%' ")
				//->leftjoin('users', 'tbl_approval.role_id', '=', 'users.level')
				->get();
		}
			
		// dd($next_approver);

		$urutane = !empty($urut->urutan) ? $urut->urutan : '';
		$sel2 = array('tbl_approval.*', 'users.id as id_user', 'users.*');
		//dd($obj->urutan);

		$next_approver2 = DB::table('tbl_approval')->whereNull('tbl_approval.deleted_at')->where('urutan', $urutane)->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
			//->join('users', 'tbl_approval.role_id', '=', 'users.level')
			->get();
		$stat = $next_approver2->first();
		// dd($next_approver2);
		$penyelia_adendum = DB::table('users')
			->selectRaw('users.*,tbl_level.*,users.id as id_user')
			->join('tbl_role_permissions', 'users.id', '=', 'tbl_role_permissions.user_id')
			->join('tbl_level', 'tbl_level.id', '=', 'tbl_role_permissions.role_id')
			->where('tbl_level.id_satker', $pengajuan->id_satker)
			->whereRaw('substr(tbl_level.nama_level,1,8) = "Penyelia"')
			->get();
		
		$select = array('tbl_jadwalkomite.*', 'tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample','tbl_uji_parameter.id as id_parameter_uji');
		$selected_param = DB::table('tbl_jadwalkomite')
			->select($select)
			->LeftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
			->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan)
			->get();

		$select_adendum = array('tbl_jadwaladendum.*', 'tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample','tbl_uji_parameter.id as id_parameter_uji');
		$selected_param_adendum = DB::table('tbl_jadwaladendum')
			->select($select_adendum)
			->LeftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwaladendum.id_param')
			->where('tbl_jadwaladendum.id_pengajuan', $id_pengajuan)
			->get();	

		$select = array('tbl_uji_sample_adendum.*', 'tbl_laboratorium.nama_lab', 'tbl_laboratorium.kode_lab', 'tbl_laboratorium.id_koorlab');

		$sample_adendum = DB::table('tbl_uji_sample_adendum')->select($select)
			->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample_adendum.id_sample_adendum')
			->leftjoin('tbl_laboratorium', 'tbl_laboratorium.id_lab', '=', 'tbl_uji_sample_adendum.id_lab')
			->groupBy('tbl_uji_sample_adendum.id_sample_adendum')
			->where('tbl_uji_sample_adendum.id_pengajuan', $id_pengajuan)
			->get();
		
		if (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI') {
			//dd('dev');	
			$view = 'pengujian/view_pjt_adendum';

			return view($view, ['pengajuan' => $pengajuan, 'list_bayar' => $list_bayar,'statuse' => $status, 'sample' => $sample,'selected_param_adendum' => $selected_param_adendum, 'pic_ppc' => $pic_ppc, 'ppc' => $ppc, 'jdwl' => $pic_ppc, 'lab' => $lab, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji,'penyelia_adendum' => $penyelia_adendum, 'next_approver_reject' => $next_approver_reject,'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'watermark'=>$watermark,'judul'=>$judul,'tembusan' => $tembusan, 'sample_adendum' => $sample_adendum,'status_adendum' => $status_adendum]);
		} else if (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia') {
			

			$view = 'pengujian/view_koorlab_adendum';
			//dd($pic_ppc);     
			return view($view, ['pengajuan' => $pengajuan, 'list_bayar' => $list_bayar,'pic_ppc' => $pic_ppc,'selected_param' => $selected_param,'selected_param_adendum' => $selected_param_adendum, 'statuse' => $status, 'sample' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'analis' => $analis, 'parameter_uji' => $parameter_uji, 'next_approver_reject' => $next_approver_reject,'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'watermark'=>$watermark,'judul'=>$judul,'tembusan' => $tembusan, 'sample_adendum' => $sample_adendum,'status_adendum' => $status_adendum]);
		} else if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {
				
			$nama_penyelia = DB::table('users')->select('name')->where('id',$pengajuan->adendum_penyelia)->first();
			return view('pengujian/view_kalab_adendum', ['pengajuan' => $pengajuan, 'list_bayar' => $list_bayar,'statuse' => $status, 'pic_ppc' => $pic_ppc, 'selected_param_adendum' => $selected_param_adendum,'list_ppc' => $list_ppc, 'ppc' => $ppc, 'pic_ppc' => $pic_ppc, 'idjadwal' => $idjadwal, 'lab' => $lab, 'alat' => $alat, 'sample' => $sample, 'sample2' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver_reject' => $next_approver_reject,'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'nama_penyelia' => $nama_penyelia->name,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'watermark'=>$watermark,'judul'=>$judul,'tembusan' => $tembusan, 'sample_adendum' => $sample_adendum,'status_adendum' => $status_adendum]);
		} else if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium') {
			$nama_penyelia = DB::table('users')->select('name')->where('id',$pengajuan->adendum_penyelia)->first();
			return view('pengujian/view_cs_adendum', ['pengajuan' => $pengajuan,'list_bayar' => $list_bayar, 'statuse' => $status, 'pic_ppc' => $pic_ppc, 'list_ppc' => $list_ppc, 'ppc' => $ppc, 'pic_ppc' => $pic_ppc, 'idjadwal' => $idjadwal, 'lab' => $lab, 'alat' => $alat, 'sample' => $sample, 'sample2' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver_reject' => $next_approver_reject,'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'nama_penyelia' => $nama_penyelia->name,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'watermark'=>$watermark,'judul'=>$judul,'tembusan' => $tembusan,'status_adendum' => $status_adendum, 'sample_adendum' => $sample_adendum]);
		} else {
			//dd('01');	
			return view('view_pengajuan', ['pengajuan' => $pengajuan, 'list_bayar' => $list_bayar,'statuse' => $status, 'sample' => $sample, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver_reject' => $next_approver_reject,'next_approver' => $next_approver, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'status_adendum' => $status_adendum]);
		}
	}


	public function download($file_name='', $nama_file='') {
		$file_path = public_path('files/'.$file_name);
		return response()->download($file_path,$nama_file);
	}

	public function jns_uji(){
		//dd(Session::get('_AKSES'));
		 $level = Session::get('_LEVEL_NAME');
		 $akses = Session::get('_AKSES');
		 $satker = Session::get('_KODESATKER');

		 $kondisi = ['tbl_jns_uji.deleted_at' => null, 'tbl_jns_uji.id_satker' => $satker];
		 $kondisi2 = ['tbl_satuankerja.deleted_at' => null, 'tbl_satuankerja.id_satker' => $satker];
		 // if(Session::get('_JNSUJI') > 0){
			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
			{
	     	$select		= array('tbl_jns_uji.*','tbl_satuankerja.*');
			$jns_uji 	= DB::table('tbl_jns_uji')->select($select)->where($kondisi)->leftJoin('tbl_satuankerja', 'tbl_jns_uji.id_satker', '=', 'tbl_satuankerja.id_satker')->get();
            $satker 	= DB::table('tbl_satuankerja')->where($kondisi2)->get();
			
			return view('jns_uji2',['jns_uji' => $jns_uji,'satker' => $satker]);
			}
			elseif(Session::get('_LEVEL_NAME') == 'Admin')
			{
			$select	= array('tbl_jns_uji.*','tbl_satuankerja.*');
			$jns_uji 	= DB::table('tbl_jns_uji')->select($select)->where('tbl_jns_uji.deleted_at')->leftJoin('tbl_satuankerja', 'tbl_jns_uji.id_satker', '=', 'tbl_satuankerja.id_satker')->get();
			$satker 	= DB::table('tbl_satuankerja')->where('deleted_at', null)->get();
            return view('jns_uji',['jns_uji' => $jns_uji,'satker' => $satker]);	
			}	
			else
			{
            return abort(401);
			}
    }
  	public function simpan(Request $request){
	    $id_uji = !empty($request->id_uji) ? (int)$request->id_uji : 0;
		$jns_uji = !empty($request->jns_uji) ? $request->jns_uji : '';
		$kode_uji = !empty($request->kode_uji) ? $request->kode_uji : '';
		$id_satker = !empty($request->id_satker) ? $request->id_satker : '';
		$Jenis_tarif = !empty($request->Jenis_tarif) ? $request->Jenis_tarif : '';
		$save = '';
		$data = array();
		$data = array(
			'jns_pengujian'		=> $jns_uji,
			'kode_uji'		=> $kode_uji,
			'id_satker'		=> $id_satker,
			'jns_tarif' => $Jenis_tarif
		);
		if($id_uji > 0){
			DB::table('tbl_jns_uji')->where('id_pengujian',$id_uji)->update($data);
			$save = $id_uji;
		}else{
			$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id);
			$save = DB::table('tbl_jns_uji')->insert($data);
		}
		echo $save;
	}
	
   	public function storetarget(Request $request){
	    $id_uji = !empty($request->id_uji) ? (int)$request->id_uji : 0;
		$jns_uji = !empty($request->jns_uji) ? $request->jns_uji : '';
		$kode_uji = !empty($request->kode_uji) ? $request->kode_uji : '';
		$id_satker = !empty($request->id_satker) ? $request->id_satker : '';
		$target = !empty($request->target) ? $request->target : '';
		$target_external = !empty($request->target_external) ? $request->target_external : '';
		$tahun = !empty($request->tahun) ? $request->tahun : '';
		$save = '';
		$data = array();

		$vendor = DB::table('tbl_jns_uji_target')->where('id_pengujian',$id_uji)->where('tahun',$tahun)->first();
		
		$cek = '0';
		if($vendor === null){
			$data = array(
				'id_pengujian' => $id_uji,
				'target'		=> $target,		
				'target_external'		=> $target_external,
				'tahun' => $tahun	
			);
			$cek = DB::table('tbl_jns_uji_target')->insert($data);  
		}else{
			$data = array(
				'target'		=> $target,		
				'target_external'		=> $target_external
			);
			$cek = DB::table('tbl_jns_uji_target')->where('id_pengujian',$id_uji)->where('tahun',$tahun)->update($data);
		}
		
		return $cek.'';
		
	}
	
	public function listtarget($id){
		$data['data'] = DB::table('tbl_jns_uji_target')->select('tahun','target','target_external')->where('id_pengujian',$id)->get();

		return $data;
	}

	public function send_mail($subjek,$note,$email_to){
		     Log::info($email_to);
			$data = array('email'=>$email_to, 'pesan'=>$note,'subjek'=>$subjek);

			// Mail::send('mail/isiemail', $data, function( $message ) use ($data)
			// {
				// $message->to($data['email'])->from(env('MAIL_USERNAME','webmail@thebravylab.com'))->subject( 'Welcome!' );
			// });
    }
	public function del2(Request $request){
		$id_pengajuan = !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$delete = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan',$id_pengajuan)->delete();
		echo $delete;
	}
	
	public function del(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_jns_uji')->where('id_pengujian',$id_user)->update($data);
	}

	public function approval($id=0){	
			$user_id = Auth::user()->id;
			$level = Session::get('_LEVEL_NAME');
			$role_id = Session::get('_ROLEID');
			$idsatker = Session::get('_ID_SATKER');
			$akses = Session::get('_AKSES');	
		    $level = '';
		    $approval = '';
			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
			{
				$satker_approval = DB::table('tbl_approval')->select('id_satker')->where('id_approval', $id)->first();
				$select = array('tbl_approval.*','tbl_level.nama_level');
				$approval = DB::table('tbl_approval')->select($select)->where([['tbl_approval.deleted_at', null],['tbl_approval.id_jns_uji', $id],])->join('tbl_level', 'tbl_approval.role_id', '=', 'tbl_level.id')->orderBy('urutan', 'ASC')->get();

				$jns_uji = DB::table('tbl_jns_uji')->where([['deleted_at', null],['id_pengujian', $id],])->first();

				$level = DB::table('tbl_level')->where('id_satker',$jns_uji->id_satker)->where('tbl_level.deleted_at', null)->orWhere('id','16')->get();
				$satker = DB::table('tbl_satuankerja')->where('deleted_at', null)->get();
			
			return view('approval2',['level' => $level,'approval'=>$approval,'jns_uji'=>$jns_uji, 'satker'=>$satker]);
			}
			elseif(Session::get('_LEVEL_NAME') == 'Admin')
			{
				$satker_approval = DB::table('tbl_approval')->select('id_satker')->where('id_approval', $id)->first();
				$select = array('tbl_approval.*','tbl_level.nama_level');
				$approval = DB::table('tbl_approval')->select($select)->where([['tbl_approval.deleted_at', null],['tbl_approval.id_jns_uji', $id],])->join('tbl_level', 'tbl_approval.role_id', '=', 'tbl_level.id')->orderBy('urutan', 'ASC')->get();

				$jns_uji = DB::table('tbl_jns_uji')->where([['deleted_at', null],['id_pengujian', $id],])->first();

				$level = DB::table('tbl_level')->where('id_satker',$jns_uji->id_satker)->where('tbl_level.deleted_at', null)->orWhere('id','16')->get();
				$satker = DB::table('tbl_satuankerja')->where('deleted_at', null)->get();
				
            return view('approval',['level' => $level,'approval'=>$approval,'jns_uji'=>$jns_uji, 'satker'=>$satker]);
			
			}	
			else
			{
            return abort(401);
			}	
    }
    public function simpan_appr(Request $request){
		$id_appr 	= !empty($request->id_appr) ? (int)$request->id_appr : 0;
		$id_jns_uji = !empty($request->id_jns_uji) ? (int)$request->id_jns_uji : 0;
		$level 		= !empty($request->level) ? (int)$request->level : 0;
		$urutan 	= !empty($request->urutan) ? (int)$request->urutan : 0;

		$aktivitas 	= !empty($request->aktivitas) ? $request->aktivitas : 0;
		$waktu 	= !empty($request->waktu) ? $request->waktu : 0;
		$output 	= !empty($request->output) ? $request->output : 0;
		$kelengkapan 	= !empty($request->kelengkapan) ? $request->kelengkapan : 0;
		$sample 	= !empty($request->sample) ? $request->sample : 0;
		$lhu 	= !empty($request->lhu) ? $request->lhu : 0;
		$bayar 	= !empty($request->bayar) ? $request->bayar : 0;
		$upload 	= !empty($request->upload) ? $request->upload : 0;
		$ba 	= !empty($request->ba) ? $request->ba : 0;
		$survey 	= !empty($request->survey) ? $request->survey : 0;
		$lhusimpul 	= !empty($request->lhusimpul) ? $request->lhusimpul : 0;

		$satker 	= DB::table('tbl_level')->whereNull('deleted_at')->where('id', $level)->first();
		//dd($satker);
		$save = '';
		$data = array();
		$cek_urutan = DB::table('tbl_approval')
			->where('deleted_at', '=', null)
			->where('id_jns_uji', '=', $id_jns_uji)
			->where('urutan', '=', $urutan)
			->where('id_satker', '=', $satker->id_satker)
			->first();
		$_id_approval = !empty($cek_urutan) ? $cek_urutan->id_approval : 0;

		$data = array(
			'id_jns_uji'	=> $id_jns_uji,
			'role_id'		=> $level,
			'aktivitas'		=> $aktivitas,
			'waktu'		=> $waktu,
			'output'		=> $output,
			'id_satker'		=> $satker->id_satker,
			'kelengkapan'		=> $kelengkapan,
			'sample'		=> $sample,
			'lhu'		=> $lhu,
			'bayar'		=> $bayar,
			'upload'	=> $upload,
			'ba'		=> $ba,
			'lhusimpul'		=> $lhusimpul,
			'survey'	=> $survey,
		);
		if($id_appr > 0){
			DB::table('tbl_approval')->where('id_approval',$id_appr)->update($data);
			$save = $id_appr;
		}else{
				$data += array('created_at' => date('Y-m-d H:i:s'),'created_by' => Auth::user()->id,'urutan' => $urutan);
				$save = DB::table('tbl_approval')->insert($data);
		}
		echo $save;
	}
	public function simpan_appr2(Request $request){
		$id_appr 	= !empty($request->id_appr) ? (int)$request->id_appr : 0;
		$id_jns_uji = !empty($request->id_jns_uji) ? (int)$request->id_jns_uji : 0;
		$level 		= !empty($request->level) ? (int)$request->level : 0;
		$urutan 	= !empty($request->urutan) ? (int)$request->urutan : 0;		
		$satker 	= DB::table('tbl_level')->whereNull('deleted_at')->where('id', $level)->first();
		$waktu 	= !empty($request->waktu) ? $request->waktu : 0;
		
		$save = '';
		$data = array();
		$cek_urutan = DB::table('tbl_approval')
			->where('deleted_at', '=', null)
			->where('id_jns_uji', '=', $id_jns_uji)
			->where('urutan', '=', $urutan)
			->where('id_satker', '=', $satker->id_satker)
			->first();
		$_id_approval = !empty($cek_urutan) ? $cek_urutan->id_approval : 0;

		$data = array(
			'id_jns_uji'	=> $id_jns_uji,			
			'waktu'		=> $waktu,			
		);
		if($id_appr > 0){
			DB::table('tbl_approval')->where('id_approval',$id_appr)->update($data);
			$save = $id_appr;
		}
		echo $save;
	}

	public function del_appr(Request $request){
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_approval')->where('id_approval',$id_user)->update($data);
	}
	public function upd_status(Request $request){
		$id_pengajuan 		= !empty($request->id) ? (int)$request->id : 0;
		$id_user 	 		= !empty($request->id_kontak_pengusul) ? $request->id_kontak_pengusul : '';
		$id_jenis_pengujian = !empty($request->id_jenis_pengujian) ? (int)$request->id_jenis_pengujian : 0;
		$status 			= !empty($request->nilai) ? (int)$request->nilai : 0;
		$urutan 			= !empty($request->urutan) ? (int)$request->urutan : 0;
		$role_id 			= !empty($request->role) ? (int)$request->role : 0;
		$id_satker 			= !empty($request->id_satker)? (int)$request->id_satker : 0;
		$notes	 			= !empty($request->note) ? $request->note : '';
		$lhunotes	 		= !empty($request->lhunote) ? $request->lhunote : '';
		$kesimpulan	 		= !empty($request->kesimpulan) ? $request->kesimpulan : '';
		$lhu	 		    = !empty($request->lhu) ? $request->lhu : 0;

		$jml_approver		= !empty($request->jml_approver) ? $request->jml_approver : '';
		$tgl 				= date('Y-m-d H:i:s');
		$req 				= $request->all();
		$count_nextappr		= !empty($req['approver'])? count($req['approver']):0;

		$approval 			= '';
		$dt_updt			= array();
		$dt_inbx 			= array();
		$diff				= 0;		

		

		$current_urutan = $urutan;		//next
		$next = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan,aktivitas'))->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','>', $urutan]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->get();
		$select = array('tbl_uji_kalibrasi.*','tbl_jns_uji.jns_pengujian');
		
		$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->selectRaw("tbl_uji_kalibrasi.created_at as created_at_kalibrasi")->where('id_pengajuan', $id_pengajuan)->leftJoin('tbl_jns_uji', 'tbl_uji_kalibrasi.id_jenis_pengujian', '=', 'tbl_jns_uji.id_pengujian')->first();
		$id_pelanggan 	= $pengajuan->id_kontak_pengusul;
		$jnsPengajuan = DB::table('tbl_jns_uji')->select('jns_pengujian', 'id_pengujian')->where('id_pengujian', $id_jenis_pengujian)->first();
		$jenisPengajuanName = $jnsPengajuan->jns_pengujian;
		$email = DB::table('tbl_pelanggan')->select(DB::raw('emails'))->where('id_pelanggan', $id_pelanggan )->get()->first();
		$email_to = $email->emails;
		
		if($count_nextappr == 0 && $status != 2 && $next[0]->urutan != null){
			return redirect('DataPengajuan/view/'.$id_pengajuan);
		}

		// DB::beginTransaction();
		// try {

			if($status > 2){
				if($status == 4){
					if($current_urutan > 0 && $jml_approver == 1){
		
						$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
						if($lhu == 1) {
							Log::info('LHU Simpul');
							$dt_updt = array('status' => !empty($next[0]->urutan)? 3:4, 'next_urutan' => !empty($next[0]->urutan)? (int)$next[0]->urutan + (int)1:0, 'jml_approver'=>$count_nextappr, 'status_by'=> Auth::user()->id,'lhunote'=> $lhunotes,'lhu_simpul'=> $kesimpulan);
							$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
						}else{
							
							$dt_updt = array('status' => !empty($next[0]->urutan)? 3:4, 'next_urutan' => !empty($next[0]->urutan)? (int)$next[0]->urutan + (int)1:0, 'jml_approver'=>$count_nextappr, 'status_by'=> Auth::user()->id);
							$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							
						}
					}else if ($current_urutan > 0 && $jml_approver > 1){
		
						$inbox = DB::table('tbl_inbox')->select(DB::raw('count(status) as approve'))->where('id_pengajuan', $id_pengajuan)->where('urutan',$urutan)->where('status', 3)->get();
						$cinbox = DB::table('tbl_inbox')->select(DB::raw('count(status) as approve'))->where('id_pengajuan', $id_pengajuan)->where('urutan',$urutan)->where('status', 1)->get();
						$diff = $jml_approver - $inbox[0]->approve;
		
		
						if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator') {
							if ($cinbox[0]->approve == 1) {
								$dt_updt = array('status' => 3, 'status_by'=>Auth::user()->id, 'next_urutan' => (int)$next[0]->urutan + (int)1,'jml_approver'=>$count_nextappr);
								$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
								$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							}
							else
							{
								$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
							}
						}
						else
						{
		
							if ($diff == 1) {
								$dt_updt = array('status' => 3, 'status_by'=>Auth::user()->id, 'next_urutan' => (int)$next[0]->urutan + (int)1,'jml_approver'=>$count_nextappr);
								$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
							}elseif($diff > 1){
								$dt_updt = array('status' => 3, 'next_urutan' => (int)$next[0]->urutan + (int)1,'jml_approver'=>$count_nextappr);
								$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
											//Log::info('S5');
							}
							if($lhu == 1) {
								Log::info('LHU Simpul 2');
								$dt_updt = array('status' => !empty($next[0]->urutan)? 3:4, 'next_urutan' => !empty($next[0]->urutan)? (int)$next[0]->urutan + (int)1:0, 'jml_approver'=>$count_nextappr, 'status_by'=> Auth::user()->id,'lhunote'=> $lhunotes,'lhu_simpul'=> $kesimpulan);
								$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							}else{
								Log::info('LHU Simpul 3');
								$dt_updt = array('status' => !empty($next[0]->urutan)? 3:4, 'next_urutan' => !empty($next[0]->urutan)? $next[0]->urutan:0, 'jml_approver'=>$count_nextappr, 'status_by'=> Auth::user()->id);
								$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							}
						}
		
					}else{
								//harusnya ke sini terakhir
						$dt_updt = array('status' => 4, 'next_urutan' => 0, 'next_role' => 0, 'status_dashboard' => 0);
						$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					}
				}else{
					if($current_urutan > 0 && $jml_approver == 1){
		
						$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
						if($lhu == 1) {
							Log::info('LHU Simpul');
							$dt_updt = array('status' => !empty($next[0]->urutan)? 3:4, 'next_urutan' => !empty($next[0]->urutan)? $next[0]->urutan:0, 'jml_approver'=>$count_nextappr, 'status_by'=> Auth::user()->id,'lhunote'=> $lhunotes,'lhu_simpul'=> $kesimpulan);
							$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
						}
						else
						{
							
							$dt_updt = array('status' => !empty($next[0]->urutan)? 3:4, 'next_urutan' => !empty($next[0]->urutan)? $next[0]->urutan:0, 'jml_approver'=>$count_nextappr, 'status_by'=> Auth::user()->id);
							$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							
						}
					}else if ($current_urutan > 0 && $jml_approver > 1){
		
						$inbox = DB::table('tbl_inbox')->select(DB::raw('count(status) as approve'))->where('id_pengajuan', $id_pengajuan)->where('urutan',$urutan)->where('status', 3)->get();
						$cinbox = DB::table('tbl_inbox')->select(DB::raw('count(status) as approve'))->where('id_pengajuan', $id_pengajuan)->where('urutan',$urutan)->where('status', 1)->get();
						$diff = $jml_approver - $inbox[0]->approve;
		
		
						if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor'  || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator') {
							if ($cinbox[0]->approve == 1) {
								$dt_updt = array('status' => 3, 'status_by'=>Auth::user()->id, 'next_urutan' => $next[0]->urutan,'jml_approver'=>$count_nextappr);
								$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
								$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							}
							else
							{
								$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
							}
						}else{
		
							if ($diff == 1) {
								$dt_updt = array('status' => 3, 'status_by'=>Auth::user()->id, 'next_urutan' => $next[0]->urutan,'jml_approver'=>$count_nextappr);
								$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
							}elseif($diff > 1){
								$dt_updt = array('status' => 3, 'next_urutan' => $next[0]->urutan,'jml_approver'=>$count_nextappr);
								$dt_inbx = array('status' => 3,'updated_at'=>$tgl);
											//Log::info('S5');
							}

							if($lhu == 1) {
								Log::info('LHU Simpul 2');
								$dt_updt = array('status' => !empty($next[0]->urutan)? 3:4, 'next_urutan' => !empty($next[0]->urutan)? $next[0]->urutan:0, 'jml_approver'=>$count_nextappr, 'status_by'=> Auth::user()->id,'lhunote'=> $lhunotes,'lhu_simpul'=> $kesimpulan);
								$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							}else{
								Log::info('LHU Simpul 3');
								$dt_updt = array('status' => !empty($next[0]->urutan)? 3:4, 'next_urutan' => !empty($next[0]->urutan)? $next[0]->urutan:0, 'jml_approver'=>$count_nextappr, 'status_by'=> Auth::user()->id);
								$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							}
						}
		
					}else{
								//harusnya ke sini terakhir
						$dt_updt = array('status' => 4, 'next_urutan' => 0, 'next_role' => 0);
						$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					}				
				}
			}

			//update reject
			if($status == 2){
				if ($urutan > 1) {
					//Log::info('uji 1');
					$select = array(DB::raw('max(urutan) as urutan,role_id'));
					$back_approval	= DB::table('tbl_history_pengajuan')
					->select(DB::raw('max(urutan) as urutan'))
					->where('id_pengajuan', $id_pengajuan)
					->where('urutan', '<', $urutan)
					->orderBy('urutan', 'DESC')
					->groupBy('id_pengajuan')
					->first();
					$urutan_mundur 	=!empty($back_approval->urutan)? $back_approval->urutan : 0;
				}else{
					Log::info('uji 2');
					$urutan_mundur 	= 0; //$urutan;
				}

				//Log::info('uji 3');
				$jml_app = DB::table('tbl_inbox')->select(DB::raw('count(id) as count'))
				->where('id_pengajuan', $id_pengajuan)
				->where('urutan', $urutan_mundur)
				->get();
				$jml_app = $jml_app[0]->count;

				$dt_updt = array('status' => 2, 'next_urutan' => $urutan_mundur,'updated_at' => $tgl, 'status_by'=>Auth::user()->id,'jml_approver'=>$jml_app);
				$dt_inbx = array('status' => 1,'updated_at'=>$tgl);

				$dt_in = array('st' => 0,'updated_by'=>Null,'hasil_analisa'=>Null);

				DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('urutan', $urutan)->delete();


				//update wf untuk approver sebelum

				$inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)
				->where('urutan', $urutan_mundur)
				->where('st', 0)
				->update($dt_inbx);

				$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);

				if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator') {
				DB::table('tbl_uji_parameter')->where('id_pengajuan', $id_pengajuan)->update($dt_in);
				}

			}

			if($status == 4){
				$nilai = 3;
			}else{
				$nilai = $status;
			}

			//array data untuk tabel history
			$data = array(
				'id_pengajuan'	=> $id_pengajuan,
				'urutan'		=> $urutan,
				'status'		=> $nilai,
				'status_by'		=> Auth::user()->id,
				'notes'			=> $notes,
				'created_at'	=> $tgl,
				'role_id'		=> Session::get('_ROLEID')
			);
			$history 	= DB::table('tbl_history_pengajuan')->insert($data);
			if($status == 3){
				$subjek = "Approve";
			}else {
				$subjek = "Reject"; 
			}

			//$this->send_mail($subjek,$notes,$email_to);
			// $userNotify = DB::table('users')
			// 	->where('email', $email_to)
			// 	->first();

			// NotificationMessage::create([
			// 	'user_id' => $userNotify->id,
			// 	'no_order' => $id_pengajuan,
			// 	'pesan' => 'Informasi Approval',
			// 	'note' => $notes,
			// 	'status' => strtolower($subjek),
			// 	'category' => 'app'
			// ]);
			// event(new \App\Events\NotificationMessage('Informasi Approval', $userNotify->id));

			//update workflow untuk current approver
			if ((substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator')  && $status == 3) {

				#update inbox untuk approve
				$inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('approval_by', Auth::user()->id)->update($dt_inbx);


			}
			else if ((substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium') && ($status == 3 || $status == 4) ) {

				#update inbox untuk approve
				$inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->update($dt_inbx);

			}
			else
			{
				if($status == 3 || $status == 4){
					$inbox_upd = DB::table('tbl_inbox')->where('id_pengajuan', $id_pengajuan)->where('role', Session::get('_ROLEID'))->update($dt_inbx);
				}
			}

			// --- Nomor Internal ---
			$tgl_order = date("Y-m-d",strtotime($pengajuan->created_at_kalibrasi));	 
			$bln = date("m",strtotime($pengajuan->created_at_kalibrasi));  
			$tgl_no_internal = date("d",strtotime($pengajuan->created_at_kalibrasi));  
			$increment = substr($pengajuan->no_berita_acara,14);	
			  
			$kode_ba = DB::table('tbl_uji_kalibrasi')
				->selectRaw("id_pengajuan, DATE_FORMAT(created_at, '%Y-%m-%d') as created")
				->whereRaw("DATE_FORMAT(created_at, '%Y-%m-%d') = '$tgl_order'")                        
				->groupBy('id_pengajuan',DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"))
				->orderBy("id_pengajuan", "asc")
				->get();
					
			$ids = array_column(json_decode(json_encode($kode_ba)), 'id_pengajuan');
			$index = array_search($pengajuan->id_pengajuan, $ids);

			$kode_ba_parse = $index + 1;
			$pjg = strlen($kode_ba_parse);

			if ($pjg == 1) {
			$inc = "000" . $kode_ba_parse;
			} else if ($pjg == 2) {
			$inc = "00" . $kode_ba_parse;
			} else if ($pjg == 3) {
			$inc = "0" . $kode_ba_parse;
			} else {
			$inc = $kode_ba_parse;
			}

			$tanpa_increment_ba = substr($pengajuan->no_berita_acara,0,14);		   
			$tanpa_huruf_depan = substr($tanpa_increment_ba,2);		   	

			// Nomor internal final
			$nomor_final_internal = '';
			if (!empty($pengajuan->no_berita_acara)) {
				$nomor_final_internal = "IN".$tanpa_huruf_depan.$bln.$tgl_no_internal.$inc;	
			}
			// ----------------------

			$nextApprovalActivity = DB::table('tbl_approval')->select(DB::raw('min(urutan) as urutan, aktivitas'))->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','=', $urutan + 1]])->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')->first();
			if ($status > 1) {
				//workflow inbox untuk next approver
				if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 21) == 'Verifikator/Validator') {

					if ($jml_approver > 1) { //cek jika urutan saat ini approver >
						if ($diff > 0) {
							if (isset($req['approver'])) {
								if ($cinbox[0]->approve == 1) {
									// Log::info('approve sarwo 2');
									foreach ($req['approver'] as $key => $value) {
										$_role 			= 0;
										$val 			= explode('Þ', $value);
										$data_inbox 	= array(
										'id_pengajuan'	=> $id_pengajuan,
										'approval_by' 	=> (int)$val[0],
										'role' 			=> (int)$val[3],
										'status' 		=> 1,
										'urutan' 		=> (int)$val[2],
										'created_at'	=> $tgl );

										$cek_inbox = DB::table('tbl_inbox')
											->select('id')
											->where('id_pengajuan', $id_pengajuan)
											->where('approval_by', $val[0])
											->where('role', $val[3])
											->where('status', 1)
											->where('urutan', $val[2])
											->get();
										if(count($cek_inbox) == 0){
											$inbox = DB::table('tbl_inbox')->insert($data_inbox);
										}

										$nama_level = DB::table('tbl_level')->select('nama_level')->where('id', $val[3])->first();

										// $inbox = DB::table('tbl_inbox')->insert($data_inbox);

										if(substr($nama_level->nama_level, 0, 8) == 'Penyelia' || 
											substr($nama_level->nama_level, 0, 30) == 'Manajer/Pengelola Laboratorium' || 
											substr($nama_level->nama_level, 0, 6) == 'Analis' || 
											substr($nama_level->nama_level, 0, 7) == 'Auditor' || 
											substr($nama_level->nama_level, 0, 11) == 'Tim Penilai' || 
											substr($nama_level->nama_level, 0, 12) == 'Lead Auditor' || 
											substr($nama_level->nama_level, 0, 21) == 'Verifikator/Validator'){
											$toNotif = " no " . $nomor_final_internal;
										}else if(substr($nama_level->nama_level, 0, 16) == 'Customer Service' ||
												substr($nama_level->nama_level, 0, 12) == 'CS Pelatihan' ||
												substr($nama_level->nama_level, 0, 9) == 'Bendahara' ||
												substr($nama_level->nama_level, 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
												substr($nama_level->nama_level, 0, 3) == 'PJI'){
											$toNotif = " no " . $pengajuan->no_berita_acara ." / " . $nomor_final_internal;
										}else{
											$toNotif = " no " . $pengajuan->no_berita_acara;
										}
										if($pengajuan->no_berita_acara == null){
											$toNotif = " " . $pengajuan->nama_kontak_pengusul;
										}
										$notifMessage = 'Informasi dengan' . $toNotif . ' akan ' . $nextApprovalActivity->aktivitas;
										NotificationMessage::create([
											'user_id' => $val[0],
											'no_order' => $id_pengajuan,
											'pesan' => $notifMessage,
											'note' => $notes,
											'status' => strtolower($subjek),
											'category' => 'app',
											'module' => $jenisPengajuanName
										]);

										// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
										(new NatsService())->publish('notifications.'. $val[0], $notifMessage);
									}
								}
							}
						}
					}
					else{

						if (isset($req['approver'])) {

							//Log::info('approve sarwo 3');
							foreach ($req['approver'] as $key => $value) {
								$_role 			= 0;
								$val 			= explode('Þ', $value);
								$data_inbox 	= array(
								'id_pengajuan'	=> $id_pengajuan,
								'approval_by' 	=> (int)$val[0],
								'role' 			=> (int)$val[3],
								'status' 		=> 1,
								'urutan' 		=> (int)$val[2],
								'created_at'	=> $tgl );
								
								$cek_inbox = DB::table('tbl_inbox')
											->select('id')
											->where('id_pengajuan', $id_pengajuan)
											->where('approval_by', $val[0])
											->where('role', $val[3])
											->where('status', 1)
											->where('urutan', $val[2])
											->get();
								if(count($cek_inbox) == 0){
									$inbox = DB::table('tbl_inbox')->insert($data_inbox);
								}

								$nama_level = DB::table('tbl_level')->select('nama_level')->where('id', $val[3])->first();

								// $inbox = DB::table('tbl_inbox')->insert($data_inbox);
								if(substr($nama_level->nama_level, 0, 8) == 'Penyelia' || 
									substr($nama_level->nama_level, 0, 30) == 'Manajer/Pengelola Laboratorium' || 
									substr($nama_level->nama_level, 0, 6) == 'Analis' || 
									substr($nama_level->nama_level, 0, 7) == 'Auditor' || 
									substr($nama_level->nama_level, 0, 11) == 'Tim Penilai' || 
									substr($nama_level->nama_level, 0, 12) == 'Lead Auditor' || 
									substr($nama_level->nama_level, 0, 21) == 'Verifikator/Validator'){
									$toNotif = " no " . $nomor_final_internal;
								}else if(substr($nama_level->nama_level, 0, 16) == 'Customer Service' ||
										substr($nama_level->nama_level, 0, 12) == 'CS Pelatihan' ||
										substr($nama_level->nama_level, 0, 9) == 'Bendahara' ||
										substr($nama_level->nama_level, 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
										substr($nama_level->nama_level, 0, 3) == 'PJI'){
									$toNotif = " no " . $pengajuan->no_berita_acara ." / " . $nomor_final_internal;
								}else{
									$toNotif = " no " . $pengajuan->no_berita_acara;
								}
								if($pengajuan->no_berita_acara == null){
									$toNotif = " " . $pengajuan->nama_kontak_pengusul;
								}
								$notifMessage = 'Informasi dengan' . $toNotif . ' akan ' . $nextApprovalActivity->aktivitas;
								NotificationMessage::create([
									'user_id' => $val[0],
									'no_order' => $id_pengajuan,
									'pesan' => $notifMessage,
									'note' => $notes,
									'status' => strtolower($subjek),
									'category' => 'app',
									'module' => $jenisPengajuanName
								]);

								// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
								(new NatsService())->publish('notifications.'. $val[0], $notifMessage);
							}
						}
					}
					Log::info('end analis');
				}
				else
				{
					if ($jml_approver > 1) {

						if ($diff > 0) {
							if (isset($req['approver'])) {
								foreach ($req['approver'] as $key => $value) {
									$_role 			= 0;
									$val 			= explode('Þ', $value);
									$data_inbox 	= array(
									'id_pengajuan'	=> $id_pengajuan,
									'approval_by' 	=> (int)$val[0],
									'role' 			=> (int)$val[3],
									'status' 		=> 1,
									'urutan' 		=> (int)$val[2],
									'created_at'	=> $tgl );

									$cek_inbox = DB::table('tbl_inbox')
											->select('id')
											->where('id_pengajuan', $id_pengajuan)
											->where('approval_by', $val[0])
											->where('role', $val[3])
											->where('status', 1)
											->where('urutan', $val[2])
											->get();
									if(count($cek_inbox) == 0){
										$inbox = DB::table('tbl_inbox')->insert($data_inbox);
									}
									

									$nama_level = DB::table('tbl_level')->select('nama_level')->where('id', $val[3])->first();

									// $inbox = DB::table('tbl_inbox')->insert($data_inbox);
									if(substr($nama_level->nama_level, 0, 8) == 'Penyelia' || 
										substr($nama_level->nama_level, 0, 30) == 'Manajer/Pengelola Laboratorium' || 
										substr($nama_level->nama_level, 0, 6) == 'Analis' || 
										substr($nama_level->nama_level, 0, 7) == 'Auditor' || 
										substr($nama_level->nama_level, 0, 11) == 'Tim Penilai' || 
										substr($nama_level->nama_level, 0, 12) == 'Lead Auditor' || 
										substr($nama_level->nama_level, 0, 21) == 'Verifikator/Validator'){
										$toNotif = " no " . $nomor_final_internal;
									}else if(substr($nama_level->nama_level, 0, 16) == 'Customer Service' ||
											substr($nama_level->nama_level, 0, 12) == 'CS Pelatihan' ||
											substr($nama_level->nama_level, 0, 9) == 'Bendahara' ||
											substr($nama_level->nama_level, 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
											substr($nama_level->nama_level, 0, 3) == 'PJI'){
										$toNotif = " no " . $pengajuan->no_berita_acara ." / " . $nomor_final_internal;
									}else{
										$toNotif = " no " . $pengajuan->no_berita_acara;
									}
									if($pengajuan->no_berita_acara == null){
										$toNotif = " " . $pengajuan->nama_kontak_pengusul;
									}
									$notifMessage = 'Informasi dengan' . $toNotif . ' akan ' . $nextApprovalActivity->aktivitas;
									NotificationMessage::create([
											'user_id' => $val[0],
											'no_order' => $id_pengajuan,
											'pesan' => $notifMessage,
											'note' => $notes,
											'status' => strtolower($subjek),
											'category' => 'app',
											'module' => $jenisPengajuanName
										]);

									// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
									(new NatsService())->publish('notifications.'. $val[0], $notifMessage);

								}

								//$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
							}
						}

					}else{
						if (isset($req['approver'])) {
							if($status == 4){
								foreach ($req['approver'] as $key => $value) {
									$_role 			= 0;
									$val 			= explode('Þ', $value);
									$data_inbox 	= array(
									'id_pengajuan'	=> $id_pengajuan,
									'approval_by' 	=> (int)$val[0],
									'role' 			=> (int)$val[3],
									'status' 		=> 1,
									'urutan' 		=> (int)$val[2],
									'created_at'	=> $tgl );
		
									$cek_inbox = DB::table('tbl_inbox')
											->select('id')
											->where('id_pengajuan', $id_pengajuan)
											->where('approval_by', $val[0])
											->where('role', $val[3])
											->where('status', 1)
											->where('urutan', $val[2])
											->get();
									if(count($cek_inbox) == 0){
										$inbox = DB::table('tbl_inbox')->insert($data_inbox);
									}

									$nama_level = DB::table('tbl_level')->select('nama_level')->where('id', $val[3])->first();

									// $inbox = DB::table('tbl_inbox')->insert($data_inbox);
									if(substr($nama_level->nama_level, 0, 8) == 'Penyelia' || 
										substr($nama_level->nama_level, 0, 30) == 'Manajer/Pengelola Laboratorium' || 
										substr($nama_level->nama_level, 0, 6) == 'Analis' || 
										substr($nama_level->nama_level, 0, 7) == 'Auditor' || 
										substr($nama_level->nama_level, 0, 11) == 'Tim Penilai' || 
										substr($nama_level->nama_level, 0, 12) == 'Lead Auditor' || 
										substr($nama_level->nama_level, 0, 21) == 'Verifikator/Validator'){
										$toNotif = " no " . $nomor_final_internal;
									}else if(substr($nama_level->nama_level, 0, 16) == 'Customer Service' ||
											substr($nama_level->nama_level, 0, 12) == 'CS Pelatihan' ||
											substr($nama_level->nama_level, 0, 9) == 'Bendahara' ||
											substr($nama_level->nama_level, 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
											substr($nama_level->nama_level, 0, 3) == 'PJI'){
										$toNotif = " no " . $pengajuan->no_berita_acara ." / " . $nomor_final_internal;
									}else{
										$toNotif = " no " . $pengajuan->no_berita_acara;
									}
									if($pengajuan->no_berita_acara == null){
										$toNotif = " " . $pengajuan->nama_kontak_pengusul;
									}
									$notifMessage = 'Informasi dengan' . $toNotif . ' akan ' . $nextApprovalActivity->aktivitas;
									NotificationMessage::create([
										'user_id' => $val[0],
										'no_order' => $id_pengajuan,
										'pesan' => $notifMessage,
										'note' => $notes,
										'status' => strtolower($subjek),
										'category' => 'app',
										'module' => $jenisPengajuanName
									]);

									// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
									(new NatsService())->publish('notifications.'. $val[0], $notifMessage);
								}
							}else{
								foreach ($req['approver'] as $key => $value) {
									$_role 			= 0;
									$val 			= explode('Þ', $value);
									$data_inbox 	= array(
									'id_pengajuan'	=> $id_pengajuan,
									'approval_by' 	=> (int)$val[0],
									'role' 			=> (int)$val[3],
									'status' 		=> 1,
									'urutan' 		=> (int)$val[2],
									'created_at'	=> $tgl );
		
									$cek_inbox = DB::table('tbl_inbox')
											->select('id')
											->where('id_pengajuan', $id_pengajuan)
											->where('approval_by', $val[0])
											->where('role', $val[3])
											->where('status', 1)
											->where('urutan', $val[2])
											->get();
									if(count($cek_inbox) == 0){
										$inbox = DB::table('tbl_inbox')->insert($data_inbox);
									}

									$nama_level = DB::table('tbl_level')->select('nama_level')->where('id', $val[3])->first();

									// $inbox = DB::table('tbl_inbox')->insert($data_inbox);
									if(substr($nama_level->nama_level, 0, 8) == 'Penyelia' || 
										substr($nama_level->nama_level, 0, 30) == 'Manajer/Pengelola Laboratorium' || 
										substr($nama_level->nama_level, 0, 6) == 'Analis' || 
										substr($nama_level->nama_level, 0, 7) == 'Auditor' || 
										substr($nama_level->nama_level, 0, 11) == 'Tim Penilai' || 
										substr($nama_level->nama_level, 0, 12) == 'Lead Auditor' || 
										substr($nama_level->nama_level, 0, 21) == 'Verifikator/Validator'){
										$toNotif = " no " . $nomor_final_internal;
									}else if(substr($nama_level->nama_level, 0, 16) == 'Customer Service' ||
											substr($nama_level->nama_level, 0, 12) == 'CS Pelatihan' ||
											substr($nama_level->nama_level, 0, 9) == 'Bendahara' ||
											substr($nama_level->nama_level, 0, 29) == 'Manajer/Pengelola Jasa Teknis' ||
											substr($nama_level->nama_level, 0, 3) == 'PJI'){
										$toNotif = " no " . $pengajuan->no_berita_acara ." / " . $nomor_final_internal;
									}else{
										$toNotif = " no " . $pengajuan->no_berita_acara;
									}
									if($pengajuan->no_berita_acara == null){
										$toNotif = " " . $pengajuan->nama_kontak_pengusul;
									}
									$notifMessage = 'Informasi dengan' . $toNotif . ' akan ' . $nextApprovalActivity->aktivitas;
									NotificationMessage::create([
										'user_id' => $val[0],
										'no_order' => $id_pengajuan,
										'pesan' => $notifMessage,
										'note' => $notes,
										'status' => strtolower($subjek),
										'category' => 'app',
										'module' => $jenisPengajuanName
									]);

									// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
									(new NatsService())->publish('notifications.'. $val[0], $notifMessage);
								}
							}						

						}
					}
				}
			}

			$satkerNotify = DB::table('tbl_satuankerja')->where('id_satker', $id_satker)->first();
			if(!empty($satkerNotify->wa_instance) && !empty(env('WA_SERVER_URL'))){
				SendWaNotification::dispatch($id_pengajuan, $pengajuan, $next, $req, $satkerNotify);
			}

			// DB::commit();
			return response()->json([
				'status' => 'success',
				'message' => 'Status berhasil diperbarui',
				'data' => $pengajuan
			]);

		// } catch (\Exception $e) {
		// 	DB::rollBack();

		// 	// Ambil detail error
		// 	$errorLine = $e->getLine();
		// 	$errorFile = basename($e->getFile());
		// 	$errorMessage = $e->getMessage();

		// 	// Coba deteksi nama tabel dari pesan error SQL
		// 	$tableName = '-';
		// 	if (preg_match("/table '(?:[^']*\.)?([^']+)'/i", $errorMessage, $matches)) {
		// 		$tableName = $matches[1];
		// 	} elseif (preg_match("/(tbl_\w+|users|notification_messages)/i", $errorMessage, $matches)) {
		// 		$tableName = $matches[1];
		// 	}

		// 	// Coba deteksi SQL error code (untuk QueryException)
		// 	$sqlErrorCode = '-';
		// 	if ($e instanceof \Illuminate\Database\QueryException) {
		// 		$sqlErrorCode = $e->getCode();
		// 		// Ambil nama tabel dari SQL query jika belum terdeteksi
		// 		if ($tableName == '-') {
		// 			$sql = $e->getSql();
		// 			if (preg_match("/(?:from|into|update|join)\s+`?(\w+)`?/i", $sql, $sqlMatches)) {
		// 				$tableName = $sqlMatches[1];
		// 			}
		// 		}
		// 	}

		// 	// Buat pesan error yang lebih jelas
		// 	$detailMessage = "Error di file {$errorFile} baris ke-{$errorLine}";
		// 	if ($tableName != '-') {
		// 		$detailMessage .= ", pada tabel '{$tableName}'";
		// 	}
		// 	if ($sqlErrorCode != '-') {
		// 		$detailMessage .= ", SQL error code: {$sqlErrorCode}";
		// 	}
		// 	$detailMessage .= ". Penyebab: {$errorMessage}";

		// 	Log::error('upd_status gagal: ' . $detailMessage, [
		// 		'id_pengajuan' => $id_pengajuan,
		// 		'status' => $status,
		// 		'urutan' => $urutan,
		// 		'id_satker' => $id_satker,
		// 		'id_jenis_pengujian' => $id_jenis_pengujian,
		// 		'user_id' => Auth::user()->id,
		// 		'error_file' => $e->getFile(),
		// 		'error_line' => $errorLine,
		// 		'error_table' => $tableName,
		// 		'sql_error_code' => $sqlErrorCode,
		// 		'trace' => $e->getTraceAsString()
		// 	]);

		// 	return response()->json([
		// 		'status' => 'error',
		// 		'message' => $detailMessage,
		// 		'data' => $pengajuan
		// 	]);
		// }
	}

	public function upd_status_adendum(Request $request){
		
		$id_pengajuan 		= !empty($request->id) ? (int)$request->id : 0;
		$id_user 	 		= !empty($request->id_kontak_pengusul) ? $request->id_kontak_pengusul : '';
		$id_jenis_pengujian = !empty($request->id_jenis_pengujian) ? (int)$request->id_jenis_pengujian : 0;
		$status 			= !empty($request->nilai) ? (int)$request->nilai : 0;
		$urutan 			= !empty($request->urutan) ? (int)$request->urutan : 0;
		$role_id 			= !empty($request->role) ? (int)$request->role : 0;
		$id_satker 			= !empty($request->id_satker)? (int)$request->id_satker : 0;
		$notes	 			= !empty($request->note) ? $request->note : '';
		$lhunotes	 		= !empty($request->lhunote) ? $request->lhunote : '';
		$kesimpulan	 		= !empty($request->kesimpulan) ? $request->kesimpulan : '';
		$lhu	 		    = !empty($request->lhu) ? $request->lhu : 0;

		// $keterangan_adendum = !empty($request->keterangan) ? $request->keterangan : '';
		// $no_surat_adendum = !empty($request->no_surat) ? $request->no_surat : '';

		$filename='';
		// if($request->hasFile('file')){
		// 	$uploadedFile = $request->file('file');
		// 	// $destinationPath = 'public/LHU';
        //     $destinationPath = 'LHU';
		// 	$nama_file = $uploadedFile->getClientOriginalName();
		// 	$ext = $uploadedFile->getClientOriginalExtension();
		// 	$filename = time().'adendum'.$id_pengajuan.'.'.$ext;
		
		// 	$uploadedFile->move($destinationPath,$filename);
		// }

		$jml_approver		= !empty($request->jml_approver) ? $request->jml_approver : '';
		$tgl 				= date('Y-m-d H:i:s');
		$req 				= $request->all();
		$count_nextappr		= !empty($req['approver'])? count($req['approver']):0;

		$approval 			= '';
		$dt_updt			= array();
		$dt_inbx 			= array();
		$diff				= 0;
		//   dd($request->all());	
		
		$appr = 0;
		
		$vendor = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->first();
		$next = DB::table('tbl_approval')
					->select(DB::raw('min(urutan) as urutan,aktivitas'))
					->where([['deleted_at', null],['id_jns_uji',$id_jenis_pengujian],['urutan','>', $urutan]])
					->where('id_satker', $id_satker)->orderBy('urutan', 'ASC')
					->first();
	
		if($vendor->adendum < 5){
			foreach ($req['approver'] as $key => $value) {
				$val 			= explode('Þ', $value);
	
				$appr = $val[0];
			}
		}elseif($vendor->adendum == 5 && $status == 2){
			foreach ($req['approver'] as $key => $value) {
				$val 			= explode('Þ', $value);
	
				$appr = $val[0];
			}
		}


		if($vendor !== null){
			if($status == 2){
				if($vendor->adendum == 0){
					$dt_updt = array(
						'adendum' => 1, 
						'adendum_penyelia' => $notes, 
						'adendum_approve' => $appr, 
						// 'no_surat_adendum' =>  $no_surat_adendum, 
						// 'keterangan_adendum' => $keterangan_adendum,
						'file_ba_adendum' => 0, 
						// 'tgl_adendum' => $tgl
					);

					$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					
					$data = array(
						'id_pengajuan'	=> $id_pengajuan,
						'urutan'		=> $urutan,
						'status'		=> $status,
						'status_by'		=> Auth::user()->id,
						'notes'			=> 'adendum reject',
						'created_at'	=> $tgl,
						'role_id'		=> Session::get('_ROLEID')
					);
					$history 	= DB::table('tbl_history_pengajuan')->insert($data);

					$notifMessage = 'Informasi dengan no ' . $vendor->no_berita_acara . ' akan ' . $next->aktivitas;
					NotificationMessage::create([
						'user_id' => $val[0],
						'no_order' => $id_pengajuan,
						'pesan' => $notifMessage,
						'note' => $notes,
						'status' => 'failed',
						'category' => 'app'
					]);

					// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
					(new NatsService())->publish('notifications.'. $val[0], $notifMessage);
				} else{
					$dt_updt = array('adendum' => (int)$vendor->adendum-1, 'adendum_approve' => $appr, 'file_ba_adendum' => 0);
					$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					
					$data = array(
						'id_pengajuan'	=> $id_pengajuan,
						'urutan'		=> $urutan,
						'status'		=> $status,
						'status_by'		=> Auth::user()->id,
						'notes'			=> $notes,
						'created_at'	=> $tgl,
						'role_id'		=> Session::get('_ROLEID')
					);
					$history 	= DB::table('tbl_history_pengajuan')->insert($data);

					$notifMessage = 'Informasi dengan no ' . $vendor->no_berita_acara . ' akan ' . $next->aktivitas;
					NotificationMessage::create([
						'user_id' => $val[0],
						'no_order' => $id_pengajuan,
						'pesan' => $notifMessage,
						'note' => $notes,
						'status' => 'failed',
						'category' => 'app'
					]);

					// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
					(new NatsService())->publish('notifications.'. $val[0], $notifMessage);
				}
			}else{
				if($vendor->adendum == 0){
					$dt_updt = array(
						'adendum' => 1, 
						'adendum_penyelia' => $notes, 
						'adendum_approve' => $appr, 
						// 'no_surat_adendum' =>  $no_surat_adendum, 
						// 'keterangan_adendum' => $keterangan_adendum,
						'file_ba_adendum' => 0, 
						// 'tgl_adendum' => $tgl
					);

					$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					
					$data = array(
						'id_pengajuan'	=> $id_pengajuan,
						'urutan'		=> $urutan,
						'status'		=> $status,
						'status_by'		=> Auth::user()->id,
						'notes'			=> 'adendum',
						'created_at'	=> $tgl,
						'role_id'		=> Session::get('_ROLEID')
					);
					$history 	= DB::table('tbl_history_pengajuan')->insert($data);

					$notifMessage = 'Informasi dengan no ' . $vendor->no_berita_acara . ' akan menerima order( ADENDUM LHU )';
					NotificationMessage::create([
						'user_id' => $val[0],
						'no_order' => $id_pengajuan,
						'pesan' => $notifMessage,
						'note' => $notes,
						'status' => 'approve',
						'category' => 'app'
					]);

					// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
					(new NatsService())->publish('notifications.'. $val[0], $notifMessage);
				} else{
					$dt_updt = array('adendum' => (int)$vendor->adendum+1, 'adendum_approve' => $appr, 'file_ba_adendum' => 0);
					$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
					
					$data = array(
						'id_pengajuan'	=> $id_pengajuan,
						'urutan'		=> $urutan,
						'status'		=> $status,
						'status_by'		=> Auth::user()->id,
						'notes'			=> $notes,
						'created_at'	=> $tgl,
						'role_id'		=> Session::get('_ROLEID')
					);
					$history 	= DB::table('tbl_history_pengajuan')->insert($data);

					$notifMessage = 'Informasi dengan no ' . $vendor->no_berita_acara . ' akan menerima order( ADENDUM LHU )';
					NotificationMessage::create([
						'user_id' => $val[0],
						'no_order' => $id_pengajuan,
						'pesan' => $notifMessage,
						'note' => $notes,
						'status' => 'approve',
						'category' => 'app'
					]);

					// event(new \App\Events\NotificationMessage($notifMessage, $val[0]));
					(new NatsService())->publish('notifications.'. $val[0], $notifMessage);
				}
			}
			
			if((int)$vendor->adendum+1 == 5 || (int)$vendor->adendum+1 == 1){
				return redirect('DataPengajuan/adendum/'.$id_pengajuan);
			}else{
				return response()->json(['status' => "200", "pesan" => "behasil"]);
			}
		}else{
			return response()->json(['status' => "400", "pesan" => "gagal"]);
		}
		
	}

	public function updateBayar(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$lunas			= !empty($request->lunas)? $request->lunas:0;
		$metode_bayar			= !empty($request->metode_bayar)? $request->metode_bayar:0;
		$tgl 	= date('Y-m-d H:i:s');

		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('lunas'=>$lunas,'metode_bayar'=>$metode_bayar,'tgl_bayar'=>$tgl));

		echo $update;
	}
	public function updateBA(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$no_berita_acara = !empty($request->no_berita_acara)? $request->no_berita_acara:0;
		$cek = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
		->where('no_berita_acara', $no_berita_acara)->first();
		if($cek->jml == 0){
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('no_berita_acara'=>$no_berita_acara));
		}
		echo $update;
	}
	public function updateLAB(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$id_lab	= !empty($request->id_lab)? $request->id_lab:0;
		$id_sample = !empty($request->id_sample)? $request->id_sample:0;

		$update = DB::table('tbl_uji_sample')
		->where('id_pengajuan', $id_pengajuan)
		->where('id_sample', $id_sample)
		->update(array('id_lab'=>$id_lab));

		echo $update;
	}
	public function updateLAB2(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$id_lab	= !empty($request->id_lab)? $request->id_lab:0;
		$kl_nomor = !empty($request->kl_nomor)? $request->kl_nomor:0;
		$id_sample = !empty($request->id_sample)? $request->id_sample:0;

		$update = DB::table('tbl_uji_sample')
		->where('id_pengajuan', $id_pengajuan)
		->where('id_sample', $id_sample)
		->update(array('id_lab'=>$id_lab,'kl_nomor'=>$kl_nomor));

		echo $update;
	}
	public function updateLABALL(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuans)? $request->id_pengajuans:0;
		$id_lab	= !empty($request->id_labs)? $request->id_labs:0;
		$id_sample = !empty($request->id_samples)? $request->id_samples:0;

		for ($i=0; $i < count($id_lab); $i++) { 
			$save = DB::table('tbl_uji_sample')
			->where('id_pengajuan', $id_pengajuan)
			->where('id_sample', $id_sample[$i])
			->update(array('id_lab'=>$id_lab[$i]));
		}

		echo $save;
	}
	public function lhuManage(Request $request){   
		$idsatker = Session::get('_ID_SATKER');	 
		$select = array('tbl_uji_kalibrasi.*', 'tbl_uji_sample.*');
		$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)
			->join('tbl_uji_sample', 'tbl_uji_sample.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
			//->where([['tbl_inbox.role', '=', $role_id ],])
			->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			->where('tbl_uji_kalibrasi.status','>', 0)				
			// ->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get();	
		$select_adendum = array('tbl_uji_kalibrasi.*', 'tbl_uji_sample_adendum.*');
		$pengajuan_adendum = DB::table('tbl_uji_kalibrasi')->select($select_adendum)
			->join('tbl_uji_sample_adendum', 'tbl_uji_sample_adendum.id_pengajuan', '=', 'tbl_uji_kalibrasi.id_pengajuan')
			//->where([['tbl_inbox.role', '=', $role_id ],])
			->where('tbl_uji_kalibrasi.id_satker', $idsatker)
			->where('tbl_uji_kalibrasi.status','>', 0)				
			// ->groupBy('tbl_uji_kalibrasi.id_pengajuan')
			->get();	
		$pengajuan_kwitansi = DB::table('tbl_uji_kalibrasi')
				->select('tbl_uji_kalibrasi.id_pengajuan','tbl_uji_kalibrasi.status_tte_kwitansi','tbl_uji_kalibrasi.tte_kwitansi','tbl_uji_kalibrasi.ket_jns_pengujian','tbl_uji_kalibrasi.file_kwitansi','tbl_uji_kalibrasi.no_berita_acara','tbl_uji_kalibrasi.no_billing','tbl_uji_kalibrasi.created_at as tgl_order')
				->selectRaw('(select tgl_tte from tbl_tte where tbl_tte.kode_sample = tbl_uji_kalibrasi.no_billing order by tbl_tte.id DESC limit 1) as tgl_tte')
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)
				->where('tbl_uji_kalibrasi.status','>', 0)		
				->where('tbl_uji_kalibrasi.tte_kwitansi','>', 0)		
				->get();	
		$view = view('lhu',['pengajuan' => $pengajuan,'pengajuan_adendum' => $pengajuan_adendum,'pengajuan_kwitansi' => $pengajuan_kwitansi]);
		return $view;	
	}
	public function lhuManage2(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$update = DB::table('tbl_uji_sample')
		->where('id_pengajuan', $id_pengajuan)
		//->where('j', $id_sample)
		->update(array('jml_print'=>0));

		echo $update;
	}
	public function insertJDW(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$tgl_mulai	= !empty($request->tgl_mulai)? $request->tgl_mulai:0;
		$tgl_berakhir= !empty($request->tgl_berakhir)? $request->tgl_berakhir:0;
		$jml_hari = !empty($request->jml_hari)? $request->jml_hari:0;

		$data_JDW = array(
				'id_pengajuan'		=> $id_pengajuan,
				'tgl_mulai'		=> $tgl_mulai,
				'tgl_berakhir'	=> $tgl_berakhir,
				'jml_hari'	=> $jml_hari
		);

		DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('jml_hari'=>$jml_hari));

		$update = DB::table('tbl_jadwal')->insert($data_JDW);
		echo $update;
	}
	public function insertJDWRPT(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$tgl_mulai	= !empty($request->tgl_mulai)? $request->tgl_mulai:0;
		$tgl_berakhir= !empty($request->tgl_berakhir)? $request->tgl_berakhir:0;
		$jml_hari = !empty($request->jml_hari)? $request->jml_hari:0;

		$data_JDW = array(
				'id_pengajuan'		=> $id_pengajuan,
				'tgl_mulai'		=> $tgl_mulai,
				'tgl_berakhir'	=> $tgl_berakhir,
				'jml_hari'	=> $jml_hari
		);

		// DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('jml_hari'=>$jml_hari));

		$update = DB::table('tbl_jadwal_rapat')->insert($data_JDW);
		echo $update;
	}
	public function updateJDW(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$tgl_mulai	= !empty($request->tgl_mulai)? $request->tgl_mulai:0;
		$tgl_berakhir= !empty($request->tgl_berakhir)? $request->tgl_berakhir:0;
		$jml_hari = !empty($request->jml_hari)? $request->jml_hari:0;

		$data_JDW = array(
				'id_pengajuan'		=> $id_pengajuan,
				'tgl_mulai'		=> $tgl_mulai,
				'tgl_berakhir'	=> $tgl_berakhir,
				'jml_hari'	=> $jml_hari
		);
		$update = DB::table('tbl_jadwal')->where('id_pengajuan', $id_pengajuan)->update($data_JDW);

		echo $update;
	}
	public function updateRKW(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$rekomendasi 	= !empty($request->rekomendasi)? $request->rekomendasi:'';
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('rekomendasi'=>$rekomendasi));
		echo $update;
	}

	public function updatePPC(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$qty_ppc 	= !empty($request->qty_ppc)? $request->qty_ppc:0;

		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('qty_ppc'=>$qty_ppc));

		echo $update;
	}
	
	public function updatePPC2(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$qty_ppc 	= !empty($request->qty_ppc)? $request->qty_ppc:0;
		$jml_hari 	= !empty($request->jml_hari)? $request->jml_hari:0;

		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('qty_ppc'=>$qty_ppc,'jml_hari'=>$jml_hari));

		echo $update;
	}
	public function updateSPM(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$spm 	= !empty($request->spm)? $request->spm:0;
		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('spm'=>$spm));

		echo $update;
	}

	public function updateST(Request $request){
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$bsert 	= !empty($request->bsert)? $request->bsert:0;

		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('bsert'=>$bsert));

		echo $update;
	}
	public function updateKR(Request $request){

		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$id_jdw 	= !empty($request->id_jdw)? $request->id_jdw:0;

		$id_ppc 	= !empty($request->id_ppc)? $request->id_ppc:0;
		$role	= !empty($request->role)? $request->role:0;

		$data_PPC = array(
				'id_pengajuan'		=> $id_pengajuan,
				'id_jdw'		=> $id_jdw,
				'id_ppc'	=> $id_ppc,
				'role'	=> $role,
				'st'	=> 1
		);

		$update = DB::table('tbl_jadwalppc')->insert($data_PPC);
		echo $update;

		echo $update;
	}

	public function HASIL(Request $request){

		$id_prm 	= !empty($request->id_prm)? $request->id_prm:0;
		$tipe 	= !empty($request->tipe)? $request->tipe:0;
		$hs	= !empty($request->hs)? $request->hs:0;
		$bakumutu	= !empty($request->bakumutu)? $request->bakumutu:0;
		$satuan	= !empty($request->satuan)? $request->satuan:0;
		$metode_uji	= !empty($request->metode_uji)? $request->metode_uji:0;
		$id_analis	= Auth::user()->id;

		if($tipe == 1){
		$data = array(
				'hasil_analisa'	=> $hs,
				'id_analis'	=> $id_analis,
				'updated_by'=> $id_analis,
				'bakumutu'=> $bakumutu,
				'metode_uji'=> $metode_uji,
				'satuan'=> $satuan,
				'tipe'	=> 1,
				'st'	=> 2

		);
		}else
		{
		$data = array(
			'tipe'	=> $tipe,
			'updated_by'	=> Null,
			'st'	=> 0,
			'id_analis'	=> Null,
			'hasil_analisa'	=> Null

		);
		}
		$update = DB::table('tbl_uji_parameter')->where('id',$id_prm)->update($data);
		echo $update;
	}

	public function HASIL2(Request $request){

		$id_prm 	= !empty($request->id_prm)? $request->id_prm:0;
		$tipe 	= !empty($request->tipe)? $request->tipe:0;
		$hs	= !empty($request->hs)? $request->hs:0;
		$bakumutu	= !empty($request->bakumutu)? $request->bakumutu:0;
		$satuan	= !empty($request->satuan)? $request->satuan:0;
		$metode_uji	= !empty($request->metode_uji)? $request->metode_uji:0;
		$id_analis	= Auth::user()->id;

		$data = array(
				'hasil_analisa'	=> $hs,
				'updated_by'=> $id_analis,
				'bakumutu'=> $bakumutu,
				'satuan'=> $satuan,
				'metode_uji'=> $metode_uji,
				'st'	=> 1

		);

		$update = DB::table('tbl_uji_parameter')->where('id',$id_prm)->update($data);
		echo $update;
	}
	
	public function HASIL3(Request $request){

		$id_prm 	= !empty($request->id_prm)? $request->id_prm:0;
		$tipe 	= !empty($request->tipe)? $request->tipe:0;
		$hs	= !empty($request->hs)? $request->hs:0;
		$bakumutu	= !empty($request->bakumutu)? $request->bakumutu:0;	
		$standart	= !empty($request->standart)? $request->standart:0;
		$satuan	= !empty($request->satuan)? $request->satuan:0;		
		$metode_uji	= !empty($request->metode_uji)? $request->metode_uji:0;
		$id_analis	= Auth::user()->id;
		
		$data = array(
				'hasil_analisa'	=> $hs,
				'updated_by'=> $id_analis,
				'bakumutu'=> $bakumutu,	
				'satuan'=> $satuan,	
				'standart'=> $standart,					
				'metode_uji'=> $metode_uji,
				'st'	=> 1,
				'catatan_reject'	=> null

		);
		//dd($id_prm);
		$update = DB::table('tbl_jadwalkomite')->where('id_tr',$id_prm)->update($data);
		echo $update;
	}

	public function HASIL33(Request $request){

		$id_prm 	= !empty($request->id_prm)? $request->id_prm:0;
		$catatan_analis 	= !empty($request->catatan_analis)? $request->catatan_analis:0;
		$satuan 	= !empty($request->satuan)? $request->satuan:0;
		$standart 	= !empty($request->standart)? $request->standart:0;
		$metode_uji 	= !empty($request->metode_uji)? $request->metode_uji:0;		
		$data = array(
				'catatan_analis'	=> $catatan_analis,
				'satuan'	=> $satuan,
				'standart'	=> $standart,
				'metode_uji'	=> $metode_uji,
		);
		// dd($catatan_analis);
		$update = DB::table('tbl_jadwalkomite')->where('id_tr',$id_prm)->update($data);
		echo $update;
	}

	public function HASIL_keterangan(Request $request){

		$id_prm 	= !empty($request->id_prm)? $request->id_prm:0;
		$catatan_analis 	= !empty($request->catatan_analis)? $request->catatan_analis:0;
		$satuan 	= !empty($request->satuan)? $request->satuan:0;
		$standart 	= !empty($request->standart)? $request->standart:0;
		$metode_uji 	= !empty($request->metode_uji)? $request->metode_uji:0;		
		$data = array(
				'catatan_analis'	=> $catatan_analis
		);
		// dd($catatan_analis);
		$update = DB::table('tbl_jadwalkomite')->where('id_tr',$id_prm)->update($data);
		echo $update;
	}
	
	public function HASILADENDUM(Request $request){

		$id_prm 	= !empty($request->id_prm)? $request->id_prm:0;
		$catatan_analis 	= !empty($request->catatan_analis)? $request->catatan_analis:0;
		$tipe 	= !empty($request->tipe)? $request->tipe:0;
		$hs	= !empty($request->hs)? $request->hs:0;
		$bakumutu	= !empty($request->bakumutu)? $request->bakumutu:0;	
		$standart	= !empty($request->standart)? $request->standart:0;
		$satuan	= !empty($request->satuan)? $request->satuan:0;		
		$metode_uji	= !empty($request->metode_uji)? $request->metode_uji:0;
		$id_analis	= Auth::user()->id;
		$id_pengajuan = !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$id_param = !empty($request->id_param)? $request->id_param:0;
		$id_user = !empty($request->id_user)? $request->id_user:0;
		
		$data = array(
			'catatan_analis'	=> $catatan_analis,
			'hasil_analisa'	=> $hs,
			'updated_by'=> $id_analis,
			'bakumutu'=> $bakumutu,	
			'satuan'=> $satuan,	
			'standart'=> $standart,					
			'metode_uji'=> $metode_uji,
			'st'	=> 1,
			'id_pengajuan' => $id_pengajuan,
			'id_param' => $id_param,
			'user_id' => $id_user, 
			'id_jadwal' => $id_prm

		);
		//dd($id_prm);

		$update = DB::table('tbl_jadwaladendum')->where('id_jadwal',$id_prm);
		if($update->first() == null){
			$tampung = $update->insert($data);
		}else{
			$tampung = $update->update($data);
		}
		
		return redirect()->back()->with('status', 'Data Berhasiladendum Berhasilsukses Diupdate');

	}

	public function HASILALLADENDUM(Request $request){
		$id_sample 	= !empty($request->id)? $request->id:0;
		$select = array('tbl_jadwalkomite.*', 'tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample','tbl_uji_parameter.id as id_parameter_uji');
		$selected_param = DB::table('tbl_jadwalkomite')
				->select($select)
				->LeftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
				->where('tbl_uji_parameter.id_sample', $id_sample)
				->get();
		$tampung = '';
	
		foreach ($selected_param as $value) {
			
			$id_prm 	 	= $value->id_tr?? 0;
			$catatan_analis = $value->catatan_analis?? 0;
			$tipe 			= $value->tipe?? 0;
			$hs				= $value->hasil_analisa?? 0;
			$bakumutu		= $value->bakumutu?? 0;	
			$standart		= $value->standart?? 0;
			$satuan			= $value->satuan?? 0;		
			$metode_uji		= $value->metode_uji?? 0;
			$user			= Auth::user()->id;
			$id_pengajuan 	= $value->id_pengajuan?? 0;
			$id_param 		= $value->id_param?? 0;
			$id_user 		= $value->id_user?? 0;
			$akreditasi 	= $value->akreditasi?? 0;
			$subkon 		= $value->subkon?? 0;
			
			$data = array(
				'catatan_analis'	=> $catatan_analis,
				'hasil_analisa'	=> $hs,
				'updated_by'=> $user,
				'bakumutu'=> $bakumutu,	
				'satuan'=> $satuan,	
				'standart'=> $standart,					
				'metode_uji'=> $metode_uji,
				'st'	=> 1,
				'id_pengajuan' => $id_pengajuan,
				'id_param' => $id_param,
				'user_id' => $id_user, 
				'id_jadwal' => $id_prm,
				'akreditasi' => $akreditasi, 
				'subkon' => $subkon
	
			);
			$update = DB::table('tbl_jadwaladendum')->where('id_jadwal',$id_prm);
			if($update->first() == null){
				$tampung = $update->insert($data);
			}else{
				$tampung = $update->update($data);
			}
		}
		return redirect()->back()->with('status', 'Data Berhasiladendum Berhasilsukses Diupdate');
	}

	public function HASILSAMPLEADENDUM(Request $request){
		$satker = Session::get('_KODESATKER');
		$id_sample_adendum = !empty($request->id)? $request->id:0;

		$satker_detail	   = DB::table('tbl_satuankerja')->where('id_satker',  $satker)->first();
		$kode_satker = $satker_detail->kode_satker;
			
		$date = date('Y-m-d');
		$bln_date = date('m', strtotime($date));
		$year = date('y', strtotime($date));

		if($bln_date == 1) {
			$bln = "I";
		}else if($bln_date == 2){
			$bln = "II";
		}else if($bln_date == 3){
			$bln = "III";
		}else if($bln_date == 4){
			$bln = "IV";
		}else if($bln_date == 5){
			$bln = "V";
		}else if($bln_date == 6){
			$bln = "VI";
		}else if($bln_date == 7){
			$bln = "VII";
		}else if($bln_date == 8){
			$bln = "VIII";
		}else if($bln_date == 9){
			$bln = "IX";
		}else if($bln_date == 10){
			$bln = "X";
		}else if($bln_date == 11){
			$bln = "XI";
		}else{
			$bln = "XII";
		}	

		if($bln == 'I'){
			$bulan_lhu = '-1';
			$tahun_lhu = '-4,2';
		}else if($bln == 'II'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else if($bln == 'III'){
			$bulan_lhu = '-3';
			$tahun_lhu = '-6,2';
		}else if($bln == 'IV'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else if($bln == 'V'){
			$bulan_lhu = '-1';
			$tahun_lhu = '-4,2';
		}else if($bln == 'VI'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else if($bln == 'VII'){
			$bulan_lhu = '-3';
			$tahun_lhu = '-6,2';
		}else if($bln == 'VIII'){
			$bulan_lhu = '-4';
			$tahun_lhu = '-7,2';
		}else if($bln == 'IX'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else if($bln == 'X'){
			$bulan_lhu = '-1';
			$tahun_lhu = '-4,2';
		}else if($bln == 'XI'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else{
			$bulan_lhu = '-3';
			$tahun_lhu = '-6,2';
		}

		// Menyusun query UNION dengan SQL mentah
		$sql = "
		SELECT MAX(kode_lhu) AS max_kode_lhu
    	FROM (
			(
				SELECT max(substr(kode_lhu,1,6)) as kode_lhu
				FROM tbl_uji_sample
				WHERE sample_satker = '$satker'
				AND SUBSTRING_INDEX(SUBSTRING_INDEX(kode_lhu, '/', -2), '/', 1) = DATE_FORMAT(NOW(), '%y')
				AND kode_lhu is not null
			)
			UNION
			(
				SELECT max(substr(kode_lhu,1,6)) as kode_lhu
				FROM tbl_uji_sample_adendum 
				WHERE sample_satker = '$satker'
				AND SUBSTRING_INDEX(SUBSTRING_INDEX(kode_lhu, '/', -2), '/', 1) = DATE_FORMAT(NOW(), '%y')
				AND kode_lhu is not null
			)
		) AS combined_result
		";

		// Eksekusi query SQL mentah
		$kode_lhu = DB::select($sql);

		// $kode_lhu	= DB::table('tbl_uji_sample')
		// 			->select(DB::raw('max(substr(kode_lhu,1,6)) as kode_lhu'))
		// 			->where('sample_satker', $satker)
		// 			// ->whereRaw("substring(kode_lhu,$bulan_lhu) = '$bln' ")
		// 			->whereRaw("substring(kode_lhu,$tahun_lhu) = DATE_FORMAT(NOW(), '%y') ")
		// 			->whereNotNull('kode_lhu')
		// 			->first();
		
		$kode_lhu = !empty($kode_lhu[0]->max_kode_lhu) ? $kode_lhu[0]->max_kode_lhu : 0;

		if($kode_lhu == 0){
			$kode_lhu = 000001;
		}else{
			$kode_lhu = $kode_lhu+1;
		}

		$pjg = strlen($kode_lhu);
		if($pjg == 1)
		{
			$kode_lhu = "00000".$kode_lhu;
		}else if($pjg == 2)
		{
			$kode_lhu = "0000".$kode_lhu;
		}else if($pjg == 3)
		{
			$kode_lhu = "000".$kode_lhu;
		}else if($pjg == 4)
		{
			$kode_lhu = "00".$kode_lhu;
		}else if($pjg == 5)
		{
			$kode_lhu = "0".$kode_lhu;
		}
		else
		{
			$kode_lhu =  $kode_lhu;
		}
		
		$nomor_lhu = $kode_lhu.'.A/LHU'.'/'.$kode_satker.'/'.$year.'/'.$bln;
	
		$sample_adendum = DB::table('tbl_uji_sample_adendum')
							->where('id_sample_adendum', $id_sample_adendum)
							->update([
								'kode_lhu' 	=> $nomor_lhu
							]);

		return redirect()->back()->with('status', 'Data Berhasil');
		
	}

	public function HASILSAMPLEALLADENDUM(Request $request){
		$satker = Session::get('_KODESATKER');
		// $id = !empty($request->id)? $request->id:0;
		// $select = array('tbl_uji_sample.*', 'tbl_laboratorium.nama_lab', 'tbl_laboratorium.kode_lab', 'tbl_laboratorium.id_koorlab');

		// $kode	   = DB::table('tbl_satuankerja')->where('id_satker',  $satker)->first();
		// $kode_satker = $kode->kode_satker;

		// $sample = DB::table('tbl_uji_sample_adendum')->select($select)
		// 	->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')
		// 	->leftjoin('tbl_laboratorium', 'tbl_laboratorium.id_lab', '=', 'tbl_uji_sample.id_lab')
		// 	->groupBy('tbl_uji_sample.id_sample')
		// 	->where('tbl_uji_sample.id_pengajuan', $id)
		// 	->get();
		$tampung = '';
		// foreach ($sample as $value) {
			// $explode = explode('/', $value->kode_lhu);
			// $bln = $explode[4];
			
			$data = array(
				'nama_bahan' 			=> $request->nama_bahan,
				'ket_sample' 			=> $request->ket_sample,
				'acuan' 				=> $request->acuan,
				'lokasi' 				=> $request->lokasi,
				'latlot' 				=> $request->latlot,
				'latlot2' 				=> $request->latlot2,
				'ket_standart' 			=> $request->ket_standart,
				'keterangan' 			=> $request->keterangan,

				// 'id_pengajuan'			=> $id,
				// 'kode_sample' 			=> $value->kode_sample,
				// // 'kode_lhu' 				=> $sub_awal.'.A'.$sub_akhir,
				// 'kode_lhu' 				=> $nomor_lhu,
				// 'qty' 					=> $value->qty,
				// 'satuan' 				=> $value->satuan,
				// 'sample_satker' 		=> $value->sample_satker,				
				// 'created_at' 			=> date('Y-m-d H:i:s'),				
				// 'created_by'			=> Auth::user()->id,
				// 'id_paket' 				=> $value->id_paket,
				// 'id_lab' 				=> $value->id_lab,
				// 'namattd' 				=> $value->namattd,
				// 'tglttd' 				=> $value->tglttd,
				// 'kl_pabrik' 			=> $value->kl_pabrik,
				// 'kl_tipe' 				=> $value->kl_tipe,
				// 'kl_seri' 				=> $value->kl_seri,
				// 'kl_kapasitas' 			=> $value->kl_kapasitas,
				// 'kl_resolusi' 			=> $value->kl_resolusi,
				// 'tgl_terima' 			=> $value->tgl_terima,
				// 'kl_name_standart' 		=> $value->kl_name_standart,
				// 'kl_val_standart' 		=> $value->kl_val_standart,
				// 'kl_name_metode' 		=> $value->kl_name_metode,
				// 'kl_val_metode' 		=> $value->kl_val_metode,
				// 'kl_titik' 				=> $value->kl_titik,
				// 'kl_nomor' 				=> $value->kl_nomor,
				// 'id_sample_adendum' 	=> $value->id_sample
			);
			//dd($id_prm);
			$update = DB::table('tbl_uji_sample_adendum')->where('id_sample_adendum',$request->id_sample_adendum);
			
			// if($update->first() == null){
			// 	$tampung = $update->insert($data);
			// }else{
				$tampung = $update->update($data);
			// }
		// }
		
		// dd($selected_param);
		return redirect()->back()->with('status', 'Data Berhasil');
	}
	
	public function gensample(Request $request){
		$id_sample 	= !empty($request->id_sample)? $request->id_sample:0;
		$kode_lab 	= !empty($request->kode_lab)? $request->kode_lab:0;
		$tgl_terima = date("Y-m-d");
		$tahun_dua_digit = substr(date("Y"), -2); // Get last 2 digits of current year
		$id_satker = Session::get('_KODESATKER');
		
		// Query to get the latest sample with the same kode_lab and tahun (year)
		$kode_sample = DB::table('tbl_uji_sample')
		->selectRaw("MAX(CAST(RIGHT(kode_sample, 6) AS UNSIGNED)) as kode_sample")
		->whereNotNull('kode_sample')
		->whereRaw("kode_sample LIKE CONCAT('S', '".$kode_lab."', '".$tahun_dua_digit."', '%')")
		->where('sample_satker',  $id_satker)
		->first();		
		
		$kode_sample = $kode_sample->kode_sample;
		if($kode_sample == '' || $kode_sample == null)
		{
			$kode_sample = 0;	
		}
		
		$kode_sampe = $kode_sample + 1;
		$pjg = strlen($kode_sampe);
		
		// Pad with zeros to 6 digits
		$kode_sampe2 = str_pad($kode_sampe, 6, "0", STR_PAD_LEFT);
		
		$nomor_sample = "S".$kode_lab.$tahun_dua_digit.$kode_sampe2;
		
		$cek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as jml'))
		->where('kode_sample', $nomor_sample)
		->first();
		
		if($cek->jml == 0){
		$update = DB::table('tbl_uji_sample')
		->where('id_sample', $id_sample)
		->update(array('kode_sample'=>$nomor_sample,'tgl_terima'=>$tgl_terima));
		}
		echo $update;
	}
	public function gensampleall(Request $request) {
		$id_pengajuan = !empty($request->id_pengajuan)? $request->id_pengajuan:0; 
		
		$select = array('tbl_uji_sample.*','tbl_laboratorium.nama_lab','tbl_laboratorium.kode_lab','tbl_laboratorium.id_koorlab');
		$sample = DB::table('tbl_uji_sample')->select($select)
				->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample','=', 'tbl_uji_sample.id_sample')
				->leftjoin('tbl_laboratorium', 'tbl_laboratorium.id_lab','=', 'tbl_uji_sample.id_lab')
				->groupBy('tbl_uji_sample.id_sample')
				->where('tbl_uji_sample.id_pengajuan', $id_pengajuan)
				->whereNull('tbl_uji_sample.kode_sample')
				->get();
		foreach ($sample as $data) {
			$id_sample 	= !empty($data->id_sample)? $data->id_sample:0;
			$kode_lab 	= !empty($data->kode_lab)? $data->kode_lab:0;
			$tgl_terima = date("Y-m-d");
			$tahun_dua_digit = substr(date("Y"), -2); // Get last 2 digits of current year
			$id_satker = Session::get('_KODESATKER');
			
			// Query to get the latest sample with the same kode_lab and tahun (year)
			$kode_sample = DB::table('tbl_uji_sample')
						->selectRaw("MAX(CAST(RIGHT(kode_sample, 6) AS UNSIGNED)) as kode_sample")
						->whereNotNull('kode_sample')
						->whereRaw("kode_sample LIKE CONCAT('S', '".$kode_lab."', '".$tahun_dua_digit."', '%')")
						->first();					
			$kode_sample = $kode_sample->kode_sample;

			if($kode_sample == '' || $kode_sample == null)
			{
				$kode_sample = 0;	
			}
			
			$kode_sampe = $kode_sample + 1;
			$pjg = strlen($kode_sampe);
			
			// Pad with zeros to 6 digits
			$kode_sampe2 = str_pad($kode_sampe, 6, "0", STR_PAD_LEFT);

			$nomor_sample = "S".$kode_lab.$tahun_dua_digit.$kode_sampe2;
			
			$cek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as jml'))
			->where('kode_sample', $nomor_sample)
			->first();
			
			if($cek->jml == 0){
				$update = DB::table('tbl_uji_sample')
				->where('id_sample', $id_sample)
				->update(array('kode_sample'=>$nomor_sample,'tgl_terima'=>$tgl_terima));
			}
		}
		
		echo $update;
	}
	public function deleteParamByIdParam(Request $request){
		$id = json_decode($request->id);
		if(is_array($id)){
			for($i=0; $i < count($id); $i++){
				$data =  DB::table("tbl_uji_parameter")->where("id",$id[$i])->first();
				$jum =  DB::table("tbl_uji_parameter")->selectRaw("count(id_sample) as jum")->where("id_sample",$data->id_sample)->first();

				if($jum->jum == 1){
					$del_jadwal = DB::table('tbl_jadwalkomite')->where('id_param',$data->id)->delete();
					$del_sample =  DB::table("tbl_uji_sample")->where("id_sample",$data->id_sample)->delete();
					$del =  DB::table("tbl_uji_parameter")->where("id",$data->id)->delete();
				}else{
					$del_jadwal = DB::table('tbl_jadwalkomite')->where('id_param',$data->id)->delete();
					$del =  DB::table("tbl_uji_parameter")->where("id",$data->id)->delete();
				}
			}
			
			echo $del;
		}else{
			$data =  DB::table("tbl_uji_parameter")->where("id",$request->id)->first();
			$jum =  DB::table("tbl_uji_parameter")->selectRaw("count(id_sample) as jum")->where("id_sample",$data->id_sample)->first();
	
			if($jum->jum == 1){
				$del_jadwal = DB::table('tbl_jadwalkomite')->where('id_param',$data->id)->delete();
				$del_sample =  DB::table("tbl_uji_sample")->where("id_sample",$data->id_sample)->delete();
				$del =  DB::table("tbl_uji_parameter")->where("id",$data->id)->delete();
			}else{
				$del_jadwal = DB::table('tbl_jadwalkomite')->where('id_param',$data->id)->delete();
				$del =  DB::table("tbl_uji_parameter")->where("id",$data->id)->delete();
			}
	
			echo $del;
		}
		
	}		  
	public function resetlhu(Request $request){
		$ipAddress = $request->ip() ?: 'Alamat IP tidak dapat diambil';
		 
		$sample = DB::table('tbl_uji_sample')
						->select('tbl_uji_sample.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
						->join('tbl_uji_kalibrasi','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')	
						->where('id_sample',$request->id_sample)->first();
		$user_id = Auth::user()->id;

		DB::beginTransaction();
			$del =  DB::table("tbl_uji_sample")->where("id_sample",$request->id_sample)->update(array('jml_print'=>0));
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'status' => 'Berhasil',
				'deskripsi' => 'TTE LHU di reset',
				'alamat' => $ipAddress,
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);			
		DB::commit();
		echo $save_tte;
	}
	public function resetlhuelektronik(Request $request){
		$ipAddress = $request->ip() ?: 'Alamat IP tidak dapat diambil';
		 
		$sample = DB::table('tbl_uji_sample')
						->select('tbl_uji_sample.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
						->join('tbl_uji_kalibrasi','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')	
						->where('id_sample',$request->id_sample)->first();
		$user_id = Auth::user()->id;

		DB::beginTransaction();
			$del =  DB::table("tbl_uji_sample")->where("id_sample",$request->id_sample)->update(array('jml_print_elektro'=>0,'lhu_tte_user_kanan' => null,'status_tte_kanan' => 0, 'lhu_tte' => null));		
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'status' => 'Berhasil',
				'deskripsi' => 'TTE LHU di reset',
				'alamat' => $ipAddress,
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);			
		DB::commit();
		echo $save_tte;		
	}
	public function resetlhuadendum(Request $request){
		$ipAddress = $request->ip() ?: 'Alamat IP tidak dapat diambil';
		 
		$sample = DB::table('tbl_uji_sample')
						->select('tbl_uji_sample.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
						->join('tbl_uji_kalibrasi','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')	
						->where('id_sample',$request->id_sample)->first();
		$user_id = Auth::user()->id;

		DB::beginTransaction();
			$del =  DB::table("tbl_uji_sample_adendum")->where("id_sample",$request->id_sample)->update(array('jml_print'=>0));
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'status' => 'Berhasil',
				'deskripsi' => 'TTE LHU di reset',
				'alamat' => $ipAddress,
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);			
		DB::commit();
		echo $save_tte;	
	}
	public function resetlhuadendumelektronik(Request $request){
		$ipAddress = $request->ip() ?: 'Alamat IP tidak dapat diambil';
		 
		$sample = DB::table('tbl_uji_sample')
						->select('tbl_uji_sample.*','tbl_uji_kalibrasi.*','tbl_uji_kalibrasi.created_at as tgl_order')
						->join('tbl_uji_kalibrasi','tbl_uji_sample.id_pengajuan','=','tbl_uji_kalibrasi.id_pengajuan')	
						->where('id_sample',$request->id_sample)->first();
		$user_id = Auth::user()->id;

		DB::beginTransaction();
			$del =  DB::table("tbl_uji_sample_adendum")->where("id_sample_adendum",$request->id_sample)->update(array('jml_print_elektro'=>0,'lhu_tte_user_kanan' => null,'status_tte_kanan' => 0, 'lhu_tte' => null));
			$data_tte = [
				'tgl_order' => $sample->tgl_order,
				'no_order' => $sample->no_berita_acara,
				'kode_sample' => $sample->kode_sample,
				'kode_lhu' => $sample->kode_lhu,
				'nama_bahan' => $sample->nama_bahan,
				'ket_sample' => $sample->ket_sample,
				'status' => 'Berhasil',
				'deskripsi' => 'TTE LHU di reset',
				'alamat' => $ipAddress,
				'id_satker' => $sample->sample_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);			
		DB::commit();
		echo $save_tte;	
	}
	public function resetkwitansi(Request $request){
		$ipAddress = $request->ip() ?: 'Alamat IP tidak dapat diambil';
		 
		$order = DB::table('tbl_uji_kalibrasi')
				->select(
					'tbl_uji_kalibrasi.id_pengajuan',
					'tbl_uji_kalibrasi.id_satker',
					'tbl_uji_kalibrasi.file_kwitansi',
					'tbl_uji_kalibrasi.tte_kwitansi',
					'tbl_uji_kalibrasi.no_berita_acara',
					'tbl_uji_kalibrasi.no_billing',
					'tbl_uji_kalibrasi.merek_sample',
					'tbl_uji_kalibrasi.created_at as tgl_order'
				)
				->selectRaw('(select tgl_tte from tbl_tte where tbl_tte.kode_sample = tbl_uji_kalibrasi.no_billing order by tbl_tte.id DESC limit 1) as tgl_tte')
				->where('tbl_uji_kalibrasi.id_pengajuan',$request->id_pengajuan)				
				->first();
		$user_id = Auth::user()->id;

		DB::beginTransaction();
			$del =  DB::table("tbl_uji_kalibrasi")->where("id_pengajuan",$request->id_pengajuan)->update(array('status_tte_kwitansi'=>0,'file_kwitansi' => null,'tte_kwitansi' => null));
			$data_tte = [
				'tgl_order' => $order->tgl_order,
				'no_order' => $order->no_berita_acara,
				'kode_sample' => $order->no_billing,
				'kode_lhu' => $order->no_billing,
				'nama_bahan' => '',
				'ket_sample' => $order->merek_sample,
				'status' => 'Berhasil',
				'deskripsi' => 'TTE LHU di reset',
				'alamat' => $ipAddress,
				'id_satker' => $order->id_satker,
				'created_by' => $user_id
			];
			$save_tte = DB::table('tbl_tte')->insert($data_tte);			
		DB::commit();
		echo $save_tte;	
	}
	public function genlhu(Request $request){
		$id_sample 	= !empty($request->id_sample)? $request->id_sample:0;
		$kode_lhu = !empty($request->kode)? $request->kode:0;
		$update = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update(array('kode_lhu'=>$kode_lhu));

		echo $update;
	}
	public function genlhu2(Request $request){
		$satker = Session::get('_KODESATKER');
		$id_pengajuan	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$id_sample	= !empty($request->id_sample)? $request->id_sample:0;
		$year 	= !empty($request->year)? $request->year:0;
		$bln 	= !empty($request->bln)? $request->bln:0;
		$kode_satker = !empty($request->kode_satker)? $request->kode_satker:0;

		if($bln == 'I'){
			$bulan_lhu = '-1';
			$tahun_lhu = '-4,2';
		}else if($bln == 'II'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else if($bln == 'III'){
			$bulan_lhu = '-3';
			$tahun_lhu = '-6,2';
		}else if($bln == 'IV'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else if($bln == 'V'){
			$bulan_lhu = '-1';
			$tahun_lhu = '-4,2';
		}else if($bln == 'VI'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else if($bln == 'VII'){
			$bulan_lhu = '-3';
			$tahun_lhu = '-6,2';
		}else if($bln == 'VIII'){
			$bulan_lhu = '-4';
			$tahun_lhu = '-7,2';
		}else if($bln == 'IX'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else if($bln == 'X'){
			$bulan_lhu = '-1';
			$tahun_lhu = '-4,2';
		}else if($bln == 'XI'){
			$bulan_lhu = '-2';
			$tahun_lhu = '-5,2';
		}else{
			$bulan_lhu = '-3';
			$tahun_lhu = '-6,2';
		}

		// Menyusun query UNION dengan SQL mentah
		$sql = "
		SELECT MAX(kode_lhu) AS max_kode_lhu
    	FROM (
			(
				SELECT max(substr(kode_lhu,1,6)) as kode_lhu
				FROM tbl_uji_sample
				WHERE sample_satker = '$satker'
				AND SUBSTRING_INDEX(SUBSTRING_INDEX(kode_lhu, '/', -2), '/', 1) = DATE_FORMAT(NOW(), '%y')
				AND kode_lhu is not null
			)
			UNION
			(
				SELECT max(substr(kode_lhu,1,6)) as kode_lhu
				FROM tbl_uji_sample_adendum 
				WHERE sample_satker = '$satker'
				AND SUBSTRING_INDEX(SUBSTRING_INDEX(kode_lhu, '/', -2), '/', 1) = DATE_FORMAT(NOW(), '%y')
				AND kode_lhu is not null
			)
		) AS combined_result
		";

		// Eksekusi query SQL mentah
		$kode_lhu = DB::select($sql);

		// $kode_lhu	= DB::table('tbl_uji_sample')
		// 			->select(DB::raw('max(substr(kode_lhu,1,6)) as kode_lhu'))
		// 			->where('sample_satker', $satker)
		// 			// ->whereRaw("substring(kode_lhu,$bulan_lhu) = '$bln' ")
		// 			->whereRaw("substring(kode_lhu,$tahun_lhu) = DATE_FORMAT(NOW(), '%y') ")
		// 			->whereNotNull('kode_lhu')
		// 			->first();
		
		$kode_lhu = !empty($kode_lhu[0]->max_kode_lhu) ? $kode_lhu[0]->max_kode_lhu : 0;
		// $kode_lhu = !empty($kode_lhu->kode_lhu) ? $kode_lhu->kode_lhu : 0;

		if($kode_lhu == 0){
		$kode_lhu = 000001;
		}else{
		$kode_lhu = $kode_lhu+1;
		}

		//dd($kode_lhu);
		$pjg = strlen($kode_lhu);
		if($pjg == 1)
		{
		$kode_lhu = "00000".$kode_lhu;
		}else if($pjg == 2)
		{
		$kode_lhu = "0000".$kode_lhu;
		}else if($pjg == 3)
		{
		$kode_lhu = "000".$kode_lhu;
		}else if($pjg == 4)
		{
		$kode_lhu = "00".$kode_lhu;
		}else if($pjg == 5)
		{
		$kode_lhu = "0".$kode_lhu;
		}
		else
		{
		$kode_lhu =  $kode_lhu;
		}
		
		$nomor_lhu = $kode_lhu.'/LHU'.'/'.$kode_satker.'/'.$year.'/'.$bln;
		
		$cek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as jml'))
		->where('kode_lhu', $nomor_lhu)
		->where('sample_satker', $satker)
		->first();

		if($cek->jml == 0){
			
		$tgl 	= date('Y-m-d H:i:s');	
		$update = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update(array('kode_lhu'=>$nomor_lhu,'tgl_generate_lhu' => $tgl));
		}
		echo $update;
	}
	public function DLTPPC(Request $request){
		$data 				= array();
		$val 	= $request->input('val');
		$id_pengajuan 		= $request->input('id_pengajuan');
		$delete = DB::table('tbl_jadwalppc')->where('id_tr',$val)->delete();

		echo $delete;

	}

	public function CEKPPC(Request $request){
		$data = array();
		$id_ppc 	= $request->input('id_ppc');
		$id_pengajuan 	= $request->input('id_pengajuan');

		$jml_app = DB::table('tbl_jadwalppc')
		->where('id_pengajuan', $id_pengajuan)
		->where('id_ppc', $id_ppc )
		->get();
		$jml_app->count();
		echo $jml_app->count();

	}
	public function delsample(Request $request){
		$data 				= array();
		$id_param_selected 	= $request->input('id_param');
		$id_pengajuan 		= $request->input('id_pengajuan');

		$data 	= array('deleted_at'=>date('Y-m-d H:i:s'));
		$delete = DB::table('tbl_uji_parameter')->where('id',$id_param_selected)->update($data);
		$param 	= DB::table('tbl_uji_parameter')->where('id_pengajuan',$id_pengajuan)->whereNull('deleted_at')->get();
		$total 	= 0;

		$pengajuan 		= DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->first();
		$opsi_paket  	= $pengajuan->opsi_paket;

		if ($delete > 0 && $opsi_paket == 2) {
			foreach ($param as $key => $value) {
				$total += $value->tarif_kriteria_uji;
			}
			DB::table('tbl_uji_kalibrasi')->where('id_pengajuan',$id_pengajuan)->update(array('total_bayar'=>$total, 'opsi_paket'=>1, 'id_paket'=>0));
		}

		echo $delete;

	}

	public function updateNamaTtdPenawaran (Request $request){
		try{

			$data = [
				"nama_ttd_penawaran" => $request->nama_ttd_penawaran
			];

			DB::table("tbl_uji_kalibrasi")->where('id_pengajuan',$request->id_pengajuan)->update($data);

			return response()->json(['status' => "200", "pesan" => "behasil", "data" => $request->all()]);
		}catch(\Exception $e){
			return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
		}
	}

	public function ttdlhu (Request $request){
		$tgl 	= date('Y-m-d H:i:s');		
		try{
			$data = [
				"namattd" => $request->nama_ttd,
				"tglttd" => $tgl,
			];
			
			$data2 = [
				"nama_ttd" => $request->nama_ttd,
				"tgl_ttd" => $tgl,
			];

			DB::table("tbl_uji_sample")->where('id_pengajuan',$request->id_pengajuan)->update($data);
			DB::table("tbl_uji_kalibrasi")->where('id_pengajuan',$request->id_pengajuan)->update($data2);
			return response()->json(['status' => "200", "pesan" => "behasil", "data" => $request->all()]);
		}catch(\Exception $e){
			return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
		}
	}
	public function updateRekomendasiAlat(Request $request){
		Log::info($request->all());
		//$request->all();
		try{

			$data = [
				"rekomendasi_alat" => $request->rekomendasi
			];

			DB::table("tbl_uji_kalibrasi")->where('id_pengajuan',$request->id_pengajuan)->update($data);

			return response()->json(['status' => "200", "pesan" => "behasil", "data" => $request->all()]);
		}catch(\Exception $e){
			return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
		}
	}
	public function unduhOrderExcell2(Request $request){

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

		//return $parameter;

		$file = Excel::download(new LaporanOrder2($kalibrasi[0], $pelanggan[0], $sample, $parameter), "Laporan Order ".$kalibrasi[0]->no_berita_acara.".xlsx");

		return $file;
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

		//return $parameter;

		$file = Excel::download(new LaporanOrder2($kalibrasi[0], $pelanggan[0], $sample, $parameter), "Laporan Order ".$kalibrasi[0]->no_berita_acara.".xlsx");

		return $file;
	}
	private function _setApprovedSertifikat($id_pengajuan = null)
	{
		try {
			$settingSertifikat = $this->_getSettingSertifikat(Session::get('_ID_SATKER'));

			if (!is_null($settingSertifikat) && !is_null($settingSertifikat->file_ttd)) {
				$sertifikatExist = DB::table('tbl_sertifikat')
					->select('*')
					->where('id_aju', $id_pengajuan)
					->get();

				if (count($sertifikatExist) > 0) {
					foreach ($sertifikatExist as $index => $item) {
						$currentFileName = $item->file_name;
						$templateRealPath = base_path() . '/public/templates/';
						$outputRealPath = base_path() . '/public/templates/_temp_sertifikat_pelatihan/';
						$template = $templateRealPath . $currentFileName;
						$outputFilename = str_replace('.docx', '', $currentFileName);
						$outputPath = $outputRealPath . $outputFilename;
						$outputPath_docx = $outputPath . '.docx';
						$outputPath_pdf = $outputPath . '.pdf';
						$templateTtd = $templateRealPath . $settingSertifikat->file_ttd;

						// Generate QrCode
						$qrCodeFilename = 'qrcode/img-' . $item->id . time() . '.png';
						$qrCodeStringText = URL::to('certificate?ref=' . md5($item->id));
                        // $qrCodeStringText = URL::to('tracking/' . base64_encode($item->id));
						$qrCodeBin = new DNS2D();
                        $qrCodeBin = $qrCodeBin->getBarcodePNG($qrCodeStringText, "QRCODE", 4, 4);
						Storage::disk('local')->put($qrCodeFilename, base64_decode($qrCodeBin));
						$templateQrCode = base_path() . '/storage/app/' . $qrCodeFilename;

						// Generate docx by template
						$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($template);
						$templateProcessor->setImageValue('ttd', $templateTtd);
						$templateProcessor->setImageValue('qrcode', $templateQrCode);
						$templateProcessor->saveAs($outputPath_docx);

						// Convert to PDF
						if (file_exists($outputPath_docx)) {
							// $convCmd = '"C:/Program Files/LibreOffice/program/soffice" --headless --convert-to pdf "' . $outputPath_docx . '" --outdir "' . $outputRealPath . '"'; // windows
							$convCmd = 'export HOME=/tmp && soffice --headless --convert-to pdf "' . $outputPath_docx . '" --outdir "' . $outputRealPath . '"'; // linux server
							@exec($convCmd, $convOutput, $convReturn);

							if (file_exists($outputPath_pdf)) {
								DB::table('tbl_sertifikat')->where('id', $item->id)->update(array('file_name' => $outputFilename . '.pdf'));
								@unlink($outputPath_docx);
							};
						};
					};
				};
				return true;
			} else {
				return false;
			};
		} catch (\Throwable $th) {
			return false;
		};
	}
	
	public function adendum_delete($id){
		
		$delete = DB::table('tbl_jadwaladendum')->where('id_tr',$id);

			$save = $delete->delete($data);

		return redirect()->back();
	}
	public function adendum_sample_delete($id){
		
		$delete = DB::table('tbl_uji_sample_adendum')->where('id_sample_adendum',$id);

			$save = $delete->delete($data);

		return redirect()->back();
	}

	public function upload_ba_adendum(Request $request){
		$id_pengajuan = $request->id;
		$id_sample = $request->id_sample;
		$no_surat = $request->no_surat;
		$keterangan = $request->keterangan;

		$filename='';
		if($request->hasFile('file')){
			$uploadedFile = $request->file('file');
			$destinationPath = 'LHU';
			$nama_file = $uploadedFile->getClientOriginalName();
			$ext = $uploadedFile->getClientOriginalExtension();
			$filename = time().'BA-adendum'.$id_pengajuan.'.'.$ext;
		
			$uploadedFile->move($destinationPath,$filename);
		}

		$uji = DB::table('tbl_uji_kalibrasi')
				->where('id_pengajuan', $id_pengajuan)
				->update([
					'adendum' => 0,
					'file_ba_adendum' => 1
				]);
			
		// if($uji){
			
			$select = array('tbl_uji_sample.*', 'tbl_laboratorium.nama_lab', 'tbl_laboratorium.kode_lab', 'tbl_laboratorium.id_koorlab');
			$sample = DB::table('tbl_uji_sample')->select($select)
				->join('tbl_uji_parameter', 'tbl_uji_parameter.id_sample', '=', 'tbl_uji_sample.id_sample')
				->leftjoin('tbl_laboratorium', 'tbl_laboratorium.id_lab', '=', 'tbl_uji_sample.id_lab')
				->groupBy('tbl_uji_sample.id_sample')
				->where('tbl_uji_sample.id_sample', $id_sample)
				->first();
	
			$data = array(
				'id_pengajuan'			=> $id_pengajuan,
				'kode_sample' 			=> $sample->kode_sample,
				'acuan' 				=> $sample->acuan,
				'keterangan' 			=> $sample->keterangan,
				// 'kode_lhu' 				=> $sub_awal.'.A'.$sub_akhir,
				// 'kode_lhu' 				=> $nomor_lhu,
				'nama_bahan' 			=> $sample->nama_bahan,
				'ket_sample' 			=> $sample->ket_sample,
				'qty' 					=> $sample->qty,
				'lokasi' 				=> $sample->lokasi,
				'satuan' 				=> $sample->satuan,
				'sample_satker' 		=> $sample->sample_satker,				
				'created_at' 			=> date('Y-m-d H:i:s'),				
				'created_by'			=> Auth::user()->id,
				'id_paket' 				=> $sample->id_paket,
				'id_lab' 				=> $sample->id_lab,
				'latlot' 				=> $sample->latlot,
				'ket_standart' 			=> $sample->ket_standart,
				'latlot2' 				=> $sample->latlot2,
				'namattd' 				=> $sample->namattd,
				'tglttd' 				=> $sample->tglttd,
				'kl_pabrik' 			=> $sample->kl_pabrik,
				'kl_tipe' 				=> $sample->kl_tipe,
				'kl_seri' 				=> $sample->kl_seri,
				'kl_kapasitas' 			=> $sample->kl_kapasitas,
				'kl_resolusi' 			=> $sample->kl_resolusi,
				'tgl_terima' 			=> $sample->tgl_terima,
				'kl_name_standart' 		=> $sample->kl_name_standart,
				'kl_val_standart' 		=> $sample->kl_val_standart,
				'kl_name_metode' 		=> $sample->kl_name_metode,
				'kl_val_metode' 		=> $sample->kl_val_metode,
				'kl_titik' 				=> $sample->kl_titik,
				'kl_nomor' 				=> $sample->kl_nomor,
				'no_surat_adendum' 		=> $no_surat,
				'keterangan_adendum' 	=> $keterangan,
				'file_ba_adendum' 		=> $filename,
				'tgl_adendum' 			=> date('Y-m-d H:i:s'),
				'id_sample_adendum' 	=> $sample->id_sample
			);
			//dd($id_prm);
			$update = DB::table('tbl_uji_sample_adendum')->where('id_sample_adendum',$sample->id_sample);
	
			if($update->first() == null){
				$tampung = $update->insert($data);
			}else{
				$tampung = $update->update($data);
			}
		// }

		return redirect()->back();
	}
	
	private function _getSettingSertifikat($idUnor = null)
	{
		return DB::table('tbl_setting_sertifikat')->where('id_unor', $idUnor)->first();
	}
	public function unduhOrderExcell4(Request $request){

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

		//return $parameter;

		$file = Excel::download(new LaporanOrder3($kalibrasi[0], $pelanggan[0], $sample, $parameter), "Laporan Order ".$kalibrasi[0]->no_berita_acara.".xlsx");

		return $file;
	}

}
