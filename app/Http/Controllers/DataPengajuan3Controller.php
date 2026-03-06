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

class DataPengajuan3Controller extends Controller
{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('auth');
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
				->where('tbl_uji_kalibrasi.kode_uji', '03')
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
				->where('tbl_uji_kalibrasi.kode_uji', '03');								
				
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
				->where('tbl_jns_uji.kode_uji', '03');	
			$target = $target->get();
			$target = isset($target[0]->count)?$target[0]->count:0;
			
			$hasil = DB::table('tbl_uji_kalibrasi')
				->select(DB::raw('sum(total_bayar) as count'))
				->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')			
				->where('tbl_uji_kalibrasi.id_satker', $idsatker)							
				->where('tbl_uji_kalibrasi.kode_uji', '03')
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
				->where('tbl_uji_kalibrasi.kode_uji', '03')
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
		// 		->where('tbl_uji_kalibrasi.kode_uji', '03')
		// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
		// 		->get();
		// } elseif ($level == "Admin") {
		// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->get();
		// } elseif (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {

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
		// 		->where('tbl_uji_kalibrasi.kode_uji', '03')
		// 		->orderBy('tbl_inbox.id', 'DESC')
		// 		->groupBy('tbl_uji_kalibrasi.id_pengajuan')
		// 		->get();
		// 	//$view = "dasboard/CS";

		// } else {
		// 	$select = array('tbl_uji_kalibrasi.*', 'tbl_inbox.created_at as start', 'tbl_inbox.updated_at as end', 'tbl_inbox.status as stat');
		// 	$pengajuan = DB::table('tbl_uji_kalibrasi')->select($select)->join('tbl_inbox', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_inbox.id_pengajuan')->where([
		// 		['tbl_inbox.role', '=', $role_id],
		// 	])
		// 	->where('tbl_uji_kalibrasi.kode_uji', '03')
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
			'no_data' => '3'
		];
		return view('pengajuan', $data);
	}

	public function view($id_pengajuan = 0)
	{
		$select = array('tbl_uji_kalibrasi.*', 'tbl_jns_uji.jns_pengujian');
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

		$jenis_aju 		= !empty($pengajuan->kode_uji) ? $pengajuan->kode_uji : 0;
		$type_bayar 		= !empty($pengajuan->type_bayar) ? $pengajuan->type_bayar : '';

		$select = array('tbl_uji_parameter.*', 'users.name', 'tbl_uji_sample.*','tbl_laboratorium.nama_lab');

		$parameter_uji = DB::table('tbl_uji_parameter')->select($select)
			->Join(
				'tbl_uji_sample',
				'tbl_uji_sample.id_sample',
				'=',
				'tbl_uji_parameter.id_sample'
			)
			->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
			->LeftJoin('tbl_laboratorium', 'tbl_uji_sample.id_lab', '=', 'tbl_laboratorium.id_lab')
			->whereNull('tbl_uji_parameter.deleted_at')
			->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
			->orderBy('tbl_uji_parameter.kriteria_uji', 'ASC')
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
		$list_bayar = DB::table('tbl_type_bayar')->where('kode',01)->where('deleted_at', null)->get();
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
		$acuan = DB::table('tbl_acuan')->where('type','kalibrasi')->where('tbl_acuan.id_satker', $pengajuan->id_satker)->get();
		$ketelusuran = DB::table('tbl_ketelusuran')->where('tbl_ketelusuran.id_satker', $pengajuan->id_satker)->get();
		$nama_alat = DB::table('tbl_nama_alat')->where('tbl_nama_alat.id_satker', $pengajuan->id_satker)->get();
		$logos = DB::table('tbl_logo')->where('tbl_logo.id_satker', $pengajuan->id_satker)->get();
		
		$file_hasil = DB::table('tbl_file_hasilkalibrasi')
			->select('tbl_file_hasilkalibrasi.*','tbl_uji_parameter.kriteria_uji')
			->join('tbl_jadwalkomite','tbl_file_hasilkalibrasi.id_tr','=','tbl_jadwalkomite.id_tr')
			->join('tbl_uji_parameter','tbl_uji_parameter.id','=','tbl_jadwalkomite.id_param')
			->where('tbl_file_hasilkalibrasi.id_pengajuan',$id_pengajuan)->get();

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

		$sel = array('tbl_approval.*', 'users.id as id_user', 'users.*');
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

		//dd($next_approver);

		$urutane = !empty($urut->urutan) ? $urut->urutan : '';
		$sel2 = array('tbl_approval.*', 'users.id as id_user', 'users.*');
		//dd($obj->urutan);

		$next_approver2 = DB::table('tbl_approval')->whereNull('tbl_approval.deleted_at')->where('urutan', $urutane)->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
			//->join('users', 'tbl_approval.role_id', '=', 'users.level')
			->get();
		$stat = $next_approver2->first();
		//dd($next_approver2);


		//dd($pengajuan->kode_uji);

		//cek jika kontrak 
		if ($type_bayar == 02) {
			// if ($obj->urutan == 5) {
			// 	$obj->urutan = $obj->urutan + 2;
			// 	$sel = array('tbl_approval.*', 'users.id as id_user', 'users.*');

			// 	$next_approver = DB::table('tbl_approval')->select($sel)
			// 		->whereNull('tbl_approval.deleted_at')
			// 		->where('urutan', 7)	
			// 		->where('users.status' ,'=','1')
			// 		->where('id_jns_uji', '=', $pengajuan->id_jenis_pengujian)
			// 		->join('tbl_role_permissions', 'tbl_approval.role_id', '=', 'tbl_role_permissions.role_id')
			// 		->join('users', 'tbl_role_permissions.user_id', '=', 'users.id')
			// 		->get();
			// } else {
				if ($obj->urutan == 3 || $obj->urutan == 5  || $obj->urutan == 15) {
					$sel = array('tbl_approval.*', 'users.id as id_user', 'users.*');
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
		} else {
			// dd($next_approver);  
			if ($obj->urutan == 3 || $obj->urutan == 5  || $obj->urutan == 15) {
				//dd($obj->urutan);
				$sel = array('tbl_approval.*', 'users.id as id_user', 'users.*');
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

			// dd($next_approver); 

		}
		
		//dd($next_approver);
		foreach ($next_approver as $key => $value) {
			//dd('02'); 
			if (substr($value->nama_level,0,6) == 'Analis') {
				$select = array('tbl_uji_kalibrasi.*', 'tbl_jadwalkomite.*');
				$selected = DB::table('tbl_uji_kalibrasi')
					->select($select)
					->leftJoin('tbl_jadwalkomite', 'tbl_uji_kalibrasi.id_pengajuan', '=', 'tbl_jadwalkomite.id_pengajuan')
					->where('tbl_uji_kalibrasi.id_pengajuan', $id_pengajuan)
					->where('tbl_jadwalkomite.user_id', $value->user_id)
					->get();

				if ($selected->isEmpty()) {
					$next_approver->forget($key);
				}
			}
		}

		if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Analis' || substr(Session::get('_LEVEL_NAME'), 0, 7) == 'Auditor' || substr(Session::get('_LEVEL_NAME'), 0, 11) == 'Tim Penilai' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Lead Auditor') {

			$select2 = array('tbl_jadwalkomite.*', 'tbl_uji_parameter.kriteria_uji','tbl_uji_parameter.id_sample','tbl_uji_parameter.id as id_parameter_uji');
			$selected_param = DB::table('tbl_jadwalkomite')
				->select($select2)
				->LeftJoin('tbl_uji_parameter', 'tbl_uji_parameter.id', '=', 'tbl_jadwalkomite.id_param')
				->where('tbl_jadwalkomite.id_pengajuan', $id_pengajuan)
				->where('tbl_jadwalkomite.user_id', Auth::user()->id)
				->get();
           // dd($selected_param);
			$view = 'kalibrasi/input_hasil_analisa';


			return view($view, ['pengajuan' => $pengajuan, 'history' => $history, 'statuse' => $status, 'sample' => $sample, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'hasil_param' => $hasil_param, 'oto' => $stat, 'selected_param' => $selected_param, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'simbol' => $simbol,'acuan' => $acuan,'ketelusuran' => $ketelusuran,'nama_alat' => $nama_alat,'prev_approver_penyelia' => $prev_approver_penyelia,'file_hasil' => $file_hasil]);
		} else if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Pelanggan') {
			$survey_balai = DB::table('tbl_satuankerja')->select('survey')->where('id_satker', $pengajuan->id_satker)->first();

			if ($jenis_aju == 04) {
				$view = 'kalibrasi2/view_pelanggan';
			} else {
				$view = 'kalibrasi/view_pelanggan';
			}
			return view($view, ['pengajuan' => $pengajuan, 'statuse' => $status, 'sample' => $sample, 'pic_ppc' => $pic_ppc, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'survey_balai' => $survey_balai]);
		} else if (substr(Session::get('_LEVEL_NAME'), 0, 9) == 'Bendahara') {
			if ($jenis_aju == 04) {
				$view = 'kalibrasi2/view_bendahara';
			} else {
				//dd('dev');
				$view = 'kalibrasi/view_bendahara';
			}
			if($pengajuan->tarif_baru == 'tidak'){
				$select = array('tbl_uji_parameter.ID as IDI','tbl_uji_parameter.*','users.name','tbl_uji_sample.*','t_tarif.KDTARIF AS TRF','t_tarif.TURAIAN AS TURAIAN','t_tarif.JMLTARIF','t_tarif.KODE_PP');
				$parameter_uji = DB::table('tbl_uji_parameter')->select($select)
					->Join('tbl_uji_sample', 'tbl_uji_sample.id_sample','=',
					'tbl_uji_parameter.id_sample')
					->leftjoin("t_tarif", function ($join) {
					$join->on("t_tarif.KDTARIF", "=", "tbl_uji_parameter.KODE_PARAM")
					->on("t_tarif.JMLTARIF", "=", "tbl_uji_parameter.tarif_kriteria_uji");
					// ->on("t_tarif.KODE_PP", "=", "tbl_tarif.KODE_PP");
					})
					->LeftJoin('users', 'tbl_uji_parameter.id_analis', '=', 'users.id')
					->whereNull('tbl_uji_parameter.deleted_at')
					->where('tbl_uji_parameter.id_pengajuan', $id_pengajuan)
					->get();			
					// dd($parameter_uji);	

				if(!empty($parameter_uji)){
					foreach($parameter_uji as $n){
						/*SIMPONISEMENTARA **/		
						$SIMPONI  = DB::table('tbl_tarif')
						->where('uraian', 'like','%'.$n->kriteria_uji.'%')
						->where('harga_tarif',$n->tarif_kriteria_uji)
						->first();
							
						DB::table('tbl_uji_parameter')
						->where('id', $n->IDI)
						->whereRaw("(KODE_PARAM = '' or KODE_PARAM is null)")
						->update(array('KODE_PARAM' => $SIMPONI->KODE_PARAM,'KODE_PP' => '2021019'));
					}
				}
			}
			$tbl_e_billing = DB::table('tbl_billing')->where('id_pengajuan',$id_pengajuan)->orderBy('id','desc')->first();
			return view($view, ['pengajuan' => $pengajuan, 'statuse' => $status, 'sample2' => $sample, 'pic_ppc' => $pic_ppc, 'ppc' => $ppc, 'jdwl' => $pic_ppc, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'tbl_e_billing' => $tbl_e_billing]);
		} else if (substr(Session::get('_LEVEL_NAME'), 0, 29) == 'Manajer/Pengelola Jasa Teknis' || substr(Session::get('_LEVEL_NAME'), 0, 3) == 'PJI') {
			//dd('dev');	
			if ($jenis_aju == 04) {
				$view = 'kalibrasi2/view_pjt';
			} else {
				$view = 'kalibrasi/view_pjt';
			}

			return view($view, ['pengajuan' => $pengajuan, 'statuse' => $status, 'sample' => $sample, 'pic_ppc' => $pic_ppc, 'ppc' => $ppc, 'jdwl' => $pic_ppc, 'lab' => $lab, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
		} else if (substr(Session::get('_LEVEL_NAME'), 0, 16) == 'Customer Service' || substr(Session::get('_LEVEL_NAME'), 0, 12) == 'CS Pelatihan') {

			//dd($jenis_aju);	

			if ($jenis_aju == 04) {
				$view = 'kalibrasi2/view_cs';
			} else {
				$view = 'kalibrasi/view_cs';
			}
			return view($view, ['pengajuan' => $pengajuan, 'statuse' => $status, 'sample2' => $sample, 'sample' => $sample, 'pic_ppc' => $pic_ppc, 'ppc' => $ppc, 'pic_ppc' => $pic_ppc, 'lab' => $lab, 'list_bayar' => $list_bayar, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'watermark'=>$watermark,'judul'=>$judul,'tembusan' => $tembusan,'acuan' => $acuan, 'logos' => $logos]);
		} 
			// else if (Session::get('_AKSES') == 'kasielab') {

			// 	//dd('kasielab');
			// 	return view('sample/view_kasie', ['pengajuan' => $pengajuan, 'statuse' => $status, 'pic_ppc' => $pic_ppc, 'list_ppc' => $list_ppc, 'ppc' => $ppc, 'pic_ppc' => $pic_ppc, 'idjadwal' => $idjadwal, 'lab' => $lab, 'alat' => $alat, 'sample' => $sample, 'sample2' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
			// }
		else if (substr(Session::get('_LEVEL_NAME'), 0, 8) == 'Penyelia' || substr(Session::get('_LEVEL_NAME'), 0, 30) == 'Manajer/Pengelola Laboratorium') {

			$view = 'kalibrasi/view_koorlab';
			//dd($pic_ppc);     
			return view($view, ['pengajuan' => $pengajuan, 'pic_ppc' => $pic_ppc, 'statuse' => $status, 'sample' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'analis' => $analis, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd,'watermark'=>$watermark,'judul'=>$judul,'tembusan' => $tembusan,'file_hasil' => $file_hasil,'simbol' => $simbol,'acuan' => $acuan, 'logos' => $logos]);
		} else if (substr(Session::get('_LEVEL_NAME'), 0, 12) == 'Kepala Balai') {

			return view('sample/view_kalab', ['pengajuan' => $pengajuan, 'statuse' => $status, 'pic_ppc' => $pic_ppc, 'list_ppc' => $list_ppc, 'ppc' => $ppc, 'pic_ppc' => $pic_ppc, 'idjadwal' => $idjadwal, 'lab' => $lab, 'alat' => $alat, 'sample' => $sample, 'sample2' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
		} 
			// else if (Session::get('_AKSES') == 'kasiu') {

			// 	if ($jenis_aju == 03) {
			// 		//	dd($pic_ppc);
			// 		return view('kalibrasi/view_kasiu', ['pengajuan' => $pengajuan, 'statuse' => $status, 'pic_ppc' => $pic_ppc, 'list_ppc' => $list_ppc, 'ppc' => $ppc, 'pic_ppc' => $pic_ppc, 'analis' => $analis, 'idjadwal' => $idjadwal, 'lab' => $lab, 'alat' => $alat, 'sample' => $sample, 'sample2' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
			// 	} else {
			// 		$view = 'kalibrasi2/view_kasiu';
			// 		return view($view, ['pengajuan' => $pengajuan, 'statuse' => $status, 'pic_ppc' => $pic_ppc, 'list_ppc' => $list_ppc, 'ppc' => $ppc, 'pic_ppc' => $pic_ppc, 'idjadwal' => $idjadwal, 'lab' => $lab, 'alat' => $alat, 'sample' => $sample, 'sample2' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
			// 	}
			// } else if (Session::get('_AKSES') == 'ppc') {

			// 	return view('sample/view_ppc', ['pengajuan' => $pengajuan, 'statuse' => $status, 'pic_ppc' => $pic_ppc, 'ppc' => $ppc, 'jdwl' => $pic_ppc, 'list_ppc' => $list_ppc, 'alat' => $alat, 'idjadwal' => $idjadwal, 'lab' => $lab, 'listalat' => $listalat, 'sample' => $sample, 'sample2' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
			// } else if (Session::get('_AKSES') == 'gudang') {
			// 	// dd($listalat);
			// 	return view('sample/view_gudang', ['pengajuan' => $pengajuan, 'statuse' => $status, 'pic_ppc' => $pic_ppc, 'ppc' => $ppc, 'jdwl' => $pic_ppc, 'idjadwal' => $idjadwal, 'lab' => $lab, 'listalat' => $listalat, 'sample' => $sample, 'sample2' => $sample, 'hasiluji' => $hasil_param2, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'oto' => $stat, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
			// } 
		else {
			//dd('01');	
			return view('view_pengajuan', ['pengajuan' => $pengajuan, 'statuse' => $status, 'sample' => $sample, 'history' => $history, 'files' => $files, 'parameter_uji' => $parameter_uji, 'next_approver' => $next_approver, 'total_bayar' => $total_bayar,'kop'=>$kop,'footer'=>$footer,'footnote'=>$footnote,'ttd'=>$ttd]);
		}
	}

	public function download($file_name = '', $nama_file = '')
	{
		$file_path = public_path('files/' . $file_name);
		return response()->download($file_path, $nama_file);
	}

	public function jns_uji()
	{
		$level = Session::get('_LEVEL_NAME');
		$akses = Session::get('_AKSES');
		$satker = Session::get('_KODESATKER');

		$kondisi = ['tbl_jns_uji.deleted_at' => null, 'tbl_jns_uji.id_satker' => $satker];
		$kondisi2 = ['tbl_satuankerja.deleted_at' => null, 'tbl_satuankerja.id_satker' => $satker];
		if (Session::get('_JNSUJI') > 0) {
			if (substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_') {
				$select		= array('tbl_jns_uji.*', 'tbl_satuankerja.*');
				$jns_uji 	= DB::table('tbl_jns_uji')->select($select)->where($kondisi)->leftJoin('tbl_satuankerja', 'tbl_jns_uji.id_satker', '=', 'tbl_satuankerja.id_satker')->get();
				$satker 	= DB::table('tbl_satuankerja')->where($kondisi2)->get();
			} else {
				$select		= array('tbl_jns_uji.*', 'tbl_satuankerja.*');
				$jns_uji 	= DB::table('tbl_jns_uji')->select($select)->where('tbl_jns_uji.deleted_at')->leftJoin('tbl_satuankerja', 'tbl_jns_uji.id_satker', '=', 'tbl_satuankerja.id_satker')->get();
				$satker 	= DB::table('tbl_satuankerja')->where('deleted_at', null)->get();
			}

			return view('jns_uji', ['jns_uji' => $jns_uji, 'satker' => $satker]);
		} else {
			return abort(401);
		}
	}
	public function simpan(Request $request)
	{
		$id_uji = !empty($request->id_uji) ? (int)$request->id_uji : 0;
		$jns_uji = !empty($request->jns_uji) ? $request->jns_uji : '';
		$kode_uji = !empty($request->kode_uji) ? $request->kode_uji : '';
		$id_satker = !empty($request->id_satker) ? $request->id_satker : '';
		$save = '';
		$data = array();
		$data = array(
			'jns_pengujian'		=> $jns_uji,
			'kode_uji'		=> $kode_uji,
			'id_satker'		=> $id_satker
		);
		if ($id_uji > 0) {
			DB::table('tbl_jns_uji')->where('id_pengujian', $id_uji)->update($data);
			$save = $id_uji;
		} else {
			$data += array('created_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id);
			$save = DB::table('tbl_jns_uji')->insert($data);
		}
		echo $save;
	}

	public function send_mail($subjek, $note, $email_to)
	{
		Log::info($email_to);
		$data = array('email' => $email_to, 'pesan' => $note, 'subjek' => $subjek);

		// Mail::send('mail/isiemail', $data, function( $message ) use ($data)
		// {
		// $message->to($data['email'])->from(env('MAIL_USERNAME','webmail@thebravylab.com'))->subject( 'Welcome!' );
		// });
	}
	public function del(Request $request)
	{
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_jns_uji')->where('id_pengujian', $id_user)->update($data);
	}

	public function approval($id = 0)
	{

		$level = '';
		$approval = '';

		if ($id > 0) {
			$satker_approval = DB::table('tbl_approval')->select('id_satker')->where('id_approval', $id)->first();
			$select = array('tbl_approval.*', 'tbl_level.nama_level');
			$approval = DB::table('tbl_approval')->select($select)->where([['tbl_approval.deleted_at', null], ['tbl_approval.id_jns_uji', $id],])->join('tbl_level', 'tbl_approval.role_id', '=', 'tbl_level.id')->orderBy('urutan', 'ASC')->get();

			$jns_uji = DB::table('tbl_jns_uji')->where([['deleted_at', null], ['id_pengujian', $id],])->first();

			$level = DB::table('tbl_level')->where('id_satker', $jns_uji->id_satker)->where('tbl_level.deleted_at', null)->get();
			$satker = DB::table('tbl_satuankerja')->where('deleted_at', null)->get();
		}
		//dd($level);
		return view('approval', ['level' => $level, 'approval' => $approval, 'jns_uji' => $jns_uji, 'satker' => $satker]);
	}

	public function simpan_appr(Request $request)
	{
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
			'kelengkapan'		=> $kelengkapan,
			'sample'		=> $sample,
			'lhu'		=> $lhu,
			'bayar'		=> $bayar,
			'upload'	=> $upload,
			'ba'		=> $ba,
			'lhusimpul'		=> $lhusimpul,
			'survey'	=> $survey,
		);
		if ($id_appr > 0) {
			DB::table('tbl_approval')->where('id_approval', $id_appr)->update($data);
			$save = $id_appr;
		} else {
			$data += array('created_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id, 'urutan' => $urutan);
			$save = DB::table('tbl_approval')->insert($data);
		}
		echo $save;
	}

	public function del_appr(Request $request)
	{
		$id_user = !empty($request->id_user) ? (int)$request->id_user : 0;
		$data = array(
			'deleted_at'	=> date('Y-m-d H:i:s')
		);
		echo DB::table('tbl_approval')->where('id_approval', $id_user)->update($data);
	}
	public function upd_status(Request $request)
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

									$inbox = DB::table('tbl_inbox')->insert($data_inbox);
								}
							}
						}
					}
				} else {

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
								'created_at'	=> date('Y-m-d H:i:s')
							);

							$inbox = DB::table('tbl_inbox')->insert($data_inbox);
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

								$inbox = DB::table('tbl_inbox')->insert($data_inbox);
							}

							//$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update($dt_updt);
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

							$inbox = DB::table('tbl_inbox')->insert($data_inbox);
						}
					}
				}
			}
		}
		return redirect()->action('DataPengajuanController@index');
	}


	public function updateBayar(Request $request)
	{
		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$lunas			= !empty($request->lunas) ? $request->lunas : 0;

		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('lunas' => $lunas));

		echo $update;
	}
	public function updateBA(Request $request)
	{
		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$no_berita_acara = !empty($request->no_berita_acara) ? $request->no_berita_acara : 0;
		$cek = DB::table('tbl_uji_kalibrasi')->select(DB::raw('count(id_pengajuan) as jml'))
			->where('no_berita_acara', $no_berita_acara)->first();
		if ($cek->jml == 0) {
			$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('no_berita_acara' => $no_berita_acara));
		}
		echo $update;
	}
	public function updateLAB(Request $request)
	{
		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$id_lab	= !empty($request->id_lab) ? $request->id_lab : 0;
		$id_sample = !empty($request->id_sample) ? $request->id_sample : 0;

		$update = DB::table('tbl_uji_sample')
			->where('id_pengajuan', $id_pengajuan)
			->where('id_sample', $id_sample)
			->update(array('id_lab' => $id_lab));

		echo $update;
	}
	public function insertJDW(Request $request)
	{
		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$tgl_mulai	= !empty($request->tgl_mulai) ? $request->tgl_mulai : 0;
		$tgl_berakhir = !empty($request->tgl_berakhir) ? $request->tgl_berakhir : 0;
		$jml_hari = !empty($request->jml_hari) ? $request->jml_hari : 0;

		$data_JDW = array(
			'id_pengajuan'		=> $id_pengajuan,
			'tgl_mulai'		=> $tgl_mulai,
			'tgl_berakhir'	=> $tgl_berakhir,
			'jml_hari'	=> $jml_hari
		);

		DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('jml_hari' => $jml_hari));

		$update = DB::table('tbl_jadwal')->insert($data_JDW);
		echo $update;
	}
	public function updateJDW(Request $request)
	{
		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$tgl_mulai	= !empty($request->tgl_mulai) ? $request->tgl_mulai : 0;
		$tgl_berakhir = !empty($request->tgl_berakhir) ? $request->tgl_berakhir : 0;
		$jml_hari = !empty($request->jml_hari) ? $request->jml_hari : 0;

		$data_JDW = array(
			'id_pengajuan'		=> $id_pengajuan,
			'tgl_mulai'		=> $tgl_mulai,
			'tgl_berakhir'	=> $tgl_berakhir,
			'jml_hari'	=> $jml_hari
		);
		$update = DB::table('tbl_jadwal')->where('id_pengajuan', $id_pengajuan)->update($data_JDW);

		echo $update;
	}
	public function updateRKW(Request $request)
	{
		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$rekomendasi 	= !empty($request->rekomendasi) ? $request->rekomendasi : '';

		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('rekomendasi' => $rekomendasi));

		echo $update;
	}

	public function updatePPC(Request $request)
	{
		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$qty_ppc 	= !empty($request->qty_ppc) ? $request->qty_ppc : 0;

		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('qty_ppc' => $qty_ppc));

		echo $update;
	}

	public function updateST(Request $request)
	{
		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$bsert 	= !empty($request->bsert) ? $request->bsert : 0;

		$update = DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('bsert' => $bsert));

		echo $update;
	}
	public function updateKR(Request $request)
	{

		$id_pengajuan 	= !empty($request->id_pengajuan) ? $request->id_pengajuan : 0;
		$id_jdw 	= !empty($request->id_jdw) ? $request->id_jdw : 0;

		$id_ppc 	= !empty($request->id_ppc) ? $request->id_ppc : 0;
		$role	= !empty($request->role) ? $request->role : 0;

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

	public function HASIL(Request $request)
	{

		$id_prm 	= !empty($request->id_prm) ? $request->id_prm : 0;
		$tipe 	= !empty($request->tipe) ? $request->tipe : 0;
		$hs	= !empty($request->hs) ? $request->hs : 0;
		$bakumutu	= !empty($request->bakumutu) ? $request->bakumutu : 0;
		$satuan	= !empty($request->satuan) ? $request->satuan : 0;
		$metode_uji	= !empty($request->metode_uji) ? $request->metode_uji : 0;
		$id_analis	= Auth::user()->id;

		if ($tipe == 1) {
			$data = array(
				'hasil_analisa'	=> $hs,
				'id_analis'	=> $id_analis,
				'updated_by' => $id_analis,
				'bakumutu' => $bakumutu,
				'metode_uji' => $metode_uji,
				'satuan' => $satuan,
				'tipe'	=> 1,
				'st'	=> 2

			);
		} else {
			$data = array(
				'tipe'	=> $tipe,
				'updated_by'	=> Null,
				'st'	=> 0,
				'id_analis'	=> Null,
				'hasil_analisa'	=> Null

			);
		}
		$update = DB::table('tbl_uji_parameter')->where('id', $id_prm)->update($data);
		echo $update;
	}

	public function HASIL2(Request $request)
	{

		$id_prm 	= !empty($request->id_prm) ? $request->id_prm : 0;
		$tipe 	= !empty($request->tipe) ? $request->tipe : 0;
		$hs	= !empty($request->hs) ? $request->hs : 0;
		$bakumutu	= !empty($request->bakumutu) ? $request->bakumutu : 0;
		$satuan	= !empty($request->satuan) ? $request->satuan : 0;
		$metode_uji	= !empty($request->metode_uji) ? $request->metode_uji : 0;
		$id_analis	= Auth::user()->id;

		$data = array(
			'hasil_analisa'	=> $hs,
			'updated_by' => $id_analis,
			'bakumutu' => $bakumutu,
			'satuan' => $satuan,
			'metode_uji' => $metode_uji,
			'st'	=> 1

		);

		$update = DB::table('tbl_uji_parameter')->where('id', $id_prm)->update($data);
		echo $update;
	}
	public function gensample2(Request $request)
	{
		$id_pengajuan = !empty($request->id_pengajuan) ? (int)$request->id_pengajuan : 0;
		$sample = DB::table('tbl_uji_sample')->join('tbl_layanan', 'tbl_layanan.id_layanan', '=', 'tbl_uji_sample.id_paket')->where('id_pengajuan', $id_pengajuan)->get();
		$update = '';
		if ($sample->isNotEmpty()) {
			foreach ($sample as $value) {
				$id_sample = $value->id_sample;
				Log::info($id_sample);
				$date = date("Ymd");
				$data = array();
				$data = array(
					'id_pengajuan'		=> $id_pengajuan,
					'kode_sample'		=> "KODE/" . $date . '/' . $id_sample
				);
				$data += array('updated_at' => date('Y-m-d H:i:s'), 'created_by' => Auth::user()->id);
				$update = DB::table('tbl_uji_sample')->where('id_pengajuan', $id_pengajuan)->update($data);
			}
		}

		//$save = DB::table('tbl_uji_sample')->insert($data);
		echo $update;
	}
	public function gensample(Request $request)
	{
		$id_sample 	= !empty($request->id_sample) ? $request->id_sample : 0;
		$kode_lab 	= !empty($request->kode_lab) ? $request->kode_lab : 0;
		$id_satker = Session::get('_KODESATKER');
		$kode_sample = DB::table('tbl_uji_sample')
			->select(DB::raw('max(substr(kode_sample,15,6)) as kode_sample'))
			->where('sample_satker',  $id_satker)->whereNotNull('kode_sample')
			->first();
		$kode_sample = $kode_sample->kode_sample;
		if ($kode_sample == '') {
			$kode_sample = 0;
		} else {
			$kode_sample = $kode_sample;
		}
		//dd($kode_sample);
		$kode_sampe = $kode_sample + 1;
		$pjg = strlen($kode_sampe);

		if ($pjg == 1) {
			$kode_sampe2 = "00000" . $kode_sampe;
		} else if ($pjg == 2) {
			$kode_sampe2 = "0000" . $kode_sampe;
		} else if ($pjg == 3) {
			$kode_sampe2 = "000" . $kode_sampe;
		} else if ($pjg == 4) {
			$kode_sampe2 = "00" . $kode_sampe;
		} else if ($pjg == 5) {
			$kode_sampe2 = "0" . $kode_sampe;
		} else {
			$kode_sampe2 =  $kode_sampe;
		}
		$nomor_sample = "S" . $kode_lab . '' . $kode_sampe2;
		//dd($nomor_sample);
		$cek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as jml'))
			->where('kode_sample', $nomor_sample)
			->where('sample_satker', $id_satker)
			->first();
		//dd($nomor_sample);
		if ($cek->jml == 0) {
			$update = DB::table('tbl_uji_sample')
				->where('id_sample', $id_sample)
				->update(array('kode_sample' => $nomor_sample));
		}
		echo $update;
	}
	public function genlhu(Request $request)
	{
		$id_sample 	= !empty($request->id_sample) ? $request->id_sample : 0;
		$kode_lhu = !empty($request->kode) ? $request->kode : 0;
		$update = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update(array('kode_lhu' => $kode_lhu));

		echo $update;
	}
	private function getAutoIncrement($pattern, $kodeSatker)
    {
		if($pattern == null){
			// Cari atau buat auto increment berdasarkan pola dan kode_satker di database
			$inc = DB::table('tbl_setting_lhu_kalibrasi')->insertGetId(
				['pattern' => 'autoincr/SKAL/kode_balai/tahun/bulan', 'kode_satker' => $kodeSatker,'inc' => '0']
			);
			
			$autoIncrement = DB::table('tbl_setting_lhu_kalibrasi')->where('id', $inc)->first();
		}else{
			$autoIncrement = DB::table('tbl_setting_lhu_kalibrasi')->where('kode_satker', $kodeSatker)->first();
		}

		$incrementValue = (int)$autoIncrement->inc + 1;
		$final_inc = str_pad($incrementValue, 6, '0', STR_PAD_LEFT);
		// Update nilai increment
		$tampung = DB::table('tbl_setting_lhu_kalibrasi')
			->where('kode_satker', $kodeSatker)
			->update(['inc' => $final_inc]);

        return $final_inc;
    }
	
	public function genlhu2(Request $request)
	{
		$kodeSatker = Session::get('_ID_SATKER');
		$id_pengajuan 	= !empty($request->id_pengajuan)? $request->id_pengajuan:0;
		$id_sample 	= !empty($request->id_sample)? $request->id_sample:0;
		$satker = DB::table('tbl_satuankerja')->where('id_satker', $kodeSatker)->first();
		$settingSertifikat = DB::table('tbl_setting_lhu_kalibrasi')->where('kode_satker', $kodeSatker)->first();
		// Mendapatkan tahun dan bulan saat ini
        $year = date('y');
        $month = date('m');
		if($month == 1){
			$bulan = 'I';
		}else if($month == 2){
			$bulan = 'II';
		}else if($month == 3){
			$bulan = 'III';
		}else if($month == 4){
			$bulan = 'IV';
		}else if($month == 5){
			$bulan = 'V';
		}else if($month == 6){
			$bulan = 'VI';
		}else if($month == 7){
			$bulan = 'VII';
		}else if($month == 8){
			$bulan = 'VIII';
		}else if($month == 9){
			$bulan = 'IX';
		}else if($month == 10){
			$bulan = 'X';
		}else if($month == 11){
			$bulan = 'XI';
		}else {
			$bulan = 'XII';
		}
		
		// Mengganti pola dengan nilai yang sesuai
        $formattedString = str_replace(
            ['autoincr', 'kode_balai', 'tahun', 'bulan'],
            [$this->getAutoIncrement($settingSertifikat->pattern, $kodeSatker), $satker->kode_satker, $year, $bulan],
            $settingSertifikat->pattern
        );

		$cek = DB::table('tbl_uji_sample')->select(DB::raw('count(id_sample) as jml'))
			->where('kode_lhu', $formattedString)->first();
		if ($cek->jml == 0) {
			$update = DB::table('tbl_uji_sample')->where('id_sample', $id_sample)->update(array('kode_lhu' => $formattedString));
		}
		echo $update;
	}
	public function DLTPPC(Request $request)
	{
		$data 				= array();
		$val 	= $request->input('val');
		$id_pengajuan 		= $request->input('id_pengajuan');
		$delete = DB::table('tbl_jadwalppc')->where('id_tr', $val)->delete();

		echo $delete;
	}

	public function CEKPPC(Request $request)
	{
		$data = array();
		$id_ppc 	= $request->input('id_ppc');
		$id_pengajuan 	= $request->input('id_pengajuan');

		$jml_app = DB::table('tbl_jadwalppc')
			->where('id_pengajuan', $id_pengajuan)
			->where('id_ppc', $id_ppc)
			->get();
		$jml_app->count();
		echo $jml_app->count();
	}
	public function delsample(Request $request)
	{
		$data 				= array();
		$id_param_selected 	= $request->input('id_param');
		$id_pengajuan 		= $request->input('id_pengajuan');

		$data 	= array('deleted_at' => date('Y-m-d H:i:s'));
		$delete = DB::table('tbl_uji_parameter')->where('id', $id_param_selected)->update($data);
		$param 	= DB::table('tbl_uji_parameter')->where('id_pengajuan', $id_pengajuan)->whereNull('deleted_at')->get();
		$total 	= 0;

		$pengajuan 		= DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->first();
		$opsi_paket  	= $pengajuan->opsi_paket;

		if ($delete > 0 && $opsi_paket == 2) {
			foreach ($param as $key => $value) {
				$total += $value->tarif_kriteria_uji;
			}
			DB::table('tbl_uji_kalibrasi')->where('id_pengajuan', $id_pengajuan)->update(array('total_bayar' => $total, 'opsi_paket' => 1, 'id_paket' => 0));
		}

		echo $delete;
	}

	public function updateNamaTtdPenawaran(Request $request)
	{
		try {

			$data = [
				"nama_ttd_penawaran" => $request->nama_ttd_penawaran
			];

			DB::table("tbl_uji_kalibrasi")->where('id_pengajuan', $request->id_pengajuan)->update($data);

			return response()->json(['status' => "200", "pesan" => "behasil", "data" => $request->all()]);
		} catch (\Exception $e) {
			return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
		}
	}

	public function updateRekomendasiAlat(Request $request)
	{
		Log::info($request->all());
		//$request->all();
		try {

			$data = [
				"rekomendasi_alat" => $request->rekomendasi
			];

			DB::table("tbl_uji_kalibrasi")->where('id_pengajuan', $request->id_pengajuan)->update($data);

			return response()->json(['status' => "200", "pesan" => "behasil", "data" => $request->all()]);
		} catch (\Exception $e) {
			return response()->json(['status' => "500", "pesan" => $e->getMessage()]);
		}
	}
	public function HASIL3(Request $request)
	{

		$id_prm 	= !empty($request->id_prm) ? $request->id_prm : 0;
		$tipe 	= !empty($request->tipe) ? $request->tipe : 0;
		$tipe_ll 	= !empty($request->tipe_ll) ? $request->tipe_ll : 0;
		$kl_acuan	= !empty($request->kl_acuan) ? $request->kl_acuan : 0;
		$kl_nilai_acuan	= !empty($request->kl_nilai_acuan) ? $request->kl_nilai_acuan : 0;
		$kl_nilai_alat	= !empty($request->kl_nilai_alat) ? $request->kl_nilai_alat : 0;
		$kl_metode	= !empty($request->kl_metode) ? $request->kl_metode : 0;
		$kl_nilai_koreksi	= !empty($request->kl_nilai_koreksi) ? $request->kl_nilai_koreksi : 0;
		$kl_nilai_tidak_pasti	= !empty($request->kl_nilai_tidak_pasti) ? $request->kl_nilai_tidak_pasti : 0;
		$kl_cmc	= !empty($request->kl_cmc) ? $request->kl_cmc : 0;
		$id_analis	= Auth::user()->id;

		$data = array(
			'hasil_analisa'	=> $hs,
			'updated_by' => $id_analis,
			'kl_tipe' => $tipe,
			'tipe_ll' => $tipe_ll,
			'kl_acuan' => $kl_acuan,
			'kl_nilai_acuan' => $kl_nilai_acuan,
			'kl_nilai_alat' => $kl_nilai_alat,
			'kl_metode' => $kl_metode,
			'kl_nilai_koreksi' => $kl_nilai_koreksi,
			'kl_nilai_tidak_pasti' => $kl_nilai_tidak_pasti,
			'kl_cmc' => $kl_cmc,
			'st'	=> 1

		);
		// dd($data);
		$update = DB::table('tbl_jadwalkomite')->where('id_tr', $id_prm)->update($data);
		echo $update;
	}
   	public function HASIL32(Request $request){

		$id_prm 	= !empty($request->id_prm)? $request->id_prm:0;
		$kl_resolusi 	= !empty($request->kl_resolusi)? $request->kl_resolusi:0;		
		
        $id_analis	= Auth::user()->id;        
		$data = array(
				'kl_resolusi'	=> $kl_resolusi			
		);
     //   dd($data);
		$update = DB::table('tbl_uji_sample')->where('id_sample',$id_prm)->update($data);
		echo $update;
	}
		
	public function HASIL31(Request $request){

		$id_prm 	= !empty($request->id_prm)? $request->id_prm:0;
		$kl_name_standart 	= !empty($request->kl_name_standart)? $request->kl_name_standart:0;
		$kl_val_standart 	= !empty($request->kl_val_standart)? $request->kl_val_standart:0;
		$kl_name_metode	= !empty($request->kl_name_metode)? $request->kl_name_metode:0;
		$kl_val_metode	= !empty($request->kl_val_metode)? $request->kl_val_metode:0;	
        //$kl_cmc	= !empty($request->kl_cmc)? $request->kl_cmc:0;		
		$kl_pabrik	= !empty($request->kl_pabrik)? $request->kl_pabrik:0;
		$kl_tipe	= !empty($request->kl_tipe)? $request->kl_tipe:0;
		$kl_seri	= !empty($request->kl_seri)? $request->kl_seri:0;
		$kl_kapasitas	= !empty($request->kl_kapasitas)? $request->kl_kapasitas:0;
		$keterangan 	= !empty($request->keterangan)? $request->keterangan:'';
		$kl_titik 	= !empty($request->kl_titik)? $request->kl_titik:'';


		$result_kl_name_standart = implode(", ", $kl_name_standart);
		$result_kl_val_standart = implode(", ", $kl_val_standart);

        $id_analis	= Auth::user()->id;        
		$data = array(
				'kl_name_standart'	=> $result_kl_name_standart,				
				'kl_val_standart'=> $result_kl_val_standart,				
				'kl_name_metode'=> $kl_name_metode,
				'kl_val_metode'=> $kl_val_metode,
				'kl_pabrik'=> $kl_pabrik,
				'kl_tipe'=> $kl_tipe,
				'kl_seri'=> $kl_seri,
				'kl_kapasitas'=> $kl_kapasitas,
				'keterangan' => $keterangan,
				'kl_titik' => $kl_titik
		);
    //    dd($data);
		$update = DB::table('tbl_uji_sample')->where('id_sample',$id_prm)->update($data);
		echo $update;
	}
	
	public function unduhOrderExcell(Request $request)
	{

		$idPengajuan = $request->id_pengajuan;

		$kalibrasi = DB::table("tbl_uji_kalibrasi")->where('id_pengajuan', $idPengajuan)->get();
		$pelanggan = DB::table("tbl_pelanggan")->where('id_pelanggan', $kalibrasi[0]->id_kontak_pengusul)->get();
		$sample = DB::table("tbl_uji_sample")->where("id_pengajuan", $kalibrasi[0]->id_pengajuan)->get();
		$parameter = [];

		$x = 0;
		foreach ($sample as $smpl) {
			$parameter[$x] = [
				"id_sample" => $smpl->id_sample,
				"parameter" => DB::table("tbl_uji_parameter")->where("id_sample", $smpl->id_sample)->get()
			];
			$x++;
		}

		//return $parameter;

		$file = Excel::download(new LaporanOrder($kalibrasi[0], $pelanggan[0], $sample, $parameter), "Laporan Order " . $kalibrasi[0]->no_berita_acara . ".xlsx");

		return $file;
	}

	public function getLamp(Request $request)
	{
		$id_tr = $request->id;
		$role = $request->role;
		$file_hasil = DB::table('tbl_file_hasilkalibrasi')
			->select('tbl_file_hasilkalibrasi.*','tbl_uji_parameter.kriteria_uji')
			->join('tbl_jadwalkomite','tbl_file_hasilkalibrasi.id_tr','=','tbl_jadwalkomite.id_tr')
			->join('tbl_uji_parameter','tbl_uji_parameter.id','=','tbl_jadwalkomite.id_param')
			->where('tbl_file_hasilkalibrasi.id_tr',$id_tr)->get();
		
		$data = [
			'file_hasil' => $file_hasil,
			'role' => $role
		];
		return view("kalibrasi.lampiran", $data);
	}
}
